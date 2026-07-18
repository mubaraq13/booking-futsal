<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Owner - Laporan Bisnis') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Kartu Total Pemasukan -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 border-l-4 border-green-500">
                <div class="p-6 text-gray-900 flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 uppercase font-bold">Total Pemasukan (Booking Sukses)</p>
                        <h3 class="text-3xl font-bold text-green-600">Rp {{ number_format($totalIncome, 0, ',', '.') }}</h3>
                    </div>
                    <div class="text-green-200">
                        <!-- Icon Dolar/Uang sederhana pakai SVG -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Tabel Okupansi Lapangan -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4">Laporan Okupansi Lapangan</h3>

                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border">
                            <thead class="bg-gray-100 border-b">
                                <tr>
                                    <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Nama Lapangan</th>
                                    <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Tipe</th>
                                    <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Harga / Jam</th>
                                    <th class="text-center py-3 px-4 uppercase font-semibold text-sm">Total Disewa (Kali)</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-700">
                                @forelse ($mostBookedFields as $field)
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="text-left py-3 px-4 font-bold">{{ $field->name }}</td>
                                        <td class="text-left py-3 px-4">{{ $field->type }}</td>
                                        <td class="text-left py-3 px-4">Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}</td>
                                        <td class="text-center py-3 px-4 text-blue-600 font-bold text-lg">
                                            {{ $field->bookings_count }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-6 text-gray-500">Belum ada data lapangan atau belum ada booking sama sekali.</td>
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