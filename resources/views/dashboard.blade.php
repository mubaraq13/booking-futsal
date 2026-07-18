<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Pelanggan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Area Flash Message (Notifikasi Sukses/Error) -->
            @if (session('status'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 shadow-sm" role="alert">
                    <p class="font-bold">Berhasil!</p>
                    <p>{{ session('status') }}</p>
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 shadow-sm" role="alert">
                    <p class="font-bold">Oops!</p>
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold">Riwayat Booking Saya</h3>
                        <!-- Tombol untuk test booking lagi -->
                        <a href="{{ url('/field/1') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">
                            + Booking Lapangan Baru
                        </a>
                    </div>

                    <!-- Tabel Riwayat Booking -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border">
                            <thead class="bg-gray-100 border-b">
                                <tr>
                                    <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Tanggal Main</th>
                                    <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Lapangan</th>
                                    <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Jam</th>
                                    <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Total Harga</th>
                                    <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Status Bayar</th>
                                    <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Status Booking</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-700">
                                @forelse ($bookings as $booking)
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="text-left py-3 px-4">{{ $booking->booking_date }}</td>
                                        <td class="text-left py-3 px-4">{{ $booking->field->name }}</td>
                                        <td class="text-left py-3 px-4">{{ $booking->start_time }} - {{ $booking->end_time }}</td>
                                        <td class="text-left py-3 px-4">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                        <td class="text-left py-3 px-4">
                                            @if($booking->payment_status == 'unpaid')
                                                <span class="bg-red-200 text-red-700 py-1 px-2 rounded text-xs">Belum DP</span>
                                            @elseif($booking->payment_status == 'partial')
                                                <span class="bg-yellow-200 text-yellow-700 py-1 px-2 rounded text-xs">Sudah DP</span>
                                            @else
                                                <span class="bg-green-200 text-green-700 py-1 px-2 rounded text-xs">Lunas</span>
                                            @endif
                                        </td>
                                        <td class="text-left py-3 px-4">
                                            @if($booking->status == 'pending')
                                                <span class="text-orange-500 font-bold uppercase text-xs">Pending Verifikasi</span>
                                            @elseif($booking->status == 'confirmed')
                                                <span class="text-green-500 font-bold uppercase text-xs">Dikonfirmasi</span>
                                            @else
                                                <span class="text-gray-500 font-bold uppercase text-xs">{{ $booking->status }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-6 text-gray-500">Anda belum memiliki riwayat booking.</td>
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