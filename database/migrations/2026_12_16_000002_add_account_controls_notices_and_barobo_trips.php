<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Account phone + Block/Suspend control (is_active)
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 40)->nullable()->after('truck_code');
            }
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->index()->after('phone');
            }
        });

        // Allow Barangay-specific local notices alongside citywide CENRO advisories
        Schema::table('advisories', function (Blueprint $table) {
            if (!Schema::hasColumn('advisories', 'barangay_slug')) {
                $table->string('barangay_slug', 64)->nullable()->index()->after('author');
            }
        });

        // Real Driver Dumping & Disposal Trip Logs at Valencia City Sanitary Landfill (Purok 4, Brgy. Barobo)
        Schema::create('disposal_trips', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('barangay_slug', 64)->index();
            $table->string('barangay_name', 80);
            $table->string('truck_code', 64)->index();
            $table->string('truck_name', 80);
            $table->string('plate', 32);
            $table->string('driver_name', 120);
            $table->text('puroks_collected')->nullable();
            $table->unsignedSmallInteger('puroks_count')->default(0);
            $table->decimal('est_tons', 5, 2)->default(2.50);
            $table->string('disposal_site', 160)->default('Valencia City Sanitary Landfill (Purok 4, Brgy. Barobo)');
            $table->string('logged_time', 32)->nullable();
            $table->timestamps();
        });

        // Persistent Barangay Collection Crew / Eco-Aides
        Schema::create('eco_aides', function (Blueprint $table) {
            $table->id();
            $table->string('barangay_slug', 64)->index();
            $table->string('name', 120);
            $table->string('role', 80)->default('Collection Crew / Palero');
            $table->string('area', 120)->nullable();
            $table->string('contact', 40)->nullable();
            $table->boolean('on_duty')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('eco_aides');
        Schema::dropIfExists('disposal_trips');

        Schema::table('advisories', function (Blueprint $table) {
            if (Schema::hasColumn('advisories', 'barangay_slug')) {
                $table->dropColumn('barangay_slug');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'is_active')) {
                $table->dropColumn('is_active');
            }
            if (Schema::hasColumn('users', 'phone')) {
                $table->dropColumn('phone');
            }
        });
    }
};
