<x-guest-layout>
    <div class="min-h-screen flex">
        {{-- Bagian kiri: Form Register --}}
        <div class="w-full lg:w-1/2 flex items-center justify-center bg-gradient-to-b p-10 relative">
            {{-- Logo --}}
            <div class="absolute top-6 left-6">
                <img src="/images/LOVIO logo.png" alt="Lovio Logo" class="w-16 h-16">
            </div>

            {{-- Card Register --}}
            <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl p-8 z-10">
                <h2 class="text-center text-2xl text-pink-500 font-romantic mb-6">
                    Yuk Bergabung di Lovio! 💘
                </h2>

                <x-validation-errors class="mb-4" />

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-4">
                        <x-label for="name" value="Nama Lengkap" class="text-pink-500 font-semibold" />
                        <x-input id="name" class="block mt-1 w-full border-pink-300 focus:ring-pink-500 focus:border-pink-500 rounded-full"
                                 type="text" name="name" :value="old('name')" required autofocus />
                    </div>

                    <div class="mb-4">
                        <x-label for="email" value="Alamat Email" class="text-pink-500 font-semibold" />
                        <x-input id="email" class="block mt-1 w-full border-pink-300 focus:ring-pink-500 focus:border-pink-500 rounded-full"
                                 type="email" name="email" :value="old('email')" required />
                    </div>

                    <div class="mb-4">
                        <x-label for="password" value="Kata Sandi" class="text-pink-500 font-semibold" />
                        <x-input id="password" class="block mt-1 w-full border-pink-300 focus:ring-pink-500 focus:border-pink-500 rounded-full"
                                 type="password" name="password" required autocomplete="new-password" />
                    </div>

                    <div class="mb-4">
                        <x-label for="password_confirmation" value="Konfirmasi Kata Sandi" class="text-pink-500 font-semibold" />
                        <x-input id="password_confirmation" class="block mt-1 w-full border-pink-300 focus:ring-pink-500 focus:border-pink-500 rounded-full"
                                 type="password" name="password_confirmation" required autocomplete="new-password" />
                    </div>

                    @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                        <div class="mb-4 text-sm text-gray-600">
                            <label for="terms" class="flex items-start">
                                <x-checkbox name="terms" id="terms" required />
                                <span class="ml-2">
                                    {!! __('Saya menyetujui :terms_of_service dan :privacy_policy', [
                                        'terms_of_service' => '<a target="_blank" href="'.route('terms.show').'" class="underline text-pink-600 hover:text-pink-800">'.__('Syarat Layanan').'</a>',
                                        'privacy_policy' => '<a target="_blank" href="'.route('policy.show').'" class="underline text-pink-600 hover:text-pink-800">'.__('Kebijakan Privasi').'</a>',
                                    ]) !!}
                                </span>
                            </label>
                        </div>
                    @endif

                    <div>
                        <x-button class="w-full bg-pink-400 hover:bg-pink-500 text-white rounded-full py-2 font-semibold shadow-md transition justify-center">
                            💕 Daftar
                        </x-button>
                    </div>
                </form>

                {{-- Daftar dengan Google --}}
                <div class="mt-6">
                    <a href="{{ route('google.login') }}"
                       class="w-full flex items-center justify-center border border-gray-300 rounded-full py-2 shadow-sm bg-white hover:bg-gray-100 transition">
                        <img src="https://www.svgrepo.com/show/355037/google.svg" alt="Google Logo" class="w-5 h-5 mr-2">
                        <span class="text-gray-700 font-medium">Daftar dengan Google</span>
                    </a>
                </div>

                <div class="mt-6 text-center text-sm text-gray-600">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="text-pink-400 hover:underline font-medium">Masuk sekarang</a>
                </div>
            </div>
        </div>

        {{-- Bagian kanan: Background gambar --}}
        <div class="hidden lg:flex lg:w-1/2 relative">
            <img src="/images/couples.jpg" alt="Rental Pacar Background" class="object-cover w-full h-full">
            <div class="absolute inset-0"></div>
        </div>
    </div>
</x-guest-layout>
