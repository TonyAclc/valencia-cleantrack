<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Advisory;
use App\Models\Barangay;
use App\Models\Complaint;
use App\Models\DriverHazard;
use App\Models\HaulRequest;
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
     */
    public function state(Request $request): JsonResponse
    {
        $barangays = Barangay::orderBy('id')->get();
        $trucks = Truck::orderBy('id')->get();
        $complaints = Complaint::orderByDesc('created_at')->limit(100)->get();
        $haulRequests = HaulRequest::orderByDesc('created_at')->limit(60)->get();
        $hazards = DriverHazard::where('status', 'Active')->orderByDesc('created_at')->limit(40)->get();
        $weighbridgeLogs = WeighbridgeLog::orderByDesc('created_at')->limit(50)->get();
        $advisories = Advisory::where('is_active', true)->orderByDesc('created_at')->limit(5)->get();
        $radioMessages = RadioMessage::orderByDesc('created_at')->limit(80)->get();
        $violations = Violation::orderByDesc('created_at')->limit(50)->get();
        $puroks = PurokSchedule::orderBy('barangay_slug')->orderBy('sort_order')->get();

        return response()->json([
            'server_time' => now()->toIso8601String(),
            'today_day' => now('Asia/Manila')->format('l'),
            'trucks' => $trucks->map(fn (Truck $t) => $this->formatTruck($t))->values(),
            'purok_schedules' => $puroks->map(fn (PurokSchedule $p) => $this->formatPurok($p))->values(),
            'complaints' => $complaints->map(fn (Complaint $c) => $this->formatComplaint($c))->values(),
            'haul_requests' => $haulRequests->map(fn (HaulRequest $h) => $this->formatHaulRequest($h))->values(),
            'hazards' => $hazards->map(fn (DriverHazard $z) => $this->formatHazard($z))->values(),
            'weighbridge_logs' => $weighbridgeLogs->map(fn (WeighbridgeLog $w) => $this->formatWeighbridge($w))->values(),
            'advisories' => $advisories->map(fn (Advisory $a) => [
                'id' => $a->id,
                'title' => $a->title,
                'message' => $a->message,
                'severity' => $a->severity,
                'author' => $a->author,
                'time' => $a->created_at?->format('M d, h:i A'),
            ])->values(),
            'radio_messages' => $radioMessages->map(fn (RadioMessage $m) => [
                'id' => $m->id,
                'truck_code' => $m->truck_code,
                'truck_name' => $m->truck_name,
                'sender_role' => $m->sender_role,
                'sender' => $m->sender_name,
                'text' => $m->message,
                'time' => $m->created_at?->format('h:i A'),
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
                'date' => $v->created_at?->format('Y-m-d'),
                'time' => $v->created_at?->format('h:i A'),
            ])->values(),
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

        // Auto-assign truck based on Barangay assignment if not specified
        $assignedTruck = $validated['assigned_truck'] ?? null;
        if (!$assignedTruck) {
            $brgy = Barangay::whereRaw('LOWER(name) = ?', [strtolower($validated['barangay'])])->first();
            $assignedTruck = $brgy?->truck_unit ?? 'Pending Dispatch';
        }

        $complaint = Complaint::create([
            'code' => $code,
            'reporter_name' => $validated['reporter_name'] ?? $validated['name'] ?? 'Valencia Resident',
            'phone' => $validated['phone'] ?? null,
            'barangay' => $validated['barangay'],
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
            'lat' => ['required', 'numeric', 'between:7.5,8.3'],
            'lng' => ['required', 'numeric', 'between:124.7,125.5'],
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

        return response()->json([
            'message' => 'Telemetry updated.',
            'truck' => $this->formatTruck($truck),
        ]);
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
     * Log a 1-tap driver road hazard.
     */
    public function storeHazard(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => ['nullable', 'string', 'max:40'],
            'unit_name' => ['nullable', 'string', 'max:60'],
            'unit' => ['nullable', 'string', 'max:60'],
            'driver_name' => ['nullable', 'string', 'max:100'],
            'driver' => ['nullable', 'string', 'max:100'],
            'icon' => ['nullable', 'string', 'max:16'],
            'type' => ['required', 'string', 'max:120'],
            'severity' => ['nullable', 'string', 'max:32'],
            'barangay' => ['required', 'string', 'max:80'],
            'note' => ['nullable', 'string', 'max:1000'],
            'lat' => ['nullable', 'numeric'],
            'lng' => ['nullable', 'numeric'],
        ]);

        $code = trim((string) ($validated['code'] ?? ''));
        if ($code === '' || DriverHazard::where('code', $code)->exists()) {
            $code = 'HZ-' . random_int(1000, 9999);
        }

        $hazard = DriverHazard::create([
            'code' => $code,
            'unit_name' => $validated['unit_name'] ?? $validated['unit'] ?? 'Compactor-01',
            'driver_name' => $validated['driver_name'] ?? $validated['driver'] ?? 'CENRO Driver',
            'icon' => $validated['icon'] ?? '⚠️',
            'type' => $validated['type'],
            'severity' => $validated['severity'] ?? 'High',
            'barangay' => $validated['barangay'],
            'note' => $validated['note'] ?? null,
            'lat' => $validated['lat'] ?? 7.9073,
            'lng' => $validated['lng'] ?? 125.0920,
            'status' => 'Active',
        ]);

        return response()->json([
            'message' => 'Road hazard broadcasted.',
            'hazard' => $this->formatHazard($hazard),
        ], 201);
    }

    /**
     * Clear active road hazards.
     */
    public function clearHazards(Request $request): JsonResponse
    {
        $code = $request->query('code');
        if ($code) {
            DriverHazard::where('code', $code)->update(['status' => 'Cleared']);
        } else {
            DriverHazard::where('status', 'Active')->update(['status' => 'Cleared']);
        }

        return response()->json(['message' => 'Road hazards cleared.']);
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
            'logged_time' => $validated['logged_time'] ?? now()->format('h:i A'),
        ]);

        return response()->json([
            'message' => 'Weighbridge ticket recorded.',
            'log' => $this->formatWeighbridge($log),
        ], 201);
    }

    /**
     * Broadcast a live public/barangay advisory (CENRO Admin).
     */
    public function storeAdvisory(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:2000'],
            'severity' => ['nullable', 'string', 'in:info,warning,urgent'],
        ]);

        $advisory = Advisory::create([
            'title' => $validated['title'],
            'message' => $validated['message'],
            'severity' => $validated['severity'] ?? 'warning',
            'author' => $request->user()?->name ?? 'Valencia CENRO',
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
                'time' => $advisory->created_at?->format('M d, h:i A'),
            ],
        ], 201);
    }

    /**
     * Dismiss / archive an active public advisory (CENRO Admin).
     */
    public function dismissAdvisory(int $id): JsonResponse
    {
        Advisory::where('id', $id)->update(['is_active' => false]);
        return response()->json(['message' => 'Advisory archived.']);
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
                'time' => $msg->created_at?->format('h:i A'),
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
                'date' => $violation->created_at?->format('Y-m-d'),
                'time' => $violation->created_at?->format('h:i A'),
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
        $stop->done_at = $validated['done'] ? ($validated['done_at'] ?? now()->format('h:i A')) : null;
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
     * List staff accounts (CENRO Admin only).
     */
    public function listUsers(): JsonResponse
    {
        $users = User::orderBy('role')->orderBy('name')->get()->map(fn (User $u) => [
            'id' => $u->id,
            'name' => $u->name,
            'email' => $u->email,
            'role' => $u->role,
            'barangay_slug' => $u->barangay_slug,
            'truck_code' => $u->truck_code,
            'created_at' => $u->created_at?->format('Y-m-d'),
        ]);

        return response()->json(['users' => $users]);
    }

    /**
     * Create a new role-based staff account (CENRO Admin only).
     */
    public function storeUser(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'max:100'],
            'role' => ['required', 'string', Rule::in(['cenro_admin', 'barangay_lgu', 'driver'])],
            'barangay_slug' => ['nullable', 'string', 'max:64'],
            'truck_code' => ['nullable', 'string', 'max:64'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => strtolower(trim($validated['email'])),
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'barangay_slug' => $validated['role'] === 'barangay_lgu' ? ($validated['barangay_slug'] ?: 'poblacion') : null,
            'truck_code' => $validated['role'] === 'driver' ? ($validated['truck_code'] ?: 'compactor-01') : null,
        ]);

        return response()->json([
            'message' => 'Staff account created.',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'barangay_slug' => $user->barangay_slug,
                'truck_code' => $user->truck_code,
                'created_at' => $user->created_at?->format('Y-m-d'),
            ],
        ], 201);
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
            'collection_day' => ['required', 'string', Rule::in(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'])],
            'time_window' => ['nullable', 'string', 'max:64'],
            'waste_type' => ['nullable', 'string', 'max:80'],
            'lat' => ['nullable', 'numeric'],
            'lng' => ['nullable', 'numeric'],
        ]);

        $brgy = Barangay::where('slug', strtolower($validated['barangay_slug']))->first();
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
     * Update a Purok's collection day, label, time window, or collected status.
     */
    public function updatePurok(Request $request, int $id): JsonResponse
    {
        $purok = PurokSchedule::find($id);
        if (!$purok) {
            return response()->json(['message' => 'Purok schedule not found.'], 404);
        }

        $validated = $request->validate([
            'purok_name' => ['nullable', 'string', 'max:120'],
            'collection_day' => ['nullable', 'string', Rule::in(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'])],
            'time_window' => ['nullable', 'string', 'max:64'],
            'waste_type' => ['nullable', 'string', 'max:80'],
            'collected' => ['nullable', 'boolean'],
            'collected_at' => ['nullable', 'string', 'max:32'],
        ]);

        if (isset($validated['purok_name'])) $purok->purok_name = trim($validated['purok_name']);
        if (isset($validated['collection_day'])) $purok->collection_day = $validated['collection_day'];
        if (isset($validated['time_window'])) $purok->time_window = $validated['time_window'];
        if (isset($validated['waste_type'])) $purok->waste_type = $validated['waste_type'];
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
     * Reset collected flags for a Barangay's puroks (new collection shift).
     */
    public function resetBarangayPuroks(string $barangaySlug): JsonResponse
    {
        PurokSchedule::where('barangay_slug', strtolower($barangaySlug))->update([
            'collected' => false,
            'collected_at' => null,
        ]);

        return response()->json(['message' => 'Barangay purok checkpoints reset for new shift.']);
    }

    /**
     * Delete a staff account (CENRO Admin only; prevents self-deletion).
     */
    public function destroyUser(Request $request, int $id): JsonResponse
    {
        if ($request->user()?->id === $id) {
            return response()->json(['message' => 'You cannot delete your own active admin account.'], 422);
        }

        $user = User::find($id);
        if (!$user) {
            return response()->json(['message' => 'User not found.'], 404);
        }

        $user->delete();
        return response()->json(['message' => 'Account removed.']);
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
            'time' => $c->created_at?->format('h:i A') ?? now()->format('h:i A'),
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
            'time' => $h->created_at?->format('h:i A') ?? now()->format('h:i A'),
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
            'time' => $z->created_at?->format('h:i A') ?? now()->format('h:i A'),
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
            'time' => $w->logged_time ?? $w->created_at?->format('h:i A'),
        ];
    }
}
