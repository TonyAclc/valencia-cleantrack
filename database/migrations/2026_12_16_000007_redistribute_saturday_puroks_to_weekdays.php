<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Remove weekends from Purok collection schedules by evenly redistributing
     * every Barangay's Puroks across Monday–Friday (preserving names, order & GPS pins).
     */
    public function up(): void
    {
        if (!Schema::hasTable('purok_schedules')) {
            return;
        }

        $weekdays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        $affectedSlugs = DB::table('purok_schedules')
            ->whereIn('collection_day', ['Saturday', 'Sunday'])
            ->distinct()
            ->pluck('barangay_slug');

        foreach ($affectedSlugs as $slug) {
            $puroks = DB::table('purok_schedules')
                ->where('barangay_slug', $slug)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(['id']);

            $total = $puroks->count();
            if ($total === 0) {
                continue;
            }

            $perDay = max(1, (int) ceil($total / count($weekdays)));
            foreach ($puroks as $idx => $p) {
                $dayIndex = min(count($weekdays) - 1, (int) floor($idx / $perDay));
                DB::table('purok_schedules')
                    ->where('id', $p->id)
                    ->update(['collection_day' => $weekdays[$dayIndex]]);
            }
        }
    }

    public function down(): void
    {
        // Non-destructive schedule redistribution
    }
};
