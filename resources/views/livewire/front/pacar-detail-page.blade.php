<div class="max-w-4xl mx-auto px-4 py-10 font-serif">
    <!-- Wrapper Card Retro -->
    <div class="bg-pink-50 border border-pink-200 rounded-2xl shadow-md overflow-hidden">
        <!-- Foto & Header -->
        <div class="flex flex-col md:flex-row items-center md:items-start">
            <img src="{{ Storage::url($pacar->user->profile_photo_path) }}"
                alt="{{ $pacar->name }}"
                class="w-full md:w-1/3 h-72 object-cover rounded-t-2xl md:rounded-tr-none md:rounded-l-2xl shadow-md">

            <div class="p-6 md:w-2/3">
                <h2 class="text-3xl font-bold text-pink-700 mb-2 tracking-wide">{{ $pacar->name ?? 'Tidak ada nama' }}</h2>

                <p class="text-pink-600 text-sm italic mb-2">
                    Kategori:
                    <span class="font-medium">
                        {{ $pacar->categories && $pacar->categories->count() > 0
                            ? $pacar->categories->pluck('name')->join(', ')
                            : 'Tidak ada kategori' }}
                    </span>
                </p>

                <p class="text-lg text-pink-800 font-bold mb-4">
                    Harga per jam: Rp{{ number_format($hargaPerJam ?? 0, 0, ',', '.') }}
                </p>

                <div class="bg-white border border-pink-200 rounded-lg p-4 shadow-inner">
                    <h3 class="text-xl text-pink-700 font-semibold mb-2">Tentang {{ $pacar->name }}</h3>
                    <p class="text-gray-700 leading-relaxed">
                        {{ $bio }}
                    </p>

                    @if ($pacar->tags && $pacar->tags->isNotEmpty())
                        <div class="mt-5">
                            <h4 class="text-pink-700 font-semibold mb-2">💡 Tags Terkait:</h4>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($pacar->tags as $tag)
                                    <span class="bg-pink-100 text-pink-700 border border-pink-300 px-3 py-1 rounded-full text-sm shadow-sm hover:bg-pink-200 transition">
                                        #{{ $tag->name }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Tombol Aksi -->
                <div class="mt-6 text-center">
                    <a href="{{ route('dashboard') }}"
                       class="inline-block bg-pink-600 text-white px-6 py-2 rounded-full font-semibold shadow hover:bg-pink-700 transition">
                        Sewa Sekarang 💖
                    </a>
                </div>
            </div>
        </div>

        <!-- Testimoni -->
        <div class="border-t border-pink-200 mt-6 px-6 py-4 bg-pink-100">
            <h3 class="text-2xl font-bold text-pink-800 mb-4">💬 Testimoni</h3>
            <ul class="space-y-4">
                @forelse ($testimonials as $testi)
                    <li class="flex items-start gap-4 bg-white border border-pink-200 rounded-lg px-4 py-3 shadow-sm">
                        <img src="{{ $testi->photo ? Storage::url($testi->photo) : '/default-avatar.png' }}"
                            alt="{{ $testi->name }}"
                            class="w-12 h-12 rounded-full object-cover shadow">

                        <div>
                            <p class="text-pink-700 font-semibold">{{ $testi->name }}</p>
                            <p class="text-gray-700 italic leading-snug">“{{ $testi->description }}”</p>
                        </div>
                    </li>
                @empty
                    <li class="text-gray-500 italic">Belum ada testimoni dari pengguna.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
