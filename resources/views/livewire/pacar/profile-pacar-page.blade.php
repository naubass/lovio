<div class="max-w-4xl mx-auto px-6 py-10 bg-gradient-to-br from-pink-50 to-yellow-50 rounded-3xl shadow-xl ring-1 ring-pink-100">
    @if ($profile)
        <div class="flex flex-col md:flex-row md:items-start gap-8">
            {{-- Foto Profil --}}
            <div class="flex-shrink-0 mx-auto md:mx-0">
                <div class="w-36 h-36 rounded-full overflow-hidden border-[6px] border-pink-300 shadow-lg">
                    <img src="{{ $profile->user->profile_photo_url ?? asset('images/default-avatar.png') }}"
                         alt="{{ $profile->user->pacar->name }}"
                         class="object-cover w-full h-full">
                </div>
            </div>

            {{-- Detail Profil --}}
            <div class="flex-1 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <h2 class="text-3xl font-bold text-pink-600 tracking-tight">{{ $profile->user->name }}</h2>
                    <a href="{{ route('profile.show') }}"
                       class="px-4 py-1.5 bg-pink-100 text-pink-700 font-semibold rounded-lg border border-pink-200 hover:bg-pink-200 transition">
                        ✏️ Edit Profil
                    </a>
                </div>

                <div class="space-y-2 text-gray-700 leading-relaxed font-medium">
                    <p><span class="font-semibold text-pink-600">✨ Bio:</span> {{ $profile->bio }}</p>
                    <p><span class="font-semibold text-pink-600">🎂 Tanggal Lahir:</span> {{ $profile->birth_date->format('d M Y') }}</p>
                    <p><span class="font-semibold text-pink-600">📱 No Telepon:</span> {{ $profile->phone }}</p>
                    <p><span class="font-semibold text-pink-600">🚻 Gender:</span> {{ $profile->gender->name ?? '-' }}</p>
                    <p><span class="font-semibold text-pink-600">📍 Lokasi:</span> {{ $profile->location->city ?? '-' }}, {{ $profile->location->province ?? '-' }}</p>
                </div>

                {{-- Link Media Sosial jika ada --}}
                @if ($profile->instagram)
                    <div class="pt-2">
                        <a href="https://instagram.com/{{ $profile->instagram }}" target="_blank"
                           class="inline-flex items-center text-pink-500 hover:underline hover:text-pink-700 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M7.75 2C5.68 2 4 3.68 4 5.75v12.5C4 20.32 5.68 22 7.75 22h8.5C18.32 22 20 20.32 20 18.25V5.75C20 3.68 18.32 2 16.25 2h-8.5zm0 1.5h8.5c1.19 0 2.25 1.06 2.25 2.25v12.5c0 1.19-1.06 2.25-2.25 2.25h-8.5c-1.19 0-2.25-1.06-2.25-2.25V5.75c0-1.19 1.06-2.25 2.25-2.25zm4.25 3.25a4.5 4.5 0 1 0 0 9 4.5 4.5 0 0 0 0-9zm0 1.5a3 3 0 1 1 0 6 3 3 0 0 1 0-6zm4.25-.75a.75.75 0 1 0 0 1.5.75.75 0 0 0 0-1.5z"/>
                            </svg>
                            @{{ $profile->instagram }}
                        </a>
                    </div>
                @endif
            </div>
        </div>
    @else
        <div class="text-center text-gray-500 py-12 text-lg">
            <p>Profil belum diisi.</p>
        </div>
    @endif
</div>
