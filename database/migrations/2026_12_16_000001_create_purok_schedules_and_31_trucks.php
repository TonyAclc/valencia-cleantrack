<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Link each truck directly to its dedicated Barangay
        Schema::table('trucks', function (Blueprint $table) {
            if (!Schema::hasColumn('trucks', 'barangay_slug')) {
                $table->string('barangay_slug', 64)->nullable()->index()->after('code');
            }
            if (!Schema::hasColumn('trucks', 'barangay_name')) {
                $table->string('barangay_name', 80)->nullable()->index()->after('barangay_slug');
            }
        });

        // Purok-by-Day Collection Schedules for all 31 Valencia City Barangays
        Schema::create('purok_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('barangay_slug', 64)->index();
            $table->string('barangay_name', 80)->index();
            $table->string('purok_name', 120);
            $table->string('collection_day', 16)->index(); // Monday .. Saturday
            $table->string('time_window', 64)->default('06:00 AM – 10:00 AM');
            $table->string('waste_type', 80)->default('Segregated (Biodegradable / Residual)');
            $table->decimal('lat', 10, 6);
            $table->decimal('lng', 10, 6);
            $table->boolean('collected')->default(false);
            $table->string('collected_at', 32)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purok_schedules');

        Schema::table('trucks', function (Blueprint $table) {
            if (Schema::hasColumn('trucks', 'barangay_name')) {
                $table->dropColumn('barangay_name');
            }
            if (Schema::hasColumn('trucks', 'barangay_slug')) {
                $table->dropColumn('barangay_slug');
            }
        });
    }
};
