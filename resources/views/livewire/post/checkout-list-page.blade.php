<div class="max-w-5xl mx-auto p-6 bg-white rounded-2xl shadow-md border border-gray-200">
    <h2 class="text-2xl font-bold text-rose-600 mb-6">Checkout Booking Disetujui</h2>

    <!-- Pencarian -->
    <form wire:submit.prevent="applySearch"
      class="flex flex-col md:flex-row items-start md:items-center gap-3 md:gap-4 mb-6 bg-gray-50 p-4 rounded-lg shadow-sm border border-gray-200">

        <div class="flex flex-col">
            <label for="searchTerm" class="text-sm font-semibold text-gray-700 mb-1">Cari Pacar</label>
            <input type="text" wire:model.defer="searchTerm" id="searchTerm"
                placeholder="Nama pacar..."
                class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-pink-500 focus:border-pink-500 w-64" />
        </div>

        <div class="flex items-end mt-1 md:mt-5 relative">
            <button type="submit"
                    class="bg-pink-600 hover:bg-pink-700 text-white text-sm font-semibold px-5 py-2 rounded-lg shadow transition"
                    wire:target="applySearch"
                    wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="applySearch">Cari</span>
                <span wire:loading wire:target="applySearch" class="flex items-center gap-1">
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

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm text-left">
            <thead>
                <tr class="bg-rose-100 text-rose-700">
                    <th class="px-4 py-3 font-semibold">#</th>
                    <th class="px-4 py-3 font-semibold">Pacar</th>
                    <th class="px-4 py-3 font-semibold">Paket</th>
                    <th class="px-4 py-3 font-semibold">Mulai</th>
                    <th class="px-4 py-3 font-semibold">Durasi</th>
                    <th class="px-4 py-3 font-semibold">Lokasi</th>
                    <th class="px-4 py-3 font-semibold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($booking as $b)
                <tr class="border-t border-gray-200">
                    <td class="px-4 py-2">{{ $loop->iteration }}</td>
                    <td class="px-4 py-2">
                        <div class="flex items-center gap-2">
                            <img src="{{ $b->pacar->user->profile_photo_url }}" alt="{{ $b->pacar->name }}" class="w-8 h-8 rounded-full object-cover">
                            <span>{{ $b->pacar->name }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-2">{{ $b->pricing->name }}</td>
                    <td class="px-4 py-2">{{ \Carbon\Carbon::parse($b->started_at)->format('d M Y H:i') }}</td>
                    <td class="px-4 py-2">{{ $b->duration_in_hours }} jam</td>
                    <td class="px-4 py-2">{{ $b->location_address ?? '-' }}</td>
                    <td class="px-4 py-2 text-center">
                        <button wire:click="setDataAndCheckout({{ $b->id }})" 
                            class="inline-block bg-rose-500 hover:bg-rose-600 text-white text-xs px-3 py-1 rounded-full shadow transition">
                            Checkout
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-gray-500 py-6">Belum ada booking yang disetujui.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">
            {{ $booking->links() }}
        </div>
    </div>
</div>
