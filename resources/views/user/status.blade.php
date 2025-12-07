@extends('layouts.app')

@section('content')
<div class="container py-5 max-w-4xl mx-auto">

    {{-- HEADER --}}
    <div class="text-center mb-6">
        <h2 class="text-3xl font-bold text-green-700 mb-1">Biodata Diri</h2>
        <h5 class="text-gray-600">Pondok Pesantren Ma'had Mamba'ul Qur'an </h5>
        <p class="text-sm text-gray-500">Tahun Ajaran {{ date('Y') }}/{{ date('Y')+1 }}</p>

        <a href="{{ route('user.cetak.kartu', $santri->id)  }}" target="_blank" class="inline-block mt-4 bg-white border border-green-700 text-green-700 px-4 py-1.5 rounded hover:bg-green-700 hover:text-white transition">
            📄 Download PDF Pendaftaran
        </a>
    </div>

    {{-- PAS FOTO --}}
    @if($santri->foto)
    <div class="flex justify-center mb-6">
         <img src="{{ asset('storage/' . $santri->kartu_keluarga) }}" width="100" alt="Foto Santri"
             class="rounded-md shadow-md border border-gray-300" style="max-height: 180px;">
    </div>
    @endif

    {{-- BIODATA --}}
    <div class="bg-white border-l-4 border-green-600 shadow-md rounded-md mb-6">
        <div class="bg-green-600 text-white px-4 py-2 font-semibold rounded-t-md">
            📋 Biodata Santri
        </div>
        <div class="p-4 text-gray-700 text-sm">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div><strong>Nama Lengkap:</strong> {{ $santri->nama_lengkap }}</div>
                <div><strong>NISN:</strong> {{ $santri->nisn }}</div>
                <div><strong>NIK:</strong> {{ $santri->nik }}</div>
                <div><strong>Tempat, Tanggal Lahir:</strong> {{ $santri->tempat_lahir }}, {{ \Carbon\Carbon::parse($santri->tanggal_lahir)->translatedFormat('d F Y') }}</div>
                <div><strong>Jenis Kelamin:</strong> {{ $santri->jenis_kelamin }}</div>
                <div><strong>No. HP:</strong> {{ $santri->no_hp }}</div>
                <div class="md:col-span-2">
                    <strong>Alamat:</strong><br>
                    {{$santri->alamat}},
                    Dusun {{ $santri->desa }}, Kec. {{ $santri->kecamatan }},
                    Kab. {{ $santri->kabupaten }}, Prov. {{ $santri->provinsi }}
                </div>
            </div>
        </div>
    </div>

    {{-- DATA ORANG TUA/WALI --}}
    <div class="bg-white border-l-4 border-green-600 shadow-md rounded-md mb-6">
        <div class="bg-green-600 text-white px-4 py-2 font-semibold rounded-t-md">
            👨‍👩‍👧 Data Orang Tua / Wali
        </div>
        <div class="p-4 text-gray-700 text-sm space-y-4">
            <div>
                <strong>Nama Ayah:</strong> {{ $santri->nama_ayah }}<br>
                <strong>Penghasilan Ayah:</strong> {{ $santri->penghasilan_ayah }}<br>
                <strong>Pekerjaan Ayah:</strong> {{ $santri->pekerjaan_ayah }}
            </div>
            <div>
                <strong>Nama Ibu:</strong> {{ $santri->nama_ibu }}<br>
                <strong>Penghasilan Ibu:</strong> {{ $santri->penghasilan_ibu }}<br>
                <strong>Pekerjaan Ibu:</strong> {{ $santri->pekerjaan_ibu }}
            </div>
            <div>
                <strong>Nama Wali:</strong> {{ $santri->nama_wali }}<br>
                <strong>Nomor Telepon:</strong> {{ $santri->no_telpon }}
            </div>
        </div>
    </div>

    {{-- DOKUMEN TERLAMPIR --}}
    <div class="bg-white border-l-4 border-green-600 shadow-md rounded-md mb-6">
        <div class="bg-green-600 text-white px-4 py-2 font-semibold rounded-t-md">
            📁 Dokumen Terlampir
        </div>
        <div class="p-4 text-gray-700 text-sm">
            <ul class="space-y-2 list-disc pl-5">
                <li>Akta Kelahiran:
                    @if($santri->akta_kelahiran)
                        <a href="{{ asset('storage/berkas/' . $santri->akta_kelahiran) }}" target="_blank" class="text-green-600 underline">Lihat</a>
                    @else
                        <span class="text-gray-400">Belum diunggah</span>
                    @endif
                </li>
                <li>Kartu Keluarga:
                    @if($santri->kartu_keluarga)
                        <a href="{ asset('storage/' . $santri->kartu_keluarga) }}" target="_blank" class="text-green-600 underline">Lihat</a>
                    @else
                        <span class="text-gray-400">Belum diunggah</span>
                    @endif
                </li>
                <li>Dokumen Tambahan:
                    @if($santri->dokumen)
                        <a href="{{ asset('storage/berkas/' . $santri->dokumen) }}" target="_blank" class="text-green-600 underline">Lihat</a>
                    @else
                        <span class="text-gray-400">Tidak ada</span>
                    @endif
                </li>
            </ul>
        </div>
    </div>

    {{-- STATUS PENDAFTARAN --}}
    <div class="text-center mt-6">
        @php
            $statusColor = match($santri->status) {
                'diterima' => 'bg-green-600',
                'ditolak' => 'bg-red-600',
                default => 'bg-gray-400',
            };
        @endphp
        <div class="inline-block px-6 py-2 text-white font-bold rounded {{ $statusColor }}">
            @if($santri->status == '2')
                ✅ DITERIMA
            @elseif($santri->status == '1')
                ❌ DITOLAK
            @else
                ⏳ MENUNGGU VERIFIKASI
            @endif
        </div>
    </div>

    {{-- TOMBOL MENUJU PEMBAYARAN --}}
    @if($santri->status == '2') 
        <div class="text-center mt-4">
            <a href="{{ route('user.pembayaran', auth()->id()) }}" class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                💳 Lihat Rincian Pembayaran
            </a>
        </div>
    @endif

</div>
@endsection
