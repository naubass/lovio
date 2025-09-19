<!-- Background Section -->
<div class="min-h-screen bg-cover bg-center relative" style="background-image: url('/images/kaminah.jpg')">
    <!-- Overlay -->
    <div class="absolute inset-0 bg-gradient-to-b from-pink-900/70 via-pink-800/50 to-pink-700/70"></div>

    <!-- Content -->
    <div class="relative z-10 flex items-center justify-center min-h-screen px-4">
        <div class="max-w-4xl w-full grid grid-cols-1 md:grid-cols-2 gap-8">

            <!-- Left Side (Optional Info / Branding) -->
            <div class="hidden md:flex flex-col justify-center text-white space-y-4 px-6">
                <h1 class="text-3xl font-extrabold leading-snug">
                    Lengkapi Profil Anda<br>
                    <span class="text-pink-300">Agar lebih terpercaya</span>
                </h1>
                <p class="text-pink-100 text-lg leading-relaxed">
                    Data yang lengkap akan memudahkan pengguna lain mengenal Anda. 
                    Jangan lupa gunakan bio yang menarik agar lebih menonjol.
                </p>
                <ul class="space-y-2 text-sm">
                    <li class="flex items-center space-x-2">
                        <svg class="w-5 h-5 text-pink-300" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round"
                             d="M5 13l4 4L19 7"/></svg>
                        <span>Data aman & rahasia</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <svg class="w-5 h-5 text-pink-300" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round"
                             d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Wajib usia minimal 18 tahun</span>
                    </li>
                </ul>
            </div>

            <!-- Form Card -->
            <div class="bg-white/95 backdrop-blur-md shadow-2xl rounded-2xl p-8 border border-pink-100 ">
                <h2 class="text-2xl font-bold mb-6 text-center text-pink-600">
                    Lengkapi Profil Anda
                </h2>

                <form wire:submit.prevent="submit" class="grid grid-cols-1 gap-6">
                    
                    <!-- Gender -->
                    <div>
                        <label class="block font-semibold mb-1">Gender</label>
                        <select wire:model="gender_id" class="w-full border p-3 rounded-lg focus:ring-2 focus:ring-pink-500 focus:outline-none">
                            <option value="">-- Pilih Gender --</option>
                            @foreach ($genders as $gender)
                                <option value="{{ $gender->id }}">{{ ucfirst($gender->name) }}</option>
                            @endforeach
                        </select>
                        @error('gender_id') 
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div> 
                        @enderror
                    </div>

                    <!-- Lokasi -->
                    <div>
                        <label class="block font-semibold mb-1">Lokasi</label>
                        <select wire:model="location_id" class="w-full border p-3 rounded-lg focus:ring-2 focus:ring-pink-500 focus:outline-none">
                            <option value="">-- Pilih Lokasi --</option>
                            @foreach ($locations as $location)
                                <option value="{{ $location->id }}">{{ ucfirst($location->city) }}, {{ ucfirst($location->province) }}</option>
                            @endforeach
                        </select>
                        @error('location_id') 
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div> 
                        @enderror
                    </div>

                    <!-- Tanggal Lahir -->
                    <div>
                        <label class="block font-semibold mb-1">Tanggal Lahir</label>
                        <input type="date"
                            wire:model="birth_date"
                            class="w-full border p-3 rounded-lg focus:ring-2 focus:ring-pink-500 focus:outline-none"
                            max="{{ now()->subYears(18)->format('Y-m-d') }}"
                            min="{{ now()->subYears(30)->format('Y-m-d') }}">
                        @error('birth_date') 
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div> 
                        @enderror
                    </div>

                    <!-- Nomor Telepon -->
                    <div>
                        <label class="block font-semibold mb-1">Nomor Telepon</label>
                        <input type="text" wire:model="phone" 
                            class="w-full border p-3 rounded-lg focus:ring-2 focus:ring-pink-500 focus:outline-none" 
                            placeholder="08xxxxxxxxxx">
                        @error('phone') 
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div> 
                        @enderror
                    </div>

                    <!-- Bio -->
                    <div class="md:col-span-2">
                        <label class="block font-semibold mb-1">Bio</label>
                        <textarea wire:model="bio" rows="4" 
                            class="w-full border p-3 rounded-lg focus:ring-2 focus:ring-pink-500 focus:outline-none" 
                            placeholder="Ceritakan tentang dirimu..."></textarea>
                        @error('bio') 
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div> 
                        @enderror
                    </div>

                    <!-- Button -->
                    <div class="md:col-span-2 text-center">
                        <button type="submit" class="bg-pink-600 hover:bg-pink-700 text-white font-semibold px-8 py-3 rounded-lg shadow-lg transition duration-200">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
