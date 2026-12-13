<?php

namespace App\Http\Controllers;

use App\Models\Barangay;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BarangayController extends Controller
{
    /**
     * Display the Barangay Solid Waste Management (BSWMC) Portal backed by live database records.
     */
    public function index(Request $request): View
    {
        $barangays = Barangay::orderBy('id')->get()->map(function (Barangay $b) {
            return [
                'id' => $b->slug,
                'name' => $b->name,
                'cluster' => $b->cluster,
                'captain' => $b->captain,
                'officer' => $b->officer,
                'contact' => $b->contact,
                'lat' => (float) $b->lat,
                'lng' => (float) $b->lng,
                'puroks' => (int) $b->purok_count,
                'mrf_status' => $b->mrf_status,
                'mrf_cap' => (int) $b->mrf_capacity,
                'truck_unit' => $b->truck_unit,
                'truck_plate' => $b->truck_plate,
                'driver' => $b->driver_name,
                'driver_phone' => $b->driver_phone,
                'approach_road' => $b->approach_road,
            ];
        })->values()->all();

        // Preselect the authenticated officer's barangay if assigned, otherwise Poblacion
        $preferredSlug = $request->query('barangay') ?? $request->user()?->barangay_slug;
        $defaultBarangay = collect($barangays)->firstWhere('id', $preferredSlug) ?? ($barangays[0] ?? []);

        return view('barangay.dashboard', compact('barangays', 'defaultBarangay'));
    }
}
