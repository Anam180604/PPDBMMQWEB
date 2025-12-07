@extends('layouts.app')

@section('content')

<!-- Tentang Kami -->
<section class="py-20 bg-white dark:bg-gray-900">
    <div class="max-w-5xl mx-auto px-4">

        <!-- Title -->
        <h1 class="text-4xl md:text-5xl font-extrabold text-green-700 dark:text-green-400 mb-4">
            Tentang Kami
        </h1>

        <!-- Divider elegant -->
        <div class="w-24 h-1 bg-green-600 rounded mb-10"></div>

        <!-- Deskripsi Utama -->
        <p class="text-gray-700 dark:text-gray-300 leading-relaxed text-justify text-lg mb-8">
            Pondok Pesantren Modern Kalibeber adalah lembaga pendidikan Islam yang memadukan nilai-nilai
            keislaman, kedisiplinan, dan teknologi modern. Kami berkomitmen mencetak generasi santri yang
            unggul dalam akhlak, ilmu pengetahuan, serta siap menghadapi tantangan zaman dengan integritas dan
            semangat inovasi.
        </p>

        <!-- STANDAR MUTU SANTRI -->
        <h2 class="text-3xl font-bold text-green-700 dark:text-green-400 mt-12 mb-4">
            Standar Mutu Santri
        </h2>
        <div class="w-14 h-1 bg-green-500 rounded mb-6"></div>

        <ul class="space-y-3 text-gray-700 dark:text-gray-300 text-lg">
            @foreach([
                'Gemar dan cakap membaca Al Qur’an',
                'Gemar menghafal dan mengkaji Al Qur’an & Al Hadits',
                'Gemar dan istiqomah beribadah',
                'Berbakti pada orang tua dan keluarga',
                'Disiplin, bertanggung jawab dan amanah',
                'Mandiri, percaya diri dan tahan uji',
                'Bersahaja, hemat dan rendah hati',
                'Haus pengetahuan dan teknologi',
                'Haus prestasi',
                'Gemar membaca',
                'Peka terhadap kesehatan dan estetika',
                'Berperan aktif menciptakan harmoni'
            ] as $item)
            <li class="flex items-start gap-3">
                <span class="text-green-600 mt-1">✔</span>
                <span>{{ $item }}</span>
            </li>
            @endforeach
        </ul>

        <!-- KEGIATAN PONDOK -->
        <h2 class="text-3xl font-bold text-green-700 dark:text-green-400 mt-12 mb-4">
            Kegiatan Pondok
        </h2>
        <div class="w-14 h-1 bg-green-500 rounded mb-6"></div>

        <ul class="grid md:grid-cols-2 gap-4 text-gray-700 dark:text-gray-300 text-lg">
            @foreach([
                'Jama’ah Shalat Lima Waktu',
                'Jama’ah Shalat Dhuha',
                'Pengajian Tafsir',
                'Madrasah Diniyah',
                'Pasca Diniyah',
                'Muhadhoroh',
                'Belajar Bersama',
                'Tadarrus Al-Qur’an',
                'Ta’limul Qur’an Bil Ghaib / Bin Nadhor',
                'Intensifikasi / Pendalaman Bahasa Arab & Inggris'
            ] as $item)
            <li class="flex items-start gap-3">
                <span class="text-green-600 mt-1">•</span>
                <span>{{ $item }}</span>
            </li>
            @endforeach
        </ul>

        <!-- KEGIATAN EKSTRA -->
        <h2 class="text-3xl font-bold text-green-700 dark:text-green-400 mt-12 mb-4">
            Kegiatan Ekstra
        </h2>
        <div class="w-14 h-1 bg-green-500 rounded mb-6"></div>

        <ul class="grid md:grid-cols-2 gap-4 text-gray-700 dark:text-gray-300 text-lg">
            @foreach([
                'Rebana',
                'Kaligrafi',
                'Tilawatil Qur’an',
                'Lughoh (Bahasa)',
                'Senam Sehat'
            ] as $item)
            <li class="flex items-start gap-3">
                <span class="text-green-600 mt-1">•</span>
                <span>{{ $item }}</span>
            </li>
            @endforeach
        </ul>

        <!-- FASILITAS -->
        <h2 class="text-3xl font-bold text-green-700 dark:text-green-400 mt-12 mb-4">
            Fasilitas
        </h2>
        <div class="w-14 h-1 bg-green-500 rounded mb-6"></div>

        <ul class="grid md:grid-cols-2 gap-4 text-gray-700 dark:text-gray-300 text-lg mb-10">
            @foreach([
                'Kamar Santri (1 kamar 8–12 santri)',
                'Kamar Mandi Air Bersih (PDAM)',
                'Kantin',
                'Pusat Kesehatan Pesantren (POSKESTREN)',
                'Aula Putra dan Aula Putri',
                'Perpustakaan Santri'
            ] as $item)
            <li class="flex items-start gap-3">
                <span class="text-green-600 mt-1">•</span>
                <span>{{ $item }}</span>
            </li>
            @endforeach
        </ul>

    </div>
</section>

@endsection
