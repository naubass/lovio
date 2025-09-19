<div class="max-w-5xl mx-auto p-6 bg-white rounded-2xl shadow-xl border border-gray-200 font-[Inter] space-y-6">

    <!-- Judul -->
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-2xl font-bold text-gray-800">🛒 Konfirmasi Checkout</h2>
        <span class="text-sm text-gray-500">#BookingPreview</span>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
        <!-- Kolom Kiri: Info Pacar & Paket -->
        <div class="space-y-4">
            <!-- Pacar -->
            <div class="flex items-center gap-4">
                <div class="w-20 h-20 rounded-xl overflow-hidden border-4 border-pink-300 shadow-md">
                    <img src="{{ $pacar->user->profile_photo_url }}" class="w-full h-full object-cover" alt="{{ $pacar->name }}" />
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-800">{{ $pacar->name }}</h3>
                    <p class="text-sm text-gray-600">Harga Per-jam: Rp.{{ number_format($pacar->harga_per_jam, 0, ',', '.') }}</p>
                </div>
            </div>

            <!-- Paket -->
            <div class="bg-pink-50 p-4 rounded-xl border border-pink-200 shadow-sm">
                <h4 class="font-semibold text-rose-600 text-sm mb-1">🧾 Detail Paket</h4>
                <p class="text-sm text-gray-700"><strong>Nama Paket:</strong> {{ $pricing->name }}</p>
                <p class="text-sm text-gray-700"><strong>Harga:</strong> Rp.{{ number_format($pricing->price, 0, ',', '.') }}</p>
                <p class="text-sm text-gray-700"><strong>Durasi:</strong> {{ $checkoutData['duration_in_hours'] }} jam</p>
            </div>
        </div>

        <!-- Kolom Kanan: Info Booking -->
        <div class="space-y-4">
            <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 shadow-sm space-y-2">
                <h4 class="font-semibold text-rose-600 text-sm mb-1">📆 Waktu & Lokasi</h4>
                <p class="text-sm text-gray-700"><strong>Mulai:</strong> {{ \Carbon\Carbon::parse($checkoutData['started_at'])->format('d M Y, H:i') }} - {{ \Carbon\Carbon::parse($checkoutData['ended_at'])->format('H:i') }}</p>
                <p class="text-sm text-gray-700"><strong>Alamat:</strong> {{ $checkoutData['location_address'] ?? '-' }}</p>
                <p class="text-sm text-gray-700"><strong>Koordinat:</strong> 
                    <span class="text-gray-600">Lat: {{ $checkoutData['location_lat'] ?? '-' }}</span>,
                    <span class="text-gray-600">Lng: {{ $checkoutData['location_lng'] ?? '-' }}</span>
                </p>
            </div>

            <!-- Estimasi Total -->
            <div class="flex items-center justify-between px-4 py-3 bg-white rounded-xl border border-gray-200 shadow-inner">
                <span class="text-gray-700 font-medium">Total Bayar:</span>
                <span class="text-lg font-bold text-rose-600">Rp{{ number_format($total_bayar, 0, ',', '.') }}</span>
            </div>
        </div> 
    </div>

    <!-- Tombol Checkout -->
    <div class="pt-4 border-t border-dashed text-right">
        <button 
            wire:click="initPayment"
            class="inline-flex items-center gap-3 px-6 py-3 bg-gradient-to-r from-rose-500 to-pink-500 text-white font-bold text-lg rounded-xl shadow-lg hover:from-rose-600 hover:to-pink-600 transform hover:scale-105 transition duration-200"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a4 4 0 00-8 0v2H5v10h14V9h-2z" />
            </svg>
            Bayar Sekarang
        </button>
    </div>
</div>

@push('scripts')
    <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.clientKey') }}"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        window.Livewire.on('payWithMidtrans', function ({ token }) {
            snap.pay(token, {
                onSuccess: function(result) {
                    window.location.href = "{{ route('dashboard.checkout.success') }}";
                },
                onPending: function(result) {
                    window.location.href = "{{ route('dashboard.checkout.success') }}";
                },
                onClose: function() {
                    alert("Transaksi dibatalkan.");
                }
            });
        });
    });
</script>
@endpush

