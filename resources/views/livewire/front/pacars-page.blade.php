<div class="relative">
    <!-- Hero Section -->
    <div class="relative h-72 bg-cover bg-center" style="background-image: url('/images/love.jpeg');">
        <div class="absolute inset-0 bg-pink-600 opacity-60"></div>
        <div class="absolute inset-0 flex items-center justify-center text-center">
            <div class="px-4">
                <h1 class="text-4xl sm:text-5xl font-bold text-white">Temukan Pacar Virtualmu</h1>
                <p class="text-white mt-4 text-lg">Pilih yang cocok dengan kepribadianmu dan rasakan kenyamanan berbicara bersama mereka.</p>
            </div>
        </div>
    </div>

    <!-- List Pacar -->
    <div class="max-w-6xl mx-auto px-4 py-12">
        <h2 class="text-3xl font-bold text-pink-600 mb-10 text-center">Semua Pacar</h2>

        @if($pacars->isEmpty())
            <p class="text-center text-gray-500">Belum ada data pacar tersedia.</p>
        @else
            <ul class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
                @foreach ($pacars as $pacar)
                    <li class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
                        <a href="{{ route('pacars.show', $pacar->slug) }}" class="block">
                            <img src="{{ Storage::url($pacar->user->profile_photo_path) }}" alt="{{ $pacar->name }}" class="w-full h-48 object-cover">
                            <div class="p-4">
                                <h3 class="text-xl font-semibold text-pink-600 hover:text-pink-800 transition-colors">{{ $pacar->name }}</h3>
                                <p class="text-gray-600 mt-1 text-sm">{{ $pacar->categories->pluck('name')->join(', ') }}</p>
                                <p class="mt-2 font-bold text-pink-700">Rp{{ number_format($pacar->harga_per_jam, 0, ',', '.') }}/jam</p>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
