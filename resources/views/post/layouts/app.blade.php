<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Lovio') }} - @yield('title', 'Rental Pacar')</title>

    <!-- Swiper.js CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
     integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
     crossorigin=""/>

    <!-- Vite build -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Livewire Styles -->
    @livewireStyles

    <!-- Stack tambahan styles -->
    @stack('styles')
</head>
<body class="bg-pink-50 text-gray-800">

    {{-- Navbar --}}
    <x-navigation-auth />

    {{-- Content --}}
    <main class="container mx-auto px-4 py-6 min-h-[80vh]">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="bg-white py-6 shadow-inner text-center text-sm text-gray-600">
        &copy; {{ now()->year }} Lovio. All rights reserved.
    </footer>

    <!-- Make sure you put this AFTER Leaflet's CSS -->
 <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
     integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
     crossorigin=""></script>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            new Swiper(".hero-swiper", {
                loop: true, 
                autoplay: {
                    delay: 2000,
                    disableOnInteraction: false,
                },
                speed: 1300,
                effect: "slide",
                pagination: {
                    el: ".swiper-pagination",
                    clickable: true,
                },
            });
        });
    </script>

    <!-- Stack tambahan scripts -->
    @stack('scripts')

    <!-- Livewire Scripts -->
    @livewireScripts
</body>
</html>
