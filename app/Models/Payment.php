<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'payment_code',
        'method',
        'status',
        'amount',
        'midtrans_order_id',
        'midtrans_transaction_id',
        'midtrans_snap_token',
        'midtrans_payment_type',
        'midtrans_paid_at',
        'manual_bank_name',
        'manual_account_number',
        'manual_account_name',
        'manual_proof',
        'manual_confirmed_at',
        'manual_confirmed_by',
        'expires_at',
    ];

    protected $casts = [
        'midtrans_paid_at'    => 'datetime',
        'manual_confirmed_at' => 'datetime',
        'expires_at'          => 'datetime',
    ];

    // ── Relationships ──────────────────────────────────────────────
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function confirmedBy()
    {
        return $this->belongsTo(User::class, 'manual_confirmed_by');
    }

    // ── Helpers ────────────────────────────────────────────────────
    public static function generatePaymentCode(): string
    {
        $year  = date('Y');
        $last  = static::whereYear('created_at', $year)->count() + 1;
        return 'PAY-' . $year . '-' . str_pad($last, 3, '0', STR_PAD_LEFT);
    }

    public function isExpired(): bool
    {
        return $this->expires_at && now()->isAfter($this->expires_at);
    }

    public function methodLabel(): string
    {
        return $this->method === 'midtrans' ? 'Midtrans (Online)' : 'Transfer Manual';
    }
}