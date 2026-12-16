<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exclude weekends (Saturday & Sunday) from all driver duty_days schedules (Mon–Fri only).
     */
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'duty_days')) {
            return;
        }

        $weekdays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        $drivers = DB::table('users')->where('role', 'driver')->get(['id', 'duty_days']);

        foreach ($drivers as $driver) {
            $raw = array_map('trim', explode(',', (string) ($driver->duty_days ?: '')));
            $clean = array_values(array_intersect($weekdays, $raw));
            if (count($clean) === 0) {
                $clean = $weekdays;
            }
            DB::table('users')->where('id', $driver->id)->update([
                'duty_days' => implode(',', $clean),
            ]);
        }
    }

    public function down(): void
    {
        // Non-destructive schedule normalization
    }
};
