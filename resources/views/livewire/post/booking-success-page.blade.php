<div class="min-h-screen flex items-center justify-center bg-pink-50 px-4 py-16">
    <div class="bg-white shadow-xl rounded-2xl p-10 max-w-xl w-full text-center space-y-4">
        <div class="text-green-500">
            <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M9 12l2 2 4-4m5 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        <h2 class="text-2xl font-bold text-gray-800">Booking Berhasil!</h2>

        <p class="text-sm text-gray-600">Terima kasih {{ $booking->user->name }} telah booking!</p>

        <div class="text-left text-sm mt-6 space-y-2">
            <p><span class="font-semibold">Paket:</span> {{ $booking->pricing->name }}</p>
            <p><span class="font-semibold">Pacar:</span> {{ $booking->pacar->name }}</p>
            <p><span class="font-semibold">Tanggal Booking:</span> {{ \Carbon\Carbon::parse($booking->started_at)->format('d M Y H:i') }}</p>
            <p><span class="font-semibold">Durasi:</span> {{ $booking->duration_in_hours }} jam</p>
            <p><span class="font-semibold">Alamat:</span> {{ $booking->location_address }}</p>
            <p><span class="font-semibold">Total Harga:</span>
                Rp{{ number_format($booking->pricing->price, 0, ',', '.') }}
            </p>
        </div>

        <a href="{{ route('dashboard') }}"
           class="mt-6 inline-block bg-pink-600 hover:bg-pink-700 text-white px-6 py-2 rounded-lg font-semibold transition">
            Kembali ke Dashboard
        </a>
    </div>
</div>
