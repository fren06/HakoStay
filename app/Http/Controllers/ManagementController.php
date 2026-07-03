<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Room;

class ManagementController extends Controller
{
    public function dashboard()
    {
        $today     = now()->toDateString();
        $yesterday = now()->subDay()->toDateString();

        // ── Occupancy ──────────────────────────────────────────────────────────
        $totalRooms    = Room::count();
        $occupiedRooms = Room::where('status', 'occupied')->count();
        $occupancyPct  = $totalRooms > 0 ? round($occupiedRooms / $totalRooms * 100) : 0;

        $yesterdayOccupied     = Booking::whereDate('check_in_date', '<=', $yesterday)
            ->whereDate('check_out_date', '>', $yesterday)
            ->whereIn('booking_status', ['checked_in', 'checked_out'])
            ->count();
        $yesterdayOccupancyPct = $totalRooms > 0 ? round($yesterdayOccupied / $totalRooms * 100) : 0;
        $occDelta              = $occupancyPct - $yesterdayOccupancyPct;

        // ── Revenue ────────────────────────────────────────────────────────────
        $todayRevenue = (float) Payment::whereDate('payment_date', $today)
            ->where('payment_status', 'completed')->sum('amount');
        $revenueCount = Payment::whereDate('payment_date', $today)
            ->where('payment_status', 'completed')->count();
        $yestRevenue  = (float) Payment::whereDate('payment_date', $yesterday)
            ->where('payment_status', 'completed')->sum('amount');
        $revDelta     = $yestRevenue > 0
            ? round(($todayRevenue - $yestRevenue) / $yestRevenue * 100)
            : null;

        // ── Arrivals ───────────────────────────────────────────────────────────
        $todayArrivals   = Booking::whereDate('check_in_date', $today)
            ->whereIn('booking_status', ['confirmed', 'checked_in'])->count();
        $pendingArrivals = Booking::whereDate('check_in_date', $today)
            ->where('booking_status', 'confirmed')->count();
        $yestArrivals    = Booking::whereDate('check_in_date', $yesterday)
            ->whereIn('booking_status', ['confirmed', 'checked_in', 'checked_out'])->count();
        $arrDelta        = $todayArrivals - $yestArrivals;

        // ── Departures ─────────────────────────────────────────────────────────
        $todayDepartures     = Booking::whereDate('check_out_date', $today)
            ->whereIn('booking_status', ['checked_in', 'checked_out'])->count();
        $completedDepartures = Booking::whereDate('check_out_date', $today)
            ->where('booking_status', 'checked_out')->count();
        $yestDepartures      = Booking::whereDate('check_out_date', $yesterday)
            ->whereIn('booking_status', ['checked_in', 'checked_out'])->count();
        $depDelta            = $todayDepartures - $yestDepartures;

        // ── Today's bookings summary ───────────────────────────────────────────
        $todayBookings = Booking::with(['guest', 'room.roomType'])
            ->where(function ($q) use ($today) {
                $q->whereDate('check_in_date', $today)
                  ->orWhereDate('check_out_date', $today);
            })
            ->whereNotIn('booking_status', ['cancelled'])
            ->orderByRaw("FIELD(booking_status, 'checked_in', 'confirmed', 'checked_out')")
            ->get();

        // ── 7-day occupancy chart ──────────────────────────────────────────────
        $weekOccupancy = collect(range(6, 0))->map(function ($daysAgo) use ($totalRooms) {
            $date     = now()->subDays($daysAgo)->toDateString();
            $occupied = Booking::whereDate('check_in_date', '<=', $date)
                ->whereDate('check_out_date', '>', $date)
                ->whereIn('booking_status', ['checked_in', 'checked_out'])
                ->count();
            return [
                'label' => now()->subDays($daysAgo)->format('D j'),
                'pct'   => $totalRooms > 0 ? round($occupied / $totalRooms * 100) : 0,
            ];
        });

        // ── 7-day revenue chart ────────────────────────────────────────────────
        $weekRevenue = collect(range(6, 0))->map(function ($daysAgo) {
            $date  = now()->subDays($daysAgo)->toDateString();
            $total = Payment::whereDate('payment_date', $date)
                ->where('payment_status', 'completed')
                ->sum('amount');
            return [
                'label' => now()->subDays($daysAgo)->format('D j'),
                'total' => (float) $total,
            ];
        });

        return view('managementdash', compact(
            'totalRooms', 'occupiedRooms', 'occupancyPct',
            'occDelta', 'yesterdayOccupancyPct',
            'todayRevenue', 'revenueCount', 'revDelta',
            'todayArrivals', 'pendingArrivals', 'arrDelta',
            'todayDepartures', 'completedDepartures', 'depDelta',
            'todayBookings', 'weekOccupancy', 'weekRevenue'
        ));
    }
}
