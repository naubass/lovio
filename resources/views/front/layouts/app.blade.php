<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'Lovio - Rental Pacar Online')</title>

    {{-- Swiper.js CDN --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    {{-- AOS (Animate on Scroll) --}}
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css"/>

    @vite('resources/css/app.css')
    @livewireStyles
</head>
<body class="bg-white text-gray-800">

    {{-- Header --}}
    <header class="bg-pink-600 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('home') }}">
            <h1 class="text-2xl font-bold">Lovio</h1>
            </a>

            {{-- Hamburger (Mobile) --}}
            <button id="menu-toggle" class="md:hidden focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            {{-- Desktop Nav --}}
            <nav class="hidden md:flex space-x-6 items-center">
                <a href="{{ route('home') }}" class="hover:underline">Beranda</a>
                <a href="{{ route('pacars.index') }}" class="hover:underline">Daftar Pacar</a>
                <a href="{{ route('pricing.index') }}" class="hover:underline">Paket</a>
                <a href="#testimoni" class="hover:underline">Testimoni</a>
                <a href="{{ route('login') }}" class="bg-white text-pink-600 px-4 py-2 rounded-full font-semibold hover:bg-pink-100 transition">Masuk</a>
            </nav>
        </div>

        {{-- Mobile Nav --}}
        <div id="mobile-menu" class="md:hidden hidden px-4 pb-4 space-y-2 bg-pink-500">
            <a href="{{ route('home') }}" class="block hover:underline">Beranda</a>
            <a href="{{ route('pacars.index') }}" class="block hover:underline">Daftar Pacar</a>
            <a href="{{ route('pricing.index') }}" class="block hover:underline">Paket</a>
            <a href="#testimoni" class="block hover:underline">Testimoni</a>
            <a href="{{ route('login') }}" class="block bg-white text-pink-600 px-4 py-2 rounded-full font-semibold hover:bg-pink-100 text-center transition">Masuk</a>
        </div>

        {{-- Toggle script --}}
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const toggle = document.getElementById('menu-toggle');
                const menu = document.getElementById('mobile-menu');
                toggle.addEventListener('click', () => {
                    menu.classList.toggle('hidden');
                });
            });
        </script>
    </header>

    {{-- Main Content --}}
    <main>
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="bg-gray-100 mt-16 py-6 text-center text-gray-500 text-sm">
        &copy; {{ date('Y') }} Lovio. Semua Hak Dilindungi.
    </footer>

    @livewireScripts

</body>
</html>
