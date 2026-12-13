<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add role-based access columns to users table
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role', 32)->default('citizen')->after('email');
            }
            if (!Schema::hasColumn('users', 'barangay_slug')) {
                $table->string('barangay_slug', 64)->nullable()->after('role');
            }
            if (!Schema::hasColumn('users', 'truck_code')) {
                $table->string('truck_code', 64)->nullable()->after('barangay_slug');
            }
        });

        // 31 Official Valencia City Barangays
        Schema::create('barangays', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 64)->unique();
            $table->string('name', 80);
            $table->string('cluster', 64);
            $table->string('captain', 120);
            $table->string('officer', 120);
            $table->string('contact', 40);
            $table->decimal('lat', 10, 6);
            $table->decimal('lng', 10, 6);
            $table->unsignedSmallInteger('purok_count')->default(7);
            $table->string('mrf_status', 32)->default('Active');
            $table->unsignedTinyInteger('mrf_capacity')->default(50);
            $table->string('truck_unit', 40)->default('Compactor-01');
            $table->string('truck_plate', 32)->default('SAB-1024');
            $table->string('driver_name', 100)->default('Edgar Montemayor');
            $table->string('driver_phone', 40)->default('0917-882-4001');
            $table->string('approach_road', 150)->nullable();
            $table->timestamps();
        });

        // 6 Official CENRO Compactor Units + Live GPS Telemetry
        Schema::create('trucks', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('name', 60);
            $table->string('plate', 32);
            $table->string('driver_name', 100);
            $table->string('driver_phone', 40);
            $table->string('cluster', 80);
            $table->string('waste_stream', 80)->default('Biodegradable (Malata)');
            $table->decimal('capacity_tons', 5, 2)->default(6.50);
            $table->decimal('current_tonnage', 5, 2)->default(0.00);
            $table->unsignedTinyInteger('fill_percent')->default(0);
            $table->unsignedSmallInteger('speed')->default(0);
            $table->unsignedTinyInteger('fuel')->default(85);
            $table->string('status', 40)->default('En Route');
            $table->string('current_location', 150)->nullable();
            $table->decimal('lat', 10, 6);
            $table->decimal('lng', 10, 6);
            $table->string('next_barangay', 80)->nullable();
            $table->timestamp('gps_updated_at')->nullable();
            $table->timestamps();
        });

        // Citizen Waste Incident Complaints
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('reporter_name', 120)->default('Anonymous Citizen');
            $table->string('phone', 40)->nullable();
            $table->string('barangay', 80)->index();
            $table->string('purok', 120)->nullable();
            $table->string('address', 200)->nullable();
            $table->string('type', 120);
            $table->text('details')->nullable();
            $table->longText('photo_url')->nullable();
            $table->string('status', 40)->default('Pending')->index();
            $table->string('assigned_truck', 60)->nullable();
            $table->string('action_note', 255)->nullable();
            $table->timestamps();
        });

        // Barangay MRF Hauling Requests & CENRO Priority Orders
        Schema::create('haul_requests', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('barangay', 80)->index();
            $table->string('waste_type', 120);
            $table->decimal('est_tons', 5, 2)->default(2.00);
            $table->string('urgency', 60)->default('Normal');
            $table->string('pickup_location', 200)->nullable();
            $table->string('requested_by', 120);
            $table->string('assigned_unit', 60)->nullable();
            $table->string('status', 40)->default('Dispatched');
            $table->timestamps();
        });

        // Driver 1-Tap Road Hazards
        Schema::create('driver_hazards', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('unit_name', 60);
            $table->string('driver_name', 100);
            $table->string('icon', 16)->default('⚠️');
            $table->string('type', 120);
            $table->string('severity', 32)->default('High');
            $table->string('barangay', 80);
            $table->text('note')->nullable();
            $table->decimal('lat', 10, 6)->nullable();
            $table->decimal('lng', 10, 6)->nullable();
            $table->string('status', 32)->default('Active');
            $table->timestamps();
        });

        // Lurugan Sanitary Landfill Weighbridge Scale Logs
        Schema::create('weighbridge_logs', function (Blueprint $table) {
            $table->id();
            $table->string('ticket', 40)->unique();
            $table->string('truck_name', 60);
            $table->string('plate', 32);
            $table->string('driver_name', 100);
            $table->string('sector', 100);
            $table->decimal('gross_tons', 6, 2);
            $table->decimal('tare_tons', 6, 2);
            $table->decimal('net_tons', 6, 2);
            $table->string('cell', 80)->default('Cell 2 Dump Face');
            $table->string('logged_time', 32)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('weighbridge_logs');
        Schema::dropIfExists('driver_hazards');
        Schema::dropIfExists('haul_requests');
        Schema::dropIfExists('complaints');
        Schema::dropIfExists('trucks');
        Schema::dropIfExists('barangays');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'barangay_slug', 'truck_code']);
        });
    }
};
