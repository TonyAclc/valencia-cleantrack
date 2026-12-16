<?php

namespace App\Http\Controllers;

use App\Models\Barangay;
use App\Models\DisposalTrip;
use App\Models\DriverShift;
use App\Models\EcoAide;
use App\Models\PurokSchedule;
use App\Models\Truck;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BarangayController extends Controller
{
    /**
     * Display the Dedicated Barangay Dashboard locked to the signed-in Barangay Officer.
     */
    public function index(Request $request): View
    {
        $slug = $request->user()?->barangay_slug ?: 'poblacion';
        return $this->renderDashboard($slug, false);
    }

    /**
     * Display any of the 31 Dedicated Barangay Dashboards for CENRO Admin drill-down.
     */
    public function showForAdmin(string $slug): View
    {
        return $this->renderDashboard(strtolower(trim($slug)), true);
    }

    private function renderDashboard(string $slug, bool $isAdminView): View
    {
        $b = Barangay::where('slug', $slug)->first() ?? Barangay::orderBy('id')->first();
        $truck = Truck::where('barangay_slug', $b->slug)
            ->orWhere('code', 'truck-' . $b->slug)
            ->first();

        $defaultBarangay = [
            'id' => $b->slug,
            'name' => $b->name,
            'cluster' => $b->cluster,
            'captain' => $b->captain,
            'officer' => $b->officer,
            'contact' => $b->contact,
            'lat' => (float) $b->lat,
            'lng' => (float) $b->lng,
            'puroks' => (int) $b->purok_count,
            'truck_code' => $truck?->code ?: ('truck-' . $b->slug),
            'truck_unit' => $truck?->name ?: $b->truck_unit,
            'truck_plate' => $truck?->plate ?: $b->truck_plate,
            'truck_lat' => $truck ? (float) $truck->lat : (float) $b->lat,
            'truck_lng' => $truck ? (float) $truck->lng : (float) $b->lng,
            'truck_speed' => $truck ? (int) $truck->speed : 0,
            'truck_status' => $truck?->status ?: 'Standby',
            'truck_fill' => $truck ? (int) $truck->fill_percent : 0,
            'driver' => $truck?->driver_name ?: $b->driver_name,
            'driver_phone' => $truck?->driver_phone ?: $b->driver_phone,
            'approach_road' => $b->approach_road,
        ];

        $barangays = [$defaultBarangay];

        // Provide 31-barangay quick switcher list ONLY when CENRO Admin is drilling down
        $allBarangayLinks = $isAdminView
            ? Barangay::orderBy('name')->get(['slug', 'name'])->toArray()
            : [];

        $purokSchedules = PurokSchedule::where('barangay_slug', $b->slug)
            ->orderBy('sort_order')
            ->get()
            ->map(fn (PurokSchedule $p) => [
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
            ])->values()->all();

        $crewList = EcoAide::where('barangay_slug', $b->slug)->orderBy('id')->get();
        $recentTrips = DisposalTrip::where('barangay_slug', $b->slug)
            ->orderByDesc('created_at')
            ->limit(15)
            ->get()
            ->map(fn (DisposalTrip $t) => [
                'id' => $t->id,
                'code' => $t->code,
                'driver_name' => $t->driver_name,
                'puroks_collected' => $t->puroks_collected,
                'est_tons' => (float) $t->est_tons,
                'logged_time' => $t->logged_time ?? optional($t->created_at)->timezone('Asia/Manila')->format('h:i A'),
                'date' => optional($t->created_at)->timezone('Asia/Manila')->format('M d, Y'),
            ])->values()->all();

        $driverShifts = DriverShift::where('barangay_slug', $b->slug)
            ->orderByDesc('shift_date')
            ->orderByDesc('started_at')
            ->limit(20)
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

        $todayDate = now('Asia/Manila')->format('Y-m-d');
        $dayFull = now('Asia/Manila')->format('l');
        $todayDay = in_array($dayFull, ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'], true)
            ? $dayFull
            : 'Monday';

        return view('barangay.dashboard', compact(
            'barangays',
            'defaultBarangay',
            'purokSchedules',
            'crewList',
            'recentTrips',
            'driverShifts',
            'todayDate',
            'todayDay',
            'isAdminView',
            'allBarangayLinks'
        ));
    }
}
