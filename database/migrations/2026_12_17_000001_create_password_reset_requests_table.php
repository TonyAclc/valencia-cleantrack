<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('password_reset_requests')) {
            return;
        }

        Schema::create('password_reset_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('email')->index();
            $table->string('requester_name');
            $table->string('requester_role', 40)->default('driver');
            $table->string('barangay_slug', 80)->nullable();
            $table->string('contact_phone', 40)->nullable();
            $table->string('reason', 255)->nullable();
            $table->string('status', 30)->default('Pending')->index();
            $table->string('resolved_by', 120)->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('password_reset_requests');
    }
};
