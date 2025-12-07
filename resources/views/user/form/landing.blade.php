@extends('layouts.app')

@section('content')
<div class="bg-gradient-to-br from-green-100 to-white py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto bg-white p-8 rounded-lg shadow-lg border">
        <div class="text-center">
            <h2 class="text-3xl font-bold text-green-700 mb-2">Formulir Pendaftaran Santri Baru</h2>
            <h3 class="text-xl font-semibold text-gray-800">Ma'had Mamba'ul Qur'an</h3>
            <p class="text-sm text-gray-600 mb-4">Tahun Ajaran 2025/2026</p>
        </div>

        <div class="border-t border-gray-300 my-6"></div>

        <p class="text-justify text-gray-700 leading-relaxed mb-6">
            Pondok Pesantren <strong>Ma’had Mamba’ul Qur’an</strong> membuka pendaftaran santri baru secara online.
            Calon santri diharuskan mengisi formulir pendaftaran online di bawah ini. 
            Sebelum mengisi, pastikan untuk menyiapkan dokumen berikut:
        </p>

        <ul class="list-disc list-inside text-gray-700 space-y-2 mb-6">
            <li>Pas foto 3x4 calon santri baru</li>
            <li>Scan atau foto Akta Kelahiran</li>
            <li>Scan atau foto Kartu Keluarga (KK)</li>
            <li>Scan atau foto NISN (jika ada)</li>
        </ul>

        <div class="p-4 bg-yellow-100 border-l-4 border-yellow-500 text-yellow-800 rounded mb-6">
            <p class="font-semibold mb-1">Informasi & Bantuan Pendaftaran:</p>
            <p><strong>Putra:</strong> Mas Rio - <a href="https://wa.me/62895807065151" class="text-green-700 hover:underline">0895-8070-65151</a></p>
            <p><strong>Putri:</strong> Mba Alvi - <a href="https://wa.me/6285740780948" class="text-green-700 hover:underline">0857-4078-0948</a></p>
        </div>

        <div class="text-center">
            <a href="{{ route('user.form.step1') }}"
               class="inline-block bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-6 rounded shadow transition duration-300">
                Mulai Isi Formulir
            </a>
        </div>
    </div>
</div>
@endsection
