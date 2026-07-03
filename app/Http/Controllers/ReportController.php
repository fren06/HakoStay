<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\RoomType;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $roomTypes = RoomType::orderBy('type_name')->get();
        [$bookings, $totals] = $this->buildReport($request);

        return view('reservationreport', compact('roomTypes', 'bookings', 'totals'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to'   => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $roomTypes = RoomType::orderBy('type_name')->get();
        [$bookings, $totals] = $this->buildReport($request);

        return view('reservationreport', compact('roomTypes', 'bookings', 'totals'));
    }

    private function buildReport(Request $request): array
    {
        $query = Booking::with(['guest', 'room.roomType', 'payment'])
            ->orderBy('check_in_date');

        if ($request->filled('date_from')) {
            $query->whereDate('check_in_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('check_in_date', '<=', $request->date_to);
        }

        if ($request->filled('room_type')) {
            $query->whereHas('room.roomType', fn($q) => $q->where('id', $request->room_type));
        }

        if ($request->filled('booking_source')) {
            $query->where('booking_source', $request->booking_source);
        }

        if ($request->filled('status')) {
            $query->where('booking_status', $request->status);
        }

        $bookings = $query->get();

        $totals = [
            'count'  => $bookings->count(),
            'amount' => $bookings->sum('total_amount'),
        ];

        return [$bookings, $totals];
    }
}
