<div class="min-h-screen bg-gradient-to-br from-white via-pink-50 to-rose-100 flex flex-col justify-center items-center px-4 py-20">
    <div class="bg-white rounded-3xl shadow-2xl p-10 max-w-2xl w-full border border-rose-200 space-y-8">
        
        {{-- Ikon Sukses --}}
        <div class="flex justify-center">
            <div class="bg-green-100 rounded-full p-4">
                <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M9 12l2 2 4-4M7 12a5 5 0 1010 0 5 5 0 00-10 0z"/>
                </svg>
            </div>
        </div>

        {{-- Pesan Utama --}}
        <div class="text-center space-y-2">
            <h1 class="text-3xl font-extrabold text-rose-600">Pembayaran Berhasil 🎉</h1>
            <p class="text-gray-600 text-base">Terima kasih! Pembayaranmu telah diproses. Berikut adalah ringkasan pemesanan kamu:</p>
        </div>

        {{-- Rincian Booking --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-gray-50 border border-gray-200 rounded-xl p-6 shadow-inner">
            <div class="space-y-2">
                <p><span class="font-medium text-gray-700">Kode Booking:</span> <span class="text-rose-600 font-bold">{{ $kode_booking }}</span></p>
                <p><span class="font-medium text-gray-700">Nama Pacar:</span> {{ $pacar }}</p>
                <p><span class="font-medium text-gray-700">Paket:</span> {{ $package }}</p>
                <p><span class="font-medium text-gray-700">Harga:</span> Rp{{ number_format($pricing, 0, ',', '.') }}</p>
            </div>
            <div class="space-y-2">
                <p><span class="font-medium text-gray-700">Lokasi:</span> {{ $location }}</p>
                <p><span class="font-medium text-gray-700">Tanggal Mulai:</span> {{ \Carbon\Carbon::parse($booking->started_at)->format('d M Y H:i') }}</p>
                <p><span class="font-medium text-gray-700">Tanggal Selesai:</span> {{ \Carbon\Carbon::parse($booking->ended_at)->format('d M Y H:i') }}</p>
            </div>
        </div>

        {{-- Tombol Jadwal --}}
        <div class="text-center">
            <a href="{{ route('dashboard.schedule') }}"
               class="inline-flex items-center gap-2 px-6 py-3 bg-rose-500 hover:bg-rose-600 text-white font-semibold rounded-xl shadow-md transition hover:scale-105">
                Lihat Jadwal Kamu
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </a>
        </div>
    </div>
</div>
