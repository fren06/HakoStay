<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    public function profile()
    {
        return view('account-profile', ['guest' => Auth::guard('guests')->user()]);
    }

    public function updateProfile(Request $request)
    {
        $guest = Auth::guard('guests')->user();

        $validated = $request->validate([
            'name'      => ['required', 'string', 'max:100'],
            'phone'     => ['required', 'string', 'max:20'],
            'ic_number' => ['required', 'string', 'max:20'],
            'address'   => ['nullable', 'string', 'max:255'],
        ]);

        $guest->update($validated);

        return back()->with('success', 'Your profile has been updated.');
    }

    public function bookings()
    {
        $bookings = Booking::with(['room.roomType', 'payment'])
            ->where('guest_id', Auth::guard('guests')->id())
            ->orderByDesc('created_at')
            ->get();

        return view('account-bookings', compact('bookings'));
    }
}
