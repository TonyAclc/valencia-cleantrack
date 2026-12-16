<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Advisory;
use App\Models\Barangay;
use App\Models\Complaint;
use App\Models\DisposalTrip;
use App\Models\DriverHazard;
use App\Models\DriverShift;
use App\Models\EcoAide;
use App\Models\HaulRequest;
use App\Models\PasswordResetRequest;
use App\Models\PurokSchedule;
use App\Models\RadioMessage;
use App\Models\RouteStop;
use App\Models\Truck;
use App\Models\User;
use App\Models\Violation;
use App\Models\WeighbridgeLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CleanTrackApiController extends Controller
{
    /**
     * Unified live state snapshot for cross-portal polling (Public, Admin, Barangay, Driver).
     * Strictly isolates private Citizen Reports, Hauling Requests & Violations by signed-in Barangay/Driver.
     */
    public function state(Request $request): JsonResponse
    {
        $actor = $request->user();
        $role = $actor?->role;

        $barangays = Barangay::orderBy('id')->get();
        $trucks = Truck::orderBy('id')->get();
        $weighbridgeLogs = WeighbridgeLog::orderByDesc('created_at')->limit(50)->get();
        $advisories = Advisory::where('is_active', true)->orderByDesc('created_at')->limit(30)->get();
        $radioMessages = RadioMessage::orderByDesc('created_at')->limit(80)->get();
        $puroks = PurokSchedule::orderBy('barangay_slug')->orderBy('sort_order')->get();
        $disposalTrips = DisposalTrip::orderByDesc('created_at')->limit(80)->get();

        // Resolve actor's own Barangay name & dedicated truck when role is Barangay LGU or Driver
        $actorBrgyName = null;
        $actorTruckName = null;
        if (in_array($role, ['barangay_lgu', 'driver'], true)) {
            $actorSlug = $actor->barangay_slug;
            if (!$actorSlug && $actor->truck_code && str_starts_with($actor->truck_code, 'truck-')) {
                $actorSlug = substr($actor->truck_code, 6);
            }
            $matchedBrgy = $actorSlug ? $barangays->firstWhere('slug', strtolower($actorSlug)) : null;
            $actorBrgyName = $matchedBrgy?->name;
            $matchedTruck = $actor->truck_code
                ? $trucks->firstWhere('code', strtolower($actor->truck_code))
                : ($actorSlug ? $trucks->firstWhere('barangay_slug', strtolower($actorSlug)) : null);
            $actorTruckName = $matchedTruck?->name;
        }

        // Strict per-Barangay isolation for Citizen Reports, Hauling Requests, Hazards & Violations
        $complaintsQuery = Complaint::orderByDesc('created_at')->limit(100);
        $haulQuery = HaulRequest::orderByDesc('created_at')->limit(60);
        $violationsQuery = Violation::orderByDesc('created_at')->limit(50);
        $hazardsQuery = DriverHazard::where('status', 'Active')->orderByDesc('created_at')->limit(40);

        if (in_array($role, ['barangay_lgu', 'driver'], true) && $actorBrgyName) {
            $brgyLower = strtolower($actorBrgyName);
            $truckLower = $actorTruckName ? strtolower($actorTruckName) : null;
            $complaintsQuery->where(function ($q) use ($brgyLower, $truckLower) {
                $q->whereRaw('LOWER(barangay) = ?', [$brgyLower]);
                if ($truckLower) {
                    $q->orWhereRaw('LOWER(assigned_truck) = ?', [$truckLower]);
                }
            });
            $haulQuery->where(function ($q) use ($brgyLower, $truckLower) {
                $q->whereRaw('LOWER(barangay) = ?', [$brgyLower]);
                if ($truckLower) {
                    $q->orWhereRaw('LOWER(assigned_unit) = ?', [$truckLower]);
                }
            });
            if (!$request->boolean('public')) {
                $hazardsQuery->where(function ($q) use ($brgyLower, $truckLower) {
                    $q->whereRaw('LOWER(barangay) = ?', [$brgyLower]);
                    if ($truckLower) {
                        $q->orWhereRaw('LOWER(unit_name) = ?', [$truckLower]);
                    }
                });
            }
            $violationsQuery->whereRaw('LOWER(barangay) = ?', [$brgyLower]);
        }

        $complaints = $complaintsQuery->get();
        $haulRequests = $haulQuery->get();
        $violations = $violationsQuery->get();
        $hazards = $hazardsQuery->get();

        // Driver Shift Attendance Logs (strictly scoped by Barangay for LGU/Driver; citywide for CENRO Admin)
        $shiftsQuery = DriverShift::orderByDesc('shift_date')->orderByDesc('started_at')->limit(60);
        if (in_array($role, ['barangay_lgu', 'driver'], true) && !empty($actorSlug)) {
            $shiftsQuery->where('barangay_slug', strtolower($actorSlug));
        } elseif ($role === null) {
            $shiftsQuery->whereRaw('1 = 0');
        }
        $driverShifts = $shiftsQuery->get();

        // For unauthenticated public residents, omit private phone/reporter details from /api/state
        $formattedComplaints = $role === null
            ? $complaints->map(fn (Complaint $c) => [
                'id' => $c->code,
                'code' => $c->code,
                'barangay' => $c->barangay,
                'type' => $c->type,
                'status' => $c->status,
                'assigned_truck' => $c->assigned_truck,
                'action_note' => $c->action_note,
                'time' => $this->formatPht($c->created_at, 'M d, h:i A'),
            ])->values()
            : $complaints->map(fn (Complaint $c) => $this->formatComplaint($c))->values();

        return response()->json([
            'server_time' => now()->toIso8601String(),
            'today_day' => now('Asia/Manila')->format('l'),
            'trucks' => $trucks->map(fn (Truck $t) => $this->formatTruck($t))->values(),
            'purok_schedules' => $puroks->map(fn (PurokSchedule $p) => $this->formatPurok($p))->values(),
            'disposal_trips' => $disposalTrips->map(fn (DisposalTrip $d) => $this->formatDisposalTrip($d))->values(),
            'driver_shifts' => $driverShifts->map(fn (DriverShift $s) => $this->formatDriverShift($s))->values(),
            'complaints' => $formattedComplaints,
            'haul_requests' => $haulRequests->map(fn (HaulRequest $h) => $this->formatHaulRequest($h))->values(),
            'hazards' => $hazards->map(fn (DriverHazard $z) => $this->formatHazard($z))->values(),
            'weighbridge_logs' => $weighbridgeLogs->map(fn (WeighbridgeLog $w) => $this->formatWeighbridge($w))->values(),
            'advisories' => $advisories->map(fn (Advisory $a) => [
                'id' => $a->id,
                'title' => $a->title,
                'message' => $a->message,
                'severity' => $a->severity,
                'author' => $a->author,
                'barangay_slug' => $a->barangay_slug,
                'time' => $this->formatPht($a->created_at, 'M d, h:i A'),
            ])->values(),
            'radio_messages' => $radioMessages->map(fn (RadioMessage $m) => [
                'id' => $m->id,
                'truck_code' => $m->truck_code,
                'truck_name' => $m->truck_name,
                'sender_role' => $m->sender_role,
                'sender' => $m->sender_name,
                'text' => $m->message,
                'time' => $this->formatPht($m->created_at, 'h:i A'),
            ])->values(),
            'violations' => $violations->map(fn (Violation $v) => [
                'id' => $v->code,
                'code' => $v->code,
                'barangay' => $v->barangay,
                'purok' => $v->purok,
                'subject' => $v->subject,
                'description' => $v->description,
                'reported_by' => $v->reported_by,
                'status' => $v->status,
                'date' => $this->formatPht($v->created_at, 'Y-m-d'),
                'time' => $this->formatPht($v->created_at, 'h:i A'),
            ])->values(),
            'password_reset_requests' => ($role === 'cenro_admin' && \Illuminate\Support\Facades\Schema::hasTable('password_reset_requests'))
                ? PasswordResetRequest::where('status', 'Pending')
                    ->orderByDesc('created_at')
                    ->limit(50)
                    ->get()
                    ->map(fn (PasswordResetRequest $r) => $this->formatPasswordResetRequest($r))
                    ->values()
                : [],
            'barangays_count' => $barangays->count(),
        ]);
    }

    /**
     * Create a new citizen complaint with real multipart photo upload or base64 fallback.
     */
    public function storeComplaint(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => ['nullable', 'string', 'max:40'],
            'reporter_name' => ['nullable', 'string', 'max:120'],
            'name' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:40'],
            'barangay' => ['required', 'string', 'max:80'],
            'purok' => ['nullable', 'string', 'max:120'],
            'address' => ['nullable', 'string', 'max:200'],
            'type' => ['required', 'string', 'max:120'],
            'details' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable'],
            'photo_url' => ['nullable', 'string'],
            'assigned_truck' => ['nullable', 'string', 'max:60'],
        ]);

        $photoUrl = null;
        $storeInDb = (bool) config('app.store_photos_in_db', false);

        if ($request->hasFile('photo') && $request->file('photo')->isValid()) {
            $file = $request->file('photo');
            if ($storeInDb) {
                $mime = $file->getMimeType() ?: 'image/jpeg';
                $raw = file_get_contents($file->getRealPath());
                if ($raw !== false && strlen($raw) <= 600 * 1024) {
                    $photoUrl = 'data:' . $mime . ';base64,' . base64_encode($raw);
                } elseif (!empty($validated['photo_url']) && is_string($validated['photo_url'])) {
                    $photoUrl = $validated['photo_url'];
                }
            } else {
                $path = $file->store('complaints', 'public');
                $photoUrl = Storage::url($path);
            }
        } elseif (!empty($validated['photo_url']) && is_string($validated['photo_url'])) {
            $photoUrl = $storeInDb ? $validated['photo_url'] : $this->storeBase64OrUrl($validated['photo_url']);
        } elseif (!empty($validated['photo']) && is_string($validated['photo'])) {
            $photoUrl = $storeInDb ? $validated['photo'] : $this->storeBase64OrUrl($validated['photo']);
        }

        $code = trim((string) ($validated['code'] ?? ''));
        if ($code === '') {
            $code = 'VC-' . now()->format('Y') . '-' . strtoupper(Str::random(4));
        }
        $code = ltrim($code, '#');

        // Ensure uniqueness if a client retries
        if (Complaint::where('code', $code)->exists()) {
            $code = 'VC-' . now()->format('Y') . '-' . random_int(1000, 9999);
        }

        // Auto-assign to the exact Barangay's dedicated garbage truck (strict per-Barangay routing)
        $cleanBrgyInput = trim(preg_replace('/^brgy\.?\s*/i', '', (string) $validated['barangay']));
        $brgy = Barangay::whereRaw('LOWER(name) = ?', [strtolower($cleanBrgyInput)])
            ->orWhereRaw('LOWER(slug) = ?', [strtolower(Str::slug($cleanBrgyInput))])
            ->first();
        $canonicalBarangay = $brgy?->name ?: $cleanBrgyInput;

        $assignedTruck = $validated['assigned_truck'] ?? null;
        if (!$assignedTruck) {
            $dedicatedTruck = $brgy
                ? Truck::where('barangay_slug', $brgy->slug)->orWhere('code', 'truck-' . $brgy->slug)->first()
                : null;
            $assignedTruck = $dedicatedTruck?->name ?? $brgy?->truck_unit ?? 'Pending Dispatch';
        }

        $complaint = Complaint::create([
            'code' => $code,
            'reporter_name' => $validated['reporter_name'] ?? $validated['name'] ?? 'Valencia Resident',
            'phone' => $validated['phone'] ?? null,
            'barangay' => $canonicalBarangay,
            'purok' => $validated['purok'] ?? $validated['address'] ?? 'Main Road / Barangay Proper',
            'address' => $validated['address'] ?? $validated['purok'] ?? null,
            'type' => $validated['type'],
            'details' => $validated['details'] ?? null,
            'photo_url' => $photoUrl,
            'status' => 'Pending',
            'assigned_truck' => $assignedTruck,
            'action_note' => 'Logged into Valencia CENRO database. Awaiting compactor dispatch.',
        ]);

        return response()->json([
            'message' => 'Complaint submitted and persisted.',
            'complaint' => $this->formatComplaint($complaint),
        ], 201);
    }

    /**
     * Public ticket lookup by code (e.g. VC-2026-8841).
     */
    public function showComplaint(string $code): JsonResponse
    {
        $cleanCode = strtoupper(ltrim(trim($code), '#'));
        $complaint = Complaint::whereRaw('UPPER(code) = ?', [$cleanCode])->first();

        if (!$complaint) {
            return response()->json(['message' => 'Ticket not found.'], 404);
        }

        return response()->json([
            'complaint' => $this->formatComplaint($complaint),
        ]);
    }

    /**
     * Update complaint status / assigned truck (Admin, Barangay LGU, or Driver).
     */
    public function updateComplaint(Request $request, string $code): JsonResponse
    {
        $cleanCode = strtoupper(ltrim(trim($code), '#'));
        $complaint = Complaint::whereRaw('UPPER(code) = ?', [$cleanCode])->first();

        if (!$complaint) {
            return response()->json(['message' => 'Ticket not found.'], 404);
        }

        // Strict Barangay isolation: Barangay LGU & Driver may ONLY update reports belonging to their own Barangay
        $actor = $request->user();
        if (in_array($actor?->role, ['barangay_lgu', 'driver'], true)) {
            $actorSlug = $actor->barangay_slug;
            if (!$actorSlug && $actor->truck_code && str_starts_with($actor->truck_code, 'truck-')) {
                $actorSlug = substr($actor->truck_code, 6);
            }
            $actorBrgy = $actorSlug ? Barangay::where('slug', strtolower($actorSlug))->first() : null;
            $actorTruck = $actor->truck_code ? Truck::where('code', strtolower($actor->truck_code))->first() : null;

            $matchesBrgy = $actorBrgy && strtolower(trim($complaint->barangay)) === strtolower(trim($actorBrgy->name));
            $matchesTruck = $actorTruck && $complaint->assigned_truck && strtolower(trim($complaint->assigned_truck)) === strtolower(trim($actorTruck->name));
            if (!$matchesBrgy && !$matchesTruck) {
                return response()->json(['message' => 'Access denied. You can only manage reports for your own Barangay.'], 403);
            }
        }

        $validated = $request->validate([
            'status' => ['nullable', 'string', 'max:40'],
            'assigned_truck' => ['nullable', 'string', 'max:60'],
            'assignedTruck' => ['nullable', 'string', 'max:60'],
            'action_note' => ['nullable', 'string', 'max:255'],
        ]);

        if (isset($validated['status'])) {
            $complaint->status = $validated['status'];
        }
        if (isset($validated['assigned_truck'])) {
            $complaint->assigned_truck = $validated['assigned_truck'];
        } elseif (isset($validated['assignedTruck'])) {
            $complaint->assigned_truck = $validated['assignedTruck'];
        }
        if (isset($validated['action_note'])) {
            $complaint->action_note = $validated['action_note'];
        } elseif (isset($validated['status'])) {
            $complaint->action_note = match ($validated['status']) {
                'Dispatched' => 'Dispatched to active compactor unit route.',
                'In Progress' => 'Compactor crew on-site clearing waste.',
                'Resolved' => 'Waste cleared and verified by collection crew.',
                default => $complaint->action_note,
            };
        }

        $complaint->save();

        return response()->json([
            'message' => 'Complaint updated.',
            'complaint' => $this->formatComplaint($complaint),
        ]);
    }

    /**
     * Receive live GPS telemetry ping from a compactor driver device.
     */
    public function updateTruckTelemetry(Request $request, string $code): JsonResponse
    {
        $normalized = strtolower(trim($code));
        $truck = Truck::whereRaw('LOWER(code) = ?', [$normalized])
            ->orWhereRaw('LOWER(name) = ?', [$normalized])
            ->first();

        if (!$truck) {
            return response()->json(['message' => 'Truck unit not found.'], 404);
        }

        $validated = $request->validate([
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lng' => ['required', 'numeric', 'between:-180,180'],
            'speed' => ['nullable', 'numeric', 'min:0', 'max:150'],
            'fill_percent' => ['nullable', 'integer', 'min:0', 'max:100'],
            'current_tonnage' => ['nullable', 'numeric', 'min:0', 'max:25'],
            'fuel' => ['nullable', 'integer', 'min:0', 'max:100'],
            'status' => ['nullable', 'string', 'max:40'],
            'current_location' => ['nullable', 'string', 'max:150'],
            'next_barangay' => ['nullable', 'string', 'max:80'],
        ]);

        $truck->lat = $validated['lat'];
        $truck->lng = $validated['lng'];
        if (isset($validated['speed'])) $truck->speed = (int) round($validated['speed']);
        if (isset($validated['fill_percent'])) $truck->fill_percent = (int) $validated['fill_percent'];
        if (isset($validated['current_tonnage'])) $truck->current_tonnage = (float) $validated['current_tonnage'];
        if (isset($validated['fuel'])) $truck->fuel = (int) $validated['fuel'];
        if (isset($validated['status'])) $truck->status = $validated['status'];
        if (isset($validated['current_location'])) $truck->current_location = $validated['current_location'];
        if (isset($validated['next_barangay'])) $truck->next_barangay = $validated['next_barangay'];
        $truck->gps_updated_at = now();
        $truck->save();

        // Auto-record Driver Shift Time-In when truck goes En Route
        if (($validated['status'] ?? null) === 'En Route') {
            $this->ensureShiftStarted($truck, $request->user());
        }

        return response()->json([
            'message' => 'Telemetry updated.',
            'truck' => $this->formatTruck($truck),
        ]);
    }

    /**
     * Record Driver Shift Time-In (Start Shift). Idempotent for today's ongoing shift.
     */
    public function startDriverShift(Request $request): JsonResponse
    {
        $actor = $request->user();
        $code = strtolower(trim((string) ($actor?->role === 'driver'
            ? ($actor->truck_code ?: 'truck-poblacion')
            : $request->input('truck_code', 'truck-poblacion'))));

        $truck = Truck::whereRaw('LOWER(code) = ?', [$code])->first();
        if (!$truck) {
            return response()->json(['message' => 'Barangay truck not found.'], 404);
        }

        $shift = $this->ensureShiftStarted($truck, $actor);

        return response()->json([
            'message' => 'Shift started at ' . $shift->start_time_label,
            'shift' => $this->formatDriverShift($shift),
        ]);
    }

    /**
     * Record Driver Shift Time-Out (End Shift) with duration and puroks cleared.
     */
    public function endDriverShift(Request $request): JsonResponse
    {
        $actor = $request->user();
        $code = strtolower(trim((string) ($actor?->role === 'driver'
            ? ($actor->truck_code ?: 'truck-poblacion')
            : $request->input('truck_code', 'truck-poblacion'))));

        $truck = Truck::whereRaw('LOWER(code) = ?', [$code])->first();
        if (!$truck) {
            return response()->json(['message' => 'Barangay truck not found.'], 404);
        }

        $puroksCleared = $request->filled('puroks_cleared')
            ? (int) $request->input('puroks_cleared')
            : PurokSchedule::where('barangay_slug', $truck->barangay_slug)
                ->where('collection_day', now('Asia/Manila')->format('l'))
                ->where('collected', true)
                ->count();

        $shift = $this->completeActiveShift($truck, $actor, $puroksCleared);

        $truck->status = 'Shift Completed';
        $truck->speed = 0;
        $truck->save();

        return response()->json([
            'message' => 'Shift completed at ' . $shift->end_time_label,
            'shift' => $this->formatDriverShift($shift),
        ]);
    }

    private function ensureShiftStarted(Truck $truck, ?User $actor): DriverShift
    {
        $nowPht = now('Asia/Manila');
        $todayDate = $nowPht->format('Y-m-d');

        $existing = DriverShift::where('truck_code', $truck->code)
            ->where('shift_date', $todayDate)
            ->where('status', 'Ongoing')
            ->latest('id')
            ->first();

        if ($existing) {
            return $existing;
        }

        $driverName = $actor?->role === 'driver'
            ? trim(preg_replace('/\s*\(.*\)$/', '', (string) $actor->name))
            : ($truck->driver_name ?: 'Assigned Driver');

        return DriverShift::create([
            'barangay_slug' => $truck->barangay_slug ?: 'poblacion',
            'barangay_name' => $truck->barangay_name ?: 'Poblacion',
            'truck_code' => $truck->code,
            'truck_name' => $truck->name,
            'driver_id' => $actor?->role === 'driver' ? $actor->id : null,
            'driver_name' => $driverName,
            'shift_date' => $todayDate,
            'started_at' => $nowPht,
            'start_time_label' => $nowPht->format('h:i A'),
            'puroks_cleared' => 0,
            'status' => 'Ongoing',
        ]);
    }

    private function completeActiveShift(Truck $truck, ?User $actor, int $puroksCleared = 0): DriverShift
    {
        $nowPht = now('Asia/Manila');
        $todayDate = $nowPht->format('Y-m-d');

        $shift = DriverShift::where('truck_code', $truck->code)
            ->where('shift_date', $todayDate)
            ->latest('id')
            ->first();

        if (!$shift) {
            $shift = $this->ensureShiftStarted($truck, $actor);
        }

        $startedAt = $shift->started_at ? $shift->started_at->copy()->timezone('Asia/Manila') : $nowPht;
        $durationMins = max(1, (int) $startedAt->diffInMinutes($nowPht));

        $shift->ended_at = $nowPht;
        $shift->end_time_label = $nowPht->format('h:i A');
        $shift->duration_minutes = $durationMins;
        $shift->puroks_cleared = max((int) $shift->puroks_cleared, $puroksCleared);
        $shift->status = 'Completed';
        $shift->save();

        return $shift;
    }

    /**
     * Create a Barangay MRF hauling request or CENRO Admin priority dispatch order.
     */
    public function storeHaulRequest(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => ['nullable', 'string', 'max:40'],
            'barangay' => ['required', 'string', 'max:80'],
            'waste_type' => ['nullable', 'string', 'max:120'],
            'wasteType' => ['nullable', 'string', 'max:120'],
            'est_tons' => ['nullable', 'numeric', 'min:0.1', 'max:30'],
            'urgency' => ['nullable', 'string', 'max:60'],
            'pickup_location' => ['nullable', 'string', 'max:200'],
            'requested_by' => ['nullable', 'string', 'max:120'],
            'assigned_unit' => ['nullable', 'string', 'max:60'],
            'assignedUnit' => ['nullable', 'string', 'max:60'],
            'status' => ['nullable', 'string', 'max:40'],
        ]);

        $code = trim((string) ($validated['code'] ?? ''));
        if ($code === '' || HaulRequest::where('code', $code)->exists()) {
            $code = 'HR-' . random_int(1000, 9999);
        }

        $assignedUnit = $validated['assigned_unit'] ?? $validated['assignedUnit'] ?? null;
        if (!$assignedUnit) {
            $brgy = Barangay::whereRaw('LOWER(name) = ?', [strtolower($validated['barangay'])])->first();
            $assignedUnit = $brgy?->truck_unit ?? 'Compactor-01';
        }

        $haul = HaulRequest::create([
            'code' => $code,
            'barangay' => $validated['barangay'],
            'waste_type' => $validated['waste_type'] ?? $validated['wasteType'] ?? 'Mixed MRF Residual',
            'est_tons' => $validated['est_tons'] ?? 2.0,
            'urgency' => $validated['urgency'] ?? 'Normal',
            'pickup_location' => $validated['pickup_location'] ?? ($validated['barangay'] . ' Barangay MRF'),
            'requested_by' => $validated['requested_by'] ?? 'Barangay LGU / CENRO',
            'assigned_unit' => $assignedUnit,
            'status' => $validated['status'] ?? 'Dispatched',
        ]);

        return response()->json([
            'message' => 'Hauling request created.',
            'haul_request' => $this->formatHaulRequest($haul),
        ], 201);
    }

    /**
     * Update a hauling request status (e.g., driver completes it).
     */
    public function updateHaulRequest(Request $request, string $code): JsonResponse
    {
        $haul = HaulRequest::whereRaw('UPPER(code) = ?', [strtoupper(trim($code))])->first();
        if (!$haul) {
            return response()->json(['message' => 'Hauling request not found.'], 404);
        }

        $validated = $request->validate([
            'status' => ['nullable', 'string', 'max:40'],
            'assigned_unit' => ['nullable', 'string', 'max:60'],
        ]);

        if (isset($validated['status'])) $haul->status = $validated['status'];
        if (isset($validated['assigned_unit'])) $haul->assigned_unit = $validated['assigned_unit'];
        $haul->save();

        return response()->json([
            'message' => 'Hauling request updated.',
            'haul_request' => $this->formatHaulRequest($haul),
        ]);
    }

    /**
     * Clear hauling requests (all or by code).
     */
    public function clearHaulRequests(Request $request): JsonResponse
    {
        $code = $request->query('code');
        if ($code) {
            HaulRequest::where('code', $code)->delete();
        } else {
            HaulRequest::truncate();
        }

        return response()->json(['message' => 'Hauling requests cleared.']);
    }

    /**
     * Log a 1-tap driver road hazard (persisted to DB + synced to Barangay LGU, CENRO Admin & 2-Way Radio).
     */
    public function storeHazard(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => ['nullable', 'string', 'max:40'],
            'unit_name' => ['nullable', 'string', 'max:80'],
            'unit' => ['nullable', 'string', 'max:80'],
            'driver_name' => ['nullable', 'string', 'max:100'],
            'driver' => ['nullable', 'string', 'max:100'],
            'icon' => ['nullable', 'string', 'max:16'],
            'type' => ['required', 'string', 'max:120'],
            'severity' => ['nullable', 'string', 'max:32'],
            'barangay' => ['nullable', 'string', 'max:80'],
            'note' => ['nullable', 'string', 'max:1000'],
            'lat' => ['nullable', 'numeric'],
            'lng' => ['nullable', 'numeric'],
        ]);

        $actor = $request->user();
        $actorTruck = null;
        if ($actor?->role === 'driver') {
            $tCode = $actor->truck_code ?: ($actor->barangay_slug ? 'truck-' . $actor->barangay_slug : null);
            if ($tCode) {
                $actorTruck = Truck::whereRaw('LOWER(code) = ?', [strtolower($tCode)])->first();
            }
        }

        $unitName = trim((string) ($validated['unit_name'] ?? $validated['unit'] ?? $actorTruck?->name ?? 'Barangay Truck'));
        $driverName = trim((string) ($validated['driver_name'] ?? $validated['driver'] ?? ($actor?->role === 'driver' ? preg_replace('/\s*\(.*\)$/', '', (string) $actor->name) : null) ?? $actorTruck?->driver_name ?? 'CENRO Driver'));
        $barangayName = trim((string) ($actorTruck?->barangay_name ?: ($validated['barangay'] ?? 'Poblacion')));
        $barangayName = trim(preg_replace('/^brgy\.?\s*/i', '', $barangayName)) ?: 'Poblacion';

        $code = trim((string) ($validated['code'] ?? ''));
        if ($code === '' || DriverHazard::where('code', $code)->exists()) {
            $code = 'HZ-' . random_int(1000, 9999);
        }

        $hazard = DriverHazard::create([
            'code' => $code,
            'unit_name' => substr($unitName, 0, 60),
            'driver_name' => substr($driverName, 0, 100),
            'icon' => $validated['icon'] ?? '⚠️',
            'type' => $validated['type'],
            'severity' => $validated['severity'] ?? 'High',
            'barangay' => substr($barangayName, 0, 80),
            'note' => $validated['note'] ?? null,
            'lat' => $validated['lat'] ?? ($actorTruck?->lat ?: 7.9073),
            'lng' => $validated['lng'] ?? ($actorTruck?->lng ?: 125.0920),
            'status' => 'Active',
        ]);

        // Also persist to 2-Way Radio Dispatch so it appears permanently in Radio threads
        $truckCode = $actorTruck?->code ?: Str::slug($unitName);
        RadioMessage::create([
            'truck_code' => strtolower($truckCode),
            'truck_name' => $hazard->unit_name,
            'sender_role' => 'driver',
            'sender_name' => 'Driver ' . $hazard->driver_name,
            'message' => 'HAZARD ALERT (' . $hazard->type . ') in Brgy. ' . $hazard->barangay . ($hazard->note ? ' — ' . $hazard->note : ''),
        ]);

        return response()->json([
            'message' => 'Road hazard broadcasted to Brgy. ' . $hazard->barangay . ' & CENRO Dispatch!',
            'hazard' => $this->formatHazard($hazard),
        ], 201);
    }

    /**
     * Resolve / clear active road hazards with automatic 2-way Radio confirmation.
     * - Driver: can resolve hazards belonging to own Barangay/truck ("Problem Solved — Resuming Route").
     * - Barangay LGU: can clear hazards belonging to own Barangay.
     * - CENRO Admin: can clear all or any specific hazard.
     */
    public function clearHazards(Request $request): JsonResponse
    {
        $actor = $request->user();
        $code = $request->query('code');
        $query = DriverHazard::where('status', 'Active');

        $actorTruck = null;
        if ($actor?->role === 'driver') {
            $tCode = $actor->truck_code ?: ($actor->barangay_slug ? 'truck-' . $actor->barangay_slug : null);
            $actorTruck = $tCode ? Truck::whereRaw('LOWER(code) = ?', [strtolower($tCode)])->first() : null;
            $brgyName = $actorTruck?->barangay_name ?: ucfirst((string) ($actor->barangay_slug ?: 'poblacion'));
            $truckName = $actorTruck?->name;
            $query->where(function ($q) use ($brgyName, $truckName) {
                $q->whereRaw('LOWER(barangay) = ?', [strtolower($brgyName)]);
                if ($truckName) {
                    $q->orWhereRaw('LOWER(unit_name) = ?', [strtolower($truckName)]);
                }
            });
        } elseif ($actor?->role === 'barangay_lgu') {
            $brgy = Barangay::where('slug', strtolower((string) ($actor->barangay_slug ?: 'poblacion')))->first();
            $brgyName = $brgy?->name ?: ucfirst((string) ($actor->barangay_slug ?: 'poblacion'));
            $query->whereRaw('LOWER(barangay) = ?', [strtolower($brgyName)]);
        }

        if ($code) {
            $query->where('code', $code);
        }

        $resolvedRows = (clone $query)->get();
        $query->update(['status' => 'Cleared']);

        // Broadcast automatic 2-Way Radio "Road Clear / Resuming Route" confirmation
        foreach ($resolvedRows as $hz) {
            $matchedTruck = $actorTruck
                ?: Truck::whereRaw('LOWER(name) = ?', [strtolower((string) $hz->unit_name)])->first();
            $truckCode = $matchedTruck?->code ?: Str::slug((string) $hz->unit_name);

            if ($actor?->role === 'driver') {
                $senderRole = 'driver';
                $senderName = 'Driver ' . trim(preg_replace('/\s*\(.*\)$/', '', (string) ($actor->name ?: $hz->driver_name)));
                $msgText = '✅ RESOLVED: ' . $hz->type . ' is now cleared — ' . $hz->unit_name . ' is resuming collection route.';
            } elseif ($actor?->role === 'barangay_lgu') {
                $senderRole = 'barangay_lgu';
                $senderName = 'Brgy. ' . $hz->barangay . ' LGU';
                $msgText = '✅ ROAD CLEAR: Brgy. ' . $hz->barangay . ' LGU cleared "' . $hz->type . '" — safe for ' . $hz->unit_name . ' to proceed.';
            } else {
                $senderRole = 'cenro_admin';
                $senderName = 'CENRO Dispatch (' . ($actor?->name ?? 'Admin') . ')';
                $msgText = '✅ ROAD CLEAR: CENRO Dispatch cleared "' . $hz->type . '" in Brgy. ' . $hz->barangay . ' — safe to resume route.';
            }

            RadioMessage::create([
                'truck_code' => strtolower($truckCode),
                'truck_name' => $hz->unit_name,
                'sender_role' => $senderRole,
                'sender_name' => $senderName,
                'message' => $msgText,
            ]);
        }

        return response()->json([
            'message' => $actor?->role === 'driver'
                ? 'Hazard marked solved — resuming collection route!'
                : 'Road hazard alert cleared.',
            'cleared_count' => $resolvedRows->count(),
        ]);
    }

    /**
     * Log a Lurugan Sanitary Landfill weighbridge scale record.
     */
    public function storeWeighbridge(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ticket' => ['nullable', 'string', 'max:40'],
            'truck_name' => ['nullable', 'string', 'max:60'],
            'truck' => ['nullable', 'string', 'max:60'],
            'plate' => ['nullable', 'string', 'max:32'],
            'driver_name' => ['nullable', 'string', 'max:100'],
            'driver' => ['nullable', 'string', 'max:100'],
            'sector' => ['nullable', 'string', 'max:100'],
            'gross_tons' => ['required', 'numeric', 'min:0', 'max:50'],
            'tare_tons' => ['required', 'numeric', 'min:0', 'max:30'],
            'net_tons' => ['nullable', 'numeric', 'min:0', 'max:30'],
            'cell' => ['nullable', 'string', 'max:80'],
            'logged_time' => ['nullable', 'string', 'max:32'],
        ]);

        $ticket = trim((string) ($validated['ticket'] ?? ''));
        if ($ticket === '' || WeighbridgeLog::where('ticket', $ticket)->exists()) {
            $ticket = 'WB-' . random_int(8800, 9999);
        }

        $gross = (float) $validated['gross_tons'];
        $tare = (float) $validated['tare_tons'];
        $net = isset($validated['net_tons']) ? (float) $validated['net_tons'] : max(0, round($gross - $tare, 2));

        $log = WeighbridgeLog::create([
            'ticket' => $ticket,
            'truck_name' => $validated['truck_name'] ?? $validated['truck'] ?? 'Compactor-01',
            'plate' => $validated['plate'] ?? 'SAB-1024',
            'driver_name' => $validated['driver_name'] ?? $validated['driver'] ?? 'Edgar Montemayor',
            'sector' => $validated['sector'] ?? 'Cluster A (Urban)',
            'gross_tons' => $gross,
            'tare_tons' => $tare,
            'net_tons' => $net,
            'cell' => $validated['cell'] ?? 'Cell 2 Dump Face',
            'logged_time' => $validated['logged_time'] ?? now('Asia/Manila')->format('h:i A'),
        ]);

        return response()->json([
            'message' => 'Weighbridge ticket recorded.',
            'log' => $this->formatWeighbridge($log),
        ], 201);
    }

    /**
     * Broadcast a live public citywide (CENRO) or barangay-specific (Barangay LGU) advisory.
     */
    public function storeAdvisory(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:2000'],
            'severity' => ['nullable', 'string', 'in:info,warning,urgent'],
            'barangay_slug' => ['nullable', 'string', 'max:64'],
        ]);

        $user = $request->user();
        $barangaySlug = $user?->role === 'barangay_lgu'
            ? ($user->barangay_slug ?: 'poblacion')
            : ($validated['barangay_slug'] ?? null);

        $advisory = Advisory::create([
            'title' => $validated['title'],
            'message' => $validated['message'],
            'severity' => $validated['severity'] ?? 'warning',
            'author' => $user?->name ?? 'Valencia CENRO',
            'barangay_slug' => $barangaySlug,
            'is_active' => true,
        ]);

        return response()->json([
            'message' => 'Advisory broadcasted live.',
            'advisory' => [
                'id' => $advisory->id,
                'title' => $advisory->title,
                'message' => $advisory->message,
                'severity' => $advisory->severity,
                'author' => $advisory->author,
                'barangay_slug' => $advisory->barangay_slug,
                'time' => $this->formatPht($advisory->created_at, 'M d, h:i A'),
            ],
        ], 201);
    }

    /**
     * Dismiss / archive an active public advisory (CENRO Admin or owning Barangay LGU).
     */
    public function dismissAdvisory(Request $request, int $id): JsonResponse
    {
        $advisory = Advisory::find($id);
        if (!$advisory) {
            return response()->json(['message' => 'Advisory not found.'], 404);
        }

        $user = $request->user();
        if ($user?->role === 'barangay_lgu' && $advisory->barangay_slug !== $user->barangay_slug) {
            return response()->json(['message' => 'You can only end advisories posted by your own Barangay.'], 403);
        }

        $advisory->is_active = false;
        $advisory->save();
        return response()->json(['message' => 'Advisory archived.']);
    }

    /**
     * Log a real dumping & disposal trip at Valencia City Sanitary Landfill (Purok 4, Brgy. Barobo).
     */
    public function storeDisposalTrip(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'truck_code' => ['required', 'string', 'max:64'],
            'puroks_collected' => ['nullable', 'string', 'max:1000'],
            'puroks_count' => ['nullable', 'integer', 'min:0', 'max:100'],
            'est_tons' => ['nullable', 'numeric', 'min:0.1', 'max:25'],
            'end_shift' => ['nullable', 'boolean'],
        ]);

        $endShift = array_key_exists('end_shift', $validated) ? (bool) $validated['end_shift'] : true;

        $truck = Truck::where('code', strtolower($validated['truck_code']))->first();
        if (!$truck) {
            return response()->json(['message' => 'Barangay truck not found.'], 404);
        }

        $code = 'SLF-' . now('Asia/Manila')->format('Y') . '-' . random_int(1000, 9999);
        while (DisposalTrip::where('code', $code)->exists()) {
            $code = 'SLF-' . now('Asia/Manila')->format('Y') . '-' . random_int(1000, 9999);
        }

        $loggedTime = now('Asia/Manila')->format('h:i A');
        $trip = DisposalTrip::create([
            'code' => $code,
            'barangay_slug' => $truck->barangay_slug ?: 'poblacion',
            'barangay_name' => $truck->barangay_name ?: 'Poblacion',
            'truck_code' => $truck->code,
            'truck_name' => $truck->name,
            'plate' => $truck->plate,
            'driver_name' => $request->user()?->role === 'driver'
                ? trim(preg_replace('/\s*\(.*\)$/', '', (string) $request->user()->name))
                : $truck->driver_name,
            'puroks_collected' => ($validated['puroks_collected'] ?? null) ?: ('Scheduled Puroks — Brgy. ' . ($truck->barangay_name ?: 'Poblacion')),
            'puroks_count' => (int) ($validated['puroks_count'] ?? 0),
            'est_tons' => (float) ($validated['est_tons'] ?? max(1.5, (float) $truck->current_tonnage)),
            'disposal_site' => 'Valencia City Sanitary Landfill (Purok 4, Brgy. Barobo)',
            'logged_time' => $loggedTime,
        ]);

        // Reset truck load & update live position to Valencia City Sanitary Landfill (Purok 4, Brgy. Barobo)
        $truck->fill_percent = 0;
        $truck->current_tonnage = 0;
        $truck->speed = 0;
        $truck->status = $endShift ? 'Shift Completed' : 'En Route';
        $truck->current_location = 'Valencia City Sanitary Landfill (Purok 4, Brgy. Barobo)';
        $truck->lat = 7.9061;
        $truck->lng = 125.0325;
        $truck->next_barangay = $endShift
            ? ('Dumped at Barobo SLF (' . $loggedTime . ')')
            : ('Mid-Shift Dump at Barobo SLF — Returning to Route');
        $truck->gps_updated_at = now();
        $truck->save();

        if ($endShift) {
            // Final Dump: automatically record Shift Time-Out & Duration
            $shiftRecord = $this->completeActiveShift($truck, $request->user(), (int) $trip->puroks_count);
        } else {
            // Early Truck-Full Dump: keep shift Ongoing so driver can return for remaining Puroks
            $shiftRecord = $this->ensureShiftStarted($truck, $request->user());
            $shiftRecord->puroks_cleared = max((int) $shiftRecord->puroks_cleared, (int) $trip->puroks_count);
            $shiftRecord->save();
        }

        return response()->json([
            'message' => $endShift
                ? 'Final dumping at Barobo SLF logged & shift completed!'
                : 'Mid-shift dumping logged at Barobo SLF — load reset, shift stays Ongoing!',
            'trip' => $this->formatDisposalTrip($trip),
            'truck' => $this->formatTruck($truck),
            'shift' => $this->formatDriverShift($shiftRecord),
            'end_shift' => $endShift,
        ], 201);
    }

    /**
     * Self-service password change for any signed-in staff user (Admin, Barangay LGU, or Driver).
     */
    public function changeOwnPassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:6', 'max:100', 'confirmed'],
        ]);

        $user = $request->user();
        if (!$user || !Hash::check($validated['current_password'], $user->password)) {
            return response()->json(['message' => 'Current password is incorrect.'], 422);
        }

        $user->password = Hash::make($validated['new_password']);
        $user->save();

        return response()->json(['message' => 'Your password has been updated securely!']);
    }

    /**
     * Real 2-way radio dispatch message between CENRO Admin and Compactor Driver.
     */
    public function storeRadioMessage(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'truck_code' => ['nullable', 'string', 'max:40'],
            'truck_name' => ['required', 'string', 'max:60'],
            'barangay' => ['nullable', 'string', 'max:80'],
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $user = $request->user();
        $role = match ($user?->role) {
            'driver' => 'driver',
            'barangay_lgu' => 'barangay_lgu',
            default => 'cenro_admin',
        };
        $senderName = match ($role) {
            'driver' => 'Driver ' . ($user?->name ?? 'Crew'),
            'barangay_lgu' => 'Brgy. ' . ($validated['barangay'] ?? ucfirst((string) ($user?->barangay_slug ?: 'Barangay'))) . ' LGU',
            default => 'CENRO Dispatch (' . ($user?->name ?? 'Admin') . ')',
        };

        $truckCode = $validated['truck_code'] ?: Str::slug($validated['truck_name']);

        $msg = RadioMessage::create([
            'truck_code' => strtolower($truckCode),
            'truck_name' => $validated['truck_name'],
            'sender_role' => $role,
            'sender_name' => $senderName,
            'message' => $validated['message'],
        ]);

        return response()->json([
            'message' => 'Radio message sent.',
            'radio_message' => [
                'id' => $msg->id,
                'truck_code' => $msg->truck_code,
                'truck_name' => $msg->truck_name,
                'sender_role' => $msg->sender_role,
                'sender' => $msg->sender_name,
                'text' => $msg->message,
                'time' => $this->formatPht($msg->created_at, 'h:i A'),
            ],
        ], 201);
    }

    /**
     * Persist a Barangay RA 9003 compliance violation citation.
     */
    public function storeViolation(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'barangay' => ['required', 'string', 'max:80'],
            'purok' => ['nullable', 'string', 'max:80'],
            'subject' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $code = 'VIO-' . random_int(1000, 9999);
        while (Violation::where('code', $code)->exists()) {
            $code = 'VIO-' . random_int(1000, 9999);
        }

        $violation = Violation::create([
            'code' => $code,
            'barangay' => $validated['barangay'],
            'purok' => $validated['purok'] ?? 'Purok 1',
            'subject' => $validated['subject'],
            'description' => $validated['description'] ?? null,
            'reported_by' => $request->user()?->name ?? 'Barangay BSWMC',
            'status' => 'Open',
        ]);

        return response()->json([
            'message' => 'RA 9003 violation logged.',
            'violation' => [
                'id' => $violation->code,
                'code' => $violation->code,
                'barangay' => $violation->barangay,
                'purok' => $violation->purok,
                'subject' => $violation->subject,
                'description' => $violation->description,
                'reported_by' => $violation->reported_by,
                'status' => $violation->status,
                'date' => $this->formatPht($violation->created_at, 'Y-m-d'),
                'time' => $this->formatPht($violation->created_at, 'h:i A'),
            ],
        ], 201);
    }

    /**
     * Update RA 9003 violation status.
     */
    public function updateViolation(Request $request, string $code): JsonResponse
    {
        $violation = Violation::where('code', $code)->first();
        if (!$violation) {
            return response()->json(['message' => 'Violation not found.'], 404);
        }

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:Open,Resolved'],
        ]);

        $violation->status = $validated['status'];
        $violation->save();

        return response()->json(['message' => 'Violation updated.', 'status' => $violation->status]);
    }

    /**
     * Persist driver route stop completion state.
     */
    public function updateRouteStop(Request $request, string $truckCode, string $stopKey): JsonResponse
    {
        $stop = RouteStop::where('truck_code', strtolower($truckCode))
            ->where('stop_key', $stopKey)
            ->first();

        if (!$stop) {
            return response()->json(['message' => 'Route stop not found.'], 404);
        }

        $validated = $request->validate([
            'done' => ['required', 'boolean'],
            'done_at' => ['nullable', 'string', 'max:32'],
        ]);

        $stop->done = $validated['done'];
        $stop->done_at = $validated['done'] ? ($validated['done_at'] ?? now('Asia/Manila')->format('h:i A')) : null;
        $stop->save();

        return response()->json(['message' => 'Route stop saved.', 'stop' => $stop]);
    }

    /**
     * Reset all route checkpoints for a compactor shift.
     */
    public function resetRouteStops(string $truckCode): JsonResponse
    {
        RouteStop::where('truck_code', strtolower($truckCode))->update([
            'done' => false,
            'done_at' => null,
        ]);

        return response()->json(['message' => 'Shift route checkpoints reset.']);
    }

    /**
     * List staff accounts (CENRO Admin gets all or filtered by role/barangay_slug; Barangay LGU gets own Barangay drivers).
     */
    public function listUsers(Request $request): JsonResponse
    {
        $actor = $request->user();
        $query = User::orderBy('role')->orderBy('name');

        if ($actor?->role === 'barangay_lgu') {
            $slug = $actor->barangay_slug ?: 'poblacion';
            $query->where('role', 'driver')
                ->where(function ($q) use ($slug) {
                    $q->where('barangay_slug', $slug)
                      ->orWhere('truck_code', 'truck-' . $slug);
                });
        } else {
            // Optional scoping when CENRO Admin drills into a specific Barangay dashboard
            $roleFilter = trim((string) $request->query('role', ''));
            $slugFilter = strtolower(trim((string) $request->query('barangay_slug', '')));
            if ($roleFilter !== '') {
                $query->where('role', $roleFilter);
            }
            if ($slugFilter !== '') {
                $query->where(function ($q) use ($slugFilter) {
                    $q->where('barangay_slug', $slugFilter)
                      ->orWhere('truck_code', 'truck-' . $slugFilter);
                });
            }
        }

        $users = $query->get()->map(fn (User $u) => $this->formatUser($u))->values();

        return response()->json(['users' => $users]);
    }

    /**
     * Create a new staff account (CENRO Admin: any role; Barangay LGU: drivers for own Barangay truck only).
     */
    public function storeUser(Request $request): JsonResponse
    {
        $actor = $request->user();
        $isBarangay = $actor?->role === 'barangay_lgu';

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'max:100'],
            'role' => ['nullable', 'string', Rule::in(['cenro_admin', 'barangay_lgu', 'driver'])],
            'barangay_slug' => ['nullable', 'string', 'max:64'],
            'truck_code' => ['nullable', 'string', 'max:64'],
            'duty_days' => ['nullable'],
            'phone' => ['nullable', 'string', 'max:40'],
        ]);

        $dutyDaysStr = $this->normalizeDutyDays($request->input('duty_days'));

        $role = $isBarangay ? 'driver' : ($validated['role'] ?? 'driver');
        $barangaySlug = $isBarangay
            ? ($actor->barangay_slug ?: 'poblacion')
            : (($role === 'barangay_lgu' || $role === 'driver') ? ($validated['barangay_slug'] ?? null) : null);

        $truckCode = null;
        if ($role === 'driver') {
            if ($isBarangay) {
                $truckCode = 'truck-' . $barangaySlug;
            } else {
                $truckCode = $validated['truck_code'] ?: ($barangaySlug ? ('truck-' . $barangaySlug) : 'truck-poblacion');
                if (!$barangaySlug && str_starts_with($truckCode, 'truck-')) {
                    $barangaySlug = substr($truckCode, 6);
                }
            }
        }

        $user = User::create([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'password' => Hash::make($validated['password']),
            'role' => $role,
            'barangay_slug' => $barangaySlug,
            'truck_code' => $truckCode,
            'duty_days' => $role === 'driver' ? $dutyDaysStr : null,
            'phone' => ($validated['phone'] ?? null) ?: null,
            'is_active' => true,
        ]);

        // Auto-sync assigned Barangay Truck driver name & phone if scheduled today (or only driver)
        if ($role === 'driver' && $truckCode) {
            $todayDay = now('Asia/Manila')->format('l');
            $daysArr = explode(',', $dutyDaysStr);
            $driverCount = User::where('role', 'driver')->where('truck_code', $truckCode)->count();
            if ($driverCount <= 1 || in_array($todayDay, $daysArr, true)) {
                $cleanDriver = trim(preg_replace('/\s*\(.*\)$/', '', $user->name));
                $updates = ['driver_name' => $cleanDriver];
                if ($user->phone) $updates['driver_phone'] = $user->phone;
                Truck::where('code', $truckCode)->update($updates);
                if ($barangaySlug) {
                    Barangay::where('slug', $barangaySlug)->update($updates);
                }
            }
        }

        return response()->json([
            'message' => 'Account created successfully.',
            'user' => $this->formatUser($user),
        ], 201);
    }

    /**
     * Edit, Reset Password, or Block/Unblock a staff account.
     * - CENRO Admin: full account control (edit info, reset password, block/unblock, duty days).
     * - Barangay LGU: ONLY allowed to update `duty_days` for drivers belonging to their own Barangay.
     */
    public function updateUser(Request $request, int $id): JsonResponse
    {
        $actor = $request->user();
        $target = User::find($id);
        if (!$target) {
            return response()->json(['message' => 'Account not found.'], 404);
        }

        $isBarangay = $actor?->role === 'barangay_lgu';
        if ($isBarangay) {
            $ownSlug = $actor->barangay_slug ?: 'poblacion';
            $belongsToOwnBrgy = $target->role === 'driver' && ($target->barangay_slug === $ownSlug || $target->truck_code === 'truck-' . $ownSlug);
            if (!$belongsToOwnBrgy) {
                return response()->json(['message' => 'You can only set driving days for drivers assigned to your own Barangay.'], 403);
            }

            // Strictly block Barangay LGU from editing account info, resetting password, or blocking/unblocking
            $adminOnlyFields = ['name', 'email', 'phone', 'password', 'is_active', 'role', 'barangay_slug', 'truck_code'];
            foreach ($adminOnlyFields as $field) {
                if ($request->exists($field) && $request->input($field) !== null && $request->input($field) !== '') {
                    return response()->json([
                        'message' => 'Only CENRO Admin can edit account details, reset passwords, or block/unblock drivers. Barangay LGU can only set driving days.',
                    ], 403);
                }
            }

            if (!$request->has('duty_days')) {
                return response()->json(['message' => 'Please select at least one assigned driving day.'], 422);
            }

            $target->duty_days = $this->normalizeDutyDays($request->input('duty_days'));
            $target->save();

            // Sync active driver on Truck & Barangay if this driver is scheduled today
            if ($target->truck_code) {
                $todayDay = now('Asia/Manila')->format('l');
                $daysArr = explode(',', $target->duty_days ?: 'Monday,Tuesday,Wednesday,Thursday,Friday');
                $driverCount = User::where('role', 'driver')->where('truck_code', $target->truck_code)->count();
                if ($driverCount <= 1 || in_array($todayDay, $daysArr, true)) {
                    $cleanDriver = trim(preg_replace('/\s*\(.*\)$/', '', $target->name));
                    $updates = ['driver_name' => $cleanDriver];
                    if ($target->phone) $updates['driver_phone'] = $target->phone;
                    Truck::where('code', $target->truck_code)->update($updates);
                    if ($target->barangay_slug) {
                        Barangay::where('slug', $target->barangay_slug)->update($updates);
                    }
                }
            }

            return response()->json([
                'message' => 'Driver duty days updated.',
                'user' => $this->formatUser($target),
            ]);
        }

        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:150', Rule::unique('users', 'email')->ignore($target->id)],
            'phone' => ['nullable', 'string', 'max:40'],
            'password' => ['nullable', 'string', 'min:6', 'max:100'],
            'role' => ['nullable', 'string', Rule::in(['cenro_admin', 'barangay_lgu', 'driver'])],
            'barangay_slug' => ['nullable', 'string', 'max:64'],
            'truck_code' => ['nullable', 'string', 'max:64'],
            'duty_days' => ['nullable'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if (array_key_exists('is_active', $validated) && $validated['is_active'] === false && $actor?->id === $target->id) {
            return response()->json(['message' => 'You cannot block your own active admin account.'], 422);
        }

        if (isset($validated['name'])) $target->name = trim($validated['name']);
        if (isset($validated['email'])) $target->email = strtolower(trim($validated['email']));
        if (array_key_exists('phone', $validated)) $target->phone = $validated['phone'] ?: null;
        if (!empty($validated['password'])) $target->password = Hash::make($validated['password']);
        if (array_key_exists('is_active', $validated)) $target->is_active = (bool) $validated['is_active'];
        if ($request->has('duty_days')) {
            $target->duty_days = $this->normalizeDutyDays($request->input('duty_days'));
        }

        if (!$isBarangay) {
            if (isset($validated['role'])) $target->role = $validated['role'];
            if (array_key_exists('barangay_slug', $validated)) $target->barangay_slug = $validated['barangay_slug'] ?: null;
            if (array_key_exists('truck_code', $validated)) $target->truck_code = $validated['truck_code'] ?: null;
        }

        $target->save();

        // Keep Truck & Barangay driver info synced when a Driver scheduled today is edited
        if ($target->role === 'driver' && $target->truck_code) {
            $todayDay = now('Asia/Manila')->format('l');
            $daysArr = explode(',', $target->duty_days ?: 'Monday,Tuesday,Wednesday,Thursday,Friday,Saturday');
            $driverCount = User::where('role', 'driver')->where('truck_code', $target->truck_code)->count();
            if ($driverCount <= 1 || in_array($todayDay, $daysArr, true)) {
                $cleanDriver = trim(preg_replace('/\s*\(.*\)$/', '', $target->name));
                $updates = ['driver_name' => $cleanDriver];
                if ($target->phone) $updates['driver_phone'] = $target->phone;
                Truck::where('code', $target->truck_code)->update($updates);
                if ($target->barangay_slug) {
                    Barangay::where('slug', $target->barangay_slug)->update($updates);
                }
            }
        }

        return response()->json([
            'message' => 'Account updated.',
            'user' => $this->formatUser($target),
        ]);
    }

    /**
     * Persistent Barangay Collection Crew / Eco-Aides CRUD.
     */
    public function listCrew(Request $request): JsonResponse
    {
        $actor = $request->user();
        $slug = $actor?->role === 'barangay_lgu'
            ? ($actor->barangay_slug ?: 'poblacion')
            : strtolower((string) $request->query('barangay_slug', ''));

        $query = EcoAide::orderBy('id');
        if ($slug !== '') {
            $query->where('barangay_slug', $slug);
        }

        return response()->json(['crew' => $query->get()]);
    }

    public function storeCrew(Request $request): JsonResponse
    {
        $actor = $request->user();
        $validated = $request->validate([
            'barangay_slug' => ['nullable', 'string', 'max:64'],
            'name' => ['required', 'string', 'max:120'],
            'role' => ['nullable', 'string', 'max:80'],
            'area' => ['nullable', 'string', 'max:120'],
            'contact' => ['nullable', 'string', 'max:40'],
        ]);

        $slug = $actor?->role === 'barangay_lgu'
            ? ($actor->barangay_slug ?: 'poblacion')
            : strtolower((string) ($validated['barangay_slug'] ?? 'poblacion'));

        $aide = EcoAide::create([
            'barangay_slug' => $slug,
            'name' => trim($validated['name']),
            'role' => ($validated['role'] ?? null) ?: 'Truck Helper (Palero)',
            'area' => ($validated['area'] ?? null) ?: 'Assigned Route Puroks',
            'contact' => ($validated['contact'] ?? null) ?: null,
            'on_duty' => true,
        ]);

        return response()->json(['message' => 'Crew member added.', 'member' => $aide], 201);
    }

    public function updateCrew(Request $request, int $id): JsonResponse
    {
        $aide = EcoAide::find($id);
        if (!$aide) return response()->json(['message' => 'Crew member not found.'], 404);

        $actor = $request->user();
        if ($actor?->role === 'barangay_lgu' && $aide->barangay_slug !== ($actor->barangay_slug ?: 'poblacion')) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $validated = $request->validate([
            'on_duty' => ['nullable', 'boolean'],
            'name' => ['nullable', 'string', 'max:120'],
            'role' => ['nullable', 'string', 'max:80'],
            'contact' => ['nullable', 'string', 'max:40'],
        ]);

        if (array_key_exists('on_duty', $validated)) $aide->on_duty = (bool) $validated['on_duty'];
        if (isset($validated['name'])) $aide->name = trim($validated['name']);
        if (isset($validated['role'])) $aide->role = $validated['role'];
        if (array_key_exists('contact', $validated)) $aide->contact = $validated['contact'];
        $aide->save();

        return response()->json(['message' => 'Crew updated.', 'member' => $aide]);
    }

    public function destroyCrew(Request $request, int $id): JsonResponse
    {
        $aide = EcoAide::find($id);
        if (!$aide) return response()->json(['message' => 'Crew member not found.'], 404);

        $actor = $request->user();
        if ($actor?->role === 'barangay_lgu' && $aide->barangay_slug !== ($actor->barangay_slug ?: 'poblacion')) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $aide->delete();
        return response()->json(['message' => 'Crew member removed.']);
    }

    /**
     * List Purok collection schedules (optionally filtered by barangay slug or name).
     */
    public function listPuroks(Request $request): JsonResponse
    {
        $query = PurokSchedule::orderBy('barangay_slug')->orderBy('sort_order');
        if ($barangay = trim((string) $request->query('barangay', ''))) {
            $lower = strtolower($barangay);
            $query->where(function ($q) use ($lower) {
                $q->whereRaw('LOWER(barangay_slug) = ?', [$lower])
                  ->orWhereRaw('LOWER(barangay_name) = ?', [$lower]);
            });
        }

        return response()->json([
            'today_day' => now('Asia/Manila')->format('l'),
            'puroks' => $query->get()->map(fn (PurokSchedule $p) => $this->formatPurok($p))->values(),
        ]);
    }

    /**
     * Add a new Purok/Sitio schedule to a Barangay (Barangay LGU or CENRO Admin).
     */
    public function storePurok(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'barangay_slug' => ['required', 'string', 'max:64'],
            'purok_name' => ['required', 'string', 'max:120'],
            'collection_day' => ['required', 'string', Rule::in(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'])],
            'time_window' => ['nullable', 'string', 'max:64'],
            'waste_type' => ['nullable', 'string', 'max:80'],
            'lat' => ['nullable', 'numeric'],
            'lng' => ['nullable', 'numeric'],
        ]);

        $actor = $request->user();
        $targetSlug = $actor?->role === 'barangay_lgu'
            ? ($actor->barangay_slug ?: 'poblacion')
            : strtolower($validated['barangay_slug']);

        $brgy = Barangay::where('slug', $targetSlug)->first();
        if (!$brgy) {
            return response()->json(['message' => 'Barangay not found.'], 404);
        }

        $nextOrder = (int) PurokSchedule::where('barangay_slug', $brgy->slug)->max('sort_order') + 1;
        $angle = ($nextOrder * 0.9) % (2 * M_PI);
        $radius = 0.0025 + (($nextOrder % 3) * 0.0012);

        $purok = PurokSchedule::create([
            'barangay_slug' => $brgy->slug,
            'barangay_name' => $brgy->name,
            'purok_name' => trim($validated['purok_name']),
            'collection_day' => $validated['collection_day'],
            'time_window' => ($validated['time_window'] ?? null) ?: '06:00 AM – 10:00 AM',
            'waste_type' => ($validated['waste_type'] ?? null) ?: 'Biodegradable (Malata) & Residual',
            'lat' => $validated['lat'] ?? round((float) $brgy->lat + cos($angle) * $radius, 6),
            'lng' => $validated['lng'] ?? round((float) $brgy->lng + sin($angle) * $radius, 6),
            'collected' => false,
            'collected_at' => null,
            'sort_order' => $nextOrder,
        ]);

        $brgy->purok_count = PurokSchedule::where('barangay_slug', $brgy->slug)->count();
        $brgy->save();

        return response()->json([
            'message' => 'Purok added to schedule.',
            'purok' => $this->formatPurok($purok),
        ], 201);
    }

    /**
     * Update a Purok's collection day, label, time window, exact map pin (lat/lng), or collected status.
     */
    public function updatePurok(Request $request, int $id): JsonResponse
    {
        $purok = PurokSchedule::find($id);
        if (!$purok) {
            return response()->json(['message' => 'Purok schedule not found.'], 404);
        }

        $actor = $request->user();
        if ($actor?->role === 'barangay_lgu' && $purok->barangay_slug !== ($actor->barangay_slug ?: 'poblacion')) {
            return response()->json(['message' => 'You can only edit Puroks belonging to your own Barangay.'], 403);
        }

        $validated = $request->validate([
            'purok_name' => ['nullable', 'string', 'max:120'],
            'collection_day' => ['nullable', 'string', Rule::in(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'])],
            'time_window' => ['nullable', 'string', 'max:64'],
            'waste_type' => ['nullable', 'string', 'max:80'],
            'lat' => ['nullable', 'numeric', 'between:7.70,8.20'],
            'lng' => ['nullable', 'numeric', 'between:124.80,125.40'],
            'collected' => ['nullable', 'boolean'],
            'collected_at' => ['nullable', 'string', 'max:32'],
        ]);

        if (isset($validated['purok_name'])) $purok->purok_name = trim($validated['purok_name']);
        if (isset($validated['collection_day'])) $purok->collection_day = $validated['collection_day'];
        if (isset($validated['time_window'])) $purok->time_window = $validated['time_window'];
        if (isset($validated['waste_type'])) $purok->waste_type = $validated['waste_type'];
        if (isset($validated['lat']) && isset($validated['lng'])) {
            $purok->lat = round((float) $validated['lat'], 6);
            $purok->lng = round((float) $validated['lng'], 6);
        }
        if (array_key_exists('collected', $validated)) {
            $purok->collected = (bool) $validated['collected'];
            $purok->collected_at = $purok->collected
                ? (($validated['collected_at'] ?? null) ?: now('Asia/Manila')->format('h:i A'))
                : null;
        }
        $purok->save();

        return response()->json([
            'message' => 'Purok updated.',
            'purok' => $this->formatPurok($purok),
        ]);
    }

    /**
     * Remove a Purok from a Barangay schedule.
     */
    public function destroyPurok(int $id): JsonResponse
    {
        $purok = PurokSchedule::find($id);
        if (!$purok) {
            return response()->json(['message' => 'Purok schedule not found.'], 404);
        }

        $slug = $purok->barangay_slug;
        $purok->delete();

        $brgy = Barangay::where('slug', $slug)->first();
        if ($brgy) {
            $brgy->purok_count = PurokSchedule::where('barangay_slug', $slug)->count();
            $brgy->save();
        }

        return response()->json(['message' => 'Purok removed.']);
    }

    /**
     * Reset collected flags for a Barangay's puroks AND return its dedicated truck to the Barangay Center.
     */
    public function resetBarangayPuroks(string $barangaySlug): JsonResponse
    {
        $slug = strtolower(trim($barangaySlug));

        PurokSchedule::where('barangay_slug', $slug)->update([
            'collected' => false,
            'collected_at' => null,
        ]);

        $brgy = Barangay::where('slug', $slug)->first();
        $truck = Truck::where('barangay_slug', $slug)
            ->orWhere('code', 'truck-' . $slug)
            ->first();

        if ($truck && $brgy) {
            $truck->lat = (float) $brgy->lat;
            $truck->lng = (float) $brgy->lng;
            $truck->fill_percent = 0;
            $truck->current_tonnage = 0;
            $truck->speed = 0;
            $truck->status = 'Standby';
            $truck->current_location = 'Brgy. ' . $brgy->name . ' Center (Ready for Dispatch)';
            $truck->next_barangay = 'Brgy. ' . $brgy->name;
            $truck->gps_updated_at = now();
            $truck->save();
        }

        return response()->json([
            'message' => 'Shift reset — truck returned to Brgy. ' . ($brgy?->name ?? ucfirst($slug)) . ' Center.',
            'barangay_lat' => $brgy ? (float) $brgy->lat : null,
            'barangay_lng' => $brgy ? (float) $brgy->lng : null,
            'truck' => $truck ? $this->formatTruck($truck) : null,
        ]);
    }

    /**
     * Delete a staff account (Strictly CENRO Admin only; cannot delete self).
     */
    public function destroyUser(Request $request, int $id): JsonResponse
    {
        $actor = $request->user();
        if ($actor?->role !== 'cenro_admin') {
            return response()->json(['message' => 'Only CENRO Admin can remove staff or driver accounts.'], 403);
        }
        if ($actor?->id === $id) {
            return response()->json(['message' => 'You cannot delete your own active account.'], 422);
        }

        $user = User::find($id);
        if (!$user) {
            return response()->json(['message' => 'User not found.'], 404);
        }

        $user->delete();
        return response()->json(['message' => 'Account removed.']);
    }

    private function normalizeDutyDays(mixed $input): string
    {
        $valid = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        if (is_array($input)) {
            $items = $input;
        } elseif (is_string($input) && trim($input) !== '') {
            $items = array_map('trim', explode(',', $input));
        } else {
            return implode(',', $valid);
        }

        $filtered = array_values(array_intersect($valid, $items));
        return count($filtered) > 0 ? implode(',', $filtered) : implode(',', $valid);
    }

    private function formatUser(User $u): array
    {
        $validWeekdays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        $dutyStr = $u->duty_days ?: implode(',', $validWeekdays);
        $rawList = array_values(array_filter(array_map('trim', explode(',', $dutyStr))));
        $filteredList = array_values(array_intersect($validWeekdays, $rawList));
        $dutyList = $u->role === 'driver'
            ? (count($filteredList) > 0 ? $filteredList : $validWeekdays)
            : [];

        return [
            'id' => $u->id,
            'name' => $u->name,
            'email' => $u->email,
            'phone' => $u->phone,
            'role' => $u->role,
            'barangay_slug' => $u->barangay_slug,
            'truck_code' => $u->truck_code,
            'duty_days' => $u->role === 'driver' ? implode(',', $dutyList) : null,
            'duty_days_list' => $dutyList,
            'is_active' => $u->is_active !== false,
            'created_at' => $this->formatPht($u->created_at, 'Y-m-d'),
        ];
    }

    private function formatDriverShift(DriverShift $s): array
    {
        $durMins = $s->duration_minutes;
        $durLabel = null;
        if ($durMins !== null) {
            $h = intdiv($durMins, 60);
            $m = $durMins % 60;
            $durLabel = $h > 0 ? "{$h}h {$m}m" : "{$m}m";
        }

        return [
            'id' => $s->id,
            'barangay_slug' => $s->barangay_slug,
            'barangay_name' => $s->barangay_name,
            'truck_code' => $s->truck_code,
            'truck_name' => $s->truck_name,
            'driver_name' => $s->driver_name,
            'shift_date' => $s->shift_date,
            'start_time' => $s->start_time_label,
            'end_time' => $s->end_time_label,
            'duration_minutes' => $durMins,
            'duration_label' => $durLabel,
            'puroks_cleared' => (int) $s->puroks_cleared,
            'status' => $s->status,
        ];
    }

    private function formatDisposalTrip(DisposalTrip $d): array
    {
        return [
            'id' => $d->id,
            'code' => $d->code,
            'barangay_slug' => $d->barangay_slug,
            'barangay_name' => $d->barangay_name,
            'truck_code' => $d->truck_code,
            'truck_name' => $d->truck_name,
            'plate' => $d->plate,
            'driver_name' => $d->driver_name,
            'puroks_collected' => $d->puroks_collected,
            'puroks_count' => (int) $d->puroks_count,
            'est_tons' => (float) $d->est_tons,
            'disposal_site' => $d->disposal_site,
            'logged_time' => $d->logged_time ?? $this->formatPht($d->created_at, 'h:i A'),
            'date' => $this->formatPht($d->created_at, 'Y-m-d'),
        ];
    }

    /**
     * Save base64 data URI to public disk so database stays fast and images are real files.
     */
    private function storeBase64OrUrl(string $value): ?string
    {
        if (str_starts_with($value, 'data:image/')) {
            if (preg_match('/^data:image\/(\w+);base64,/', $value, $matches)) {
                $ext = strtolower($matches[1]);
                if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
                    $ext = 'jpg';
                }
                $data = base64_decode(substr($value, strpos($value, ',') + 1));
                if ($data !== false) {
                    $filename = 'complaints/' . now()->format('Ymd_His') . '_' . Str::random(6) . '.' . $ext;
                    Storage::disk('public')->put($filename, $data);
                    return Storage::url($filename);
                }
            }
        }

        return $value;
    }

    private function formatPurok(PurokSchedule $p): array
    {
        return [
            'id' => $p->id,
            'barangay_slug' => $p->barangay_slug,
            'barangay_name' => $p->barangay_name,
            'purok_name' => $p->purok_name,
            'collection_day' => $p->collection_day,
            'time_window' => $p->time_window,
            'waste_type' => $p->waste_type,
            'lat' => (float) $p->lat,
            'lng' => (float) $p->lng,
            'collected' => (bool) $p->collected,
            'collected_at' => $p->collected_at,
            'sort_order' => (int) $p->sort_order,
        ];
    }

    private function formatTruck(Truck $t): array
    {
        return [
            'id' => $t->code,
            'code' => $t->code,
            'barangay_slug' => $t->barangay_slug,
            'barangay_name' => $t->barangay_name,
            'name' => $t->name,
            'plate' => $t->plate,
            'driver' => $t->driver_name,
            'driver_phone' => $t->driver_phone,
            'cluster' => $t->cluster,
            'waste_stream' => $t->waste_stream,
            'capacity_tons' => (float) $t->capacity_tons,
            'current_tonnage' => (float) $t->current_tonnage,
            'fill_percent' => (int) $t->fill_percent,
            'speed' => (int) $t->speed,
            'fuel' => (int) $t->fuel,
            'status' => $t->status,
            'current_location' => $t->current_location,
            'lat' => (float) $t->lat,
            'lng' => (float) $t->lng,
            'next_barangay' => $t->next_barangay,
            'updated_at' => $t->gps_updated_at?->toIso8601String() ?? $t->updated_at?->toIso8601String(),
        ];
    }

    private function formatComplaint(Complaint $c): array
    {
        return [
            'id' => $c->code,
            'code' => $c->code,
            'name' => $c->reporter_name,
            'reporter_name' => $c->reporter_name,
            'phone' => $c->phone,
            'barangay' => $c->barangay,
            'purok' => $c->purok,
            'address' => $c->address ?? $c->purok,
            'type' => $c->type,
            'details' => $c->details,
            'photo' => $c->photo_url,
            'photo_url' => $c->photo_url,
            'status' => $c->status,
            'assignedTruck' => $c->assigned_truck ?? 'Pending Dispatch',
            'assigned_truck' => $c->assigned_truck ?? 'Pending Dispatch',
            'action_note' => $c->action_note,
            'time' => $this->formatPht($c->created_at, 'h:i A'),
            'created_at' => $c->created_at?->toIso8601String(),
        ];
    }

    private function formatHaulRequest(HaulRequest $h): array
    {
        return [
            'id' => $h->code,
            'code' => $h->code,
            'barangay' => $h->barangay,
            'wasteType' => $h->waste_type,
            'waste_type' => $h->waste_type,
            'est_tons' => (float) $h->est_tons,
            'urgency' => $h->urgency,
            'pickup_location' => $h->pickup_location,
            'requested_by' => $h->requested_by,
            'assignedUnit' => $h->assigned_unit,
            'assigned_unit' => $h->assigned_unit,
            'status' => $h->status,
            'time' => $this->formatPht($h->created_at, 'h:i A'),
            'created_at' => $h->created_at?->toIso8601String(),
        ];
    }

    private function formatHazard(DriverHazard $z): array
    {
        return [
            'id' => $z->code,
            'code' => $z->code,
            'unit' => $z->unit_name,
            'unit_name' => $z->unit_name,
            'driver' => $z->driver_name,
            'driver_name' => $z->driver_name,
            'icon' => $z->icon,
            'type' => $z->type,
            'severity' => $z->severity,
            'barangay' => $z->barangay,
            'note' => $z->note,
            'lat' => $z->lat ? (float) $z->lat : 7.9073,
            'lng' => $z->lng ? (float) $z->lng : 125.0920,
            'status' => $z->status,
            'time' => $this->formatPht($z->created_at, 'h:i A'),
        ];
    }

    private function formatWeighbridge(WeighbridgeLog $w): array
    {
        return [
            'ticket' => $w->ticket,
            'truck' => $w->truck_name,
            'plate' => $w->plate,
            'driver' => $w->driver_name,
            'sector' => $w->sector,
            'gross' => (float) $w->gross_tons,
            'tare' => (float) $w->tare_tons,
            'net' => (float) $w->net_tons,
            'cell' => $w->cell,
            'time' => $w->logged_time ?? $this->formatPht($w->created_at, 'h:i A'),
        ];
    }

    /**
     * Public Forgot Password request from /login -> notifies CENRO Admin in Staff Accounts.
     */
    public function storePasswordResetRequest(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $email = strtolower(trim($validated['email']));
        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();

        if (!$user) {
            return response()->json([
                'message' => 'No registered portal account was found for that official email. Please check your spelling or contact CENRO.',
            ], 404);
        }

        if ($user->is_active === false) {
            return response()->json([
                'message' => 'This account is currently deactivated. Please contact Valencia City CENRO directly.',
            ], 403);
        }

        $existingPending = PasswordResetRequest::where('user_id', $user->id)
            ->where('status', 'Pending')
            ->first();

        if ($existingPending) {
            if (!empty($validated['contact_phone'])) {
                $existingPending->contact_phone = trim($validated['contact_phone']);
            }
            if (!empty($validated['reason'])) {
                $existingPending->reason = trim($validated['reason']);
            }
            $existingPending->touch();
            $existingPending->save();

            return response()->json([
                'message' => 'Your password reset request is already queued with CENRO Admin. Please wait for your temporary password or call CENRO Hotline (088) 828-2124.',
                'request' => $this->formatPasswordResetRequest($existingPending),
            ], 200);
        }

        $resetReq = PasswordResetRequest::create([
            'user_id' => $user->id,
            'email' => $user->email,
            'requester_name' => $user->name,
            'requester_role' => $user->role ?: 'driver',
            'barangay_slug' => $user->barangay_slug,
            'contact_phone' => !empty($validated['contact_phone']) ? trim($validated['contact_phone']) : $user->phone,
            'reason' => !empty($validated['reason']) ? trim($validated['reason']) : 'Forgotten login password',
            'status' => 'Pending',
        ]);

        return response()->json([
            'message' => 'Password reset request sent to CENRO Admin! CENRO will issue your new temporary password shortly.',
            'request' => $this->formatPasswordResetRequest($resetReq),
        ], 201);
    }

    /**
     * CENRO Admin fulfills a Forgot Password request by setting a new temporary password.
     */
    public function resolvePasswordResetRequest(Request $request, int $id): JsonResponse
    {
        $actor = $request->user();
        if (!$actor || $actor->role !== 'cenro_admin') {
            return response()->json(['message' => 'Only CENRO Admin can reset user passwords.'], 403);
        }

        $resetReq = PasswordResetRequest::find($id);
        if (!$resetReq) {
            return response()->json(['message' => 'Password reset request not found.'], 404);
        }

        $validated = $request->validate([
            'new_password' => ['required', 'string', 'min:6', 'max:100'],
        ]);

        $targetUser = $resetReq->user_id
            ? User::find($resetReq->user_id)
            : User::whereRaw('LOWER(email) = ?', [strtolower($resetReq->email)])->first();

        if (!$targetUser) {
            $resetReq->status = 'Dismissed';
            $resetReq->resolved_by = $actor->name;
            $resetReq->resolved_at = now();
            $resetReq->save();
            return response()->json(['message' => 'Target user account no longer exists; request dismissed.'], 404);
        }

        $targetUser->password = Hash::make($validated['new_password']);
        $targetUser->save();

        // Mark this and any duplicate pending requests for the same user as Completed
        PasswordResetRequest::where('user_id', $targetUser->id)
            ->where('status', 'Pending')
            ->update([
                'status' => 'Completed',
                'resolved_by' => $actor->name,
                'resolved_at' => now(),
            ]);

        $resetReq->refresh();

        return response()->json([
            'message' => "Password updated for {$targetUser->name} ({$targetUser->email}). You can now share the temporary password with them.",
            'request' => $this->formatPasswordResetRequest($resetReq),
        ]);
    }

    /**
     * CENRO Admin dismisses a Forgot Password request.
     */
    public function dismissPasswordResetRequest(Request $request, int $id): JsonResponse
    {
        $actor = $request->user();
        if (!$actor || $actor->role !== 'cenro_admin') {
            return response()->json(['message' => 'Only CENRO Admin can manage reset requests.'], 403);
        }

        $resetReq = PasswordResetRequest::find($id);
        if (!$resetReq) {
            return response()->json(['message' => 'Password reset request not found.'], 404);
        }

        $resetReq->status = 'Dismissed';
        $resetReq->resolved_by = $actor->name;
        $resetReq->resolved_at = now();
        $resetReq->save();

        return response()->json([
            'message' => 'Password reset request dismissed.',
        ]);
    }

    private function formatPasswordResetRequest(PasswordResetRequest $r): array
    {
        return [
            'id' => $r->id,
            'user_id' => $r->user_id,
            'email' => $r->email,
            'requester_name' => $r->requester_name,
            'requester_role' => $r->requester_role,
            'barangay_slug' => $r->barangay_slug,
            'contact_phone' => $r->contact_phone ?: '',
            'reason' => $r->reason ?: 'Forgotten login password',
            'status' => $r->status,
            'time' => $this->formatPht($r->created_at, 'M d, h:i A'),
        ];
    }

    private function formatPht($dt, string $format = 'h:i A'): string
    {
        if ($dt instanceof \DateTimeInterface) {
            return \Carbon\Carbon::instance($dt)->timezone('Asia/Manila')->format($format);
        }
        return now('Asia/Manila')->format($format);
    }
}
