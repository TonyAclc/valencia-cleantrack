<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add assigned driving schedule days (`duty_days`) to users so Barangay LGUs
     * and CENRO Admins can assign which weekdays (Mon–Sat) each driver drives.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'duty_days')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('duty_days', 120)
                    ->nullable()
                    ->default('Monday,Tuesday,Wednesday,Thursday,Friday,Saturday')
                    ->after('truck_code');
            });
        }

        DB::table('users')
            ->where('role', 'driver')
            ->whereNull('duty_days')
            ->update(['duty_days' => 'Monday,Tuesday,Wednesday,Thursday,Friday,Saturday']);
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'duty_days')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('duty_days');
            });
        }
    }
};
