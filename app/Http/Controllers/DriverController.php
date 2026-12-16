<?php

namespace App\Http\Controllers;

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

        $shiftRow = DriverShift::where('truck_code', $t->code)
            ->where('shift_date', $todayDate)
            ->orderByDesc('id')
            ->first();

        $todayShift = null;
        if ($shiftRow) {
            $durMins = $shiftRow->duration_minutes;
            $durLabel = null;
            if ($durMins !== null) {
                $h = intdiv($durMins, 60);
                $m = $durMins % 60;
                $durLabel = $h > 0 ? "{$h}h {$m}m" : "{$m}m";
            }
            $todayShift = [
                'id' => $shiftRow->id,
                'barangay_slug' => $shiftRow->barangay_slug,
                'barangay_name' => $shiftRow->barangay_name,
                'truck_code' => $shiftRow->truck_code,
                'truck_name' => $shiftRow->truck_name,
                'driver_name' => $shiftRow->driver_name,
                'shift_date' => $shiftRow->shift_date,
                'start_time' => $shiftRow->start_time_label,
                'end_time' => $shiftRow->end_time_label,
                'duration_minutes' => $durMins,
                'duration_label' => $durLabel,
                'puroks_cleared' => (int) $shiftRow->puroks_cleared,
                'status' => $shiftRow->status,
            ];
        }

        return view('driver.console', compact('units', 'defaultUnitId', 'scheduleDay', 'todayDate', 'todayShift'));
    }
}
