<?php

namespace App\Http\Controllers;

use App\Models\Barangay;
use App\Models\Complaint;
use App\Models\DisposalTrip;
use App\Models\DriverShift;
use App\Models\PurokSchedule;
use App\Models\Truck;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Display the CENRO Admin Command Center dashboard with all 31 Barangay Trucks,
     * live Purok collection progress, and real Barobo Sanitary Landfill disposal logs.
     */
    public function index(): View
    {
        $truckModels = Truck::orderBy('id')->get();
        $totalTrucks = $truckModels->count() ?: 31;
        $activeTrucks = $truckModels->where('status', '!=', 'Offline')->count() ?: $totalTrucks;

        $disposalTripModels = DisposalTrip::orderByDesc('created_at')->limit(100)->get();
        $dailyTonnage = (float) $disposalTripModels->sum('est_tons');

        $openReports = Complaint::where('status', '!=', 'Resolved')->count();
        $resolvedToday = Complaint::where('status', 'Resolved')->count();

        $dayFull = now('Asia/Manila')->format('l');
        $todayDay = in_array($dayFull, ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'], true) ? $dayFull : 'Monday';

        $stats = [
            'daily_tonnage' => round($dailyTonnage, 1),
            'active_trucks' => $activeTrucks,
            'total_trucks' => $totalTrucks,
            'open_reports' => $openReports,
            'resolved_today' => $resolvedToday,
            'barobo_trips' => $disposalTripModels->count(),
        ];

        $fleetTrucks = $truckModels->map(fn (Truck $t, int $idx) => [
            'id' => $idx + 1,
            'code' => $t->code,
            'barangay_slug' => $t->barangay_slug,
            'barangay_name' => $t->barangay_name,
            'name' => $t->name,
            'plate' => $t->plate,
            'driver' => $t->driver_name,
            'phone' => $t->driver_phone,
            'sector' => 'Brgy. ' . ($t->barangay_name ?: 'Poblacion') . ' (' . $t->cluster . ')',
            'cluster' => $t->cluster,
            'location' => $t->current_location ?: ('Brgy. ' . ($t->barangay_name ?: 'Poblacion')),
            'fill' => (int) $t->fill_percent,
            'tonnage' => (float) $t->current_tonnage,
            'speed' => (int) $t->speed,
            'fuel' => (int) $t->fuel,
            'status' => $t->status ?: 'En Route',
            'lat' => (float) $t->lat,
            'lng' => (float) $t->lng,
            'trail' => [],
        ])->values()->all();

        $disposalTrips = $disposalTripModels->map(fn (DisposalTrip $trip) => [
            'id' => $trip->id,
            'code' => $trip->code,
            'truck_code' => $trip->truck_code,
            'truck_name' => $trip->truck_name,
            'plate' => $trip->plate,
            'barangay_slug' => $trip->barangay_slug,
            'barangay_name' => $trip->barangay_name,
            'driver_name' => $trip->driver_name,
            'puroks_collected' => $trip->puroks_collected,
            'puroks_count' => (int) $trip->puroks_count,
            'est_tons' => (float) $trip->est_tons,
            'disposal_site' => $trip->disposal_site,
            'logged_time' => $trip->logged_time ?? optional($trip->created_at)->timezone('Asia/Manila')->format('h:i A'),
            'date' => optional($trip->created_at)->timezone('Asia/Manila')->format('M d, Y'),
        ])->values()->all();

        $barangayList = Barangay::orderBy('name')->get()->map(fn (Barangay $b) => [
            'slug' => $b->slug,
            'name' => $b->name,
            'cluster' => $b->cluster,
            'truck_code' => 'truck-' . $b->slug,
            'truck_name' => $b->truck_unit,
            'truck_plate' => $b->truck_plate,
            'driver_name' => $b->driver_name,
            'driver_phone' => $b->driver_phone,
            'lat' => (float) $b->lat,
            'lng' => (float) $b->lng,
        ])->values()->all();

        $purokSchedules = PurokSchedule::orderBy('barangay_slug')
            ->orderBy('sort_order')
            ->get()
            ->map(fn (PurokSchedule $p) => [
                'id' => $p->id,
                'barangay_slug' => $p->barangay_slug,
                'barangay_name' => $p->barangay_name,
                'sort_order' => (int) $p->sort_order,
                'purok_name' => $p->purok_name,
                'collection_day' => $p->collection_day,
                'waste_type' => $p->waste_type,
                'time_window' => $p->time_window,
                'lat' => (float) $p->lat,
                'lng' => (float) $p->lng,
                'collected' => (bool) $p->collected,
                'collected_at' => $p->collected_at,
            ])->values()->all();

        $todayDate = now('Asia/Manila')->format('Y-m-d');
        $driverShifts = DriverShift::orderByDesc('shift_date')
            ->orderByDesc('started_at')
            ->limit(100)
            ->get()
            ->map(function (DriverShift $s) {
                $durMins = $s->duration_minutes;
                $durLabel = $durMins !== null
                    ? (intdiv($durMins, 60) > 0 ? intdiv($durMins, 60) . 'h ' . ($durMins % 60) . 'm' : ($durMins % 60) . 'm')
                    : null;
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

        return view('admin.dashboard', compact(
            'stats',
            'fleetTrucks',
            'disposalTrips',
            'barangayList',
            'purokSchedules',
            'driverShifts',
            'todayDate',
            'todayDay'
        ));
    }
}
