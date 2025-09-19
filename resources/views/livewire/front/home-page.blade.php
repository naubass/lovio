<div>

    {{-- Hero Carousel --}}
    <section class="relative">
        <div class="swiper heroSwiper">
            <div class="swiper-wrapper">
                {{-- Slide 1 --}}
                <div class="swiper-slide h-[400px] flex items-center justify-center bg-cover bg-center text-white relative"
                     style="background-image: url('/images/lovers.jpg')">
                    <div class="absolute inset-0 bg-black/50"></div>
                    <div class="relative z-10 text-center px-4">
                        <h1 class="text-3xl md:text-5xl font-bold mb-4" data-aos="fade-up">Sewa Pacar Impianmu</h1>
                        <p class="text-lg mb-6" data-aos="fade-up" data-aos-delay="200">Lovio siap menemani harimu dengan pasangan terbaik</p>
                        <a href="{{ route('pacars.index') }}" class="bg-white text-pink-600 font-semibold px-6 py-2 rounded-full hover:bg-pink-100 transition">Lihat Daftar Pacar</a>
                    </div>
                </div>
                {{-- Slide 2 --}}
                <div class="swiper-slide h-[400px] flex items-center justify-center bg-cover bg-center text-white relative"
                     style="background-image: url('/images/lovers2.jpg')">
                    <div class="absolute inset-0 bg-black/50"></div>
                    <div class="relative z-10 text-center px-4">
                        <h1 class="text-3xl md:text-5xl font-bold mb-4">Temukan Pasangan Sempurna</h1>
                        <p class="text-lg mb-6">Pilihan terbaik untuk kebahagiaanmu</p>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </section>

    {{-- Quick Links Section --}}
    <section class="relative -mt-10 z-20">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Card 1 -->
                <a href="{{ route('pacars.index') }}"
                class="bg-white shadow-lg rounded-2xl p-6 flex flex-col items-center text-center hover:shadow-xl transition"
                data-aos="fade-up" data-aos-delay="100">
                    <div class="w-14 h-14 flex items-center justify-center rounded-full bg-pink-100 text-pink-600 mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                            <path d="m11.645 20.91-.007-.003-.022-.012a15.247 15.247 0 0 1-.383-.218 25.18 25.18 0 0 1-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0 1 12 5.052 5.5 5.5 0 0 1 16.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 0 1-4.244 3.17 15.247 15.247 0 0 1-.383.219l-.022.012-.007.004-.003.001a.752.752 0 0 1-.704 0l-.003-.001Z" />
                        </svg>
                    </div>
                    <h4 class="text-lg font-semibold text-gray-800">Daftar Pacar</h4>
                    <p class="text-sm text-gray-600 mt-1">Temukan pasangan sesuai keinginanmu</p>
                </a>

                <!-- Card 2 -->
                <a href="{{ route('pricing.index') }}"
                class="bg-white shadow-lg rounded-2xl p-6 flex flex-col items-center text-center hover:shadow-xl transition"
                data-aos="fade-up" data-aos-delay="200">
                    <div class="w-14 h-14 flex items-center justify-center rounded-full bg-pink-100 text-pink-600 mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                            <path d="M9.375 3a1.875 1.875 0 0 0 0 3.75h1.875v4.5H3.375A1.875 1.875 0 0 1 1.5 9.375v-.75c0-1.036.84-1.875 1.875-1.875h3.193A3.375 3.375 0 0 1 12 2.753a3.375 3.375 0 0 1 5.432 3.997h3.943c1.035 0 1.875.84 1.875 1.875v.75c0 1.036-.84 1.875-1.875 1.875H12.75v-4.5h1.875a1.875 1.875 0 1 0-1.875-1.875V6.75h-1.5V4.875C11.25 3.839 10.41 3 9.375 3ZM11.25 12.75H3v6.75a2.25 2.25 0 0 0 2.25 2.25h6v-9ZM12.75 12.75v9h6.75a2.25 2.25 0 0 0 2.25-2.25v-6.75h-9Z" />
                        </svg>
                    </div>
                    <h4 class="text-lg font-semibold text-gray-800">Paket</h4>
                    <p class="text-sm text-gray-600 mt-1">Pilih paket sesuai kebutuhanmu</p>
                </a>

                <!-- Card 3 -->
                <a href="#testimoni"
                class="bg-white shadow-lg rounded-2xl p-6 flex flex-col items-center text-center hover:shadow-xl transition"
                data-aos="fade-up" data-aos-delay="300">
                    <div class="w-14 h-14 flex items-center justify-center rounded-full bg-pink-100 text-pink-600 mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                            <path d="M4.5 6.375a4.125 4.125 0 1 1 8.25 0 4.125 4.125 0 0 1-8.25 0ZM14.25 8.625a3.375 3.375 0 1 1 6.75 0 3.375 3.375 0 0 1-6.75 0ZM1.5 19.125a7.125 7.125 0 0 1 14.25 0v.003l-.001.119a.75.75 0 0 1-.363.63 13.067 13.067 0 0 1-6.761 1.873c-2.472 0-4.786-.684-6.76-1.873a.75.75 0 0 1-.364-.63l-.001-.122ZM17.25 19.128l-.001.144a2.25 2.25 0 0 1-.233.96 10.088 10.088 0 0 0 5.06-1.01.75.75 0 0 0 .42-.643 4.875 4.875 0 0 0-6.957-4.611 8.586 8.586 0 0 1 1.71 5.157v.003Z" />
                        </svg>
                    </div>
                    <h4 class="text-lg font-semibold text-gray-800">Testimoni</h4>
                    <p class="text-sm text-gray-600 mt-1">Lihat pengalaman pelanggan</p>
                </a>
            </div>
        </div>
    </section>

    {{-- Daftar Pacar Populer (Swiper) --}}
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h3 class="text-2xl font-bold text-center mb-8 text-pink-600" data-aos="fade-up">Pacar Pilihan Minggu Ini</h3>

            <div class="swiper pacarSwiper">
                <div class="swiper-wrapper">
                    @foreach ($pacars as $pacar)
                        <div class="swiper-slide">
                            <div class="bg-white shadow rounded-lg overflow-hidden hover:shadow-xl transition" data-aos="fade-up">
                                <img src="{{ Storage::url($pacar->user->profile_photo_path) }}" alt="{{ $pacar->name }}" class="w-full h-64 object-cover">
                                <div class="p-4">
                                    <h4 class="text-xl font-semibold">{{ $pacar->name }}</h4>
                                    <p class="text-sm text-gray-600 mb-2">{{ $pacar->categories->pluck('name')->join(', ') }}</p>
                                    <p class="text-pink-600 font-bold">Rp{{ number_format($pacar->harga_per_jam, 0, ',', '.') }}/jam</p>
                                    <a href="{{ route('pacars.show', $pacar->slug) }}" class="inline-block mt-4 bg-pink-600 text-white px-4 py-2 rounded-full font-semibold hover:bg-pink-700 transition">Lihat Detail</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div><br><br>
                <div class="swiper-pagination mt-6"></div>
            </div>
        </div>
    </section>

        {{-- Artikel Section --}}
        <section class="py-16 bg-gray-50">
            <div class="container mx-auto px-4">
                <h3 class="text-2xl font-bold text-center mb-12 text-pink-600" data-aos="fade-up">
                    Artikel & Tips Menarik
                </h3>

                <!-- Swiper Container -->
                <div class="swiper mySwiper">
                    <div class="swiper-wrapper">
                        <!-- Slide 1 -->
                        <div class="swiper-slide grid md:grid-cols-2 gap-10 items-center">
                            <div data-aos="fade-right">
                                <img src="/images/lovers.jpg" alt="Tips Pasangan Sewa"
                                    class="w-full h-80 object-cover rounded-2xl shadow-lg">
                            </div>
                            <div data-aos="fade-left">
                                <h4 class="text-2xl font-semibold mb-4">Tips Memilih Pasangan Sewa yang Cocok</h4>
                                <p class="text-gray-600 leading-relaxed">
                                    Memilih pasangan sewa yang cocok itu penting agar pengalamanmu lebih menyenangkan.
                                    Pastikan kamu memperhatikan profil, kategori, serta testimoni sebelum menentukan pilihan.
                                </p>
                            </div>
                        </div>

                        <!-- Slide 2 -->
                        <div class="swiper-slide grid md:grid-cols-2 gap-10 items-center">
                            <div>
                                <img src="/images/couples2.jpg" alt="Tips Komunikasi"
                                    class="w-full h-80 object-cover rounded-2xl shadow-lg">
                            </div>
                            <div>
                                <h4 class="text-2xl font-semibold mb-4">Bangun Komunikasi yang Baik</h4>
                                <p class="text-gray-600 leading-relaxed">
                                    Setelah memilih pasangan, pastikan komunikasi berjalan lancar.
                                    Sampaikan dengan jelas apa yang kamu harapkan agar tidak ada salah paham.
                                </p>
                            </div>
                        </div>

                        <!-- Slide 3 -->
                        <div class="swiper-slide grid md:grid-cols-2 gap-10 items-center">
                            <div>
                                <img src="/images/lovers2.jpg" alt="Tips Batasan"
                                    class="w-full h-80 object-cover rounded-2xl shadow-lg">
                            </div>
                            <div>
                                <h4 class="text-2xl font-semibold mb-4">Tetapkan Batasan yang Nyaman</h4>
                                <p class="text-gray-600 leading-relaxed">
                                    Setiap orang punya kenyamanan berbeda. 
                                    Tentukan batasan sejak awal agar interaksi terasa aman dan menyenangkan.
                                </p>
                            </div>
                        </div>

                        <!-- Slide 4 -->
                        <div class="swiper-slide grid md:grid-cols-2 gap-10 items-center">
                            <div>
                                <img src="/images/couples.jpg" alt="Tips Pengalaman"
                                    class="w-full h-80 object-cover rounded-2xl shadow-lg">
                            </div>
                            <div>
                                <h4 class="text-2xl font-semibold mb-4">Fokus pada Pengalaman Positif</h4>
                                <p class="text-gray-600 leading-relaxed">
                                    Tujuan sewa pasangan adalah menciptakan pengalaman menyenangkan. 
                                    Nikmati momen tanpa terlalu banyak ekspektasi agar lebih natural.
                                </p>
                            </div>
                        </div>
                    </div>
                    <br><br><br>

                    <!-- Swiper Pagination & Navigation -->
                    <div class="swiper-pagination mt-6"></div>
                </div>
            </div>
        </section>

    {{-- Testimoni Slider --}}
    <section id="testimoni" class="py-16 bg-pink-50">
        <div class="container mx-auto px-4">
            <h3 class="text-2xl font-bold text-center mb-8 text-pink-600" data-aos="fade-up">Apa Kata Mereka?</h3>
            <div class="swiper testiSwiper">
                <div class="swiper-wrapper">
                    @foreach ($testimonials as $testi)
                        <div class="swiper-slide">
                            <div class="bg-white p-6 shadow rounded-lg flex flex-col items-center text-center" data-aos="fade-up">
                                <img src="{{ $testi->photo ? Storage::url($testi->photo) : '/default-avatar.png' }}"
                                     alt="{{ $testi->name }}"
                                     class="w-16 h-16 rounded-full object-cover mb-4">
                                <p class="italic text-gray-700 mb-2">“{{ $testi->description }}”</p>
                                <p class="font-semibold text-pink-600">- {{ $testi->name }}</p>
                            </div>
                        </div>
                    @endforeach
                </div><br><br>
                <div class="swiper-pagination mt-6"></div>
            </div>
        </div>
    </section>

    <!-- Peraturan Section -->
    <section id="rules" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h3 class="text-2xl font-bold text-center mb-8 text-pink-600" data-aos="fade-up">
            Peraturan Saat Rental Pacar
            </h3>
            <div class="max-w-3xl mx-auto space-y-6">
            
            <!-- Rule 1 -->
            <div class="flex items-start space-x-3" data-aos="fade-up" data-aos-delay="100">
                <svg class="w-6 h-6 text-red-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path d="M18 12H6"></path>
                <circle cx="12" cy="12" r="10"></circle>
                </svg>
                <p class="text-gray-700 leading-relaxed">
                Dilarang melakukan kontak fisik yang berlebihan tanpa persetujuan.
                </p>
            </div>

            <!-- Rule 2 -->
            <div class="flex items-start space-x-3" data-aos="fade-up" data-aos-delay="200">
                <svg class="w-6 h-6 text-blue-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path d="M12 4.354a4 4 0 010 7.292M6 20h12a2 2 0 002-2v-5a9 9 0 10-18 0v5a2 2 0 002 2z"></path>
                </svg>
                <p class="text-gray-700 leading-relaxed">
                Hormati privasi dan batasan yang sudah ditentukan pasangan sewa.
                </p>
            </div>

            <!-- Rule 3 -->
            <div class="flex items-start space-x-3" data-aos="fade-up" data-aos-delay="300">
                <svg class="w-6 h-6 text-yellow-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path d="M17 8h2a2 2 0 012 2v9a2 2 0 01-2 2h-2M7 8H5a2 2 0 00-2 2v9a2 2 0 002 2h2m10-9l-4-4m0 0l-4 4m4-4v12"></path>
                </svg>
                <p class="text-gray-700 leading-relaxed">
                Gunakan bahasa yang sopan dan jangan melakukan pelecehan verbal maupun non-verbal.
                </p>
            </div>

            <!-- Rule 4 -->
            <div class="flex items-start space-x-3" data-aos="fade-up" data-aos-delay="400">
                <svg class="w-6 h-6 text-green-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="text-gray-700 leading-relaxed">
                Tepat waktu dalam penggunaan jasa, baik saat penjemputan maupun pengembalian waktu sewa.
                </p>
            </div>

            <!-- Rule 5 -->
            <div class="flex items-start space-x-3" data-aos="fade-up" data-aos-delay="500">
                <svg class="w-6 h-6 text-purple-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="text-gray-700 leading-relaxed">
                Dilarang meminta aktivitas yang melanggar hukum atau norma sosial.
                </p>
            </div>

            <!-- Rule 6 -->
            <div class="flex items-start space-x-3" data-aos="fade-up" data-aos-delay="600">
                <svg class="w-6 h-6 text-pink-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path d="M17 9V7a5 5 0 00-10 0v2M5 9h14v12H5z"></path>
                </svg>
                <p class="text-gray-700 leading-relaxed">
                Segala bentuk biaya tambahan di luar perjanjian harus dikomunikasikan dengan jelas.
                </p>
            </div>

            <p class="mt-8 text-center text-pink-600 font-semibold" data-aos="fade-up" data-aos-delay="700">
                Dengan menggunakan layanan ini, berarti kamu setuju mematuhi semua peraturan yang berlaku.
            </p>
            </div>
        </div>
    </section>

    {{-- Swiper & AOS Script --}}
    <script src="https://kit.fontawesome.com/your-key.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        new Swiper(".heroSwiper", {
            loop: true,
            pagination: { el: ".heroSwiper .swiper-pagination", clickable: true },
            autoplay: { delay: 4000 }, // lebih lama antar slide
            speed: 1000, // lebih smooth transisinya
        });

        new Swiper(".pacarSwiper", {
            loop: true,
            slidesPerView: 1,
            spaceBetween: 16,
            pagination: { el: ".pacarSwiper .swiper-pagination", clickable: true },
            breakpoints: {
                640: { slidesPerView: 2 },
                1024: { slidesPerView: 3 },
            },
            autoplay: { delay: 5000 },
            speed: 800,
        });

        new Swiper(".testiSwiper", {
            loop: true,
            slidesPerView: 1,
            spaceBetween: 24,
            pagination: { el: ".testiSwiper .swiper-pagination", clickable: true },
            breakpoints: {
                768: { slidesPerView: 2 },
                1024: { slidesPerView: 3 },
            },
            autoplay: { delay: 4000 },
            speed: 1000,
        });

        const swiper = new Swiper(".mySwiper", {
            loop: true,
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            speed: 1000,
        });

        AOS.init({ duration: 1000, once: true });
    </script>
</div>
