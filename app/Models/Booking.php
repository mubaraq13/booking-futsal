<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'field_id',
        'booking_date',
        'start_time',
        'end_time',
        'total_price',
        'payment_status',
        'status',
        'created_by',
    ];

    protected $casts = [
        'booking_date' => 'date',
    ];

    /**
     * Relasi ke user (pemesan)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke field (lapangan)
     */
    public function field()
    {
        return $this->belongsTo(Field::class);
    }

    /**
     * Relasi ke payments
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
