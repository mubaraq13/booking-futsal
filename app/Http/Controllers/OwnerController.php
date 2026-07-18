<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Field;
use Illuminate\Support\Facades\DB;

class OwnerController extends Controller
{
    public function index()
    {
        // Total Pemasukan dari booking yang sudah completed atau confirmed
        $totalIncome = Booking::whereIn('status', ['confirmed', 'completed'])
            ->sum('total_price');

        // Statistik Lapangan Paling Laris
        $mostBookedFields = Field::withCount('bookings')
            ->orderBy('bookings_count', 'desc')
            ->get();

        return view('owner.dashboard', compact('totalIncome', 'mostBookedFields'));
    }
}