<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Services\AuditService;
use App\Services\EmailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /** Show payment page, loading booking data from DB if booking_id given */
    public function show(?int $booking_id = null)
    {
        $booking = null;

        if ($booking_id) {
            $booking = Booking::with(['guest', 'room.roomType', 'payment'])->findOrFail($booking_id);
        }

        return view('payment', [
            'booking'     => $booking,
            // Fallback to session for the old pre-DB flow
            'bookingId'   => $booking_id,
            'roomKey'     => session('bk_room'),
            'checkinDate' => session('bk_checkin'),
            'checkoutDate'=> session('bk_checkout'),
        ]);
    }

    /** Process payment submission */
    public function store(Request $request, int $booking_id)
    {
        $request->validate([
            'payment_method' => ['required', 'string', 'max:50'],
        ]);

        $booking = Booking::with('payment')->findOrFail($booking_id);

        if (! $booking->payment || $booking->payment->payment_status === 'completed') {
            return back()->with('error', 'This payment has already been processed or does not exist.');
        }

        DB::transaction(function () use ($request, $booking) {
            $oldPaymentStatus = $booking->payment->payment_status;

            $booking->payment->update([
                'payment_method' => $request->payment_method,
                'payment_status' => 'completed',
                'payment_date'   => now(),
            ]);

            $booking->update(['booking_status' => 'confirmed']);

            $room = Room::find($booking->room_id);
            if ($room && in_array($room->status, ['vacant_clean', 'vacant_dirty'])) {
                $room->update(['status' => 'booked']);
            }

            AuditService::log(
                'payment completed',
                'payments',
                $booking->payment->id,
                ['payment_status' => $oldPaymentStatus],
                ['payment_status' => 'completed', 'payment_method' => $request->payment_method]
            );
        });

        EmailService::send('booking_confirmation', [
            'guest_name'     => $booking->guest->name,
            'guest_email'    => $booking->guest->email,
            'booking_ref'    => $booking->booking_reference,
            'check_in_date'  => $booking->check_in_date,
            'check_out_date' => $booking->check_out_date,
            'total_amount'   => $booking->total_amount,
        ]);

        EmailService::send('receipt', [
            'guest_name'     => $booking->guest->name,
            'guest_email'    => $booking->guest->email,
            'booking_ref'    => $booking->booking_reference,
            'amount'         => $booking->payment->amount,
            'payment_method' => $request->payment_method,
            'payment_date'   => now()->toDateTimeString(),
        ]);

        return redirect()->route('payment.success', $booking_id);
    }

    /** Staff: issue a refund for a cancelled booking's completed payment */
    public function refund(Request $request, int $booking_id)
    {
        $booking = Booking::with(['payment', 'guest'])->findOrFail($booking_id);

        if (! $booking->payment || $booking->payment->payment_status !== 'completed') {
            return back()->with('error', 'This booking has no completed payment to refund.');
        }

        if ($booking->booking_status !== 'cancelled') {
            return back()->with('error', 'Refunds can only be issued for cancelled bookings.');
        }

        DB::transaction(function () use ($booking) {
            $booking->payment->update(['payment_status' => 'refunded']);

            AuditService::log(
                'payment refunded',
                'payments',
                $booking->payment->id,
                ['payment_status' => 'completed'],
                ['payment_status' => 'refunded']
            );
        });

        $ref = '#' . str_pad($booking->id, 6, '0', STR_PAD_LEFT);
        return back()->with('success', "Refund of RM " . number_format($booking->payment->amount, 2) . " issued for booking {$ref}.");
    }

    /** Payment success page */
    public function success(int $booking_id)
    {
        $booking = Booking::with(['guest', 'room.roomType', 'payment'])->findOrFail($booking_id);

        return view('payment-success', compact('booking'));
    }
}
