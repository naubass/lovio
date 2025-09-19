<div id="chat-app" class="flex flex-col h-full max-h-screen bg-white rounded-3xl shadow-xl border overflow-hidden">

    <!-- 🔼 Header Chat -->
    <div class="flex items-center justify-between p-4 border-b bg-pink-50">
        @php
            $user = auth()->user();
            $isCustomer = $chatSession->customer_id === $user->id;
            $partner = $isCustomer ? optional($chatSession->pacar)->user : $chatSession->customer;
        @endphp

        <div class="flex items-center gap-3">
            <img src="{{ $partner->profile_photo_url ?? '/default.png' }}"
                 alt="Foto"
                 class="w-12 h-12 rounded-full object-cover border shadow">
            <div>
                <div class="font-semibold text-base text-gray-900">{{ $partner->name ?? 'Pengguna' }}</div>
                <div class="text-xs text-gray-500">Online ❤️</div>
            </div>

            
        </div>

        <a href="{{ route('pacar.schedule') }}"
           class="text-sm text-pink-600 hover:text-pink-800 font-semibold">
            ← Kembali
        </a>
    </div>

    <!-- 💬 Chat Box -->
    <div id="chat-box"
         wire:poll.1000ms="refreshMessages"
         class="flex-1 px-4 py-3 space-y-3 overflow-y-auto bg-white"
         style="min-height: 300px">
        <div class="min-h-[60vh]"></div> <!-- jaga ketinggian tetap -->
        @foreach ($messages as $msg)
            @php $isSender = $msg->sender_id === auth()->id(); @endphp
            <div class="flex {{ $isSender ? 'justify-end' : 'justify-start' }}">
                <div class="group relative px-4 py-2 rounded-2xl text-sm max-w-[75%]
                    {{ $isSender ? 'bg-pink-500 text-white' : 'bg-gray-100 text-gray-800' }}">
                    @php $lines = explode("\n", $msg->message); @endphp
                    @foreach ($lines as $line)
                        @if (Str::startsWith($line, '📷 Foto: '))
                            @php $url = trim(Str::after($line, '📷 Foto: ')); @endphp
                            <img src="{{ $url }}"
                                class="rounded-md mt-2 max-w-[200px] border object-cover cursor-pointer hover:opacity-90 transition"
                                wire:click="previewImage('{{ $url }}')"
                                alt="Foto">
                        @elseif (Str::contains($line, ['.jpg', '.jpeg', '.png', '.gif', 'webp']))
                            <img src="{{ $line }}"
                                class="rounded-md mt-2 max-w-[200px] border object-cover cursor-pointer hover:opacity-90 transition"
                                onclick="previewImage('{{ $line }}')"
                                alt="Gambar">
                        @else
                            <p>{{ $line }}</p>
                        @endif
                    @endforeach

                    @if ($isSender)
                        <button wire:click="deleteMessage({{ $msg->id }})"
                                class="hidden group-hover:block absolute top-[-5px] right-[-5px] bg-red-600 text-white text-xs px-1.5 py-0.5 rounded-full shadow hover:bg-red-700">
                            ×
                        </button>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <!-- 🖼️ Preview Gambar (jika ada) -->
    @if ($photo)
        <div class="flex items-center gap-4 bg-gray-100 border-t px-4 py-2">
            <img src="{{ $photo->temporaryUrl() }}" class="w-16 h-16 rounded-lg object-cover border" alt="Preview">
            <div class="flex-1">
                <div class="text-sm text-gray-500">Pratinjau Gambar</div>
                <button type="button" wire:click="$set('photo', null)" class="text-red-500 text-xs hover:underline">Hapus</button>
            </div>
        </div>
    @endif

    <!-- ✍️ Form Kirim Pesan -->
    <form wire:submit.prevent="sendMessage" class="relative px-4 py-3 border-t bg-white">
        <div class="flex items-center gap-2">
            <!-- 😀 Emoji Picker -->
            <div x-data="{ showEmoji: false }" class="relative">
                <button type="button" @click="showEmoji = !showEmoji" class="text-xl px-2"> 😀 </button>
                <div x-show="showEmoji" @click.outside="showEmoji = false" x-cloak class="absolute left-0 bottom-14 bg-white border rounded-lg p-2 shadow-lg w-72 max-h-48 overflow-y-auto z-50">
                    <div class="grid grid-cols-8 gap-2 text-[20px]">
                        @foreach(['😀','😂','😍','😭','😡','😎','😇','🥰','😴','😱','🤔','🤯','👍','👎','🙏','👏','🎉','🔥','💯','❤️','😅','😢','😜','😤','😏'] as $emoji)
                            <span @click.stop="$refs.input.value += '{{ $emoji }}'; $refs.input.dispatchEvent(new Event('input'))"
                                class="cursor-pointer hover:bg-gray-100 rounded p-1 leading-none">
                                {{ $emoji }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- 📝 Input Pesan -->
            <input type="text"
                   wire:model.defer="newMessage"
                   placeholder="Tulis pesan untuk si dia..."
                   x-ref="input"
                   id="messageInput"
                   class="flex-1 px-4 py-2 border rounded-full focus:outline-none focus:ring text-sm" />

            <!-- 📌 Upload -->
            <label class="cursor-pointer text-xl">
                📌
                <input type="file" wire:model="photo" accept="image/*" class="hidden">
            </label>

            <!-- 📤 Kirim -->
            <button type="submit"
                    class="px-4 py-2 rounded-full text-sm
                        {{ !$newMessage && !$photo ? 'bg-gray-300 text-white cursor-not-allowed' : 'bg-pink-500 text-white hover:bg-pink-600' }}"
                    {{ !$newMessage && !$photo ? 'disabled' : '' }}>
                Kirim
            </button>
        </div>
    </form>

    <!-- 🖼️ Modal Gambar -->
    @if ($showImageModal)
        <div class="fixed inset-0 z-50 bg-black bg-opacity-80 flex items-center justify-center">
            <div class="relative text-center">
                <button wire:click="closeImageModal" class="absolute top-2 right-2 bg-white rounded-full text-black px-3 py-1 text-lg shadow hover:bg-gray-200">
                    &times;
                </button>
                <img src="{{ $previewImageUrl }}" alt="Preview" class="max-w-[90vw] max-h-[80vh] rounded-lg shadow border" />
                <a href="{{ $previewImageUrl }}" download class="inline-block mt-4 bg-white text-pink-600 hover:text-pink-800 text-sm px-4 py-2 rounded shadow">
                    ⬇️ Download
                </a>
            </div>
        </div>
    @endif

    <!-- 🔽 Auto Scroll -->
    <script>
        function scrollToBottomChat() {
            const chatBox = document.getElementById('chat-box');
            if (chatBox) {
                chatBox.scrollTo({ top: chatBox.scrollHeight, behavior: 'smooth' });
            }
        }

        document.addEventListener('livewire:load', function () {
            setTimeout(scrollToBottomChat, 500);
            window.addEventListener('message-sent', () => setTimeout(scrollToBottomChat, 100));
        });

        document.addEventListener('livewire:navigated', function () {
            setTimeout(scrollToBottomChat, 500);
        });
    </script>
</div>
