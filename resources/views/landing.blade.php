@extends('layouts.app')

@section('content')

<!-- ======================== STYLE TAMBAHAN ======================== -->
<style>
    /* Alinea paragraf */
    .indent-paragraph p {
        text-indent: 2.5rem;
        margin-bottom: 1rem;
    }

    /* Import font Arabic */
    @import url('https://fonts.googleapis.com/css2?family=Amiri&family=Scheherazade+New:wght@400;700&family=Noto+Naskh+Arabic:wght@400;700&display=swap');

    /* Style tulisan Arab */
    .font-arabic {
        font-family: "Amiri", "Scheherazade New", "Noto Naskh Arabic", serif;
        font-size: 1.6rem;
        line-height: 2.4rem;
        direction: rtl;
    }

    /* ========== PROFIL PONDOK BACKGROUND ========== */
    .profil-bg {
        background-image: url("{{ asset('img/mmq4.jpg') }}");
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        position: relative;
    }

    .profil-bg::before {
        content: "";
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.55);
        z-index: 0;
    }

    .profil-content {
        position: relative;
        z-index: 10;
    }
</style>
<!-- ================================================================ -->


<!-- Hero Section -->
<section class="relative w-full h-[500px] md:h-[600px] overflow-hidden">

    <div class="swiper heroSwiper w-full h-full relative z-0">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <img src="{{ asset('img/mmq4.jpg') }}" class="w-full h-full object-cover" alt="slide1">
            </div>
            <div class="swiper-slide">
                <img src="{{ asset('img/mmq2.jpg') }}" class="w-full h-full object-cover" alt="slide2">
            </div>
            <div class="swiper-slide">
                <img src="{{ asset('img/mmq3.jpg') }}" class="w-full h-full object-cover" alt="slide3">
            </div>
        </div>
    </div>

    <div class="absolute inset-0 bg-black/55 z-20 flex flex-col items-center justify-center text-center px-6">
        <h2 class="text-3xl md:text-5xl font-extrabold text-white drop-shadow-lg mb-3" data-aos="fade-down">
            Ma'had Mambaul Qur'an
        </h2>

        <p class="text-lg md:text-xl text-white/95 font-medium drop-shadow-md mb-6 max-w-2xl"
            data-aos="fade-up"
            data-aos-delay="150">
            PPDB Santri 2025/2026 — Pondok Pesantren Modern | Generasi Qurani dan Mandiri
        </p>

        @guest
            <a href="{{ route('register') }}"
                class="bg-green-600 text-white px-7 py-3 rounded-lg font-semibold shadow-lg hover:bg-green-700 transition"
                data-aos="zoom-in"
                data-aos-delay="300">
                Daftar Sekarang
            </a>
        @else
            <a href="{{ route('user.dashboard') }}"
                class="bg-green-600 text-white px-7 py-3 rounded-lg font-semibold shadow-lg hover:bg-green-700 transition"
                data-aos="zoom-in"
                data-aos-delay="300">
                Masuk ke Dashboard
            </a>
        @endguest
    </div>

    <style>
        .heroSwiper .swiper-slide img {
            transform-origin: center;
            transition: transform 8s ease;
        }
        .heroSwiper .swiper-slide-active img {
            transform: scale(1.08);
        }
    </style>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            function initSwiper() {
                if (typeof Swiper === "undefined") {
                    return setTimeout(initSwiper, 150);
                }
                new Swiper(".heroSwiper", {
                    effect: "fade",
                    fadeEffect: { crossFade: true },
                    loop: true,
                    autoplay: { delay: 3800, disableOnInteraction: false },
                    speed: 1200,
                });
            }
            initSwiper();
        });
    </script>
</section>
<!-- End Hero -->



<!-- Tentang -->
<section class="py-20 bg-white dark:bg-gray-900" id="tentang">
    <div class="max-w-6xl mx-auto px-4 md:flex md:items-center gap-10" data-aos="fade-up">

        <div class="md:w-1/2 mb-8 md:mb-0">
            <img src="{{ asset('img/mmq6.jpg') }}"
                 alt="Tentang Pondok"
                 class="rounded-xl shadow-md w-full h-auto object-cover"
                 loading="lazy">
        </div>

        <div class="md:w-1/2">
            <h2 class="text-3xl font-bold mb-4 text-green-700 dark:text-green-400">
                Tentang Kami
            </h2>

            <p class="text-gray-700 dark:text-gray-300 leading-relaxed text-justify indent-paragraph">
                Pondok Pesantren Modern Kalibeber adalah lembaga pendidikan Islam yang memadukan nilai-nilai
                keislaman, kedisiplinan, dan teknologi modern.

                <br><br>

                Kami berkomitmen mencetak generasi santri yang unggul dalam akhlak, ilmu pengetahuan, serta siap menghadapi
                tantangan zaman dengan integritas dan semangat inovasi.
            </p>

            <a href="{{ route('tentang.kami') }}"
               class="inline-block mt-5 bg-green-600 text-white px-6 py-3 rounded-lg font-semibold shadow-md hover:bg-green-700 transition">
                Baca Selengkapnya
            </a>
        </div>
    </div>
</section>




<!-- Informasi -->
<section class="py-16 bg-gray-100 dark:bg-gray-900" id="informasi">
    <div class="max-w-6xl mx-auto px-4 space-y-16" data-aos="fade-up">
        <h2 class="text-3xl font-bold mb-4 text-green-700 dark:text-green-400">Informasi Kegiatan</h2>

        {{-- Contoh card informasi --}}
        <div class="flex flex-col md:flex-row items-center gap-10">
            <div class="md:w-1/2">
                <img src="{{ asset('img/mmq3.jpg') }}" alt="gambar" class="rounded-xl object-cover w-full h-64 shadow-lg">
            </div>

            <div class="md:w-1/2">
                <h2 class="text-2xl font-bold text-green-700 dark:text-green-400 mb-2">
                    Kegiatan Santri
                </h2>
                <p class="text-gray-700 dark:text-gray-300 leading-relaxed text-justify indent-paragraph">
                    Kegiatan santri putra dan putri di Pondok Pesantren Ma’had Mamba’ul Qur’an tersusun secara terprogram, rapi, dan berkesinambungan. Seluruh aktivitas dirancang untuk membentuk santri yang berakhlak, disiplin, mandiri, serta dekat dengan Al-Qur’an.
                </p>
            </div>
        </div>

        @if($informasi->isEmpty())
            <p class="text-center text-gray-500 dark:text-gray-400">Belum ada informasi yang tersedia.</p>
        @endif

        <a href="{{ route('informasi.kegiatan') }}"
           class="inline-block mt-5 bg-green-600 text-white px-6 py-3 rounded-lg font-semibold shadow-md hover:bg-green-700 transition">
           Baca Selengkapnya →
        </a>

    </div>
</section>




<!-- Alur Pendaftaran -->
<section class="py-16 bg-white dark:bg-gray-900" id="alur">
    <div class="max-w-6xl mx-auto px-4" data-aos="fade-up">
        <h2 class="text-3xl font-bold text-center text-green-700 dark:text-green-400 mb-12">
            Alur Pendaftaran
        </h2>

        <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-8">
            @foreach ([
                ['step' => '1', 'title' => 'Mengisi Data Formulir', 'desc' => 'Calon santri mengisi seluruh data pada formulir pendaftaran...'],
                ['step' => '2', 'title' => 'Upload Berkas dan Foto', 'desc' => 'Setelah data formulir lengkap, calon santri diminta untuk mengunggah berkas persyaratan...'],
                ['step' => '3', 'title' => 'Cetak Kartu Pendaftaran', 'desc' => 'Calon santri dapat mencetak atau mengunduh kartu tersebut...'],
                ['step' => '4', 'title' => 'Verifikasi Admin', 'desc' => 'Admin mengecek kelengkapan dan keaslian data...'],
            ] as $item)
                <div class="relative bg-white dark:bg-gray-800 border-l-4 border-green-500 p-6 rounded-lg shadow hover:shadow-lg transition duration-300" data-aos="zoom-in">
                    <div class="absolute -left-5 -top-5 bg-green-500 text-white w-10 h-10 flex items-center justify-center rounded-full shadow-lg text-lg font-bold">
                        {{ $item['step'] }}
                    </div>
                    <h3 class="text-xl font-semibold text-green-700 dark:text-green-300 mt-4">
                        {{ $item['title'] }}
                    </h3>
                    <p class="text-gray-600 dark:text-gray-200 mt-2 leading-relaxed indent-paragraph">
                        {{ $item['desc'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>





<!-- ============= PROFIL PONDOK (UPDATED WITH BACKGROUND + OVERLAY) ============= -->
<section class="py-20 profil-bg" id="profil-pondok">
    <div class="max-w-5xl mx-auto px-6 profil-content" data-aos="fade-up">

        <h2 class="text-4xl font-extrabold text-center text-white mb-10 tracking-wide">
            Profil Pondok
        </h2>

        <div class="bg-white/90 dark:bg-gray-800/90 p-8 rounded-2xl shadow-xl leading-relaxed text-gray-700 dark:text-gray-300 space-y-6 text-justify indent-paragraph">

            <p>
                Pondok Pesantren Ma’had Mamba’ul Qur’an yang berdomisili di Dusun Munggang bawah RT. 06 RW. 11 Nomor 017 Kelurahan Kalibeber Kecamatan Mojotengah Kabupaten Wonosobo. Didirikan oleh KH. Ahmad Zuhdi Sa’dullah beserta Ibu Nyai Hj. Aminatun As’adi dan KH. Muchotob Hamzah, berdiri sejak tanggal 25 Dzulqa’dah 1421 Hijriyah yang bertepatan dengan tanggal 18 Februari 2001 Miladiah, yakni bersamaan dengan dimulainya pembangunan komplek pondok pesantren.
            </p>

            <p>
                Pembangunannya dimulai dengan penanaman batu pondasi bangunan oleh para masyayikh. Masyayikh yang berkenan menanam dan meletakkan batu pembangunan komplek ma’had adalah Al- Syaikh KH. Muntaha Al Hafidz, KH. Mustahal dan Ibnul Karim KH. A. Faqih Muntaha beserta tokoh masyarakat sekitar.
            </p>

            <p>
               Kemudian dalam rangka mengharap ridlo Allah Swt melalui kemuliaan asyhur al khurum, maka tepat malam Rabu Wage tanggal 18 April 2001 Miladiah yang bertepatan dengan tanggal 24 Muharram 1422 Hijriyah, bangunan utama sudah bisa ditempati untuk tempat bermukim.


            </p>

            <h3 class="text-3xl font-bold text-green-700 dark:text-green-400 mb-4 text-center">
                VISI
            </h3>

            <p class="font-arabic text-center rtl text-black dark:text-white">
                خَيْرُ النَّاسِ أَنْفَعُهُمْ لِلنَّاسِ
            </p>

            <p class="text-center text-lg font-medium">
                “Sebaik-baiknya manusia adalah yang memberi manfaat kepada manusia lainnya”
            </p>

            <h3 class="text-3xl font-bold text-green-700 dark:text-green-400 mb-4 text-center">
                MISI
            </h3>

            <p class="text-center text-lg font-medium">
                Menyemai Benih Insan Khoiru Ummah Wa Ahlullah
            </p>

        </div>
    </div>
</section>
<!-- ============= END PROFIL PONDOK ============= -->





<!-- CTA Gradient Premium -->
<section id="daftar"
         class="py-12 text-center text-white 
                bg-gradient-to-r from-green-700 via-emerald-600 to-green-700 
                relative overflow-hidden"
         data-aos="fade-up">

    <!-- Soft Glow Light -->
    <div class="absolute inset-0 opacity-20 bg-gradient-to-tr from-white/20 via-transparent to-white/10"></div>

    <div class="relative z-10 px-6">

        <h2 class="text-3xl md:text-4xl font-extrabold mb-4 drop-shadow-lg">
            Siap Bergabung?
        </h2>

        <p class="mb-8 text-lg md:text-xl opacity-95 max-w-2xl mx-auto">
            Daftar sekarang dan jadilah bagian dari keluarga besar Pondok Pesantren Modern
        </p>

        @if(!auth()->check())
            <a href="{{ route('register') }}"
               class="px-10 py-3 rounded-xl font-semibold text-green-900
                      bg-white shadow-lg shadow-white/30
                      hover:bg-gray-200 transition duration-300">
                Daftar Sekarang
            </a>
        @else
            <div class="flex justify-center gap-4 flex-wrap">

                <a href="{{ route('user.overviewdatasantri', auth()->id()) }}"
                   class="px-10 py-3 rounded-xl font-semibold text-green-900
                          bg-white shadow-lg shadow-white/30
                          hover:bg-gray-200 transition duration-300">
                    Dashboard Saya
                </a>

                <a href="{{ route('user.form.alur') }}"
                   class="px-10 py-3 rounded-xl font-semibold text-green-900
                          bg-white shadow-lg shadow-white/30
                          hover:bg-gray-200 transition duration-300">
                    Daftar Sekarang
                </a>

            </div>
        @endif

    </div>
</section>


@endsection
