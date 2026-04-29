<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'name', 'description', 'category', 'status',
        'event_date', 'start_time', 'end_time',
        'location', 'max_participants', 'image',
        'ticket_price_regular', 'ticket_price_vip'
    ];

    protected $casts = ['event_date' => 'date'];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function approvedBookingsCount()
    {
        return $this->bookings()->where('status', 'Disetujui')->count();
    }

    public function revenue()
    {
        return $this->bookings()->where('status', 'Disetujui')->sum('price');
    }
}