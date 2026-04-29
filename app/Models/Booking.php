<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'ticket_code',
        'participant_name',
        'participant_email',
        'participant_phone',
        'event_id',
        'ticket_type',
        'price',
        'booking_date',
        'status',
        'attended_at',
        'payment_status',
    ];

    protected $casts = [
        'booking_date' => 'date',
        'attended_at'  => 'datetime',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public static function generateTicketCode(): string
    {
        do {
            $code = 'TKT-' . date('Y') . '-' . strtoupper(substr(uniqid(), -6));
        } while (self::where('ticket_code', $code)->exists());

        return $code;
    }
}