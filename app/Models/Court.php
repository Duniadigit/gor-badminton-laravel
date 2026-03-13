<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Court extends Model
{
    protected $table = 'courts';
    protected $guarded = [];

    // Relasi: satu lapangan bisa punya banyak booking
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
