<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Public & Barangay CENRO Advisories
        Schema::create('advisories', function (Blueprint $table) {
            $table->id();
            $table->string('title', 160);
            $table->text('message');
            $table->string('severity', 32)->default('info'); // info, warning, urgent
            $table->string('author', 120)->default('Valencia CENRO');
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        // Real 2-Way Radio Dispatch Messages (CENRO Admin <-> Compactor Driver)
        Schema::create('radio_messages', function (Blueprint $table) {
            $table->id();
            $table->string('truck_code', 40)->index(); // e.g., compactor-01
            $table->string('truck_name', 60)->index(); // e.g., Compactor-01
            $table->string('sender_role', 24);         // cenro_admin | driver
            $table->string('sender_name', 120);
            $table->text('message');
            $table->timestamps();
        });

        // Barangay RA 9003 Compliance Violations
        Schema::create('violations', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('barangay', 80)->index();
            $table->string('purok', 80)->nullable();
            $table->string('subject', 160);
            $table->text('description')->nullable();
            $table->string('reported_by', 120)->nullable();
            $table->string('status', 32)->default('Open');
            $table->timestamps();
        });

        // Persisted Driver Route Checkpoint Progress
        Schema::create('route_stops', function (Blueprint $table) {
            $table->id();
            $table->string('truck_code', 40)->index();
            $table->string('stop_key', 24);
            $table->unsignedSmallInteger('sort_order')->default(1);
            $table->string('barangay', 80);
            $table->string('checkpoint', 160);
            $table->decimal('lat', 10, 6);
            $table->decimal('lng', 10, 6);
            $table->decimal('est_tons', 5, 2)->default(1.00);
            $table->string('eta', 32)->nullable();
            $table->boolean('done')->default(false);
            $table->string('done_at', 32)->nullable();
            $table->boolean('is_landfill')->default(false);
            $table->timestamps();
            $table->unique(['truck_code', 'stop_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('route_stops');
        Schema::dropIfExists('violations');
        Schema::dropIfExists('radio_messages');
        Schema::dropIfExists('advisories');
    }
};
