<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Field extends Model
{
    use HasFactory;

    /**
     * Kolom yang diizinkan untuk diisi massal (Mass Assignment)
     */
    protected $fillable = [
        'name',
        'type',
        'description',
        'price_per_hour',
        'image',
        'status',
    ];

    /**
     * Relasi ke bookings
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}