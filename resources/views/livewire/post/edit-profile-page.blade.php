<div class="bg-white shadow rounded-lg p-6 sm:p-8">
    <h2 class="text-xl font-semibold text-gray-800 mb-6">Edit Informasi Tambahan</h2>

    @if (session()->has('message'))
        <div class="p-4 mb-6 text-sm text-green-700 bg-green-100 border border-green-300 rounded-md">
            {{ session('message') }}
        </div>
    @endif

    <form wire:submit.prevent="updateProfile" class="space-y-6">
        <!-- Phone -->
        <div>
            <x-label for="phone" value="Nomor Telepon" class="block mb-1 text-sm font-medium text-gray-700" />
            <x-input id="phone" type="text" class="w-full border-gray-300 rounded-md shadow-sm" wire:model.defer="phone" />
            <x-input-error for="phone" class="mt-1 text-sm text-red-600" />
        </div>

        <!-- Bio -->
        <div>
            <x-label for="bio" value="Bio" class="block mb-1 text-sm font-medium text-gray-700" />
            <textarea id="bio" rows="3" wire:model.defer="bio"
                class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-200 focus:border-indigo-300"></textarea>
            <x-input-error for="bio" class="mt-1 text-sm text-red-600" />
        </div>

        <!-- Location -->
        <div>
            <x-label for="location" value="Lokasi" class="block mb-1 text-sm font-medium text-gray-700" />
            <select id="location" wire:model="location"
                class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-200 focus:border-indigo-300">
                <option value="">-- Pilih Lokasi --</option>
                @foreach ($locations as $item)
                    <option value="{{ $item->id }}">{{ $item->city }}, {{ $item->province }}</option>
                @endforeach
            </select>
            <x-input-error for="location" class="mt-1 text-sm text-red-600" />
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end pt-4">
            <x-button class="px-6 py-2">Simpan</x-button>
        </div>
    </form>
</div>
