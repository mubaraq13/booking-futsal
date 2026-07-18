<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Models\Booking;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OwnerController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    // Ambil data booking milik user yang sedang login menggunakan object request
    $bookings = Booking::with('field')
                ->where('user_id', request()->user()->id) 
                ->orderBy('created_at', 'desc')
                ->get();
                
    return view('dashboard', compact('bookings'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');    
});

Route::get('/api/check-slots', [BookingController::class, 'getAvailableSlots'])->name('api.check.slots');
// Route untuk melihat halaman booking lapangan
Route::get('/field/{id}', [BookingController::class, 'showField'])->name('field.show');

// Protected routes yang membutuhkan login
Route::middleware('auth')->group(function () {
    // Route untuk menyimpan booking baru
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    // Halaman form upload DP
    Route::get('/booking/{id}/payment', [BookingController::class, 'payment'])->name('booking.payment');
    // Proses submit gambar DP
    Route::post('/booking/{id}/payment', [BookingController::class, 'processPayment'])->name('booking.process_payment');
});

// Route Khusus Admin (Dilindungi Middleware Spatie)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Halaman Dashboard Admin
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    
    // Proses Submit Verifikasi DP
    Route::post('/booking/{id}/verify', [AdminController::class, 'verifyPayment'])->name('booking.verify');
});

Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [OwnerController::class, 'index'])->name('dashboard');
});

require __DIR__.'/auth.php';
