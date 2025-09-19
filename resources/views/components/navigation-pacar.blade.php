<header class="bg-pink-600 text-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">

        {{-- Kiri: Logo dan Navigasi --}}
        <div class="flex items-center space-x-8">
            {{-- Logo --}}
            <a href="{{ route('pacar.dashboard') }}">
                <h1 class="text-2xl font-bold">Lovio</h1>
            </a>

            {{-- Navigasi Desktop --}}
            <nav class="hidden md:flex space-x-6">
                <a href="{{ route('pacar.dashboard') }}" class="hover:underline">Dashboard</a>
                <a href="{{ route('pacar.profile') }}" class="hover:underline">Profil</a>
                <a href="{{ route('pacar.booking.index') }}" class="hover:underline">Jadwal Booking</a>
                <a href="{{ route('pacar.comment') }}" class="hover:underline">Komentar</a>
            </nav>
        </div>

        {{-- Kanan: Hamburger + Profile --}}
        <div class="flex items-center space-x-4">
            {{-- Hamburger Mobile --}}
            <button id="menu-toggle" class="md:hidden focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            {{-- Profile Dropdown --}}
            <div x-data="{ open: false }" class="relative hidden md:flex">
                <button @click="open = !open" class="flex items-center space-x-2 focus:outline-none">
                    <img src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" class="w-8 h-8 rounded-full object-cover">
                    <span class="hidden sm:inline">{{ Auth::user()->name }}</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div x-show="open"
                     x-transition
                     @click.away="open = false"
                     class="absolute top-full right-0 mt-3 w-56 bg-gradient-to-br from-pink-100 via-white to-purple-100 backdrop-blur-md bg-opacity-90 text-gray-800 rounded-xl shadow-xl ring-1 ring-pink-300 z-50">
                    <a href="{{ route('pacar.profile') }}" class="block px-4 py-2 hover:bg-pink-200 transition rounded-md mx-2">Profile</a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left block px-4 py-2 hover:bg-pink-200 transition rounded-md mx-2">Keluar</button>
                    </form>
                </div>
            </div>
        </div>

    </div>

    {{-- Mobile Menu --}}
    <div id="mobile-menu" class="md:hidden hidden px-4 pb-4 space-y-2 bg-pink-500">
        <a href="{{ route('pacar.dashboard') }}" class="block hover:underline">Dashboard</a>
        <a href="{{ route('pacar.profile') }}" class="block hover:underline">Profil</a>
        <a href="{{ route('pacar.booking.index') }}" class="block hover:underline">Jadwal Booking</a>
        <a href="{{ route('pacar.comment') }}" class="block hover:underline">Komentar</a>

        {{-- Info dan Logout --}}
        <div class="border-t border-pink-300 pt-4 flex items-center space-x-3">
            <img src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" class="w-10 h-10 rounded-full object-cover">
            <div>
                <p class="font-semibold">{{ Auth::user()->name }}</p>
                <p class="text-sm text-pink-100">{{ Auth::user()->email }}</p>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}" class="pt-2">
            @csrf
            <button type="submit" class="block w-full text-left hover:underline">Keluar</button>
        </form>
    </div>
</header>

{{-- Script Toggle --}}
<script>
    document.getElementById('menu-toggle').addEventListener('click', function () {
        const menu = document.getElementById('mobile-menu');
        menu.classList.toggle('hidden');
    });
</script>
