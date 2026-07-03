<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE rooms MODIFY COLUMN status ENUM('occupied', 'vacant_clean', 'vacant_dirty', 'maintenance', 'booked') NOT NULL DEFAULT 'vacant_clean'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("UPDATE rooms SET status = 'vacant_clean' WHERE status = 'booked'");
        DB::statement("ALTER TABLE rooms MODIFY COLUMN status ENUM('occupied', 'vacant_clean', 'vacant_dirty', 'maintenance') NOT NULL DEFAULT 'vacant_clean'");
    }
};
