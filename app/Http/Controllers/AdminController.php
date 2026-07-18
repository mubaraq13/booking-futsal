<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Payment;
use Carbon\Carbon;

class AdminController extends Controller
{
    /**
     * Menampilkan dashboard admin (List booking pending)
     */
    public function index()
    {
        // Ambil booking yang statusnya pending dan sudah bayar DP (partial)
        $pendingBookings = Booking::with(['user', 'field', 'payments'])
            ->where('status', 'pending')
            ->where('payment_status', 'partial')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('admin.dashboard', compact('pendingBookings'));
    }

    /**
     * Memproses verifikasi (Setujui/Tolak DP)
     */
    /**
     * Memproses verifikasi (Setujui/Tolak DP)
     */
    public function verifyPayment(Request $request, string $id)
    {
        $request->validate([
            'action' => 'required|in:approve,reject'
        ]);

        $booking = Booking::findOrFail($id);
        
        // Ambil data pembayaran DP terakhir untuk booking ini
        $payment = Payment::where('booking_id', $id)
            ->where('payment_type', 'dp')
            ->latest()
            ->first();

        if ($request->action == 'approve') {
            // Jika setuju: Booking jadi confirmed, DP jadi verified
            $booking->update(['status' => 'confirmed']);
            
            if ($payment) {
                $payment->update([
                    'status' => 'verified',
                    'verified_by' => $request->user()->id, // <--- Diperbaiki di sini
                    'verified_at' => Carbon::now()
                ]);
            }
            return back()->with('success', 'Pembayaran disetujui. Jadwal resmi dikunci!');
            
        } else {
            // Jika tolak: Booking jadi cancelled (slot terlepas), DP rejected
            $booking->update([
                'status' => 'cancelled', 
                'payment_status' => 'unpaid'
            ]);
            
            if ($payment) {
                $payment->update([
                    'status' => 'rejected',
                    'verified_by' => $request->user()->id, // <--- Dan di sini
                    'verified_at' => Carbon::now()
                ]);
            }
            return back()->with('error', 'Pembayaran ditolak. Jadwal dibatalkan dan slot dilepas kembali.');
        }
    }
}