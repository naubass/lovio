<div class="p-6">
    <h2 class="text-2xl font-bold mb-4">Daftar Booking Masuk</h2>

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
                            <img src="{{ $b->user->profile_photo_url ?? asset('images/default-avatar.png') }}"
                                 class="w-8 h-8 rounded-full object-cover">
                            <span>{{ $b->user->name }}</span>
                        </td>
                        <td class="px-4 py-2 border-b">
                            {{ \Carbon\Carbon::parse($b->started_at)->format('d M Y H:i') }} - 
                            {{ \Carbon\Carbon::parse($b->ended_at)->format('H:i') }}
                        </td>
                        <td class="px-4 py-2 border-b">{{ $b->duration_in_hours ?? '-' }} jam</td>
                        <td class="px-4 py-2 border-b">{{ $b->pricing->name }}</td>
                        <td class="px-4 py-2 border-b" title="{{ $b->location_address }}">
                            {{ \Illuminate\Support\Str::limit($b->location_address, 10, '...') }}
                        </td>
                        <td class="px-4 py-2 border-b">
                            <span class="px-2 py-1 rounded text-xs font-semibold {{ $statusColor }}">
                                {{ ucfirst($b->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-2 border-b text-center">
                            <div class="flex flex-wrap gap-1 justify-center">
                                @if ($b->status === 'pending')
                                    <button wire:click="status({{ $b->id }}, 'approve')"
                                        class="bg-green-500 text-white px-2 py-1 text-xs rounded hover:bg-green-600">
                                        Approve
                                    </button>
                                    <button wire:click="status({{ $b->id }}, 'rejected')"
                                        class="bg-red-100 text-red-800 px-2 py-1 text-xs rounded hover:bg-red-200">
                                        Reject
                                    </button>
                                @else
                                    <a href="{{ route('pacar.booking.show', $b->id) }}"
                                        class="bg-gray-600 text-white px-2 py-1 text-xs rounded hover:bg-gray-500">
                                        View
                                    </a>
                                    <button wire:click="delete({{ $b->id }})"
                                        onclick="return confirm('Yakin ingin menghapus data booking ini?')"
                                        class="bg-red-500 text-white px-2 py-1 text-xs rounded hover:bg-red-600">
                                        Delete
                                    </button>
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
