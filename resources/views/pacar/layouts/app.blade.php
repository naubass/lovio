<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lovio - Panel Pacar</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js']) {{-- Sesuaikan dengan Vite Anda --}}

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
     integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
     crossorigin=""/>

    @livewireStyles

     <!-- Stack tambahan styles -->
    @stack('styles')
</head>
<body class="bg-pink-50 text-gray-800"> 

    {{-- Wrapper dengan Alpine --}}
    <div x-data="{ sidebarOpen: false }" class="flex h-screen overflow-hidden">

        {{-- Sidebar --}}
        <aside :class="{ '-ml-64': !sidebarOpen, 'ml-0': sidebarOpen }"
               class="w-64 bg-pink-600 text-white shadow-md fixed top-0 left-0 h-full z-40 transition-all duration-300 lg:ml-0 flex flex-col justify-between">

            {{-- Logo --}}
            <div>
                <div class="p-6 text-2xl font-bold border-b border-pink-400">
                    <a href="{{ route('pacar.dashboard') }}">Lovio</a>
                </div>

                {{-- Navigation --}}
                <nav class="px-4 pt-4 space-y-2 text-sm">
                    <a href="{{ route('pacar.dashboard') }}" class="block py-2 px-3 rounded hover:bg-pink-500 transition">Dashboard</a>
                    <a href="{{ route('pacar.profile') }}" class="block py-2 px-3 rounded hover:bg-pink-500 transition">Profile</a>
                    <a href="{{ route('pacar.booking.index') }}" class="block py-2 px-3 rounded hover:bg-pink-500 transition">Booking</a>
                    <a href="{{ route('pacar.comment') }}" class="block py-2 px-3 rounded hover:bg-pink-500 transition">Comment</a>
                    <a href="{{ route('pacar.schedule') }}" class="block py-2 px-3 rounded hover:bg-pink-500 transition">Schedule</a>
                </nav>
            </div>

            {{-- User Info --}}
            <div class="px-6 py-4 border-t border-pink-400">
                <div class="flex items-center space-x-3 mb-3">
                    <img src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" class="w-9 h-9 rounded-full object-cover border border-white shadow-sm">
                    <div>
                        <p class="text-sm font-semibold">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-pink-200 truncate">{{ Auth::user()->email }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center justify-center bg-white text-pink-600 font-semibold text-sm px-4 py-2 rounded hover:bg-pink-100 transition">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        {{-- Konten utama --}}
        <div class="flex-1 lg:ml-64 bg-white min-h-screen overflow-y-auto">

            {{-- Topbar --}}
            <header class="bg-white shadow-md py-4 px-6 flex justify-between items-center sticky top-0 z-30">
                {{-- Hamburger mobile --}}
                <button @click="sidebarOpen = !sidebarOpen" class="text-gray-700 focus:outline-none lg:hidden">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <h2 class="text-xl font-bold text-pink-600">Panel Pacar</h2>

                {{-- User Dropdown --}}
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center space-x-2 focus:outline-none">
                        <img src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" class="w-8 h-8 rounded-full object-cover">
                        <span class="text-sm font-medium text-gray-700 hidden sm:inline">{{ Auth::user()->name }}</span>
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    {{-- Dropdown --}}
                    <div x-show="open" @click.away="open = false" x-transition
                         class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-md shadow-lg z-50">
                        <div class="px-4 py-3 border-b">
                            <p class="text-sm font-semibold">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 hover:text-red-700 transition">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            {{-- Slot konten --}}
            <main class="px-6 py-6">
                {{ $slot }}
            </main>

            {{-- Footer
            <footer class="bg-white py-4 text-center text-sm text-gray-600 shadow-inner">
                &copy; {{ now()->year }} Lovio. All rights reserved.
            </footer> --}}
        </div>

    </div>

     <!-- Make sure you put this AFTER Leaflet's CSS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
     integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
     crossorigin=""></script>

    <!-- Stack tambahan scripts -->
    @stack('scripts')

    @livewireScripts
</body>
</html>
