<div class="bg-gradient-to-br from-rose-50 to-pink-100 p-8 rounded-2xl shadow-xl space-y-8 border border-rose-200 max-w-3xl mx-auto font-[Inter]">

    <h2 class="text-2xl font-bold text-rose-600 border-b-2 border-dashed pb-3 flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-rose-500" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M8 10h.01M12 14h.01M16 10h.01M9 16h6m2 6a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        Review Booking
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-gray-800">
        <!-- Nama Customer -->
        <div>
            <p class="font-semibold text-gray-700">🧑 Nama Customer:</p>
            <p>{{ Auth::user()->name }}</p>
        </div>

        <!-- Paket -->
        <div>
            <p class="font-semibold text-gray-700">🎁 Paket yang Dipilih:</p>
            <p>{{ $pricing->name }}</p>
        </div>

        <!-- Harga Paket -->
        <div>
            <p class="font-semibold text-gray-700">💸 Harga Paket:</p>
            <p>Rp {{ number_format($pricing->price, 0, ',', '.') }}</p>
        </div>

        <!-- Pacar -->
        <div>
            <p class="font-semibold text-gray-700">💖 Pacar yang Dipilih:</p>
            <p>{{ $pacar->name }}</p>
        </div>

        <!-- Tanggal -->
        <div>
            <p class="font-semibold text-gray-700">📅 Tanggal Booking:</p>
            <p>
                {{ \Carbon\Carbon::parse($started_at)->format('Y-m-d H:i') }} →
                {{ \Carbon\Carbon::parse($ended_at)->format('Y-m-d H:i') }}
            </p>
        </div>

        <!-- Durasi -->
        <div>
            <p class="font-semibold text-gray-700">⏱️ Durasi:</p>
            <p>{{ $duration_in_hours }} jam</p>
        </div>

        <!-- Alamat -->
        <div class="md:col-span-2">
            <p class="font-semibold text-gray-700">📍 Alamat:</p>
            <p>{{ $location_address }}</p>
        </div>

        <!-- Total -->
        <div class="md:col-span-2 mt-4">
            <p class="font-semibold text-gray-700">💰 Total Bayar:</p>
            <p class="text-2xl text-rose-600 font-extrabold">
                Rp {{ number_format($total_amount, 0, ',', '.') }}
            </p>
        </div>
    </div>

    <div class="flex justify-between items-center pt-6 border-t border-rose-200">
        <a href="{{ route('dashboard') }}"
            class="text-sm text-gray-500 underline hover:text-gray-700 transition">← Kembali</a>

        <button wire:click="confirmBooking"
            class="bg-rose-500 hover:bg-rose-600 text-white font-semibold py-2 px-6 rounded-xl shadow-lg transition-all transform hover:scale-105">
            ✅ Konfirmasi & Booking
        </button>
    </div>
</div>
