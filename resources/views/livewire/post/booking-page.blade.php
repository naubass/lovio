<div class="bg-gradient-to-br from-pink-50 to-rose-100 p-8 rounded-2xl shadow-2xl space-y-8 border border-pink-200 max-w-3xl mx-auto font-[Inter]">

    <h2 class="text-2xl font-bold text-rose-600 border-b-2 border-dashed pb-3 flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-rose-500" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M8 10h.01M12 14h.01M16 10h.01M9 16h6m2 6a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        Booking Form
    </h2>

    <!-- Foto Pacar -->
    <div class="flex flex-col items-center">
        <div class="w-32 h-32 rounded-full overflow-hidden shadow-md border-4 border-rose-300">
            <img src="{{ $pacar->user->profile_photo_url }}"
                alt="{{ $pacar->name }}" class="object-cover w-full h-full">
        </div>
        <p class="mt-2 text-pink-700 font-semibold text-lg">{{ $pacar->name ?? 'Tidak ditemukan' }}</p>
    </div>

    <!-- Info Pacar -->
    <div class="bg-rose-200/30 border-l-4 border-rose-400 p-4 rounded-xl shadow-sm">
        <p class="text-sm text-rose-800 font-medium">
            💕 <span class="font-semibold">Pacar Dipilih:</span> {{ $pacar->name ?? 'Tidak ditemukan' }}
        </p>
    </div>

    <!-- Info Customer -->
    <div class="bg-indigo-100/40 border-l-4 border-indigo-400 p-4 rounded-xl shadow-sm">
        <p class="text-sm text-indigo-800 font-medium">
            🧑‍💼 <span class="font-semibold">Customer:</span> {{ $user->name ?? 'Guest' }}
        </p>
    </div>

    <!-- Form Booking -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Tanggal Booking -->
        <div>
            <label for="started_at" class="block text-sm font-semibold text-gray-700 mb-1">📅 Mulai Booking</label>
            <input type="datetime-local" wire:model.defer="started_at" id="started_at"
                class="w-full border border-rose-300 rounded-xl px-3 py-2 focus:ring-rose-400 focus:border-rose-400 text-sm bg-white/60">
            @error('started_at') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
        </div>

        <!-- Durasi -->
        <div>
            <label for="duration_in_hours" class="block text-sm font-semibold text-gray-700 mb-1">⏱️ Durasi (jam)</label>
            <input type="number" wire:model.defer="duration_in_hours" id="duration_in_hours" min="1" max="24"
                class="w-full border border-rose-300 rounded-xl px-3 py-2 focus:ring-rose-400 focus:border-rose-400 text-sm bg-white/60">
            @error('duration_in_hours') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
        </div>

        @if (!$isOnline)
   

        <!-- Input Search -->
        <div class="md:col-span-2">
            <label for="search" class="block text-sm font-semibold text-gray-700 mb-1">🔍 Cari Lokasi</label>
            <input type="text" id="search"
                class="w-full border border-rose-300 rounded-xl px-3 py-2 mb-3 text-sm bg-white/60"
                placeholder="Contoh: Jalan Sudirman, Jakarta" />
        </div>

        <!-- Map View -->
        <div class="md:col-span-2">
            <div id="map" wire:ignore style="height: 300px;" class="rounded-lg shadow mb-4 z-10"></div>
        </div>

        <!-- Koordinat -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="location_lat" class="block text-sm font-semibold text-gray-700 mb-1">🧭 Latitude</label>
                <input type="text" wire:model.defer="location_lat" id="location_lat"
                    class="w-full border border-rose-300 rounded-xl px-3 py-2 text-sm bg-white/60"
                    placeholder="-6.123456" readonly>
                @error('location_lat') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
            <div>
                <label for="location_lng" class="block text-sm font-semibold text-gray-700 mb-1">🌐 Longitude</label>
                <input type="text" wire:model.defer="location_lng" id="location_lng"
                    class="w-full border border-rose-300 rounded-xl px-3 py-2 text-sm bg-white/60"
                    placeholder="106.987654" readonly>
                @error('location_lng') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
        </div>
        @endif
    </div>

    <!-- Tombol Lanjut -->
    <div class="flex justify-end mt-4">
        <button wire:click="save"
            class="bg-rose-500 hover:bg-rose-600 text-white font-semibold py-2 px-6 rounded-xl shadow-lg transition-all duration-200 transform hover:scale-105">
            ❤️ Lanjutkan ke Review
        </button>
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
@endpush

@push('scripts')
<!-- Make sure you put this AFTER Leaflet's CSS -->
 <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
     integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
     crossorigin=""></script>
<script>
function setupLeafletMap() {
    if (window.leafletInitialized) return;
    window.leafletInitialized = true;

    const mapElement = document.getElementById('map');
    if (!mapElement) return;

    const defaultLat = -6.2;
    const defaultLng = 106.8;

    const map = L.map(mapElement).setView([defaultLat, defaultLng], 12);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let marker = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(map);

    setTimeout(() => {
        map.invalidateSize();
    }, 500);

    function updateLocation(lat, lng) {
    marker.setLatLng([lat, lng]);
    map.setView([lat, lng], 15);

    // Simpan lat lng ke Livewire
    @this.set('location_lat', lat);
    @this.set('location_lng', lng);

    // Ambil alamat dari latlng
    fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
        .then(res => res.json())
        .then(data => {
            if (data && data.display_name) {
                const address = data.display_name;
                @this.set('location_address', address);
            }
        });
    }

    map.on('click', function (e) {
        const { lat, lng } = e.latlng;
        updateLocation(lat, lng);
    });

    marker.on('dragend', function (e) {
        const { lat, lng } = e.target.getLatLng();
        updateLocation(lat, lng);
    });

    const searchInput = document.getElementById('search');
    if (searchInput) {
        searchInput.addEventListener('change', function () {
            const query = searchInput.value;
            fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}`)
                .then(res => res.json())
                .then(data => {
                    if (data && data.length > 0) {
                        const place = data[0];
                        const lat = parseFloat(place.lat);
                        const lng = parseFloat(place.lon);
                        updateLocation(lat, lng);
                    }
                });
        });
    }
}

document.addEventListener('DOMContentLoaded', () => {
    setupLeafletMap();
});
Livewire.hook('message.processed', () => {
    setupLeafletMap();
});
</script>


@endpush



