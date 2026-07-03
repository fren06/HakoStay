<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Guest extends Authenticatable
{
    public $timestamps = false;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'ic_number',
        'address',
        'password',
        'created_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
