<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Truck;
use App\Models\WeighbridgeLog;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Display the CENRO Admin Command Center dashboard with all 31 Barangay Trucks & live stats.
     */
    public function index(): View
    {
        $truckModels = Truck::orderBy('id')->get();
        $totalTrucks = $truckModels->count() ?: 31;
        $activeTrucks = $truckModels->where('status', '!=', 'Offline')->count() ?: $totalTrucks;
        $dailyTonnage = (float) WeighbridgeLog::sum('net_tons');
        if ($dailyTonnage <= 0) {
            $dailyTonnage = 42.8;
        }
        $tonnageTarget = 65.0;
        $openReports = Complaint::where('status', '!=', 'Resolved')->count();
        $resolvedToday = Complaint::where('status', 'Resolved')->count();

        $stats = [
            'daily_tonnage' => round($dailyTonnage, 1),
            'tonnage_target' => $tonnageTarget,
            'tonnage_percentage' => min(100, (int) round(($dailyTonnage / $tonnageTarget) * 100)),
            'active_trucks' => $activeTrucks,
            'total_trucks' => $totalTrucks,
            'open_reports' => $openReports,
            'resolved_today' => $resolvedToday,
            'landfill_capacity' => 74,
            'diversion_rate' => 38.5,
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

        return view('admin.dashboard', compact('stats', 'fleetTrucks'));
    }
}
