@extends('layouts.app')

@section('title', 'Hasil Pencarian Pacar: ' . e($keyword))

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">

    <h1 class="text-3xl font-bold mb-6 text-center text-pink-600">
        Hasil Pencarian untuk: <span class="italic">{{ $keyword }}</span>
    </h1>

    <!-- Search form untuk pencarian ulang -->
    <form action="{{ route('dashboard.search.pacars') }}" method="GET" class="mb-8 max-w-md mx-auto">
        <div class="flex gap-2">
            <input
                type="text"
                name="search"
                value="{{ old('search', $keyword) }}"
                placeholder="Cari nama pacar..."
                class="w-full px-4 py-2 border rounded-full shadow-sm focus:ring-pink-500 focus:border-pink-500"
            />
            <button type="submit" class="px-4 py-2 bg-pink-600 text-white rounded-full hover:bg-pink-700 transition">
                Cari
            </button>
        </div>
    </form>

    @if($pacars->count())
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($pacars as $pacar)
                <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-lg transition">
                    <img
                        src="{{ $pacar->user && $pacar->user->profile_photo_path ? asset('storage/' . $pacar->user->profile_photo_path) : 'https://via.placeholder.com/300x200' }}"
                        alt="{{ $pacar->name }}"
                        class="w-full h-48 object-cover"
                    />
                    <div class="p-4">
                        <h2 class="text-xl font-semibold text-gray-800">{{ $pacar->name }}</h2>
                        <p class="text-pink-600 font-bold mt-1">
                            Rp {{ number_format($pacar->harga_per_jam, 0, ',', '.') }}/jam
                        </p>
                        <a href="{{ route('dashboard.pacars.show', $pacar->slug) }}"
                           class="inline-block mt-3 px-4 py-2 bg-pink-600 text-white rounded-full text-sm hover:bg-pink-700 transition">
                            ❤️ Sewa Sekarang
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $pacars->links() }}
        </div>
    @else
        <div class="text-center text-gray-500 text-lg mt-20">
            Pacar dengan nama <strong>{{ $keyword }}</strong> tidak ditemukan.
        </div>
    @endif
</div>
@endsection
