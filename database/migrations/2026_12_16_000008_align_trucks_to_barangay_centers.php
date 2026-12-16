<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Align all 31 dedicated Barangay garbage trucks onto their exact Barangay Center
     * coordinates so standby trucks sit accurately at each Barangay Hall / Center.
     */
    public function up(): void
    {
        if (!Schema::hasTable('trucks') || !Schema::hasTable('barangays')) {
            return;
        }

        $barangays = DB::table('barangays')->get(['slug', 'name', 'lat', 'lng']);
        foreach ($barangays as $b) {
            DB::table('trucks')
                ->where('barangay_slug', $b->slug)
                ->orWhere('code', 'truck-' . $b->slug)
                ->update([
                    'lat' => (float) $b->lat,
                    'lng' => (float) $b->lng,
                    'current_location' => 'Brgy. ' . $b->name . ' Center',
                ]);
        }
    }

    public function down(): void
    {
        // Non-destructive coordinate alignment
    }
};
