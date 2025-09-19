<div class="p-6 bg-gradient-to-br from-pink-50 to-purple-100 min-h-screen">
    <h2 class="text-3xl font-bold text-pink-700 mb-6">Your Dashboard</h2>

    {{-- Greeting Section --}}
    <div class="bg-white rounded-xl shadow-lg p-6 mb-6 flex items-center space-x-6">
        <img src="{{ $user->profile_photo_url }}" alt="Foto {{ $user->name }}" class="w-20 h-20 rounded-full object-cover border-4 border-pink-300">
        <div>
            <h3 class="text-2xl font-semibold text-gray-800">Hai, {{ $pacar->name ?? $user->name }}</h3>
            <p class="text-gray-600">📧 {{ $user->email }}</p>
        </div>
    </div>

    {{-- Statistik Ringkas --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 gap-y-4 mb-8">
        <div class="bg-white rounded-lg shadow p-3 text-center">
            <h4 class="text-base font-semibold text-pink-600">Total Booking</h4>
            <p class="text-xl font-bold text-gray-800 mt-1">{{ $pacar->bookings()->count() }}</p>
        </div>

        <div class="bg-white rounded-lg shadow p-3 text-center">
            <h4 class="text-base font-semibold text-pink-600">Approved</h4>
            <p class="text-xl font-bold text-green-600 mt-1">{{ $pacar->bookings()->where('status', 'approve')->count() }}</p>
        </div>

        <div class="bg-white rounded-lg shadow p-3 text-center">
            <h4 class="text-base font-semibold text-pink-600">Pending</h4>
            <p class="text-xl font-bold text-yellow-600 mt-1">{{ $pacar->bookings()->where('status', 'pending')->count() }}</p>
        </div>
        
        <div class="bg-white rounded-lg shadow p-3 text-center">
            <h4 class="text-base font-semibold text-pink-600">Komentar</h4>
            <p class="text-xl font-bold text-blue-600 mt-1">{{ $pacar->comments()->count() ?? 0 }}</p>
        </div>
    </div>

    {{-- Jadwal Booking Terbaru --}}
    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="text-2xl font-semibold text-gray-800 mb-4">📅 Jadwal Booking Terbaru</h3>

        @forelse ($jadwal as $booking)
            <div class="flex items-center space-x-4 border-b py-4">
                <img src="{{ $booking->user->profile_photo_url }}" class="w-14 h-14 rounded-full object-cover" alt="{{ $booking->user->name }}">
                <div class="flex-1">
                    <h4 class="font-semibold text-lg text-pink-700">{{ $booking->user->name }}</h4>
                    <p class="text-sm text-gray-600">📍 Tanggal: {{ $booking->started_at->format('d M Y, H:i') }} - {{ $booking->ended_at->format('H:i') }}</p>
                    <p class="text-sm">
                        <span class="inline-block mt-1 px-2 py-1 text-xs font-medium rounded 
                            @if ($booking->status === 'approve') bg-green-100 text-green-700 
                            @elseif ($booking->status === 'pending') bg-yellow-100 text-yellow-800 
                            @elseif ($booking->status === 'completed') bg-pink-500 text-pink-100 
                            @else bg-red-100 text-red-700 @endif">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </p>
                </div>
            </div>
        @empty
            <p class="text-gray-600">Belum ada booking terbaru.</p>
        @endforelse
    </div>

    {{-- Komentar Terbaru --}}
<div class="bg-white rounded-xl shadow p-6 mt-8">
    <h3 class="text-2xl font-semibold text-gray-800 mb-4">💬 Komentar Terbaru</h3>

    @forelse ($comment as $komentar)
        <div class="flex items-start space-x-4 border-b pb-4 mb-4">
            <img src="{{ $komentar->user->profile_photo_url }}" class="w-12 h-12 rounded-full object-cover" alt="{{ $komentar->user->name }}">
            <div>
                <h4 class="font-semibold text-pink-700">{{ $komentar->user->name }}</h4>
                <p class="text-gray-700">{{ $komentar->comment }}</p>
                <p class="text-sm text-gray-500 mt-1">{{ $komentar->created_at->diffForHumans() }}</p>
            </div>
        </div>
    @empty
        <p class="text-gray-600">Belum ada komentar dari customer.</p>
    @endforelse
</div>

</div>
