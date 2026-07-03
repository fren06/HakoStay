<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PreCheckinController extends Controller
{
    /** AJAX: look up a booking by reference (e.g. #000009 or 000009) */
    public function verify(Request $request): JsonResponse
    {
        $raw = trim($request->query('ref', ''));
        $raw = ltrim($raw, '#');       // strip leading # if present
        $id  = (int) $raw;            // '000009' → 9

        if ($id <= 0) {
            return response()->json(['found' => false], 404);
        }

        $booking = Booking::with(['guest', 'room.roomType'])
            ->where('id', $id)
            ->whereIn('booking_status', ['confirmed', 'checked_in'])
            ->first();

        if (! $booking) {
            return response()->json(['found' => false], 404);
        }

        return response()->json([
            'found'    => true,
            'id'       => $booking->id,
            'ref'      => $booking->booking_reference,
            'name'     => $booking->guest->name,
            'email'    => $booking->guest->email,
            'phone'    => $booking->guest->phone ?? '',
            'ic'       => $booking->guest->ic_number ?? '',
            'room'     => 'Room ' . $booking->room->room_number,
            'type'     => $booking->room->roomType->type_name,
            'checkin'  => $booking->check_in_date->format('d M Y'),
            'checkout' => $booking->check_out_date->format('d M Y'),
        ]);
    }

    /** POST: save personal details and mark pre_checkin = true */
    public function store(Request $request)
    {
        $request->validate([
            'booking_ref' => ['required', 'string'],
            'ic_number'   => ['required', 'string', 'max:20'],
            'phone'       => ['required', 'string', 'max:20'],
            'consent'     => ['accepted'],
        ]);

        $id      = (int) ltrim($request->booking_ref, '#');
        $booking = Booking::with('guest')
            ->where('id', $id)
            ->whereIn('booking_status', ['confirmed', 'checked_in'])
            ->firstOrFail();

        DB::transaction(function () use ($request, $booking) {
            $booking->guest->update([
                'phone'     => $request->phone,
                'ic_number' => $request->ic_number,
            ]);

            $booking->update(['pre_checkin' => true]);
        });

        return redirect()->route('home')
            ->with('success', 'Pre-check-in complete! We look forward to welcoming you.');
    }
}
