<?php

namespace App\Http\Controllers;

use App\Models\PurokSchedule;
use App\Models\Truck;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DriverController extends Controller
{
    /**
     * Display the Driver Mobile Console backed by all 31 Dedicated Barangay Trucks
     * and today's scheduled Puroks from purok_schedules.
     */
    public function index(Request $request): View
    {
        $todayDay = now('Asia/Manila')->format('l');
        $validDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        $scheduleDay = in_array($todayDay, $validDays, true) ? $todayDay : 'Monday';

        $puroksByBarangay = PurokSchedule::where('collection_day', $scheduleDay)
            ->orderBy('sort_order')
            ->get()
            ->groupBy('barangay_slug');

        $trucks = Truck::orderBy('id')->get();

        $units = $trucks->map(function (Truck $t, int $idx) use ($puroksByBarangay, $scheduleDay) {
            $slug = $t->barangay_slug ?: 'poblacion';
            $brgyName = $t->barangay_name ?: 'Poblacion';
            $todayPuroks = $puroksByBarangay->get($slug, collect());

            $stops = $todayPuroks->values()->map(function (PurokSchedule $p, int $sIdx) {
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

            // Always finish shift at Lurugan Sanitary Landfill Weighbridge
            $stops[] = [
                'id' => 'slf-' . $slug,
                'purok_id' => null,
                'barangay' => 'Lurugan',
                'checkpoint' => 'Lurugan Sanitary Landfill (Weighbridge)',
                'lat' => 7.9670,
                'lng' => 125.0460,
                'est_tons' => 0.0,
                'eta' => '11:30 AM',
                'done' => false,
                'done_at' => null,
                'is_landfill' => true,
            ];

            return [
                'id' => $t->code,
                'barangay_slug' => $slug,
                'barangay_name' => $brgyName,
                'name' => $t->name,
                'plate' => $t->plate,
                'capacity_tons' => (float) ($t->capacity_tons ?: 5.0),
                'driver' => $t->driver_name,
                'driver_id' => 'DRV-2026-' . str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT),
                'phone' => $t->driver_phone,
                'cluster' => 'Brgy. ' . $brgyName . ' (' . $scheduleDay . ' Route)',
                'waste_stream' => $t->waste_stream ?: 'Biodegradable & Residual',
                'shift' => '06:00 AM – 12:00 PM (' . $scheduleDay . ')',
                'fuel' => (int) ($t->fuel ?: 82),
                'stops' => $stops,
            ];
        })->values()->all();

        $preferredCode = $request->user()?->truck_code;
        $hasPreferred = collect($units)->contains('id', $preferredCode);
        $defaultUnitId = $hasPreferred ? $preferredCode : ($units[0]['id'] ?? 'truck-poblacion');

        return view('driver.console', compact('units', 'defaultUnitId', 'scheduleDay'));
    }
}
