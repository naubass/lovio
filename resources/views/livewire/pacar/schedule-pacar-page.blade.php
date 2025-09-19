<div class="p-6">
    <h2 class="text-2xl font-bold mb-4">Daftar Schedule Date</h2>

    @if (session()->has('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
            {{ session('error') }}
        </div>
    @endif

    <form wire:submit.prevent="applyFilter"
      class="flex flex-col md:flex-row items-start md:items-center gap-3 md:gap-4 mb-6 bg-gray-50 p-4 rounded-lg shadow-sm border border-gray-200">

        <div class="flex flex-col">
            <label for="statusFilter" class="text-sm font-semibold text-gray-700 mb-1">Filter Status</label>
            <select wire:model.defer="statusFilter" id="statusFilter"
                    class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-pink-500 focus:border-pink-500 w-48">
                <option value="all">Semua Status</option>
                <option value="upcoming">Upcoming</option>
                <option value="in_proggress">In Progress</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option> 
            </select>
        </div>

        <div class="flex flex-col">
            <label for="searchTerm" class="text-sm font-semibold text-gray-700 mb-1">Cari Customer</label>
            <input type="text" wire:model.defer="searchTerm" id="searchTerm"
                placeholder="Nama customer..."
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-pink-500 focus:border-pink-500 w-64" />
        </div>

        <div class="flex items-end mt-1 md:mt-5 relative">
            <button type="submit"
                    class="bg-pink-600 hover:bg-pink-700 text-white text-sm font-semibold px-5 py-2 rounded-lg shadow transition"
                    wire:target="applyFilter"
                    wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="applyFilter">Cari</span>
                <span wire:loading wire:target="applyFilter" class="flex items-center gap-1">
                    <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10"
                                stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                </span>
            </button>
        </div>
    </form>


    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full border border-gray-200 text-sm text-left">
            <thead class="bg-gray-100 text-gray-700 font-semibold">
                <tr>
                    <th class="px-4 py-2 border-b">#</th>
                    <th class="px-4 py-2 border-b">Customer</th>
                    <th class="px-4 py-2 border-b">Tanggal Kencan</th>
                    <th class="px-4 py-2 border-b">Durasi</th>
                    <th class="px-4 py-2 border-b">Paket</th>
                    <th class="px-4 py-2 border-b">Lokasi</th>
                    <th class="px-4 py-2 border-b">Status</th>
                    <th class="px-4 py-2 border-b text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($schedule as $index => $s)
                    @php
                        $statusColor = match($s->status) {
                            'upcoming' => 'bg-yellow-100 text-yellow-800',
                            'in_proggress' => 'bg-green-100 text-green-800',
                            'completed' => 'bg-pink-500 text-pink-100',
                            'cancelled' => 'bg-red-100 text-red-800',
                            default => 'bg-gray-100 text-gray-800',
                        };
                    @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 border-b text-center">{{ $index + 1 }}</td>
                        <td class="px-4 py-2 border-b flex items-center gap-2">
                            <img src="{{ $s->transaction->booking->user->profile_photo_url ?? asset('images/default-avatar.png') }}"
                                 class="w-8 h-8 rounded-full object-cover">
                            <span>{{ $s->transaction->booking->user->name }}</span>
                        </td>
                        <td class="px-4 py-2 border-b">
                            {{ \Carbon\Carbon::parse($s->started_at)->format('d M Y H:i') }} - 
                            {{ \Carbon\Carbon::parse($s->ended_at)->format('H:i') }}
                        </td>
                        <td class="px-4 py-2 border-b">{{ $s->transaction->booking->duration_in_hours ?? '-' }} jam</td>
                        <td class="px-4 py-2 border-b">{{ $s->transaction->booking->pricing->name }}</td>
                        <td class="px-4 py-2 border-b" title="{{ $s->transaction->booking->location_address }}">
                            {{ \Illuminate\Support\Str::limit($s->transaction->booking->location_address, 10, '...') }}
                        </td>
                        <td class="px-4 py-2 border-b">
                            <span class="px-2 py-1 rounded text-xs font-semibold {{ $statusColor }}">
                                {{ ucfirst($s->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-2 border-b text-center">
                            <div class="flex flex-col md:flex-row items-center justify-center gap-2">
                                <a href="{{ route('pacar.show.schedule', $s->id) }}"
                                class="bg-rose-500 hover:bg-rose-600 text-white text-xs px-3 py-1 rounded-full shadow transition">
                                    🔍 Lihat Detail
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-4 text-center text-gray-500">
                            Belum ada booking.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $schedule->links() }}
    </div>
</div>
