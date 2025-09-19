<div class="bg-gradient-to-b from-rose-50 to-pink-100 min-h-screen py-16">

    {{-- Judul & Deskripsi --}}
    <div class="max-w-4xl mx-auto px-4 text-center mb-16">
        <h2 class="text-4xl md:text-5xl font-extrabold text-rose-600 mb-4 tracking-tight">
            💞 Pilih Paket Sesuai Kebutuhanmu
        </h2>
        <p class="text-gray-600 text-lg max-w-2xl mx-auto">
            Nikmati pengalaman spesial bersama pacar virtual <span class="font-semibold text-rose-500">Lovio</span>. Pilih paket terbaik untuk kebahagiaanmu!
        </p>
    </div>

    {{-- Daftar Paket --}}
    <div class="max-w-6xl mx-auto px-4">
        @if ($pricings->isEmpty())
            <p class="text-center text-gray-400">Belum ada paket tersedia saat ini.</p>
        @else
            <div class="flex flex-wrap justify-center gap-10">
                @foreach ($pricings as $pricing)
                    <div class="w-full sm:w-[300px] md:w-[320px]">
                        <div class="bg-white rounded-2xl border border-rose-200 shadow-lg hover:shadow-2xl transition duration-300 transform hover:scale-105 overflow-hidden flex flex-col h-full">
                            <div class="p-6 flex-grow flex flex-col items-center text-center space-y-4">
                                <h3 class="text-2xl font-bold text-rose-600">{{ $pricing->name }}</h3>
                                <p class="text-gray-500 text-sm">{{ $pricing->description }}</p>
                                <div class="text-4xl font-extrabold text-rose-700">
                                    Rp{{ number_format($pricing->price, 0, ',', '.') }}
                                    <div class="text-sm font-medium text-gray-500">/paket</div>
                                </div>
                                <ul class="text-sm text-gray-700 space-y-2 text-left w-full mt-4">
                                    <li class="flex items-start gap-2"><span class="text-rose-500">✔️</span> Chat 24 Jam dengan Pacar</li>
                                    <li class="flex items-start gap-2"><span class="text-rose-500">✔️</span> Video Call hingga 1 Jam</li>
                                    <li class="flex items-start gap-2"><span class="text-rose-500">✔️</span> Dukungan Emosional & Curhat</li>
                                    <li class="flex items-start gap-2"><span class="text-rose-500">✔️</span> Kesempatan Offline Date (jika tersedia)</li>
                                </ul>
                            </div>
                            <div class="px-6 pb-6 mt-auto">
                                <a href="{{ route('dashboard.pacars.booking', ['pacar' => $pacar->id, 'pricing' => $pricing->id]) }}"
                                    class="block w-full text-center bg-rose-500 hover:bg-rose-600 text-white py-2 rounded-full font-semibold transition duration-200">
                                    ❤️ Pilih Paket
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Section Benefit --}}
    <div class="bg-white mt-24 py-16 border-t border-pink-200">
        <div class="max-w-5xl mx-auto px-4 text-center">
            <h3 class="text-3xl font-bold text-rose-600 mb-10">✨ Mengapa Memilih Lovio?</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-left">
                <div class="bg-rose-50 p-6 rounded-xl shadow-md border border-rose-100">
                    <h4 class="text-xl font-semibold text-rose-600 mb-2">💖 Pacar Virtual Terverifikasi</h4>
                    <p class="text-gray-600 text-sm">Semua pacar telah melalui proses verifikasi dan pelatihan profesional agar pengalaman kamu menyenangkan & aman.</p>
                </div>
                <div class="bg-rose-50 p-6 rounded-xl shadow-md border border-rose-100">
                    <h4 class="text-xl font-semibold text-rose-600 mb-2">🔒 Privasi & Keamanan</h4>
                    <p class="text-gray-600 text-sm">Data dan percakapan kamu kami lindungi dengan sistem enkripsi canggih.</p>
                </div>
                <div class="bg-rose-50 p-6 rounded-xl shadow-md border border-rose-100">
                    <h4 class="text-xl font-semibold text-rose-600 mb-2">🎀 Banyak Pilihan Paket</h4>
                    <p class="text-gray-600 text-sm">Sesuaikan dengan kebutuhan & budget kamu – dari yang hemat hingga premium!</p>
                </div>
            </div>
        </div>
    </div>
</div>
