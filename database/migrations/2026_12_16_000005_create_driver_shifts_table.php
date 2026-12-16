<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('driver_shifts')) {
            Schema::create('driver_shifts', function (Blueprint $table) {
                $table->id();
                $table->string('barangay_slug', 64)->index();
                $table->string('barangay_name', 100);
                $table->string('truck_code', 64)->index();
                $table->string('truck_name', 120);
                $table->unsignedBigInteger('driver_id')->nullable();
                $table->string('driver_name', 120);
                $table->string('shift_date', 20)->index(); // Y-m-d (Asia/Manila)
                $table->timestamp('started_at')->nullable();
                $table->timestamp('ended_at')->nullable();
                $table->string('start_time_label', 24)->nullable();
                $table->string('end_time_label', 24)->nullable();
                $table->unsignedInteger('duration_minutes')->nullable();
                $table->unsignedInteger('puroks_cleared')->default(0);
                $table->string('status', 32)->default('Ongoing'); // Ongoing | Completed
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('driver_shifts');
    }
};
