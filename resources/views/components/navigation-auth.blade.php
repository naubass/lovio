<header class="bg-pink-600 text-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
        {{-- Kiri: Logo dan Menu --}}
        <div class="flex items-center space-x-8">
            {{-- Logo --}}
            <a href="{{ route('dashboard') }}">
                <h1 class="text-2xl font-bold">Lovio</h1>
            </a>

            {{-- Desktop Navigation --}}
            <nav class="hidden md:flex space-x-6">
                @auth
                    @role('customer')
                        <a href="{{ route('dashboard') }}" class="hover:underline">Dashboard</a>
                    @elserole('pacar')
                        <a href="{{ route('pacar.dashboard') }}" class="hover:underline">Your Dashboard</a>
                    @elserole('admin')
                        <a href="/admin" class="hover:underline">Admin</a>
                    @endrole
                @endauth
                <a href="{{ route('dashboard') }}" class="hover:underline">Daftar Pacar</a>
                <a href="#" class="hover:underline">Gallery</a>
                <a href="#testimoni" class="hover:underline">Testimoni</a>

            </nav>
        </div>

        {{-- Kanan: Hamburger (mobile) + Profile/Login --}}
        <div class="flex items-center space-x-4">
            {{-- Hamburger (Mobile) --}}
            <button id="menu-toggle" class="md:hidden focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            {{-- Auth/Profile --}}
            @auth
                {{-- Profile Dropdown (Desktop only) --}}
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
                        <a href="{{ route('dashboard.profile') }}" class="block px-4 py-2 hover:bg-pink-200 hover:text-pink-800 transition rounded-md mx-2">Profile</a>
                        <a href="{{ route('dashboard.list.booking') }}" class="block px-4 py-2 hover:bg-pink-200 hover:text-pink-800 transition rounded-md mx-2">Booking</a>
                        <a href="{{ route('dashboard.list.checkout') }}" class="block px-4 py-2 hover:bg-pink-200 hover:text-pink-800 transition rounded-md mx-2">Checkout</a>
                        <a href="{{ route('dashboard.transaction') }}" class="block px-4 py-2 hover:bg-pink-200 hover:text-pink-800 transition rounded-md mx-2">Transaction</a>
                        <a href="{{ route('dashboard.schedule') }}" class="block px-4 py-2 hover:bg-pink-200 hover:text-pink-800 transition rounded-md mx-2">Schedule</a>

                        @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                            <a href="{{ route('api-tokens.index') }}" class="block px-4 py-2 hover:bg-pink-200 hover:text-pink-800 transition rounded-md mx-2">API Tokens</a>
                        @endif

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left block px-4 py-2 hover:bg-pink-200 hover:text-pink-800 transition rounded-md mx-2">Keluar</button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="bg-white text-pink-600 px-4 py-2 rounded-full font-semibold hover:bg-pink-100 transition">Masuk</a>
            @endauth
        </div>

    </div>

    {{-- Mobile Menu --}}
    <div id="mobile-menu" class="md:hidden hidden px-4 pb-4 space-y-2 bg-pink-500">
        @role('customer')
            <a href="{{ route('dashboard') }}" class="block hover:underline mt-2">Dashboard</a>
        @elserole('pacar')
            <a href="{{ route('pacar.dashboard') }}" class="block hover:underline mt-2">Your Dashboard</a>
        @elserole('admin')
            <a href="/admin" class="block hover:underline mt-2">Admin</a>
        @endrole
        <a href="{{ route('pacars.index') }}" class="block hover:underline">Daftar Pacar</a>
        <a href="#" class="block hover:underline">Gallery</a>
        <a href="#testimoni" class="block hover:underline">Testimoni</a>

        @auth
            {{-- Profile Info Mobile --}}
            <div class="border-t border-pink-300 pt-4 flex items-center space-x-3">
                <img src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" class="w-10 h-10 rounded-full object-cover">
                <div>
                    <p class="font-semibold">{{ Auth::user()->name }}</p>
                    <p class="text-sm text-pink-100">{{ Auth::user()->email }}</p>
                </div>
            </div>


            <div class="pt-2 space-y-1">
                <a href="{{ route('dashboard.profile') }}" class="block hover:underline">Profile</a>
                <a href="{{ route('dashboard.list.booking') }}" class="block hover:underline">Booking</a>
                <a href="{{ route('dashboard.list.checkout') }}" class="block hover:underline">Checkout</a>
                <a href="{{ route('dashboard.transaction') }}" class="block hover:underline">Transaction</a>
                <a href="{{ route('dashboard.schedule') }}" class="block hover:underline">Schedule</a>

                @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                    <a href="{{ route('api-tokens.index') }}" class="block hover:underline">API Tokens</a>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left hover:underline">Keluar</button>
                </form>
            </div>
        @else
            <a href="{{ route('login') }}" class="block bg-white text-pink-600 text-center py-2 rounded-full font-semibold hover:bg-pink-100 transition">Masuk</a>
        @endauth
    </div>
</header>

{{-- Toggle Script --}}
<script>
    document.getElementById('menu-toggle').addEventListener('click', function () {
        const menu = document.getElementById('mobile-menu');
        menu.classList.toggle('hidden');
    });
</script>
