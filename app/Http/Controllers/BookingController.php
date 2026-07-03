<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Guest;
use App\Models\Payment;
use App\Models\Room;
use App\Services\AuditService;
use App\Services\EmailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    /** Guest-facing: show the booking form for a specific room */
    public function show(Request $request)
    {
        $this->expireStaleBookings();

        $roomKey      = $request->query('room');
        $checkinDate  = $request->query('checkin');
        $checkoutDate = $request->query('checkout');

        // Map front-end room key → room_type.type_name
        $roomTypeMap = [
            'standard-queen' => 'Queen Room',
            'superior-king'  => 'Deluxe Twin Room',
            'deluxe-twin'    => 'Deluxe King Room',
            'studio-apt'     => 'Studio Apartment',
            'onebr-apt'      => 'Master Bedroom Apartment',
            'twobr-apt'      => 'Two Bed Apartment',
            'exec-apatel'    => 'Executive Apatel',
            'premium-apatel' => 'Premium Apatel',
            'penthouse'      => 'Luxury Apatel',
        ];

        $roomId   = null;
        $typeName = $roomTypeMap[$roomKey] ?? null;

        if ($typeName) {
            $roomId = Room::whereHas('roomType', fn ($q) => $q->where('type_name', $typeName))
                ->whereIn('status', ['vacant_clean', 'vacant_dirty'])
                ->value('id');
        }

        $guest = Auth::guard('guests')->user();

        return view('booking', compact('roomKey', 'checkinDate', 'checkoutDate', 'roomId', 'guest'));
    }

    /** Guest-facing: submit booking form → save to DB → redirect to payment */
    public function store(Request $request)
    {
        $this->expireStaleBookings();

        $validated = $request->validate([
            'guest_name'     => ['required', 'string', 'max:100'],
            'guest_email'    => ['required', 'email', 'max:100'],
            'guest_phone'    => ['required', 'string', 'max:20'],
            'check_in_date'  => ['required', 'date', 'after_or_equal:today'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
            'room_id'        => ['required', 'exists:rooms,id'],
            'booking_source' => ['nullable', 'string', 'max:50'],
            'total_amount'   => ['required', 'numeric', 'min:0'],
        ]);

        // The room_id baked into the form was picked by show() when the page first
        // loaded — before the guest had chosen any dates. It always resolves to the
        // same single physical room for a given type, so if that one room happens to
        // have an unrelated hold, every guest booking that room TYPE gets bounced
        // even though sibling rooms of the same type are free for those dates.
        // Re-resolve against any room of the same type with no conflicting booking
        // for the dates actually submitted.
        $typeId = Room::find($validated['room_id'])?->room_type_id;

        $candidateRoomIds = Room::where('room_type_id', $typeId)
            ->where('status', '!=', 'maintenance')
            ->pluck('id');

        // A guest retrying their own abandoned (unpaid) attempt on this room type should
        // supersede it, not get blocked by it as if someone else had taken the room.
        $guestEmail = Auth::guard('guests')->user()->email ?? $validated['guest_email'];
        Booking::whereIn('room_id', $candidateRoomIds)
            ->where('booking_status', 'pending_payment')
            ->whereHas('guest', fn ($q) => $q->where('email', $guestEmail))
            ->update(['booking_status' => 'cancelled']);

        $busyRoomIds = Booking::whereIn('room_id', $candidateRoomIds)
            ->whereIn('booking_status', ['pending_payment', 'confirmed', 'checked_in'])
            ->where(function ($q) use ($validated) {
                $q->whereBetween('check_in_date', [$validated['check_in_date'], $validated['check_out_date']])
                  ->orWhereBetween('check_out_date', [$validated['check_in_date'], $validated['check_out_date']])
                  ->orWhere(function ($q2) use ($validated) {
                      $q2->where('check_in_date', '<=', $validated['check_in_date'])
                         ->where('check_out_date', '>=', $validated['check_out_date']);
                  });
            })->pluck('room_id');

        $availableRoomId = $candidateRoomIds->diff($busyRoomIds)->first();

        if (! $availableRoomId) {
            return back()->with('error', 'Sorry, all rooms of this type are booked for the selected dates. Please choose different dates or another room type.');
        }

        $validated['room_id'] = $availableRoomId;

        DB::transaction(function () use ($validated, $request, &$booking) {
            // Logged-in guests use their own account record; others upsert by email
            $guest = Auth::guard('guests')->user() ?? Guest::firstOrCreate(
                ['email' => $validated['guest_email']],
                [
                    'name'  => $validated['guest_name'],
                    'phone' => $validated['guest_phone'],
                ]
            );

            $booking = Booking::create([
                'guest_id'       => $guest->id,
                'room_id'        => $validated['room_id'],
                'check_in_date'  => $validated['check_in_date'],
                'check_out_date' => $validated['check_out_date'],
                'booking_status' => 'pending_payment',
                'booking_source' => $validated['booking_source'] ?? 'website',
                'total_amount'   => $validated['total_amount'],
                'created_by'     => null, // guest self-booking
            ]);

            Payment::create([
                'booking_id'     => $booking->id,
                'amount'         => $validated['total_amount'],
                'payment_method' => null,
                'payment_status' => 'pending',
                'payment_date'   => null,
            ]);
            // Room is NOT marked 'booked' yet — only once payment is completed (PaymentController::store).
            // Until then, the date-overlap check above is what actually prevents double-booking.
        });

        session(['bk_room' => $request->input('room_key')]);

        return redirect()->route('payment', ['booking_id' => $booking->id]);
    }

    /** Front Desk: create a booking on behalf of a guest */
    public function staffStore(Request $request)
    {
        $validated = $request->validate([
            'guest_name'     => ['required', 'string', 'max:100'],
            'guest_email'    => ['required', 'email', 'max:100'],
            'guest_phone'    => ['required', 'string', 'max:20'],
            'check_in_date'  => ['required', 'date'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
            'room_id'        => ['required', 'exists:rooms,id'],
            'booking_source' => ['required', 'in:website,phone,email,ota'],
        ]);

        $conflict = Booking::where('room_id', $validated['room_id'])
            ->whereIn('booking_status', ['pending_payment', 'confirmed', 'checked_in'])
            ->where(function ($q) use ($validated) {
                $q->whereBetween('check_in_date', [$validated['check_in_date'], $validated['check_out_date']])
                  ->orWhereBetween('check_out_date', [$validated['check_in_date'], $validated['check_out_date']])
                  ->orWhere(function ($q2) use ($validated) {
                      $q2->where('check_in_date', '<=', $validated['check_in_date'])
                         ->where('check_out_date', '>=', $validated['check_out_date']);
                  });
            })->exists();

        if ($conflict) {
            return back()->with('error', 'The selected room is not available for those dates.');
        }

        if (Room::find($validated['room_id'])?->status === 'maintenance') {
            return back()->with('error', 'The selected room is under maintenance and cannot be booked.');
        }

        $booking = null;

        DB::transaction(function () use ($validated, &$booking) {
            $guest = Guest::firstOrCreate(
                ['email' => $validated['guest_email']],
                [
                    'name'  => $validated['guest_name'],
                    'phone' => $validated['guest_phone'],
                ]
            );

            $room   = Room::with('roomType')->find($validated['room_id']);
            $nights = max(1, \Carbon\Carbon::parse($validated['check_in_date'])
                            ->diffInDays($validated['check_out_date']));
            $total  = $nights * $room->roomType->price_per_night;

            $booking = Booking::create([
                'guest_id'       => $guest->id,
                'room_id'        => $validated['room_id'],
                'check_in_date'  => $validated['check_in_date'],
                'check_out_date' => $validated['check_out_date'],
                'booking_status' => 'confirmed',
                'booking_source' => $validated['booking_source'],
                'total_amount'   => $total,
                'created_by'     => auth()->id(),
            ]);

            Payment::create([
                'booking_id'     => $booking->id,
                'amount'         => $total,
                'payment_method' => null,
                'payment_status' => 'pending',
                'payment_date'   => null,
            ]);

            if (in_array($room->status, ['vacant_clean', 'vacant_dirty'])) {
                $room->update(['status' => 'booked']);
            }

            AuditService::log('created booking', 'bookings', $booking->id, null, $booking->toArray());
        });

        $ref = '#' . str_pad($booking->id, 6, '0', STR_PAD_LEFT);
        return back()->with('success', "Booking {$ref} created for {$validated['guest_name']}.");
    }

    /** Front Desk: list all bookings with optional filters */
    public function index(Request $request)
    {
        $today = today();
        $query = Booking::with(['guest', 'room.roomType', 'payment'])
            ->where('booking_status', '!=', 'pending_payment')
            ->orderByDesc('created_at');

        if ($request->filled('status')) {
            $query->where('booking_status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($outer) use ($search) {
                $outer->whereHas('guest', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                })->orWhere('id', $search);
            });
        }

        $bookings = $query->paginate(20)->withQueryString();

        $rooms = Room::with('roomType')->orderBy('floor')->orderBy('room_number')->get();

        $pendingCheckins  = Booking::where('booking_status', 'confirmed')->whereDate('check_in_date', $today)->count();
        $pendingCheckouts = Booking::where('booking_status', 'checked_in')->whereDate('check_out_date', $today)->count();

        return view('managebook', compact('bookings', 'rooms', 'pendingCheckins', 'pendingCheckouts'));
    }

    /** Front Desk: update booking dates and/or room */
    public function update(Request $request, Booking $booking)
    {
        if (in_array($booking->booking_status, ['checked_out', 'cancelled'])) {
            return back()->with('error', 'Cannot edit a completed or cancelled booking.');
        }

        $validated = $request->validate([
            'check_in_date'  => ['required', 'date'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
            'room_id'        => ['required', 'exists:rooms,id'],
        ]);

        $currentRoom = $booking->room;
        $newRoom     = Room::find($validated['room_id']);

        if ($currentRoom && $newRoom && $newRoom->room_type_id !== $currentRoom->room_type_id) {
            return back()->with('error', 'Reassignment must stay within the same room type ('.$currentRoom->roomType->type_name.'). Upgrades or downgrades are not allowed here.');
        }

        $conflict = Booking::where('room_id', $validated['room_id'])
            ->where('id', '!=', $booking->id)
            ->whereIn('booking_status', ['pending_payment', 'confirmed', 'checked_in'])
            ->where(function ($q) use ($validated) {
                $q->whereBetween('check_in_date', [$validated['check_in_date'], $validated['check_out_date']])
                  ->orWhereBetween('check_out_date', [$validated['check_in_date'], $validated['check_out_date']])
                  ->orWhere(function ($q2) use ($validated) {
                      $q2->where('check_in_date', '<=', $validated['check_in_date'])
                         ->where('check_out_date', '>=', $validated['check_out_date']);
                  });
            })->exists();

        if ($conflict) {
            return back()->with('error', 'The selected room is not available for those dates.');
        }

        $isRoomChange = $currentRoom && (int) $validated['room_id'] !== $currentRoom->id;

        if ($isRoomChange && $newRoom->status === 'maintenance') {
            return back()->with('error', 'The selected room is under maintenance and cannot be assigned.');
        }

        DB::transaction(function () use ($booking, $validated, $currentRoom, $newRoom, $isRoomChange) {
            $old    = $booking->only(['check_in_date', 'check_out_date', 'room_id', 'total_amount']);
            $room   = Room::with('roomType')->find($validated['room_id']);
            $nights = max(1, \Carbon\Carbon::parse($validated['check_in_date'])
                            ->diffInDays($validated['check_out_date']));
            $newTotal = $nights * $room->roomType->price_per_night;

            $booking->update([
                'check_in_date'  => $validated['check_in_date'],
                'check_out_date' => $validated['check_out_date'],
                'room_id'        => $validated['room_id'],
                'total_amount'   => $newTotal,
            ]);

            if ($booking->payment) {
                $booking->payment->update(['amount' => $newTotal]);
            }

            if ($isRoomChange) {
                if ($booking->booking_status === 'checked_in') {
                    // Guest is physically in the room — moving them must update live room status too.
                    $currentRoom->update(['status' => 'vacant_dirty']);
                    $newRoom->update(['status' => 'occupied']);
                } elseif ($booking->booking_status === 'confirmed') {
                    $this->releaseRoomIfUnclaimed($currentRoom, $booking->id);
                    if (in_array($newRoom->status, ['vacant_clean', 'vacant_dirty'])) {
                        $newRoom->update(['status' => 'booked']);
                    }
                }
            }

            AuditService::log(
                'updated booking',
                'bookings',
                $booking->id,
                $old,
                $booking->fresh()->only(['check_in_date', 'check_out_date', 'room_id', 'total_amount'])
            );
        });

        $ref = '#' . str_pad($booking->id, 6, '0', STR_PAD_LEFT);
        return back()->with('success', "Booking {$ref} updated successfully.");
    }

    /** Front Desk: cancel a booking */
    public function cancel(Request $request, Booking $booking)
    {
        if (! in_array($booking->booking_status, ['confirmed'])) {
            return back()->with('error', 'Only confirmed bookings can be cancelled.');
        }

        $old = $booking->booking_status;

        DB::transaction(function () use ($booking, $old) {
            $booking->update(['booking_status' => 'cancelled']);

            if ($booking->room) {
                $this->releaseRoomIfUnclaimed($booking->room, $booking->id);
            }

            AuditService::log(
                'cancelled booking',
                'bookings',
                $booking->id,
                ['booking_status' => $old],
                ['booking_status' => 'cancelled']
            );
        });

        return back()->with('success', "Booking {$booking->booking_reference} has been cancelled.");
    }

    /**
     * Cancel guest bookings left in 'pending_payment' too long (abandoned at the payment step)
     * and release the rooms they were holding, so stale checkouts don't permanently lock inventory.
     */
    private function expireStaleBookings(): void
    {
        $stale = Booking::where('booking_status', 'pending_payment')
            ->where('created_at', '<', now()->subMinutes(20))
            ->get();

        foreach ($stale as $booking) {
            $booking->update(['booking_status' => 'cancelled']);

            if ($booking->room) {
                $this->releaseRoomIfUnclaimed($booking->room, $booking->id);
            }
        }
    }

    /** Free a 'booked' room back to vacant_clean if no other active booking still claims it */
    private function releaseRoomIfUnclaimed(Room $room, int $excludeBookingId): void
    {
        if ($room->status !== 'booked') {
            return;
        }

        $stillClaimed = Booking::where('room_id', $room->id)
            ->where('id', '!=', $excludeBookingId)
            ->whereIn('booking_status', ['pending_payment', 'confirmed', 'checked_in'])
            ->exists();

        if (! $stillClaimed) {
            $room->update(['status' => 'vacant_clean']);
        }
    }
}
