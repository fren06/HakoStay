<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Rename the old single "Apartment" type → "Studio Apartment" and fix price
        DB::table('room_types')
            ->where('type_name', 'Apartment')
            ->update([
                'type_name'       => 'Studio Apartment',
                'price_per_night' => 200.00,
                'capacity'        => 3,
                'description'     => 'Smart open-plan studio with a kitchenette and comfortable living area. The perfect base for extended stays without sacrificing style.',
            ]);

        // Insert the two new types
        $masterBedId = DB::table('room_types')->insertGetId([
            'type_name'       => 'Master Bedroom Apartment',
            'description'     => 'Spacious master bedroom with a full living room, kitchen, and dining area. Comfortable and private for couples and small families.',
            'price_per_night' => 300.00,
            'capacity'        => 4,
        ]);

        $twoBedId = DB::table('room_types')->insertGetId([
            'type_name'       => 'Two Bed Apartment',
            'description'     => 'Two fully furnished bedrooms ideal for families or groups. Generous living space, full kitchen, two bathrooms, and a private balcony.',
            'price_per_night' => 210.00,
            'capacity'        => 5,
        ]);

        // Reassign floor-2 rooms: 208–212 → Master Bedroom, 213–216 → Two Bed
        DB::table('rooms')
            ->whereIn('room_number', ['208','209','210','211','212'])
            ->update(['room_type_id' => $masterBedId]);

        DB::table('rooms')
            ->whereIn('room_number', ['213','214','215','216'])
            ->update(['room_type_id' => $twoBedId]);
    }

    public function down(): void
    {
        // Revert: merge everything back into a single "Apartment" type
        $studioId = DB::table('room_types')->where('type_name', 'Studio Apartment')->value('id');

        DB::table('rooms')
            ->whereIn('room_number', ['208','209','210','211','212','213','214','215','216'])
            ->update(['room_type_id' => $studioId]);

        DB::table('room_types')
            ->whereIn('type_name', ['Master Bedroom Apartment', 'Two Bed Apartment'])
            ->delete();

        DB::table('room_types')
            ->where('type_name', 'Studio Apartment')
            ->update([
                'type_name'       => 'Apartment',
                'price_per_night' => 320.00,
                'capacity'        => 4,
                'description'     => 'Spacious apartment unit with separate living area, kitchenette, and bedroom. Suitable for families.',
            ]);
    }
};
