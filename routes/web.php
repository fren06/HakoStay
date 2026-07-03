<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Auth\GuestAuthController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CheckInController;
use App\Http\Controllers\CheckOutController;
use App\Http\Controllers\FrontDeskController;
use App\Http\Controllers\HousekeepingController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PreCheckinController;
use App\Http\Controllers\ManagementController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;

// ─── Public / Guest ──────────────────────────────────────────────────────────

Route::get('/', fn() => view('welcome'))->name('home');
Route::get('/rooms', fn() => view('rooms'))->name('rooms');
Route::get('/rooms/availability', [RoomController::class, 'availability'])->name('rooms.availability');
Route::get('/contact', fn() => view('contact'))->name('contact');

// Auth
Route::get('/login',  [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.store');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Guest accounts: register, profile, booking history
Route::get('/register',  [GuestAuthController::class, 'showRegister'])->name('register');
Route::post('/register', [GuestAuthController::class, 'register'])->name('register.store');
Route::post('/account/logout', [GuestAuthController::class, 'logout'])->name('account.logout');

Route::middleware('auth:guests')->group(function () {
    Route::get('/account/profile',     [AccountController::class, 'profile'])->name('account.profile');
    Route::patch('/account/profile',   [AccountController::class, 'updateProfile'])->name('account.profile.update');
    Route::get('/account/bookings',    [AccountController::class, 'bookings'])->name('account.bookings');
});

// Guest: booking form
Route::get('/booking',  [BookingController::class, 'show'])->name('booking');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');

// Guest: pre-check-in
Route::get('/precheckin/verify', [PreCheckinController::class, 'verify'])->name('precheckin.verify');
Route::get('/precheckin',        fn() => view('precheckin'))->name('precheckin');
Route::post('/precheckin',       [PreCheckinController::class, 'store'])->name('precheckin.store');

// Guest: payment
Route::get('/payment/{booking_id?}',  [PaymentController::class, 'show'])->name('payment');
Route::post('/payment/{booking_id}',  [PaymentController::class, 'store'])->name('payment.store');
Route::get('/payment/{booking_id}/success', [PaymentController::class, 'success'])->name('payment.success');

// ─── Front Desk ───────────────────────────────────────────────────────────────

Route::middleware(['auth', 'role:front_desk,admin'])->group(function () {
    Route::get('/frontdash', [FrontDeskController::class, 'dashboard'])->name('frontdash');

    Route::get('/recordcheckin',          [CheckInController::class, 'index'])->name('recordcheckin');
    Route::post('/recordcheckin/{booking}', [CheckInController::class, 'store'])->name('recordcheckin.store');

    Route::get('/recordcheckout',           [CheckOutController::class, 'index'])->name('recordcheckout');
    Route::post('/recordcheckout/{booking}', [CheckOutController::class, 'store'])->name('recordcheckout.store');

    Route::get('/managebook',                    [BookingController::class, 'index'])->name('managebook');
    Route::post('/managebook',                   [BookingController::class, 'staffStore'])->name('managebook.store');
    Route::patch('/managebook/{booking}',        [BookingController::class, 'update'])->name('managebook.update');
    Route::post('/managebook/{booking}/cancel',  [BookingController::class, 'cancel'])->name('managebook.cancel');
    Route::post('/payment/{booking_id}/refund',  [PaymentController::class, 'refund'])->name('payment.refund');

    Route::get('/roomstatus', [RoomController::class, 'status'])->name('roomstatus');
});

// Shared: front desk + housekeeping + admin can all update room status
Route::middleware(['auth', 'role:front_desk,housekeeping,admin'])->group(function () {
    Route::patch('/rooms/{room}/status', [RoomController::class, 'updateStatus'])->name('rooms.updatestatus');
});

// ─── Housekeeping ─────────────────────────────────────────────────────────────

Route::middleware(['auth', 'role:housekeeping,admin'])->group(function () {
    Route::get('/housedash', [HousekeepingController::class, 'dashboard'])->name('housedash');

    Route::get('/logmaintenance',  [MaintenanceController::class, 'index'])->name('logmaintenance');
    Route::post('/logmaintenance', [MaintenanceController::class, 'store'])->name('logmaintenance.store');
    Route::patch('/logmaintenance/{maintenanceIssue}', [MaintenanceController::class, 'update'])->name('logmaintenance.update');

    // Housekeeping can also view room status and mark rooms clean
    Route::get('/housekeeping/roomstatus', [RoomController::class, 'houseStatus'])->name('housekeeping.roomstatus');
    Route::post('/rooms/{room}/mark-clean', [RoomController::class, 'markClean'])->name('rooms.markclean');
});

// ─── Management ───────────────────────────────────────────────────────────────

Route::middleware(['auth', 'role:management,admin'])->group(function () {
    Route::get('/managementdash', [ManagementController::class, 'dashboard'])->name('managementdash');

    Route::get('/reservationreport', [ReportController::class, 'index'])->name('reservationreport');
    Route::get('/generatereport',    [ReportController::class, 'generate'])->name('generatereport');

    Route::get('/audittrail', [AuditController::class, 'index'])->name('audittrail');
});

