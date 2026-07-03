<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // ── 1. Insert three specific Hotel Room sub-types ──────────────────────
        DB::table('room_types')->insert([
            [
                'type_name'       => 'Queen Room',
                'description'     => 'Comfortable room with a plush queen-size bed, modern en-suite bathroom, high-speed WiFi, and Smart TV.',
                'price_per_night' => 220.00,
                'capacity'        => 2,
            ],
            [
                'type_name'       => 'Deluxe King Room',
                'description'     => 'Spacious room with a king-size bed, premium linens, deep-soak bathtub, mini bar, and Smart TV.',
                'price_per_night' => 260.00,
                'capacity'        => 2,
            ],
            [
                'type_name'       => 'Deluxe Twin Room',
                'description'     => 'Two comfortable single beds ideal for friends or colleagues, with en-suite bathroom and cosy balcony view.',
                'price_per_night' => 200.00,
                'capacity'        => 2,
            ],
        ]);

        $queenId = DB::table('room_types')->where('type_name', 'Queen Room')->value('id');
        $kingId  = DB::table('room_types')->where('type_name', 'Deluxe King Room')->value('id');
        $twinId  = DB::table('room_types')->where('type_name', 'Deluxe Twin Room')->value('id');

        // ── 2. Assign Floor 1 rooms to specific hotel types ───────────────────
        // 101-108: Queen Room (8 rooms)
        DB::table('rooms')->whereIn('room_number', ['101','102','103','104','105','106','107','108'])
            ->update(['room_type_id' => $queenId]);

        // 109-112: Deluxe King Room (4 rooms)
        DB::table('rooms')->whereIn('room_number', ['109','110','111','112'])
            ->update(['room_type_id' => $kingId]);

        // 113-118: Deluxe Twin Room (6 rooms)
        DB::table('rooms')->whereIn('room_number', ['113','114','115','116','117','118'])
            ->update(['room_type_id' => $twinId]);

        // Remove old generic Hotel Room type
        DB::table('room_types')->where('type_name', 'Hotel Room')->delete();

        // ── 3. Fix Floor 2 apartment split (7 Studio / 3 Master / 6 Two Bed) ─
        $masterId  = DB::table('room_types')->where('type_name', 'Master Bedroom Apartment')->value('id');
        $twoBedId  = DB::table('room_types')->where('type_name', 'Two Bed Apartment')->value('id');

        // 208-210: Master Bedroom Apartment (3 rooms)
        // 211-216: Two Bed Apartment (6 rooms) — reassign 211-212 from Master to Two Bed
        DB::table('rooms')->whereIn('room_number', ['211','212'])
            ->update(['room_type_id' => $twoBedId]);

        // ── 4. Fix Floor 3 Apatel split (6 Executive / 5 Premium / 4 Luxury) ─
        $execId    = DB::table('room_types')->where('type_name', 'Executive Apatel')->value('id');
        $premiumId = DB::table('room_types')->where('type_name', 'Premium Apatel')->value('id');
        $luxuryId  = DB::table('room_types')->where('type_name', 'Luxury Apatel')->value('id');

        // Previous migration set: 301-305 Exec, 306-310 Premium, 311-315 Luxury
        // Target: 301-306 Exec (6), 307-311 Premium (5), 312-315 Luxury (4)
        DB::table('rooms')->where('room_number', '306')->update(['room_type_id' => $execId]);
        DB::table('rooms')->where('room_number', '311')->update(['room_type_id' => $premiumId]);
    }

    public function down(): void
    {
        // Re-insert generic Hotel Room
        DB::table('room_types')->insert([
            [
                'type_name'       => 'Hotel Room',
                'description'     => 'Standard hotel room with queen bed, ensuite bathroom, TV, and Wi-Fi. Suitable for 1-2 guests.',
                'price_per_night' => 180.00,
                'capacity'        => 2,
            ],
        ]);

        $hotelRoomId = DB::table('room_types')->where('type_name', 'Hotel Room')->value('id');

        // Revert all floor 1 rooms to generic Hotel Room
        DB::table('rooms')->whereIn('room_number', [
            '101','102','103','104','105','106','107','108',
            '109','110','111','112','113','114','115','116','117','118',
        ])->update(['room_type_id' => $hotelRoomId]);

        DB::table('room_types')->whereIn('type_name', ['Queen Room', 'Deluxe King Room', 'Deluxe Twin Room'])->delete();

        // Revert apartment fix
        $masterId = DB::table('room_types')->where('type_name', 'Master Bedroom Apartment')->value('id');
        DB::table('rooms')->whereIn('room_number', ['211','212'])->update(['room_type_id' => $masterId]);

        // Revert Apatel fix
        $premiumId = DB::table('room_types')->where('type_name', 'Premium Apatel')->value('id');
        $luxuryId  = DB::table('room_types')->where('type_name', 'Luxury Apatel')->value('id');
        DB::table('rooms')->where('room_number', '306')->update(['room_type_id' => $premiumId]);
        DB::table('rooms')->where('room_number', '311')->update(['room_type_id' => $luxuryId]);
    }
};
