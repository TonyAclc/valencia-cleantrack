<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('complaints')) {
            DB::table('complaints')->delete();
        }
        if (Schema::hasTable('violations')) {
            DB::table('violations')->delete();
        }
    }

    public function down(): void
    {
        // One-way cleanup of seeded & test citizen reports
    }
};
