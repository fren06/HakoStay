<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\AuditService;
use App\Services\EmailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckOutController extends Controller
{
    /** Show currently checked-in bookings ready for check-out */
    public function index(Request $request)
    {
        $search = $request->query('search');
        $today  = today();

        $bookings = Booking::with(['guest', 'room.roomType', 'payment'])
            ->where('booking_status', 'checked_in')
            ->when($search, function ($q) use ($search) {
                $q->where(function ($inner) use ($search) {
                    $inner->whereHas('guest', fn($g) => $g->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%"))
                      ->orWhere('id', $search);
                });
            })
            ->orderBy('check_out_date')
            ->get();

        $pendingCheckins  = Booking::where('booking_status', 'confirmed')->whereDate('check_in_date', $today)->count();
        $pendingCheckouts = Booking::where('booking_status', 'checked_in')->whereDate('check_out_date', $today)->count();

        return view('recordcheckout', compact('bookings', 'search', 'pendingCheckins', 'pendingCheckouts'));
    }

    /** Process a check-out */
    public function store(Request $request, Booking $booking)
    {
        if ($booking->booking_status !== 'checked_in') {
            return back()->with('error', 'This booking is not currently checked in.');
        }

        DB::transaction(function () use ($booking) {
            $oldBooking = $booking->only(['booking_status']);
            $oldRoom    = $booking->room->only(['status']);

            $booking->update(['booking_status' => 'checked_out']);
            $booking->room->update(['status' => 'vacant_dirty']);

            AuditService::log('checked out', 'bookings', $booking->id, $oldBooking, ['booking_status' => 'checked_out']);
            AuditService::log('status changed to vacant_dirty', 'rooms', $booking->room->id, $oldRoom, ['status' => 'vacant_dirty']);
        });

        EmailService::send('farewell', [
            'guest_name'  => $booking->guest->name,
            'guest_email' => $booking->guest->email,
            'booking_ref' => $booking->booking_reference,
        ]);

        return back()->with('success', "Check-out complete for {$booking->guest->name}.");
    }
}
