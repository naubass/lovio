<div class="max-w-4xl mx-auto p-6 bg-white rounded-2xl shadow-lg border border-gray-200 font-[Inter] space-y-6">
    <h2 class="text-2xl font-bold text-rose-600 flex items-center gap-2">
        Detail Transaksi
        <span class="text-sm text-gray-500">#{{ $kodeBooking }}</span>
    </h2>

    <!-- Info Transaksi -->
    <div class="grid md:grid-cols-2 gap-6">
        <!-- Kolom Kiri -->
        <div class="space-y-4">
            <div class="bg-gray-50 p-4 rounded-xl border text-sm">
                <h4 class="font-semibold text-rose-600 mb-2">📋 Info Transaksi</h4>
                <p><strong>Total Bayar:</strong> Rp{{ number_format($total_amount, 0, ',', '.') }}</p>
                <p><strong>Metode:</strong> {{ ucfirst($payment_type) ?? '-' }}</p>
                <p><strong>Status:</strong> 
                    @if($is_paid)
                        <span class="text-green-600 font-medium">Lunas</span>
                    @else
                        <span class="text-yellow-600 font-medium">Belum Dibayar</span>
                    @endif
                </p>
                <p><strong>Dibayar pada:</strong> {{ $paid_at ? \Carbon\Carbon::parse($paid_at)->format('d M Y H:i') : '-' }}</p>
            </div>

            @if ($proof)
                <div class="bg-gray-50 p-4 rounded-xl border text-sm">
                    <h4 class="font-semibold text-rose-600 mb-2">🧾 Bukti Pembayaran</h4>
                    <img src="{{ asset('storage/' . $proof) }}" class="rounded-lg border shadow" alt="Bukti pembayaran">
                </div>
            @endif
        </div>

        <!-- Kolom Kanan -->
        <div class="space-y-4">
            @php
                $pacar = $transaction->booking->pacar;
                $pricing = $transaction->booking->pricing;
                $booking = $transaction->booking;
            @endphp

            <div class="bg-gray-50 p-4 rounded-xl border text-sm">
                <h4 class="font-semibold text-rose-600 mb-2">💑 Info Booking</h4>
                <p><strong>Pacar:</strong> {{ $pacar->name }}</p>
                <p><strong>Paket:</strong> {{ $pricing->name }}</p>
                <p><strong>Harga:</strong> Rp{{ number_format($pricing->price, 0, ',', '.') }}</p>
                <p><strong>Durasi:</strong> {{ $booking->duration_in_hours }} jam</p>
                <p><strong>Mulai:</strong> {{ \Carbon\Carbon::parse($booking->started_at)->format('d M Y H:i') }}</p>
                <p><strong>Selesai:</strong> {{ \Carbon\Carbon::parse($booking->ended_at)->format('d M Y H:i') }}</p>
                <p><strong>Lokasi:</strong> {{ $booking->location_address ?? '-' }}</p>
            </div>

            <!-- Foto Pacar -->
            <div class="flex items-center gap-4 mt-4">
                <div class="w-20 h-20 rounded-xl overflow-hidden border-4 border-pink-300 shadow-md">
                    <img src="{{ $pacar->user->profile_photo_url }}" alt="{{ $pacar->name }}" class="w-full h-full object-cover">
                </div>
                <div>
                    <p class="text-gray-800 font-semibold">{{ $pacar->name }}</p>
                    <p class="text-xs text-gray-500">Pacar Virtual</p>
                </div>
            </div>
        </div>
    </div>

    <div class="text-right pt-4 border-t">
        <a href="{{ route('dashboard.transaction') }}"
           class="inline-flex items-center gap-2 text-sm text-rose-600 hover:underline">
            ⬅️ Kembali ke Daftar Transaksi
        </a>
    </div>
</div>
