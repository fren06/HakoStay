<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class GuestAuthController extends Controller
{
    public function showRegister()
    {
        if (Auth::guard('guests')->check()) {
            return redirect()->route('home');
        }

        return view('register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'      => ['required', 'string', 'max:100'],
            'email'     => ['required', 'email', 'max:100', 'unique:guests,email'],
            'phone'     => ['required', 'string', 'max:20'],
            'ic_number' => ['required', 'string', 'max:20'],
            'address'   => ['nullable', 'string', 'max:255'],
            'password'  => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $guest = Guest::create([
            'name'       => $validated['name'],
            'email'      => $validated['email'],
            'phone'      => $validated['phone'],
            'ic_number'  => $validated['ic_number'],
            'address'    => $validated['address'] ?? null,
            'password'   => Hash::make($validated['password']),
            'created_at' => now(),
        ]);

        Auth::guard('guests')->login($guest);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'Welcome to HakoStay, ' . $guest->name . '!');
    }

    public function logout(Request $request)
    {
        Auth::guard('guests')->logout();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
