<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('trucks') || !Schema::hasTable('barangays')) {
            return;
        }

        $todayDate = now('Asia/Manila')->format('Y-m-d');
        $dayFull = now('Asia/Manila')->format('l');
        $todayDay = in_array($dayFull, ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'], true)
            ? $dayFull
            : 'Monday';

        // Reset seeded demo Purok checkoffs (07:15 AM fake seed) if there are no active driver shifts for that barangay
        $ongoingSlugs = Schema::hasTable('driver_shifts')
            ? DB::table('driver_shifts')
                ->where('shift_date', $todayDate)
                ->where('status', 'Ongoing')
                ->pluck('barangay_slug')
                ->filter()
                ->map(fn ($s) => strtolower((string) $s))
                ->unique()
                ->all()
            : [];

        if (Schema::hasTable('purok_schedules')) {
            DB::table('purok_schedules')
                ->where('collected', true)
                ->where('collected_at', '07:15 AM')
                ->whereNotIn('barangay_slug', $ongoingSlugs ?: ['__none__'])
                ->update([
                    'collected' => false,
                    'collected_at' => null,
                ]);
        }

        $barangays = DB::table('barangays')->get()->keyBy('slug');
        $trucks = DB::table('trucks')->get();

        foreach ($trucks as $truck) {
            $slug = strtolower((string) ($truck->barangay_slug ?: str_replace('truck-', '', (string) $truck->code)));
            $brgy = $barangays->get($slug);
            $hasOngoingShift = in_array($slug, $ongoingSlugs, true);

            // Compute honest Load % from real collected Puroks today
            $fillPercent = 0;
            if (Schema::hasTable('purok_schedules')) {
                $todayTotal = DB::table('purok_schedules')
                    ->where('barangay_slug', $slug)
                    ->where('collection_day', $todayDay)
                    ->count();
                $todayDone = DB::table('purok_schedules')
                    ->where('barangay_slug', $slug)
                    ->where('collection_day', $todayDay)
                    ->where('collected', true)
                    ->count();
                if ($todayTotal > 0 && $todayDone > 0) {
                    $fillPercent = (int) min(100, round(($todayDone / $todayTotal) * 100));
                }
            }

            if ($hasOngoingShift) {
                DB::table('trucks')
                    ->where('id', $truck->id)
                    ->update([
                        'fill_percent' => $fillPercent,
                        'updated_at' => now(),
                    ]);
            } else {
                $update = [
                    'status' => 'Standby',
                    'speed' => 0,
                    'fill_percent' => $fillPercent,
                    'current_tonnage' => 0,
                    'updated_at' => now(),
                ];
                if ($brgy) {
                    $update['lat'] = (float) $brgy->lat;
                    $update['lng'] = (float) $brgy->lng;
                    $update['current_location'] = 'Brgy. ' . $brgy->name . ' Center';
                }
                DB::table('trucks')->where('id', $truck->id)->update($update);
            }
        }
    }

    public function down(): void
    {
        // One-way baseline accuracy cleanup
    }
};
