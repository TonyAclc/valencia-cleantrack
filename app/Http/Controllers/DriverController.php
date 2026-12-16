<?php

namespace App\Http\Controllers;

use App\Models\Barangay;
use App\Models\DisposalTrip;
use App\Models\DriverShift;
use App\Models\PurokSchedule;
use App\Models\Truck;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DriverController extends Controller
{
    /**
     * Display the Driver Mobile Console strictly locked to the signed-in Driver's
     * own Barangay Garbage Truck, Today's Scheduled Puroks, and Barobo Sanitary Landfill.
     */
    public function index(Request $request): View
    {
        $todayDay = now('Asia/Manila')->format('l');
        $validDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        $scheduleDay = in_array($todayDay, $validDays, true) ? $todayDay : 'Monday';

        $user = $request->user();
        $preferredCode = $user?->truck_code;
        if (!$preferredCode && $user?->barangay_slug) {
            $preferredCode = 'truck-' . $user->barangay_slug;
        }

        $t = Truck::where('code', $preferredCode)->first() ?? Truck::orderBy('id')->first();

        $slug = $t->barangay_slug ?: 'poblacion';
        $brgyName = $t->barangay_name ?: 'Poblacion';

        $todayPuroks = PurokSchedule::where('barangay_slug', $slug)
            ->where('collection_day', $scheduleDay)
            ->orderBy('sort_order')
            ->get();

        $stops = $todayPuroks->values()->map(function (PurokSchedule $p) {
            return [
                'id' => 'purok-' . $p->id,
                'purok_id' => $p->id,
                'barangay' => $p->barangay_name,
                'checkpoint' => $p->purok_name . ' (' . $p->collection_day . ')',
                'lat' => (float) $p->lat,
                'lng' => (float) $p->lng,
                'est_tons' => 0.8,
                'eta' => $p->time_window ?: '07:00 AM',
                'done' => (bool) $p->collected,
                'done_at' => $p->collected_at,
                'is_landfill' => false,
            ];
        })->all();

        // Real Final Disposal Destination: Valencia City Sanitary Landfill (Purok 4, Brgy. Barobo)
        $stops[] = [
            'id' => 'slf-' . $slug,
            'purok_id' => null,
            'barangay' => 'Barobo',
            'checkpoint' => 'Valencia City Sanitary Landfill (Purok 4, Brgy. Barobo)',
            'lat' => 7.9061,
            'lng' => 125.0325,
            'est_tons' => 0.0,
            'eta' => 'Final Tipping',
            'done' => false,
            'done_at' => null,
            'is_landfill' => true,
        ];

        $unit = [
            'id' => $t->code,
            'barangay_slug' => $slug,
            'barangay_name' => $brgyName,
            'name' => $t->name,
            'plate' => $t->plate,
            'capacity_tons' => (float) ($t->capacity_tons ?: 5.0),
            'driver' => trim(preg_replace('/\s*\(.*\)$/', '', (string) ($user?->name ?: $t->driver_name))),
            'driver_id' => 'DRV-' . strtoupper(substr($slug, 0, 4)),
            'phone' => $user?->phone ?: $t->driver_phone,
            'cluster' => 'Brgy. ' . $brgyName . ' (' . $scheduleDay . ' Route)',
            'waste_stream' => $t->waste_stream ?: 'Biodegradable & Residual',
            'shift' => '06:00 AM – 12:00 PM (' . $scheduleDay . ')',
            'fuel' => (int) ($t->fuel ?: 82),
            'stops' => $stops,
        ];

        $units = [$unit];
        $defaultUnitId = $unit['id'];
        $todayDate = now('Asia/Manila')->format('Y-m-d');

        $brgy = Barangay::where('slug', $slug)->first();

        $shiftRows = DriverShift::where('truck_code', $t->code)
            ->orderByDesc('shift_date')
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        $driverShifts = $shiftRows->map(function (DriverShift $s) {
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
        })->values()->all();

        $todayShift = collect($driverShifts)->firstWhere('shift_date', $todayDate);

        $validWeekdays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        $rawDutyDays = array_values(array_filter(array_map(
            'trim',
            explode(',', (string) ($user?->duty_days ?: implode(',', $validWeekdays)))
        )));
        $dutyDaysList = array_values(array_intersect($validWeekdays, $rawDutyDays));
        if (count($dutyDaysList) === 0) {
            $dutyDaysList = $validWeekdays;
        }
        $cleanName = $unit['driver'] ?: 'Barangay Driver';
        $nameParts = preg_split('/\s+/', trim($cleanName));
        $initials = strtoupper(
            count($nameParts) >= 2
                ? (substr($nameParts[0], 0, 1) . substr($nameParts[count($nameParts) - 1], 0, 1))
                : substr($cleanName, 0, 2)
        );

        $driverProfile = [
            'name' => $cleanName,
            'initials' => $initials ?: 'DR',
            'driver_id' => $unit['driver_id'],
            'email' => $user?->email ?: ('driver.' . $slug . '@valencia.gov.ph'),
            'phone' => $unit['phone'] ?: 'Not set',
            'role_label' => 'Barangay Garbage Truck Driver',
            'is_active' => $user ? ($user->is_active !== false) : true,
            'member_since' => $user?->created_at?->timezone('Asia/Manila')->format('M d, Y') ?: 'Active',
            'barangay_name' => $brgyName,
            'barangay_slug' => $slug,
            'cluster' => $brgy?->cluster ?: 'Valencia City Cluster',
            'barangay_captain' => $brgy?->captain ?: 'Punong Barangay',
            'swmo_officer' => $brgy?->officer ?: 'Barangay SWMO Coordinator',
            'barangay_contact' => $brgy?->contact ?: '0917-882-2367',
            'truck_name' => $t->name,
            'truck_code' => $t->code,
            'truck_plate' => $t->plate,
            'capacity_tons' => (float) ($t->capacity_tons ?: 5.0),
            'waste_stream' => $unit['waste_stream'],
            'duty_days' => $dutyDaysList,
            'is_on_duty_today' => in_array($todayDay, $dutyDaysList, true),
            'total_barobo_trips' => DisposalTrip::where('truck_code', $t->code)->count(),
        ];

        return view('driver.console', compact(
            'units',
            'defaultUnitId',
            'scheduleDay',
            'todayDate',
            'todayShift',
            'driverShifts',
            'driverProfile'
        ));
    }
}
