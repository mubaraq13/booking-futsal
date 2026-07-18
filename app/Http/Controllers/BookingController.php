<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Field;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Models\Payment;

class BookingController extends Controller
{
    /**
     * Menampilkan halaman detail lapangan dan form kalender booking
     */
    public function showField(string $id)
    {
        $field = Field::findOrFail($id);
        return view('booking.show', compact('field'));
    }

    /**
     * Mengambil slot waktu yang tersedia untuk lapangan dan tanggal tertentu.
     */
    public function getAvailableSlots(Request $request)
    {
        $request->validate([
            'field_id' => 'required|exists:fields,id',
            'date' => 'required|date|after_or_equal:today',
        ]);

        $fieldId = $request->field_id;
        $date = $request->date;

        // Asumsi jam operasional lapangan (Kita set default jam 08:00 sampai 23:00 untuk MVP)
        $openTime = 8;
        $closeTime = 23;

        // Ambil semua booking di lapangan dan tanggal tersebut yang BUKAN cancelled/completed
        $existingBookings = Booking::where('field_id', $fieldId)
            ->whereDate('booking_date', $date)
            ->whereIn('status', ['pending', 'confirmed'])
            ->get(['start_time', 'end_time']);

        $availableSlots = [];

        // Loop per jam untuk membuat slot
        for ($hour = $openTime; $hour < $closeTime; $hour++) {
            $slotStart = sprintf('%02d:00:00', $hour);
            $slotEnd = sprintf('%02d:00:00', $hour + 1);
            $isBooked = false;

            // Cek apakah slot ini beririsan dengan booking yang sudah ada
            foreach ($existingBookings as $booking) {
                if (
                    ($slotStart >= $booking->start_time && $slotStart < $booking->end_time) ||
                    ($slotEnd > $booking->start_time && $slotEnd <= $booking->end_time) ||
                    ($slotStart <= $booking->start_time && $slotEnd >= $booking->end_time)
                ) {
                    $isBooked = true;
                    break;
                }
            }

            // Jika tidak di-booking, masukkan ke array availableSlots
            if (!$isBooked) {
                $availableSlots[] = [
                    'start_time' => sprintf('%02d:00', $hour),
                    'end_time' => sprintf('%02d:00', $hour + 1),
                ];
            }
        }

        return response()->json([
            'date' => $date,
            'field_id' => $fieldId,
            'available_slots' => $availableSlots
        ]);
    }

    /**
     * Mengeksekusi booking baru dari user
     */
    public function store(Request $request)
    {
        $request->validate([
            'field_id' => 'required|exists:fields,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        // Gunakan DB Transaction untuk mencegah Race Condition (Double Booking)
        return DB::transaction(function () use ($request) {
            
            // 1. Cek ulang ketersediaan (Locking secara logis)
            $isOverlap = Booking::where('field_id', $request->field_id)
                ->where('booking_date', $request->booking_date)
                ->whereIn('status', ['pending', 'confirmed'])
                ->where(function ($query) use ($request) {
                    $query->where(function ($q) use ($request) {
                        $q->where('start_time', '>=', $request->start_time)
                          ->where('start_time', '<', $request->end_time);
                    })->orWhere(function ($q) use ($request) {
                        $q->where('end_time', '>', $request->start_time)
                          ->where('end_time', '<=', $request->end_time);
                    })->orWhere(function ($q) use ($request) {
                        $q->where('start_time', '<=', $request->start_time)
                          ->where('end_time', '>=', $request->end_time);
                    });
                })->exists();

            if ($isOverlap) {
                throw ValidationException::withMessages([
                    'time' => 'Maaf, jadwal ini baru saja dibooking oleh orang lain.',
                ]);
            }

            // 2. Hitung Total Harga
            $field = Field::find($request->field_id);
            $startTime = Carbon::parse($request->start_time);
            $endTime = Carbon::parse($request->end_time);
            $hours = $endTime->diffInHours($startTime);
            $totalPrice = $hours * $field->price_per_hour;

            // 3. Simpan Booking dengan status pending menunggu DP
            $booking = Booking::create([
                'user_id' => Auth::id(),
                'field_id' => $request->field_id,
                'booking_date' => $request->booking_date,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'total_price' => $totalPrice,
                'payment_status' => 'unpaid',
                'status' => 'pending',
                'created_by' => 'user',
            ]);

            // Redirect ke halaman pembayaran 
            return redirect()->route('booking.payment', $booking->id)
                             ->with('success', 'Jadwal berhasil diamankan! Silakan upload bukti DP.');
        });
    }

    /**
     * Menampilkan halaman upload bukti DP
     */
    public function payment(string $id)
    {
        // Pastikan user hanya bisa melihat booking miliknya sendiri
        $booking = Booking::with('field')->where('user_id', Auth::id())->findOrFail($id);

        // Proteksi: Kalau statusnya bukan unpaid, kembalikan ke dashboard
        if ($booking->payment_status !== 'unpaid') {
            return redirect()->route('dashboard')->with('error', 'Booking ini sudah diproses.');
        }

        return view('booking.payment', compact('booking'));
    }

    /**
     * Memproses upload bukti transfer DP
     */
    public function processPayment(Request $request, string $id)
    {
        $request->validate([
            'proof_image' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Maksimal 2MB
        ]);

        $booking = Booking::where('user_id', Auth::id())->findOrFail($id);

        if ($request->hasFile('proof_image')) {
            // Simpan gambar ke folder storage/app/public/payments
            $imagePath = $request->file('proof_image')->store('payments', 'public');

            // Hitung nilai DP (Asumsi: DP 50% dari total harga)
            $dpAmount = $booking->total_price / 2;

            // Simpan ke tabel payments sesuai desain ERD kita
            Payment::create([
                'booking_id' => $booking->id,
                'amount' => $dpAmount,
                'payment_type' => 'dp',
                'method' => 'transfer',
                'proof_image' => $imagePath,
                'status' => 'pending', 
            ]);

            // Update status booking
            $booking->update([
                'payment_status' => 'partial', // Tandai bahwa sudah bayar sebagian (DP)
            ]);

            return redirect()->route('dashboard')->with('status', 'Bukti DP berhasil diupload! Menunggu konfirmasi Admin.');
        }

        return back()->with('error', 'Gagal upload gambar.');
    }
}