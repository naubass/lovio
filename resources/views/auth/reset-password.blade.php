<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-pink-50 relative overflow-hidden">
        {{-- Background hearts --}}
        <div class="absolute inset-0 bg-[url('/images/bg-hearts.webp')] bg-cover bg-center opacity-10 z-0"></div>

        {{-- Kartu form --}}
        <div class="relative z-10 w-full max-w-md bg-white rounded-3xl shadow-2xl p-8 border border-pink-200 font-serif">
            <div class="flex justify-center mb-6">
                <img src="/images/LOVIO logo.png" alt="Lovio Logo" class="w-20 h-20">
            </div>

            <h2 class="text-center text-2xl text-pink-600 font-bold mb-2">Reset Password 💫</h2>
            <p class="text-center text-sm text-gray-500 mb-4">Jangan khawatir, kami akan bantu kamu kembali ke Lovio!</p>

            <x-validation-errors class="mb-4" />

            <form method="POST" action="{{ route('password.update') }}">
                @csrf

                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div class="mb-4">
                    <x-label for="email" value="Email" class="text-pink-700 font-semibold" />
                    <x-input id="email" class="block mt-1 w-full border-pink-300 focus:ring-pink-500 focus:border-pink-500 rounded-full" type="email" name="email" :value="old('email', $request->email)" required autofocus />
                </div>

                <div class="mb-4">
                    <x-label for="password" value="Kata Sandi Baru" class="text-pink-700 font-semibold" />
                    <x-input id="password" class="block mt-1 w-full border-pink-300 focus:ring-pink-500 focus:border-pink-500 rounded-full" type="password" name="password" required autocomplete="new-password" />
                </div>

                <div class="mb-4">
                    <x-label for="password_confirmation" value="Konfirmasi Kata Sandi" class="text-pink-700 font-semibold" />
                    <x-input id="password_confirmation" class="block mt-1 w-full border-pink-300 focus:ring-pink-500 focus:border-pink-500 rounded-full" type="password" name="password_confirmation" required autocomplete="new-password" />
                </div>

                <div class="flex items-center justify-end mt-6">
                    <x-button class="bg-pink-600 hover:bg-pink-700 text-white rounded-full px-6 py-2 font-semibold shadow-md transition">
                        🔐 Reset Password
                    </x-button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
