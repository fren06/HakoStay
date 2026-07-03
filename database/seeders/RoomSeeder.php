<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $queenRoom   = RoomType::where('type_name', 'Queen Room')->first()->id;
        $kingRoom    = RoomType::where('type_name', 'Deluxe King Room')->first()->id;
        $twinRoom    = RoomType::where('type_name', 'Deluxe Twin Room')->first()->id;
        $studioApt   = RoomType::where('type_name', 'Studio Apartment')->first()->id;
        $masterApt   = RoomType::where('type_name', 'Master Bedroom Apartment')->first()->id;
        $twoBedApt   = RoomType::where('type_name', 'Two Bed Apartment')->first()->id;
        $execApatel    = RoomType::where('type_name', 'Executive Apatel')->first()->id;
        $premiumApatel = RoomType::where('type_name', 'Premium Apatel')->first()->id;
        $luxuryApatel  = RoomType::where('type_name', 'Luxury Apatel')->first()->id;

        $rooms = [
            // ── Floor 1 — Hotel Rooms: Queen (101-108), Deluxe King (109-112), Deluxe Twin (113-118) ──
            ['room_number' => '101', 'room_type_id' => $queenRoom, 'floor' => 1, 'status' => 'vacant_clean'],
            ['room_number' => '102', 'room_type_id' => $queenRoom, 'floor' => 1, 'status' => 'vacant_clean'],
            ['room_number' => '103', 'room_type_id' => $queenRoom, 'floor' => 1, 'status' => 'vacant_clean'],
            ['room_number' => '104', 'room_type_id' => $queenRoom, 'floor' => 1, 'status' => 'vacant_clean'],
            ['room_number' => '105', 'room_type_id' => $queenRoom, 'floor' => 1, 'status' => 'vacant_clean'],
            ['room_number' => '106', 'room_type_id' => $queenRoom, 'floor' => 1, 'status' => 'vacant_clean'],
            ['room_number' => '107', 'room_type_id' => $queenRoom, 'floor' => 1, 'status' => 'vacant_clean'],
            ['room_number' => '108', 'room_type_id' => $queenRoom, 'floor' => 1, 'status' => 'vacant_clean'],
            ['room_number' => '109', 'room_type_id' => $kingRoom,  'floor' => 1, 'status' => 'vacant_clean'],
            ['room_number' => '110', 'room_type_id' => $kingRoom,  'floor' => 1, 'status' => 'vacant_clean'],
            ['room_number' => '111', 'room_type_id' => $kingRoom,  'floor' => 1, 'status' => 'vacant_clean'],
            ['room_number' => '112', 'room_type_id' => $kingRoom,  'floor' => 1, 'status' => 'vacant_clean'],
            ['room_number' => '113', 'room_type_id' => $twinRoom,  'floor' => 1, 'status' => 'vacant_clean'],
            ['room_number' => '114', 'room_type_id' => $twinRoom,  'floor' => 1, 'status' => 'vacant_clean'],
            ['room_number' => '115', 'room_type_id' => $twinRoom,  'floor' => 1, 'status' => 'vacant_clean'],
            ['room_number' => '116', 'room_type_id' => $twinRoom,  'floor' => 1, 'status' => 'vacant_clean'],
            ['room_number' => '117', 'room_type_id' => $twinRoom,  'floor' => 1, 'status' => 'vacant_clean'],
            ['room_number' => '118', 'room_type_id' => $twinRoom,  'floor' => 1, 'status' => 'vacant_clean'],

            // ── Floor 2 — Apartments: Studio (201-207), Master (208-210), Two Bed (211-216) ──
            ['room_number' => '201', 'room_type_id' => $studioApt, 'floor' => 2, 'status' => 'vacant_clean'],
            ['room_number' => '202', 'room_type_id' => $studioApt, 'floor' => 2, 'status' => 'vacant_clean'],
            ['room_number' => '203', 'room_type_id' => $studioApt, 'floor' => 2, 'status' => 'vacant_clean'],
            ['room_number' => '204', 'room_type_id' => $studioApt, 'floor' => 2, 'status' => 'vacant_clean'],
            ['room_number' => '205', 'room_type_id' => $studioApt, 'floor' => 2, 'status' => 'vacant_clean'],
            ['room_number' => '206', 'room_type_id' => $studioApt, 'floor' => 2, 'status' => 'vacant_clean'],
            ['room_number' => '207', 'room_type_id' => $studioApt, 'floor' => 2, 'status' => 'vacant_clean'],
            ['room_number' => '208', 'room_type_id' => $masterApt, 'floor' => 2, 'status' => 'vacant_clean'],
            ['room_number' => '209', 'room_type_id' => $masterApt, 'floor' => 2, 'status' => 'vacant_clean'],
            ['room_number' => '210', 'room_type_id' => $masterApt, 'floor' => 2, 'status' => 'vacant_clean'],
            ['room_number' => '211', 'room_type_id' => $twoBedApt, 'floor' => 2, 'status' => 'vacant_clean'],
            ['room_number' => '212', 'room_type_id' => $twoBedApt, 'floor' => 2, 'status' => 'vacant_clean'],
            ['room_number' => '213', 'room_type_id' => $twoBedApt, 'floor' => 2, 'status' => 'vacant_clean'],
            ['room_number' => '214', 'room_type_id' => $twoBedApt, 'floor' => 2, 'status' => 'vacant_clean'],
            ['room_number' => '215', 'room_type_id' => $twoBedApt, 'floor' => 2, 'status' => 'vacant_clean'],
            ['room_number' => '216', 'room_type_id' => $twoBedApt, 'floor' => 2, 'status' => 'vacant_clean'],

            // ── Floor 3 — Apatel: Executive (301-306), Premium (307-311), Luxury (312-315) ──
            ['room_number' => '301', 'room_type_id' => $execApatel,    'floor' => 3, 'status' => 'vacant_clean'],
            ['room_number' => '302', 'room_type_id' => $execApatel,    'floor' => 3, 'status' => 'vacant_clean'],
            ['room_number' => '303', 'room_type_id' => $execApatel,    'floor' => 3, 'status' => 'vacant_clean'],
            ['room_number' => '304', 'room_type_id' => $execApatel,    'floor' => 3, 'status' => 'vacant_clean'],
            ['room_number' => '305', 'room_type_id' => $execApatel,    'floor' => 3, 'status' => 'vacant_clean'],
            ['room_number' => '306', 'room_type_id' => $execApatel,    'floor' => 3, 'status' => 'vacant_clean'],
            ['room_number' => '307', 'room_type_id' => $premiumApatel, 'floor' => 3, 'status' => 'vacant_clean'],
            ['room_number' => '308', 'room_type_id' => $premiumApatel, 'floor' => 3, 'status' => 'vacant_clean'],
            ['room_number' => '309', 'room_type_id' => $premiumApatel, 'floor' => 3, 'status' => 'vacant_clean'],
            ['room_number' => '310', 'room_type_id' => $premiumApatel, 'floor' => 3, 'status' => 'vacant_clean'],
            ['room_number' => '311', 'room_type_id' => $premiumApatel, 'floor' => 3, 'status' => 'vacant_clean'],
            ['room_number' => '312', 'room_type_id' => $luxuryApatel,  'floor' => 3, 'status' => 'vacant_clean'],
            ['room_number' => '313', 'room_type_id' => $luxuryApatel,  'floor' => 3, 'status' => 'vacant_clean'],
            ['room_number' => '314', 'room_type_id' => $luxuryApatel,  'floor' => 3, 'status' => 'vacant_clean'],
            ['room_number' => '315', 'room_type_id' => $luxuryApatel,  'floor' => 3, 'status' => 'vacant_clean'],
        ];

        foreach ($rooms as $room) {
            Room::updateOrCreate(
                ['room_number' => $room['room_number']],
                $room
            );
        }
    }
}
