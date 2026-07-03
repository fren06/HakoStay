<?php

namespace Database\Seeders;

use App\Models\RoomType;
use Illuminate\Database\Seeder;

class RoomTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            [
                'type_name' => 'Queen Room',
                'description' => 'Comfortable room with a plush queen-size bed, modern en-suite bathroom, high-speed WiFi, and Smart TV.',
                'price_per_night' => 220.00,
                'capacity' => 2,
            ],
            [
                'type_name' => 'Deluxe King Room',
                'description' => 'Spacious room with a king-size bed, premium linens, deep-soak bathtub, mini bar, and Smart TV.',
                'price_per_night' => 260.00,
                'capacity' => 2,
            ],
            [
                'type_name' => 'Deluxe Twin Room',
                'description' => 'Two comfortable single beds ideal for friends or colleagues, with en-suite bathroom and cosy balcony view.',
                'price_per_night' => 200.00,
                'capacity' => 2,
            ],
            [
                'type_name' => 'Studio Apartment',
                'description' => 'Smart open-plan studio with a kitchenette and comfortable living area. The perfect base for extended stays without sacrificing style.',
                'price_per_night' => 200.00,
                'capacity' => 3,
            ],
            [
                'type_name' => 'Master Bedroom Apartment',
                'description' => 'Spacious master bedroom with a full living room, kitchen, and dining area. Comfortable and private for couples and small families.',
                'price_per_night' => 300.00,
                'capacity' => 4,
            ],
            [
                'type_name' => 'Two Bed Apartment',
                'description' => 'Two fully furnished bedrooms ideal for families or groups. Generous living space, full kitchen, two bathrooms, and a private balcony.',
                'price_per_night' => 210.00,
                'capacity' => 5,
            ],
            [
                'type_name' => 'Executive Apatel',
                'description' => 'Premium hotel amenities in a spacious apartment setting. Kitchenette, hotel-grade linens, and dedicated concierge service.',
                'price_per_night' => 300.00,
                'capacity' => 4,
            ],
            [
                'type_name' => 'Premium Apatel',
                'description' => 'Two bedrooms and a full kitchen with daily housekeeping and hotel amenities. For families and groups.',
                'price_per_night' => 360.00,
                'capacity' => 6,
            ],
            [
                'type_name' => 'Luxury Apatel',
                'description' => 'Top-floor apatel with panoramic views, three bedrooms, a private terrace, and dedicated butler service.',
                'price_per_night' => 400.00,
                'capacity' => 8,
            ],
        ];

        foreach ($types as $type) {
            RoomType::create($type);
        }
    }
}
