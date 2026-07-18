<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking {{ $field->name }}</title>
    <!-- Gunakan Tailwind via CDN untuk testing cepat (di production, gunakan Vite bawaan Laravel) -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6 font-sans text-gray-800">

    <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6 bg-blue-600 text-white">
            <h1 class="text-3xl font-bold">{{ $field->name }}</h1>
            <p class="text-sm mt-1">Jenis: {{ $field->type }} | Harga: Rp {{ number_format($field->price_per_hour, 0, ',', '.') }} / Jam</p>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Kolom Kiri: Pilih Tanggal -->
            <div>
                <h2 class="text-xl font-semibold mb-4">1. Pilih Tanggal</h2>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Main</label>
                    <input type="date" id="select-date" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2 border" min="{{ date('Y-m-d') }}">
                </div>
                <button id="btn-check" class="w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                    Cek Jadwal Kosong
                </button>
            </div>

            <!-- Kolom Kanan: Hasil Jadwal & Form Booking -->
            <div>
                <h2 class="text-xl font-semibold mb-4">2. Pilih Jam (Slot Kosong)</h2>
                
                <div id="slots-container" class="grid grid-cols-2 gap-3 mb-4">
                    <p class="text-gray-500 text-sm col-span-2">Silakan pilih tanggal dan klik cek jadwal terlebih dahulu.</p>
                </div>

                <!-- Form untuk Submit Booking (Tersembunyi sampai jam dipilih) -->
                <form action="{{ route('booking.store') }}" method="POST" id="booking-form" class="hidden mt-6 p-4 border rounded-md bg-gray-50">
                    @csrf
                    <input type="hidden" name="field_id" value="{{ $field->id }}">
                    <input type="hidden" name="booking_date" id="input-date">
                    <input type="hidden" name="start_time" id="input-start">
                    <input type="hidden" name="end_time" id="input-end">

                    <h3 class="font-bold text-lg mb-2">Ringkasan Booking</h3>
                    <p class="text-sm">Jam: <span id="summary-time" class="font-bold text-blue-600"></span></p>
                    
                    @auth
                        <button type="submit" class="mt-4 w-full bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded">
                            Lanjut ke Pembayaran (DP)
                        </button>
                    @else
                        <div class="mt-4 p-3 bg-yellow-100 text-yellow-800 rounded-md text-sm">
                            Anda harus <a href="{{ route('login') }}" class="font-bold underline">Login</a> untuk melakukan booking.
                        </div>
                    @endauth
                </form>
            </div>
        </div>
    </div>

    <!-- Script Logika Frontend -->
    <script>
        document.getElementById('btn-check').addEventListener('click', function() {
            const date = document.getElementById('select-date').value;
            const fieldId = parseInt("{{ $field->id }}");
            const container = document.getElementById('slots-container');
            const form = document.getElementById('booking-form');

            if(!date) {
                alert('Pilih tanggal dulu bro!');
                return;
            }

            container.innerHTML = '<p class="text-gray-500 col-span-2">Mencari jadwal...</p>';
            form.classList.add('hidden'); // Sembunyikan form jika ganti tanggal

            // Tembak API yang kita buat tadi
            fetch(`/api/check-slots?field_id=${fieldId}&date=${date}`)
                .then(response => response.json())
                .then(data => {
                    container.innerHTML = '';
                    
                    if(data.available_slots.length === 0) {
                        container.innerHTML = '<p class="text-red-500 col-span-2">Maaf, full book / tidak ada jadwal kosong.</p>';
                        return;
                    }

                    // Looping data jadwal kosong dan jadikan tombol
                    data.available_slots.forEach(slot => {
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'border border-blue-500 text-blue-500 hover:bg-blue-500 hover:text-white font-semibold py-2 px-4 rounded transition-colors';
                        btn.innerText = `${slot.start_time} - ${slot.end_time}`;
                        
                        btn.onclick = function() {
                            // Saat di-klik, pindahkan data ke form input hidden
                            document.getElementById('input-date').value = date;
                            document.getElementById('input-start').value = slot.start_time;
                            document.getElementById('input-end').value = slot.end_time;
                            
                            document.getElementById('summary-time').innerText = btn.innerText;
                            
                            // Tampilkan form submit
                            form.classList.remove('hidden');

                            // Highlight tombol yang dipilih
                            document.querySelectorAll('#slots-container button').forEach(b => {
                                b.classList.remove('bg-blue-500', 'text-white');
                                b.classList.add('text-blue-500');
                            });
                            this.classList.remove('text-blue-500');
                            this.classList.add('bg-blue-500', 'text-white');
                        };

                        container.appendChild(btn);
                    });
                })
                .catch(error => {
                    console.error('Error:', error);
                    container.innerHTML = '<p class="text-red-500 col-span-2">Terjadi kesalahan sistem.</p>';
                });
        });
    </script>
</body>
</html>