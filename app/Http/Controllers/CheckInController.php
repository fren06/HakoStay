<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\AuditService;
use App\Services\EmailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckInController extends Controller
{
    /** Show today's confirmed bookings ready for check-in */
    public function index(Request $request)
    {
        $search = $request->query('search');
        $today  = today();

        $bookings = Booking::with(['guest', 'room.roomType'])
            ->where('booking_status', 'confirmed')
            ->whereDate('check_in_date', $today)
            ->when($search, function ($q) use ($search) {
                $q->where(function ($inner) use ($search) {
                    $inner->whereHas('guest', fn($g) => $g->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%"))
                      ->orWhere('id', $search);
                });
            })
            ->orderByDesc('pre_checkin')
            ->orderBy('check_in_date')
            ->get();

        $pendingCheckins  = Booking::where('booking_status', 'confirmed')->whereDate('check_in_date', $today)->count();
        $pendingCheckouts = Booking::where('booking_status', 'checked_in')->whereDate('check_out_date', $today)->count();

        return view('recordcheckin', compact('bookings', 'search', 'pendingCheckins', 'pendingCheckouts'));
    }

    /** Process a check-in */
    public function store(Request $request, Booking $booking)
    {
        if ($booking->booking_status !== 'confirmed') {
            return back()->with('error', 'This booking is not in a confirmed state.');
        }

        $request->validate([
            'ic_number' => ['required', 'string', 'max:20'],
        ]);

        DB::transaction(function () use ($request, $booking) {
            // Save IC number to guest record
            $booking->guest->update(['ic_number' => $request->ic_number]);

            $oldBooking = $booking->only(['booking_status']);
            $oldRoom    = $booking->room->only(['status']);

            $booking->update(['booking_status' => 'checked_in']);
            $booking->room->update(['status' => 'occupied']);

            AuditService::log('checked in', 'bookings', $booking->id, $oldBooking, ['booking_status' => 'checked_in']);
            AuditService::log('status changed to occupied', 'rooms', $booking->room->id, $oldRoom, ['status' => 'occupied']);
        });

        EmailService::send('welcome', [
            'guest_name'    => $booking->guest->name,
            'guest_email'   => $booking->guest->email,
            'booking_ref'   => $booking->booking_reference,
            'room_number'   => $booking->room->room_number,
            'check_out_date'=> $booking->check_out_date->toDateString(),
        ]);

        return back()->with('success', "Check-in complete for {$booking->guest->name} — Room {$booking->room->room_number}.");
    }
}
