<div class="p-4">
    <h2 class="text-2xl font-bold mb-4">Daftar Komentar Pengunjung</h2>

    @if (session()->has('message'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
            {{ session('message') }}
        </div>
    @endif 

    <form wire:submit.prevent="applyFilter"
      class="flex flex-col md:flex-row items-start md:items-center gap-3 md:gap-4 mb-6 bg-gray-50 p-4 rounded-lg shadow-sm border border-gray-200">

        <div class="flex flex-col">
            <label for="searchComment" class="text-sm font-semibold text-gray-700 mb-1">Cari Komentar Pengunjung</label>
            <input type="text" wire:model.defer="searchComment" id="searchComment"
                placeholder="Nama Pengunjung..."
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

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border border-gray-200 rounded-lg shadow">
            <thead>
                <tr class="bg-gray-100 text-left text-sm font-semibold text-gray-700">
                    <th class="px-4 py-2 border-b">#</th>
                    <th class="px-4 py-2 border-b">Foto</th>
                    <th class="px-4 py-2 border-b">Nama Pengguna</th>
                    <th class="px-4 py-2 border-b">Isi Komentar</th>
                    <th class="px-4 py-2 border-b">Tanggal</th>
                    <th class="px-4 py-2 border-b text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($comment as $index => $c)
                    <tr class="hover:bg-gray-50">
                        {{-- Penomoran global dengan pagination --}}
                        <td class="px-4 py-2 border-b">
                            {{ ($comment->currentPage() - 1) * $comment->perPage() + $index + 1 }}
                        </td>

                        <td class="px-4 py-2 border-b">
                            <img src="{{ $c->user->profile_photo_url ?? asset('images/default-avatar.png') }}"
                                 alt="Foto Profil"
                                 class="w-10 h-10 rounded-full object-cover">
                        </td>

                        <td class="px-4 py-2 border-b">{{ $c->user->name }}</td>
                        <td class="px-4 py-2 border-b">{{ $c->comment }}</td>
                        <td class="px-4 py-2 border-b">{{ $c->created_at->format('d M Y H:i') }}</td>
                        <td class="px-4 py-2 border-b text-center">
                            <button wire:click="delete({{ $c->id }})"
                                    onclick="return confirm('Yakin ingin menghapus komentar ini?')"
                                    class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-sm">
                                Hapus
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-4 text-center text-gray-500">Belum ada komentar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $comment->links() }}
    </div>
</div>
