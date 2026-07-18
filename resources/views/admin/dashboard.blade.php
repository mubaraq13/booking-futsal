<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Admin - Verifikasi Pembayaran') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Notifikasi Aksi -->
            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 shadow-sm">
                    <p class="font-bold">Berhasil!</p>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 shadow-sm">
                    <p class="font-bold">Ditolak!</p>
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4">Daftar Antrean Verifikasi DP</h3>

                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border">
                            <thead class="bg-gray-100 border-b">
                                <tr>
                                    <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Pelanggan</th>
                                    <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Jadwal Booking</th>
                                    <th class="text-left py-3 px-4 uppercase font-semibold text-sm">DP (Dibayar)</th>
                                    <th class="text-center py-3 px-4 uppercase font-semibold text-sm">Bukti Transfer</th>
                                    <th class="text-center py-3 px-4 uppercase font-semibold text-sm">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-700">
                                @forelse ($pendingBookings as $booking)
                                    <tr class="border-b hover:bg-gray-50">
                                        <!-- Data Pelanggan -->
                                        <td class="text-left py-3 px-4">
                                            <strong>{{ $booking->user->name }}</strong><br>
                                            <span class="text-xs text-gray-500">{{ $booking->user->phone }}</span>
                                        </td>
                                        
                                        <!-- Data Jadwal -->
                                        <td class="text-left py-3 px-4">
                                            {{ $booking->field->name }}<br>
                                            <span class="text-sm font-semibold text-blue-600">
                                                {{ $booking->booking_date }} ({{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }})
                                            </span>
                                        </td>
                                        
                                        <!-- Nominal DP -->
                                        <td class="text-left py-3 px-4 font-mono text-sm">
                                            @php
                                                $dpPayment = $booking->payments->where('payment_type', 'dp')->first();
                                            @endphp
                                            Rp {{ number_format($dpPayment ? $dpPayment->amount : 0, 0, ',', '.') }}
                                        </td>
                                        
                                        <!-- Link Foto Bukti -->
                                        <td class="text-center py-3 px-4">
                                            @if($dpPayment && $dpPayment->proof_image)
                                                <a href="{{ asset('storage/' . $dpPayment->proof_image) }}" target="_blank" class="text-blue-500 underline text-sm hover:text-blue-700">
                                                    Lihat Foto
                                                </a>
                                            @else
                                                <span class="text-red-500 text-sm">Tidak ada</span>
                                            @endif
                                        </td>
                                        
                                        <!-- Tombol Aksi (Approve / Reject) -->
                                        <td class="text-center py-3 px-4 space-x-2">
                                            <form action="{{ route('admin.booking.verify', $booking->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin menyetujui DP ini? Jadwal akan dikunci.');">
                                                @csrf
                                                <input type="hidden" name="action" value="approve">
                                                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-bold py-1 px-3 rounded text-sm">Setujui</button>
                                            </form>

                                            <form action="{{ route('admin.booking.verify', $booking->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Tolak pembayaran ini? Jadwal akan dibatalkan dan slot dilepas kembali.');">
                                                @csrf
                                                <input type="hidden" name="action" value="reject">
                                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold py-1 px-3 rounded text-sm">Tolak</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-6 text-gray-500 font-medium">Hore! Antrean kosong. Belum ada booking baru yang perlu diverifikasi.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>