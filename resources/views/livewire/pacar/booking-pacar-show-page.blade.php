<div class="p-6">
    <h2 class="text-3xl font-bold text-gray-800 mb-8">Detail Booking</h2>

    <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-200 grid grid-cols-1 lg:grid-cols-2 gap-8">
        {{-- Kolom Kiri --}}
        <div class="space-y-6">
            {{-- Informasi Customer --}}
            <div class="space-y-2">
                <h3 class="text-lg font-semibold text-gray-700">👤 Customer</h3>
                <div class="flex items-center gap-4">
                    <img src="{{ $booking->user->profile_photo_url ?? asset('images/default-avatar.png') }}"
                         class="w-16 h-16 rounded-full object-cover shadow">
                    <div>
                        <p class="text-base font-semibold text-gray-900">{{ $booking->user->name }}</p>
                        <p class="text-sm text-gray-500">{{ $booking->user->email }}</p>
                    </div>
                </div>
            </div>

            {{-- Waktu Booking --}}
            <div class="space-y-1">
                <h3 class="text-lg font-semibold text-gray-700">⏰ Waktu Booking</h3>
                <p class="text-sm text-gray-800">
                    <span class="font-medium">
                        {{ \Carbon\Carbon::parse($started_at)->format('d M Y H:i') }}
                    </span>
                    –
                    <span class="font-medium">
                        {{ \Carbon\Carbon::parse($ended_at)->format('H:i') }}
                    </span>
                </p>
                <p class="text-sm text-gray-500">Durasi: {{ $duration }} jam</p>
            </div>

            {{-- Status --}}
            <div>
                <h3 class="text-lg font-semibold text-gray-700">📌 Status</h3>
                @php
                    $statusColor = match($status) {
                        'pending' => 'bg-yellow-100 text-yellow-800',
                        'approve' => 'bg-green-100 text-green-800',
                        'rejected' => 'bg-red-100 text-red-800',
                        'completed' => 'bg-pink-500 text-pink-100',
                        'cancelled' => 'bg-gray-100 text-gray-800',
                        default => 'bg-gray-100 text-gray-800',
                    };
                @endphp
                <span class="inline-block mt-1 px-3 py-1 rounded-full text-sm font-semibold shadow {{ $statusColor }}">
                    {{ ucfirst($status) }}
                </span>
            </div>

            {{-- Paket --}}
            <div>
                <h3 class="text-lg font-semibold text-gray-700">🎁 Paket</h3>
                <p class="text-sm font-medium text-gray-800">{{ $booking->pricing->name }}</p>
            </div>
        </div>

        {{-- Kolom Kanan --}}
        <div class="space-y-6">
            {{-- Lokasi --}}
            <div>
                <h3 class="text-lg font-semibold text-gray-700">📍 Lokasi</h3>
                <p class="text-sm text-gray-700 mb-2">{{ $location }}</p>
                <div id="map-{{ $booking->id }}" class="w-full h-64 rounded-xl shadow border" wire:ignore></div>
            </div>

            {{-- Total Harga --}}
            <div>
                <h3 class="text-lg font-semibold text-gray-700">💰 Total Harga</h3>
                <p class="text-2xl text-rose-600 font-extrabold">
                    Rp {{ number_format($total_harga, 0, ',', '.') }}
                </p>
            </div>
        </div>
    </div>

    {{-- Tombol Aksi --}}
    <div class="mt-8 flex justify-end">
        <a href="{{ route('pacar.booking.index') }}"
           class="inline-flex items-center bg-pink-600 hover:bg-pink-700 text-white text-sm font-semibold px-5 py-2 rounded-lg shadow transition">
           ← Kembali ke Daftar Booking
        </a>
    </div>
</div>


@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    function renderLeafletMap(bookingId, lat, lng) {
        const mapElement = document.getElementById('map-' + bookingId);
        if (!mapElement) return;

        // Jika sudah diinisialisasi, skip
        if (mapElement.dataset.initialized) return;

        const map = L.map(mapElement).setView([lat, lng], 15);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        L.marker([lat, lng]).addTo(map)
            .bindPopup('Lokasi Booking')
            .openPopup();

        // Tandai sebagai sudah di-inisialisasi
        mapElement.dataset.initialized = "true";

        // Paksa layout map untuk muncul tile-nya
        setTimeout(() => {
            map.invalidateSize();
        }, 300);
    }

    // Jalankan saat pertama load
    document.addEventListener('DOMContentLoaded', () => {
        const bookingId = @json($booking->id);
        const lat = @json($lat ?? 0);
        const lng = @json($lng ?? 0);
        renderLeafletMap(bookingId, lat, lng);
    });

    // Jalankan ulang setiap kali Livewire ganti page/component
    Livewire.hook('message.processed', () => {
        const bookingId = @json($booking->id);
        const lat = @json($lat ?? 0);
        const lng = @json($lng ?? 0);
        renderLeafletMap(bookingId, lat, lng);
    });
</script>
@endpush
