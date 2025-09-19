<div class="max-w-4xl mx-auto mt-10 p-6 bg-white border border-gray-300 rounded-2xl shadow-md font-sans">

    {{-- Header --}}
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">🎫 Dating Schedule</h1>
            <p class="text-sm text-gray-500">Detail reservasi kencan kamu</p>
        </div>
        <a href="{{ route('dashboard.schedule') }}"
           class="text-sm bg-rose-500 hover:bg-rose-600 text-white px-4 py-2 rounded-lg transition font-semibold shadow">
            ← Kembali ke Jadwal
        </a>
    </div>

    {{-- Tiket Card --}}
    <div class="border border-gray-200 rounded-xl overflow-hidden shadow-sm bg-gradient-to-br from-white to-gray-50">
        <div class="flex justify-between items-center px-6 py-4 bg-gray-100 border-b">
            <div class="text-gray-600 text-sm">Kode Transaksi:</div>
            <div class="font-semibold text-gray-900">{{ $kode_booking }}</div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 px-6 py-6">
            <div class="flex items-center gap-4">
                <img src="{{ $booking->pacar->user->profile_photo_url }}"
                    alt="{{ $booking->pacar->user->name }}" 
                    class="w-16 h-16 rounded-full object-cover border-2 border-rose-400 shadow-sm" />

                <div>
                    <h3 class="text-gray-700 font-medium">Pacar Kamu</h3>
                    <p class="text-lg font-bold text-rose-600">{{ $booking->pacar->name }}</p>
                </div>
            </div>

           @if(!$isOnline)
                <div>
                    <h3 class="text-gray-700 font-medium">📍 Lokasi Kencan</h3>
                    <p class="text-sm text-gray-800">{{ $location }}</p>
                </div>
            @else
                <div>
                    <h3 class="text-gray-700 font-medium">💬 Chat Sekarang</h3>

                    @if ($status === 'in_proggress')
                        <a href="{{ route('chat.room', $chatSession) }}"
                        class="inline-block mt-2 bg-rose-500 hover:bg-rose-600 text-white text-sm px-4 py-2 rounded-lg font-semibold shadow transition">
                            💬 Masuk ke Halaman Chat
                        </a>
                    @elseif ($status === 'upcoming')
                        <button disabled
                            class="inline-block mt-2 bg-gray-300 text-gray-600 text-sm px-4 py-2 rounded-lg font-semibold shadow cursor-not-allowed">
                            🔒 Chat hanya bisa dibuka saat jadwal dimulai
                        </button>
                    @elseif ($status === 'completed')
                        <div class="mt-2 text-sm text-green-600 font-medium">✅ Kencan telah selesai. Terima kasih.</div>
                    @elseif ($status === 'cancelled')
                        <div class="mt-2 text-sm text-red-500 font-medium">❌ Jadwal telah dibatalkan. Chat tidak tersedia.</div>
                    @endif
                </div>
            @endif

            <div>
                <h3 class="text-gray-700 font-medium">🕒 Waktu Mulai</h3>
                <p class="text-sm">{{ \Carbon\Carbon::parse($started_at)->translatedFormat('d F Y H:i') }}</p>
            </div>

            <div>
                <h3 class="text-gray-700 font-medium">🕓 Waktu Selesai</h3>
                <p class="text-sm">{{ \Carbon\Carbon::parse($ended_at)->translatedFormat('d F Y H:i') }}</p>
            </div>

            <div>
                <h3 class="text-gray-700 font-medium">📌 Status</h3>
                <span class="text-sm font-semibold text-rose-600">{{ ucfirst($status) }}</span>
            </div>

            <div>
                <h3 class="text-gray-700 font-medium mb-1">⏳ Countdown</h3>
                <div class="text-sm font-medium text-gray-600 mb-2" id="cd-label"></div>
                <div id="countdown" class="flex gap-3">
                    @foreach (['Hari' => 'days', 'Jam' => 'hours', 'Menit' => 'minutes', 'Detik' => 'seconds'] as $label => $id)
                        <div class="bg-rose-100 text-rose-700 px-3 py-2 rounded-lg text-center shadow-sm">
                            <div class="text-xl font-bold" id="cd-{{ $id }}">0</div>
                            <div class="text-xs font-semibold uppercase tracking-wide">{{ $label }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

       {{-- Tombol Cancel jika masih upcoming --}}
       @if($status === 'upcoming')
            <div class="px-6 pb-4">
                <button 
                    onclick="if(confirm('Apakah kamu yakin ingin membatalkan jadwal ini?')) { @this.cancelledStatus({{ $schedule->id }}, 'cancelled') }"
                    class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-lg font-semibold shadow transition">
                    ❌ Batalkan Jadwal
                </button>
            </div>
        @endif

        @if(!$isOnline)
            {{-- Map --}}
            <div class="px-6 pb-6">
                <h3 class="text-gray-700 font-medium mb-2">🗺️ Lokasi Kencan</h3>
                <div id="map-{{ $booking->id }}" class="w-full h-72 rounded-xl shadow border" wire:ignore></div>
            </div>
        @endif
    </div>

    {{-- Catatan (Read Only) --}}
    <div class="mt-8">
        <h2 class="text-lg font-semibold text-gray-800 mb-2">📝 Catatan Kencan</h2>

        {{-- Jika status cancelled, tampilkan readonly --}}
        @if($status === 'cancelled')
            <div class="bg-gray-50 border border-gray-200 p-4 rounded-lg text-sm text-gray-800 shadow-sm">
                @if($notes)
                    <p class="whitespace-pre-line">{{ $notes }}</p>
                @else
                    <p class="italic text-gray-400">Belum ada catatan dari kamu.</p>
                @endif
            </div>
        @else
            <form wire:submit.prevent="updateNotes" class="space-y-3">
                <textarea wire:model.defer="notes" rows="4" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-pink-500 focus:border-pink-500 text-sm"></textarea>
                @error('notes') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror

                <button type="submit" class="bg-pink-600 hover:bg-pink-700 text-white text-sm font-semibold px-5 py-2 rounded-lg shadow transition">
                    💾 Simpan Catatan
                </button>

                @if (session()->has('message'))
                    <div class="text-green-600 text-sm mt-2">{{ session('message') }}</div>
                @endif
            </form>
        @endif
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const status = @json($status);
    const startedAt = new Date(@json(\Carbon\Carbon::parse($started_at)->toIso8601String()));
    const endedAt = new Date(@json(\Carbon\Carbon::parse($ended_at)->toIso8601String()));

    function updateCountdown() {
    if (status === 'cancelled') {
        document.getElementById("countdown").style.display = 'none';
        document.getElementById("cd-label").innerHTML = "Jadwal ini telah dibatalkan.";
        return;
    }

    const now = new Date();
    let distance = startedAt - now;

    let label = 'Mulai dalam:';
    if (distance < 0 && now < endedAt) {
        distance = endedAt - now;
        label = 'Berakhir dalam:';
    }

    if (distance < 0) {
        document.getElementById("countdown").style.display = 'none';
        document.getElementById("cd-label").innerHTML = "Sesi telah berakhir. Terima kasih telah melakukan kencan.";
        return;
    }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        document.getElementById("cd-days").innerText = days;
        document.getElementById("cd-hours").innerText = hours;
        document.getElementById("cd-minutes").innerText = minutes;
        document.getElementById("cd-seconds").innerText = seconds;
        document.getElementById("cd-label").innerHTML = label;
    }

    setInterval(updateCountdown, 1000);
    updateCountdown();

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
            .bindPopup('Lokasi Kencan')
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