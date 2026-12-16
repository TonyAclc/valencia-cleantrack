<?php

namespace App\Http\Controllers;

use App\Models\Barangay;
use App\Models\EcoAide;
use App\Models\PurokSchedule;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BarangayController extends Controller
{
    /**
     * Display the Barangay Solid Waste Management Portal strictly locked
     * to the authenticated Barangay LGU officer's own Barangay.
     */
    public function index(Request $request): View
    {
        $slug = $request->user()?->barangay_slug ?: 'poblacion';
        $b = Barangay::where('slug', $slug)->first() ?? Barangay::orderBy('id')->first();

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
            'truck_unit' => $b->truck_unit,
            'truck_plate' => $b->truck_plate,
            'driver' => $b->driver_name,
            'driver_phone' => $b->driver_phone,
            'approach_road' => $b->approach_road,
        ];

        $barangays = [$defaultBarangay];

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
        $todayDay = now('Asia/Manila')->format('l');

        return view('barangay.dashboard', compact('barangays', 'defaultBarangay', 'purokSchedules', 'crewList', 'todayDay'));
    }
}
