<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'booking_id',
        'amount',
        'payment_type',
        'method',
        'proof_image',
        'status',
    ];

    /**
     * Relasi ke booking
     */
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
