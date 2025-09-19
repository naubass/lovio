<x-guest-layout>
    <div class="min-h-screen flex">
        {{-- Bagian kiri: Form login --}}
        <div class="w-full lg:w-1/2 flex items-center justify-center bg-gradient-to-b p-10 relative">
            {{-- Logo --}}
            <div class="absolute top-6 left-6">
                <img src="/images/LOVIO logo.png" alt="Lovio Logo" class="w-16 h-16">
            </div>

            {{-- Card login --}}
            <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl p-8 z-10">
                <h2 class="text-center text-2xl text-pink-500 font-romantic mb-7">
                    Welcome To Lovio 💖
                </h2>

                <x-validation-errors class="mb-4" />

                @if (session('status'))
                    <div class="mb-4 font-medium text-sm text-green-600">
                        {{ session('status') }}
                    </div>
                @endif

                {{-- Form Login --}}
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-4">
                        <x-label for="email" value="Alamat Email" class="text-pink-500 font-semibold" />
                        <x-input id="email" class="block mt-1 w-full border-pink-300 focus:ring-pink-500 focus:border-pink-500 rounded-full" 
                                 type="email" name="email" :value="old('email')" required autofocus />
                    </div>

                    <div class="mb-4">
                        <x-label for="password" value="Kata Sandi" class="text-pink-500 font-semibold" />
                        <x-input id="password" class="block mt-1 w-full border-pink-300 focus:ring-pink-500 focus:border-pink-500 rounded-full" 
                                 type="password" name="password" required />
                    </div>

                    <div class="flex items-center justify-between mb-6">
                        <label for="remember_me" class="flex items-center">
                            <x-checkbox id="remember_me" name="remember" />
                            <span class="ml-2 text-sm text-gray-600">Ingat saya</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a class="text-sm text-pink-500 hover:text-pink-600" href="{{ route('password.request') }}">
                                Lupa kata sandi?
                            </a>
                        @endif
                    </div>

                    <div>
                        <x-button class="w-full bg-pink-400 hover:bg-pink-500 text-white rounded-full py-2 font-semibold shadow-md transition justify-center">
                            💌 Masuk
                        </x-button>
                    </div>
                </form>

                {{-- Login dengan Google --}}
                <div class="mt-6">
                    <a href="{{ route('google.login') }}"
                       class="w-full flex items-center justify-center border border-gray-300 rounded-full py-2 shadow-sm bg-white hover:bg-gray-100 transition">
                        <img src="https://www.svgrepo.com/show/355037/google.svg" alt="Google Logo" class="w-5 h-5 mr-2">
                        <span class="text-gray-700 font-medium">Masuk dengan Google</span>
                    </a>
                </div>

                <div class="mt-6 text-center text-sm text-gray-600">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="text-pink-400 hover:underline font-medium">Daftar sekarang</a>
                </div>
            </div>
        </div>

        {{-- Bagian kanan: Background gambar --}}
        <div class="hidden lg:flex lg:w-1/2 relative">
            <img src="/images/lovers2.jpg" alt="Rental Pacar Background" class="object-cover w-full h-full">
            <div class="absolute inset-0"></div>
        </div>
    </div>
</x-guest-layout>
