<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Pembayaran DP</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6 font-sans text-gray-800">

    <div class="max-w-xl mx-auto bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6 bg-green-600 text-white">
            <h1 class="text-2xl font-bold">Pembayaran DP Booking</h1>
            <p class="text-sm mt-1">Selesaikan pembayaran agar jadwal Anda tidak diambil orang lain.</p>
        </div>

        <div class="p-6">
            <!-- Ringkasan Pesanan -->
            <div class="bg-gray-50 p-4 rounded-md border mb-6">
                <h3 class="font-bold text-lg mb-2">Ringkasan Pesanan</h3>
                <ul class="text-sm space-y-1">
                    <li><strong>Lapangan:</strong> {{ $booking->field->name }}</li>
                    <li><strong>Tanggal:</strong> {{ $booking->booking_date }}</li>
                    <li><strong>Jam:</strong> {{ $booking->start_time }} - {{ $booking->end_time }}</li>
                    <li><strong>Total Harga:</strong> Rp {{ number_format($booking->total_price, 0, ',', '.') }}</li>
                    <li class="text-green-600 text-lg mt-2 pt-2 border-t">
                        <strong>Wajib DP (50%): Rp {{ number_format($booking->total_price / 2, 0, ',', '.') }}</strong>
                    </li>
                </ul>
            </div>

            <!-- Info Rekening -->
            <div class="mb-6">
                <p class="text-sm mb-2">Silakan transfer DP ke rekening berikut:</p>
                <div class="p-3 border rounded-md bg-blue-50 font-mono text-blue-800 font-bold">
                    BCA: 1234567890 a/n Futsal Owner
                </div>
            </div>

            <!-- Form Upload -->
            <form action="{{ route('booking.process_payment', $booking->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Upload Bukti Transfer</label>
                    <input type="file" name="proof_image" accept="image/*" required class="w-full border-gray-300 rounded-md shadow-sm p-2 border">
                    @error('proof_image')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <button type="submit" class="w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                    Kirim Bukti Pembayaran
                </button>
            </form>
        </div>
    </div>

</body>
</html>