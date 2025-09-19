<div class="max-w-7xl mx-auto px-4 py-8">
    <!-- HERO CAROUSEL -->
    <div class="mb-8">
        <div class="swiper hero-swiper rounded-2xl overflow-hidden shadow-lg">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <img src="/images/romance1.jpg" class="w-full h-64 object-cover" />
                </div>
                <div class="swiper-slide">
                    <img src="/images/romance4.jpg" class="w-full h-64 object-cover" />
                </div>
                <div class="swiper-slide">
                    <img src="/images/romance3.jpg" class="w-full h-64 object-cover" />
                </div>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>

    <!-- Heading -->
    <h1 class="text-3xl font-bold mb-6 text-center text-pink-600">Daftar Pacar Tersedia 💖</h1>

    <!-- Form Search -->
    <form wire:submit.prevent="searchPacars" class="mb-6 max-w-md mx-auto">
        <div class="flex gap-2 items-center relative">
            <input
                type="text"
                wire:model.lazy="search"
                placeholder="Cari nama pacar..."
                class="w-full px-4 py-2 border rounded-full shadow-sm focus:ring-pink-500 focus:border-pink-500"
            />

            <button
                type="submit"
                class="px-4 py-2 bg-pink-600 text-white rounded-full hover:bg-pink-700 transition relative flex items-center gap-2 disabled:opacity-70"
                wire:loading.attr="disabled"
                wire:target="searchPacars"
            >
                <span wire:loading.remove wire:target="searchPacars">Cari</span>

                <div wire:loading wire:target="searchPacars" class="flex items-center gap-1">
                    <svg class="w-4 h-4 animate-spin text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10"
                                stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor"
                              d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg>
                </div>
            </button>
        </div>
    </form>

    <!-- KATEGORI SCROLLABLE -->
    @if($allCategories && $allCategories->count())
        <div class="mb-6 overflow-x-auto">
            <div class="flex gap-2 w-max px-1">
                <a href="{{ route('dashboard') }}"
                   class="px-4 py-2 whitespace-nowrap rounded-full text-sm
                   {{ !$categorySlug ? 'bg-pink-600 text-white' : 'bg-pink-100 text-pink-600 hover:bg-pink-200' }}">
                    Semua
                </a>
                @foreach($allCategories as $category)
                    <button wire:click="$set('categorySlug', '{{ $category->slug }}')"
                        class="px-4 py-2 whitespace-nowrap rounded-full text-sm
                            {{ $categorySlug === $category->slug ? 'bg-pink-600 text-white' : 'bg-pink-100 text-pink-600 hover:bg-pink-200' }}">
                        {{ $category->name }}
                    </button>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Info Filter Aktif -->
    @if($categorySlug)
        <div class="mb-4 text-center">
            <span class="text-gray-600 text-sm">Filter kategori:</span>
            <span class="text-pink-600 font-semibold">{{ $categorySlug }}</span>
        </div>
    @endif

    <!-- LIST PACAR -->
    <div class="grid grid-cols-1 sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        <!-- Loading message -->
        <div wire:loading wire:target="searchPacars" class="col-span-full flex justify-center items-center gap-3 py-10 text-pink-600 text-lg font-semibold">
            <svg class="w-6 h-6 animate-spin text-pink-600" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10"
                        stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor"
                      d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
            </svg>
            <span>Sedang mencari pacar terbaik untukmu...</span>
        </div>

        <!-- Daftar pacar -->
        <div wire:loading.remove wire:target="searchPacars" class="contents">
            @forelse($pacars as $pacar)
                <div class="bg-white rounded-2xl shadow-md overflow-hidden transition hover:shadow-lg">
                    <div class="aspect-[4/3] overflow-hidden">
                        <img src="{{ $pacar->user && $pacar->user->profile_photo_path
                                    ? asset('storage/' . $pacar->user->profile_photo_path)
                                    : 'https://via.placeholder.com/300x200' }}"
                             alt="{{ $pacar->name }}"
                             class="w-full h-full object-cover">
                    </div>

                    <div class="p-4">
                        <h2 class="text-xl font-semibold text-gray-800">{{ $pacar->name }}</h2>
                        <p class="text-sm text-gray-600 mb-1">
                            {{ $pacar->categories->pluck('name')->join(', ') }}
                        </p>
                        <p class="text-sm text-pink-600 mb-1">Status: {{ $pacar->status }}</p>
                        <p class="mt-1 text-pink-600 font-bold">
                            Rp {{ number_format($pacar->harga_per_jam, 0, ',', '.') }}/jam
                        </p>
                        <a href="{{ route('dashboard.pacars.show', $pacar->slug) }}"
                           class="inline-block mt-3 px-4 py-2 bg-pink-600 text-white rounded-full text-sm hover:bg-pink-700 transition">
                            ❤️ Sewa Sekarang
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center text-gray-500">
                    Tidak ada pacar ditemukan{{ $categorySlug ? ' di kategori ini.' : '.' }}
                </div>
            @endforelse

            <!-- Pagination -->
            <div class="col-span-full mt-6">
                {{ $pacars->links() }}
            </div>
        </div>
    </div>
</div>
