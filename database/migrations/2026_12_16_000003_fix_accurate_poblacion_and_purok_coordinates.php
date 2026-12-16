<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Refresh Poblacion Proper Purok coordinates (placing them accurately WEST of Pulangi River
     * matching OpenStreetMap streets) and apply wider non-overlapping golden-angle spacing
     * across all 31 Valencia City Barangays.
     */
    public function up(): void
    {
        // Align Poblacion center right at Plaza Rizal / Sayre Highway Proper (west of Pulangi River)
        DB::table('barangays')
            ->where('slug', 'poblacion')
            ->update(['lat' => 7.9064, 'lng' => 125.0905]);

        $poblacionExactCoords = [
            1  => [7.9068, 125.0914],
            2  => [7.9084, 125.0918],
            3  => [7.9056, 125.0911],
            4  => [7.9043, 125.0909],
            5  => [7.9032, 125.0897],
            6  => [7.9078, 125.0894],
            7  => [7.9094, 125.0898],
            8  => [7.9108, 125.0885],
            9  => [7.9062, 125.0882],
            10 => [7.9049, 125.0872],
            11 => [7.9098, 125.0920],
            12 => [7.9024, 125.0875],
            13 => [7.9038, 125.0852],
            14 => [7.9059, 125.0844],
            15 => [7.9016, 125.0846],
            16 => [7.9081, 125.0858],
            17 => [7.9099, 125.0856],
            18 => [7.9116, 125.0906],
            19 => [7.9076, 125.0825],
            20 => [7.9114, 125.0862],
            21 => [7.9071, 125.0796],
        ];

        $barangays = DB::table('barangays')->get()->keyBy('slug');
        $puroks = DB::table('purok_schedules')->orderBy('barangay_slug')->orderBy('sort_order')->get();

        foreach ($puroks as $p) {
            $num = (int) ($p->sort_order ?: 1);
            if ($p->barangay_slug === 'poblacion' && isset($poblacionExactCoords[$num])) {
                [$lat, $lng] = $poblacionExactCoords[$num];
            } elseif (isset($barangays[$p->barangay_slug])) {
                $b = $barangays[$p->barangay_slug];
                $angle = $num * 2.39996323;
                $radius = 0.0028 + (sqrt($num) * 0.0016);
                $lat = round((float) $b->lat + cos($angle) * $radius, 6);
                $lng = round((float) $b->lng + sin($angle) * $radius, 6);
            } else {
                continue;
            }

            DB::table('purok_schedules')
                ->where('id', $p->id)
                ->update(['lat' => $lat, 'lng' => $lng]);
        }

        // Keep Poblacion truck right on Sayre Highway / Poblacion Proper
        DB::table('trucks')
            ->where('code', 'truck-poblacion')
            ->update(['lat' => 7.9064, 'lng' => 125.0912]);
    }

    public function down(): void
    {
        // Coordinate refinement migration — no destructive rollback needed.
    }
};
