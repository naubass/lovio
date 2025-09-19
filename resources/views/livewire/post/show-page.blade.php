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
                    <a href="{{ route('dashboard.pacars.pricing', $pacar->id) }}"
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

        <!-- Komentar -->
        <div class="mt-10 bg-white border border-pink-200 rounded-2xl p-6 shadow-md">
    <h3 class="text-2xl font-bold text-pink-800 mb-4">💬 Komentar</h3>

    @auth
        <form wire:submit.prevent="postComment" class="mb-6">
            <textarea wire:model.defer="newComment"
                rows="3"
                class="w-full border border-pink-300 rounded-lg p-3 text-sm focus:outline-pink-500"
                placeholder="Tulis komentar kamu di sini..."></textarea>

            @error('newComment')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror

            <button type="submit"
                class="mt-2 bg-pink-600 text-white px-4 py-2 rounded-lg shadow hover:bg-pink-700 transition">
                Kirim Komentar
            </button>
        </form>
    @else
        <p class="text-sm text-gray-600 italic mb-4">Silakan login untuk memberikan komentar.</p>
    @endauth

    <!-- Daftar Komentar -->
    <div class="space-y-4 max-h-[400px] overflow-y-auto pr-2">
        @foreach ($comments->where('parent_id', null) as $comment)
            <div class="border border-pink-200 rounded-lg p-4 bg-pink-50 shadow-sm">
                <div class="flex items-start gap-3">
                    <img src="{{ $comment->user->profile_photo_url }}" alt="{{ $comment->user->name }}" class="w-10 h-10 rounded-full object-cover">

                    <div class="flex-1">
                        <p class="font-semibold text-pink-800">{{ $comment->user->name }}</p>

                        @if ($editingCommentId === $comment->id)
                            <textarea wire:model.defer="editingCommentText"
                                    class="w-full mt-2 border border-pink-300 rounded p-2 text-sm focus:outline-pink-500"></textarea>
                            @error('editingCommentText')
                                <p class="text-red-500 text-sm">{{ $message }}</p>
                            @enderror

                            <div class="mt-2 flex gap-2">
                                <button wire:click="updateComment" class="bg-green-600 text-white px-3 py-1 text-sm rounded">Simpan</button>
                                <button wire:click="$set('editingCommentId', null)" class="bg-red-600 text-white px-3 py-1 text-sm rounded">Batal</button>
                            </div>
                        @else
                            <p class="text-gray-700 text-sm mt-1">{{ $comment->comment }}</p>

                            @auth
                                @if (auth()->id() === $comment->customer_id)
                                    <div class="mt-2 flex gap-2 text-sm">
                                        <button wire:click="editComment({{ $comment->id }})" class="text-blue-600 hover:underline">Edit</button>
                                        <button wire:click="deleteComment({{ $comment->id }})" class="text-red-600 hover:underline">Hapus</button>
                                    </div>
                                @endif

                                <!-- Tombol Toggle Balas -->
                                <button wire:click="$toggle('showReplyForm.{{ $comment->id }}')"
                                        class="mt-2 text-pink-600 hover:underline text-sm">
                                    {{ $showReplyForm[$comment->id] ?? false ? 'Tutup Balasan' : 'Balas Komentar' }}
                                </button>

                                <!-- Form Balasan Toggle -->
                                @if ($showReplyForm[$comment->id] ?? false)
                                    <div class="mt-2">
                                        <textarea wire:model.defer="replyInputs.{{ $comment->id }}"
                                            rows="2"
                                            class="w-full border border-pink-300 rounded p-2 text-sm focus:outline-pink-500"
                                            placeholder="Balas komentar ini..."></textarea>

                                        <button wire:click="postReply({{ $comment->id }})"
                                            class="mt-1 bg-pink-500 text-white text-sm px-3 py-1 rounded hover:bg-pink-600">
                                            Kirim Balasan
                                        </button>
                                    </div>
                                @endif

                                <!-- Tombol Toggle Balasan -->
                                <button wire:click="$toggle('showReplies.{{ $comment->id }}')" class="text-sm text-blue-500 mt-3 hover:underline">
                                    {{ ($showReplies[$comment->id] ?? false) ? 'Sembunyikan Balasan' : 'Lihat Balasan (' . $comments->where('parent_id', $comment->id)->count() . ')' }}
                                </button>
                            @endauth
                        @endif

                        <!-- Balasan -->
                        @if ($showReplies[$comment->id] ?? false)
                            <div class="mt-4 pl-4 border-l-2 border-pink-300 space-y-3">
                                @foreach ($comments->where('parent_id', $comment->id) as $reply)
                                    <div class="flex items-start gap-2 bg-white border border-pink-100 p-3 rounded">
                                        <img src="{{ $reply->user->profile_photo_url }}" alt="{{ $reply->user->name }}" class="w-10 h-10 rounded-full object-cover">

                                        <div class="flex-1">
                                            <p class="font-semibold text-pink-700 text-sm">{{ $reply->user->name }}</p>

                                            @if ($editingCommentId === $reply->id)
                                                <textarea wire:model.defer="editingCommentText"
                                                    class="w-full mt-2 border border-pink-300 rounded p-2 text-sm focus:outline-pink-500"></textarea>
                                                @error('editingCommentText')
                                                    <p class="text-red-500 text-sm">{{ $message }}</p>
                                                @enderror

                                                <div class="mt-2 flex gap-2">
                                                    <button wire:click="updateComment" class="bg-green-600 text-white px-3 py-1 text-sm rounded">Simpan</button>
                                                    <button wire:click="$set('editingCommentId', null)" class="bg-red-500 text-white px-3 py-1 text-sm rounded">Batal</button>
                                                </div>
                                            @else
                                                <p class="text-gray-600 text-sm">{{ $reply->comment }}</p>

                                                @auth
                                                    @if (auth()->id() === $reply->customer_id)
                                                        <div class="mt-2 flex gap-2 text-sm">
                                                            <button wire:click="editComment({{ $reply->id }})" class="text-blue-600 hover:underline">Edit</button>
                                                            <button wire:click="deleteComment({{ $reply->id }})" class="text-red-600 hover:underline">Hapus</button>
                                                        </div>
                                                    @endif
                                                @endauth
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
    </div>
</div>
