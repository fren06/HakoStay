<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Carbon\Carbon;

class FrontDeskController extends Controller
{
    public function dashboard()
    {
        $today = Carbon::today();

        $todayArrivals = Booking::with(['guest', 'room'])
            ->whereDate('check_in_date', $today)
            ->whereIn('booking_status', ['confirmed', 'checked_in'])
            ->orderBy('check_in_date')
            ->get();

        $todayDepartures = Booking::with(['guest', 'room'])
            ->whereDate('check_out_date', $today)
            ->where('booking_status', 'checked_in')
            ->orderBy('check_out_date')
            ->get();

        $rooms = Room::with('roomType')
            ->orderBy('floor')
            ->orderBy('room_number')
            ->get()
            ->groupBy('floor');

        $counts = [
            'occupied'     => Room::where('status', 'occupied')->count(),
            'vacant_clean' => Room::where('status', 'vacant_clean')->count(),
            'vacant_dirty' => Room::where('status', 'vacant_dirty')->count(),
            'maintenance'  => Room::where('status', 'maintenance')->count(),
            'booked'       => Room::where('status', 'booked')->count(),
        ];

        $totalRooms   = array_sum($counts);
        $occupancyPct = $totalRooms > 0 ? round($counts['occupied'] / $totalRooms * 100) : 0;

        return view('frontdash', compact(
            'todayArrivals', 'todayDepartures',
            'rooms', 'counts', 'totalRooms', 'occupancyPct'
        ));
    }
}
