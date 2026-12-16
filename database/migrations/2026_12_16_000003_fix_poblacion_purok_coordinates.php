<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Re-align Brgy. Poblacion Purok pins onto the real west-of-Pulangi-River street grid
     * and widen non-overlapping golden-angle spacing across all 31 Valencia Barangays.
     */
    public function up(): void
    {
        // 1. Align Poblacion Barangay center to Sayre Hwy / Laviña Ave (west of Pulangi River)
        DB::table('barangays')
            ->where('slug', 'poblacion')
            ->update(['lat' => 7.9068, 'lng' => 125.0894]);

        $poblacionCoords = [
            1  => [7.9070, 125.0912],
            2  => [7.9082, 125.0906],
            3  => [7.9060, 125.0900],
            4  => [7.9044, 125.0894],
            5  => [7.9032, 125.0886],
            6  => [7.9080, 125.0884],
            7  => [7.9068, 125.0874],
            8  => [7.9052, 125.0872],
            9  => [7.9096, 125.0894],
            10 => [7.9104, 125.0876],
            11 => [7.9094, 125.0916],
            12 => [7.9038, 125.0864],
            13 => [7.9022, 125.0878],
            14 => [7.9092, 125.0856],
            15 => [7.9056, 125.0852],
            16 => [7.9076, 125.0858],
            17 => [7.9016, 125.0854],
            18 => [7.9112, 125.0902],
            19 => [7.9048, 125.0910],
            20 => [7.9086, 125.0840],
            21 => [7.9073, 125.0832],
        ];

        $barangays = DB::table('barangays')->get()->keyBy('slug');
        $puroks = DB::table('purok_schedules')->orderBy('barangay_slug')->orderBy('sort_order')->get();

        foreach ($puroks as $p) {
            $order = max(1, (int) $p->sort_order);
            if ($p->barangay_slug === 'poblacion' && isset($poblacionCoords[$order])) {
                [$lat, $lng] = $poblacionCoords[$order];
            } else {
                $b = $barangays->get($p->barangay_slug);
                if (!$b) continue;
                $angle = $order * 2.399963;
                $radius = 0.0022 + (sqrt($order) * 0.0018);
                $lat = round((float) $b->lat + cos($angle) * $radius, 6);
                $lng = round((float) $b->lng + sin($angle) * $radius, 6);
            }

            DB::table('purok_schedules')
                ->where('id', $p->id)
                ->update(['lat' => $lat, 'lng' => $lng]);
        }
    }

    public function down(): void
    {
        // Coordinate polish migration is safely reversible by re-seeding
    }
};
