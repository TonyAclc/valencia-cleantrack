<?php

namespace App\Http\Controllers;

use App\Models\Barangay;
use App\Models\PurokSchedule;
use App\Models\Truck;
use Illuminate\View\View;

class LandingController extends Controller
{
    /**
     * Display the Public Citizen Portal with live 31-Barangay trucks & Purok-by-Day schedules.
     */
    public function index(): View
    {
        $todayDay = now('Asia/Manila')->format('l');

        $barangays = Barangay::orderBy('name')->get()->map(fn (Barangay $b) => [
            'slug' => $b->slug,
            'name' => $b->name,
            'cluster' => $b->cluster,
            'captain' => $b->captain,
            'officer' => $b->officer,
            'contact' => $b->contact,
            'lat' => (float) $b->lat,
            'lng' => (float) $b->lng,
            'purok_count' => (int) $b->purok_count,
            'truck_unit' => $b->truck_unit,
            'truck_plate' => $b->truck_plate,
            'driver_name' => $b->driver_name,
            'driver_phone' => $b->driver_phone,
            'approach_road' => $b->approach_road,
        ])->values()->all();

        $trucks = Truck::orderBy('id')->get()->map(fn (Truck $t) => [
            'id' => $t->code,
            'code' => $t->code,
            'barangay_slug' => $t->barangay_slug,
            'barangay_name' => $t->barangay_name,
            'name' => $t->name,
            'plate' => $t->plate,
            'driver' => $t->driver_name,
            'driver_phone' => $t->driver_phone,
            'cluster' => $t->cluster,
            'wasteType' => $t->waste_stream,
            'status' => $t->status,
            'currentArea' => $t->current_location ?: ('Brgy. ' . $t->barangay_name),
            'next_barangay' => $t->next_barangay,
            'fill_percent' => (int) $t->fill_percent,
            'speed' => (int) $t->speed,
            'lat' => (float) $t->lat,
            'lng' => (float) $t->lng,
        ])->values()->all();

        $purokSchedules = PurokSchedule::orderBy('barangay_slug')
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

        return view('landingpage', compact('barangays', 'trucks', 'purokSchedules', 'todayDay'));
    }
}
