<div class="p-6">
    <h2 class="text-2xl font-bold mb-4">Daftar Booking</h2>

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
                <option value="pending">Pending</option>
                <option value="approve">Approved</option>
                <option value="rejected">Rejected</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
            </select>
        </div>

        <div class="flex flex-col">
            <label for="searchTerm" class="text-sm font-semibold text-gray-700 mb-1">Cari Pacar</label>
            <input type="text" wire:model.defer="searchTerm" id="searchTerm"
                placeholder="Nama pacar..."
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
                    <th class="px-4 py-2 border-b">Pacar</th>
                    <th class="px-4 py-2 border-b">Tanggal Booking</th>
                    <th class="px-4 py-2 border-b">Durasi</th>
                    <th class="px-4 py-2 border-b">Paket</th>
                    <th class="px-4 py-2 border-b">Lokasi</th>
                    <th class="px-4 py-2 border-b">Status</th>
                    <th class="px-4 py-2 border-b text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($booking as $index => $b)
                    @php
                        $statusColor = match($b->status) {
                            'pending' => 'bg-yellow-100 text-yellow-800',
                            'approve' => 'bg-green-100 text-green-800',
                            'rejected' => 'bg-red-100 text-red-800',
                            'completed' => 'bg-pink-500 text-pink-100',
                            'cancelled' => 'bg-gray-100 text-gray-800',
                            default => 'bg-gray-100 text-gray-800',
                        };
                    @endphp 
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 border-b text-center">{{ $index + 1 }}</td>
                        <td class="px-4 py-2 border-b flex items-center gap-2">
                            <img src="{{ $b->pacar->user->profile_photo_url ?? asset('images/default-avatar.png') }}"
                                 class="w-8 h-8 rounded-full object-cover">
                            <span>{{ $b->pacar->name }}</span>
                        </td>
                        <td class="px-4 py-2 border-b">
                            {{ \Carbon\Carbon::parse($b->started_at)->format('d M Y H:i') }} - 
                            {{ \Carbon\Carbon::parse($b->ended_at)->format('H:i') }}
                        </td>
                        <td class="px-4 py-2 border-b">{{ $b->duration_in_hours ?? '-' }} jam</td>
                        <td class="px-4 py-2 border-b">{{ $b->pricing->name }}</td>
                        <td class="px-4 py-2 border-b" title="{{ $b->location_address }}">
                            {{ \Illuminate\Support\Str::limit($b->location_address, 18, '...') }}
                        </td>
                        <td class="px-4 py-2 border-b">
                            <span class="px-2 py-1 rounded text-xs font-semibold {{ $statusColor }}">
                                {{ ucfirst($b->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-2 border-b text-center">
                            <div class="flex flex-wrap justify-center gap-2">

                                @if ($b->status === 'pending')
                                    <!-- Tombol View -->
                                    <a href="{{ route('dashboard.show.booking', $b->id) }}"
                                        class="bg-gray-600 text-white px-3 py-1 text-xs rounded hover:bg-gray-500">
                                        View
                                    </a>

                                    <!-- Tombol Cancelled -->
                                    <button wire:click="cancelledStatus({{ $b->id }}, 'cancelled')"
                                        class="bg-red-700 text-white px-3 py-1 text-xs rounded hover:bg-red-600">
                                        Cancelled
                                    </button>

                                @elseif(in_array($b->status, ['cancelled', 'rejected']))
                                    {{-- <!-- Status tertentu hanya tampilkan tombol delete -->
                                    <button wire:click="delete({{ $b->id }})"
                                        onclick="return confirm('Yakin ingin menghapus data booking ini?')"
                                        class="bg-red-500 text-white px-3 py-1 text-xs rounded hover:bg-red-600">
                                        Delete
                                    </button> --}}
                                @else
                                    <!-- Status lainnya jika diperlukan -->
                                    <a href="{{ route('dashboard.show.booking', $b->id) }}"
                                        class="bg-yellow-500 text-white px-3 py-1 text-xs rounded hover:bg-yellow-600">
                                        View
                                    </a>

                                    {{-- <button wire:click="delete({{ $b->id }})"
                                        onclick="return confirm('Yakin ingin menghapus data booking ini?')"
                                        class="bg-red-500 text-white px-3 py-1 text-xs rounded hover:bg-red-600">
                                        Delete
                                    </button> --}}
                                @endif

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
        {{ $booking->links() }}
    </div>
</div>
