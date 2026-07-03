<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Insert three distinct Apatel room types
        DB::table('room_types')->insert([
            [
                'type_name'       => 'Executive Apatel',
                'description'     => 'Premium hotel amenities in a spacious apartment setting. Kitchenette, hotel-grade linens, and dedicated concierge service.',
                'price_per_night' => 300.00,
                'capacity'        => 4,
            ],
            [
                'type_name'       => 'Premium Apatel',
                'description'     => 'Two bedrooms and a full kitchen with daily housekeeping and hotel amenities. For families and groups.',
                'price_per_night' => 360.00,
                'capacity'        => 6,
            ],
            [
                'type_name'       => 'Luxury Apatel',
                'description'     => 'Top-floor apatel with panoramic views, three bedrooms, a private terrace, and dedicated butler service.',
                'price_per_night' => 400.00,
                'capacity'        => 8,
            ],
        ]);

        $execId    = DB::table('room_types')->where('type_name', 'Executive Apatel')->value('id');
        $premiumId = DB::table('room_types')->where('type_name', 'Premium Apatel')->value('id');
        $luxuryId  = DB::table('room_types')->where('type_name', 'Luxury Apatel')->value('id');

        // Reassign floor-3 rooms: 301-305 → Executive, 306-310 → Premium, 311-315 → Luxury
        DB::table('rooms')->whereIn('room_number', ['301','302','303','304','305'])
            ->update(['room_type_id' => $execId]);

        DB::table('rooms')->whereIn('room_number', ['306','307','308','309','310'])
            ->update(['room_type_id' => $premiumId]);

        DB::table('rooms')->whereIn('room_number', ['311','312','313','314','315'])
            ->update(['room_type_id' => $luxuryId]);

        // Remove the old generic Apatel type (only safe once rooms are reassigned)
        DB::table('room_types')->where('type_name', 'Apatel')->delete();
    }

    public function down(): void
    {
        // Re-insert the generic Apatel type
        DB::table('room_types')->insert([
            [
                'type_name'       => 'Apatel',
                'description'     => 'Premium apartment-hotel hybrid with full kitchen, living room, and multiple bedrooms. Ideal for long stays.',
                'price_per_night' => 480.00,
                'capacity'        => 6,
            ],
        ]);

        $apatelId = DB::table('room_types')->where('type_name', 'Apatel')->value('id');

        // Revert all floor-3 rooms back to generic Apatel
        DB::table('rooms')->whereBetween('room_number', ['301', '315'])
            ->update(['room_type_id' => $apatelId]);

        // Remove the three split types
        DB::table('room_types')->whereIn('type_name', ['Executive Apatel', 'Premium Apatel', 'Luxury Apatel'])->delete();
    }
};
