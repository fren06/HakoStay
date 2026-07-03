<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE bookings MODIFY COLUMN booking_status ENUM('pending_payment','confirmed','checked_in','checked_out','cancelled') NOT NULL DEFAULT 'pending_payment'");
    }

    public function down(): void
    {
        // Move any pending_payment rows to cancelled before removing the value
        DB::table('bookings')->where('booking_status', 'pending_payment')->update(['booking_status' => 'cancelled']);

        DB::statement("ALTER TABLE bookings MODIFY COLUMN booking_status ENUM('confirmed','checked_in','checked_out','cancelled') NOT NULL DEFAULT 'confirmed'");
    }
};
