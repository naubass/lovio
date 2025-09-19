<div class="max-w-6xl mx-auto p-6 bg-white shadow-md rounded-2xl border border-gray-200 font-[Inter] space-y-6">
    <h2 class="text-2xl font-bold text-rose-600">Daftar Transaksi</h2>

    <!-- Pencarian -->
    <form wire:submit.prevent="applySearch"
      class="flex flex-col md:flex-row items-start md:items-center gap-3 md:gap-4 mb-6 bg-gray-50 p-4 rounded-lg shadow-sm border border-gray-200">

      <div class="flex flex-col">
          <label for="searchKd" class="text-sm font-semibold text-gray-700 mb-1">Kode Booking</label>
          <input type="text" wire:model.defer="searchKd" id="searchKd"
              placeholder="Kode Booking..."
              class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-pink-500 focus:border-pink-500 w-64" />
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

    <!-- Tabel Transaksi -->
    <div class="overflow-auto rounded-lg border border-gray-200">
        <table class="min-w-[800px] w-full text-sm text-left bg-white">
            <thead class="bg-rose-100 text-rose-700 font-semibold text-sm">
                <tr>
                    <th class="px-4 py-3">#</th>
                    <th class="px-4 py-3">Kode Booking</th>
                    <th class="px-4 py-3">Pacar</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Total Bayar</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-700">
                @forelse ($transaction as $index => $trx)
                    <tr class="hover:bg-gray-50 border-t border-gray-200 transition">
                        <td class="px-4 py-3">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3 font-semibold text-rose-500">{{ $trx->kode_booking ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $trx->booking->pacar->name ?? '-' }}</td>
                        <td class="px-4 py-3">{{ \Carbon\Carbon::parse($trx->created_at)->format('d M Y H:i') }}</td>
                        <td class="px-4 py-3">Rp{{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            @if ($trx->is_paid)
                                <span class="bg-green-100 text-green-700 px-2 py-1 text-xs rounded-full">Lunas</span>
                            @else
                                <span class="bg-yellow-100 text-yellow-700 px-2 py-1 text-xs rounded-full">Belum Bayar</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex flex-col md:flex-row items-center justify-center gap-2">
                                <a href="{{ route('dashboard.show.transaction', $trx->id) }}"
                                class="bg-rose-500 hover:bg-rose-600 text-white text-xs px-3 py-1 rounded-full shadow transition">
                                    🔍 Lihat Detail
                                </a>
                                @if (!$trx->is_paid)
                                    <button wire:click="markAsPaid({{ $trx->id }})"
                                            class="bg-blue-500 hover:bg-blue-600 text-white text-xs px-3 py-1 rounded-full shadow transition">
                                        💳 Tandai Lunas
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-6 text-gray-500">Belum ada transaksi ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $transaction->links() }}
    </div>
</div>
