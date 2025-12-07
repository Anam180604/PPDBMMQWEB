@extends('layouts.admin')
@section('title', 'Detail Santri')

@section('content')

<div class="bg-white shadow-xl rounded-2xl p-8 max-w-6xl mx-auto border border-gray-100">

    <!-- TITLE -->
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-3xl font-semibold text-gray-800">
            🧑‍🎓 Detail Santri: {{ $santri->nama_lengkap }}
        </h2>

        <a href="{{ route('admin.pendaftar') }}" 
           class="px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg text-gray-700 shadow">
            ⬅ Kembali
        </a>
    </div>


    <!-- STATUS -->
    <div class="mb-6">
        @if ($santri->status == 2)
            <span class="px-4 py-2 bg-green-100 text-green-700 rounded-lg font-semibold">
                ✅ Diterima
            </span>
        @elseif ($santri->status == 1)
            <span class="px-4 py-2 bg-red-100 text-red-600 rounded-lg font-semibold">
                ❌ Ditolak
            </span>
        @else
            <span class="px-4 py-2 bg-yellow-100 text-yellow-700 rounded-lg font-semibold">
                ⏳ Belum Diverifikasi
            </span>
        @endif
    </div>


    <!-- ===================== BIODATA DIRI ===================== -->
    <div class="border rounded-xl p-6 mb-6 bg-gray-50">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">📌 Biodata Diri</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-700 text-sm">

            <div><span class="font-medium text-gray-600">NIK:</span> {{ $santri->nik }}</div>
            <div><span class="font-medium text-gray-600">NISN:</span> {{ $santri->nisn }}</div>

            <div><span class="font-medium text-gray-600">Tempat Lahir:</span> {{ $santri->tempat_lahir }}</div>
            <div><span class="font-medium text-gray-600">Tanggal Lahir:</span> {{ $santri->tanggal_lahir }}</div>

            <div><span class="font-medium text-gray-600">Jenis Kelamin:</span> {{ $santri->jenis_kelamin }}</div>

        </div>
    </div>


    <!-- ===================== ALAMAT ===================== -->
    <div class="border rounded-xl p-6 mb-6 bg-gray-50">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">📍 Alamat Lengkap</h3>

        <p class="text-gray-700 text-sm leading-relaxed">
            {{ $santri->alamat }},
            Desa {{ $santri->desa }},
            Kec. {{ $santri->kecamatan }},
            Kab. {{ $santri->kabupaten }},
            Prov. {{ $santri->provinsi }}
        </p>
    </div>


    <!-- ===================== DATA ORANG TUA & WALI ===================== -->
    <div class="border rounded-xl p-6 mb-6 bg-gray-50">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">👨‍👩‍👧 Data Orang Tua & Wali</h3>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <!-- AYAH -->
            <div class="bg-white p-4 rounded-lg shadow">
                <h4 class="font-semibold text-gray-700 mb-2">🧔 Ayah</h4>

                <p class="text-sm text-gray-700"><b>Nama:</b> {{ $santri->nama_ayah }}</p>
                <p class="text-sm text-gray-700"><b>Pekerjaan:</b> {{ $santri->pekerjaan_ayah }}</p>

                <p class="text-sm text-gray-700">
                    <b>Penghasilan:</b>
                    @if($santri->penghasilan_ayah !== null)
                        Rp {{ number_format((int) $santri->penghasilan_ayah, 0, ',', '.') }}
                    @else
                        <span class="text-red-500">Tidak diisi</span>
                    @endif
                </p>
            </div>

            <!-- IBU -->
            <div class="bg-white p-4 rounded-lg shadow">
                <h4 class="font-semibold text-gray-700 mb-2">👩 Ibu</h4>

                <p class="text-sm text-gray-700"><b>Nama:</b> {{ $santri->nama_ibu }}</p>
                <p class="text-sm text-gray-700"><b>Pekerjaan:</b> {{ $santri->pekerjaan_ibu }}</p>

                <p class="text-sm text-gray-700">
                    <b>Penghasilan:</b>
                    @if($santri->penghasilan_ibu !== null)
                        Rp {{ number_format((int) $santri->penghasilan_ibu, 0, ',', '.') }}
                    @else
                        <span class="text-red-500">Tidak diisi</span>
                    @endif
                </p>
            </div>

            <!-- WALI -->
            <div class="bg-white p-4 rounded-lg shadow">
                <h4 class="font-semibold text-gray-700 mb-2">👥 Wali</h4>

                <p class="text-sm text-gray-700"><b>Nama:</b> {{ $santri->nama_wali }}</p>
                <p class="text-sm text-gray-700"><b>No Telepon:</b> {{ $santri->no_telpon }}</p>
            </div>

        </div>
    </div>



    <!-- ===================== DOKUMEN ===================== -->
    <div class="border rounded-xl p-6 mb-6 bg-gray-50">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">📁 Dokumen Upload</h3>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            @php 
                $dokumens = [
                    'Foto Santri' => $santri->foto,
                    'Akta Kelahiran' => $santri->akta_kelahiran,
                    'Kartu Keluarga' => $santri->kartu_keluarga
                ];
            @endphp

            @foreach ($dokumens as $label => $file)
                <div class="border rounded-lg p-3 bg-white shadow text-center">
                    <p class="font-medium text-gray-700 mb-2">{{ $label }}</p>

                    @if ($file)
                        <img src="{{ asset('storage/' . $file) }}" 
                             class="w-full rounded-lg h-40 object-cover shadow">
                        <a href="{{ asset('storage/' . $file) }}" target="_blank"
                           class="mt-3 inline-block px-3 py-1 bg-blue-600 text-white rounded-lg">
                            🔍 Lihat besar
                        </a>
                    @else
                        <p class="text-red-500 text-sm">Tidak ada file</p>
                    @endif
                </div>
            @endforeach

        </div>
    </div>


    <!-- ===================== FORM VERIFIKASI & BUTTON ===================== -->
    <div class="mt-6">
        <form method="POST" action="{{ route('admin.pendaftar.verifikasi', $santri->id) }}">
            @csrf

            <label class="block font-semibold text-gray-700 mb-2 text-lg">Status Verifikasi</label>

            <select name="status"
                class="w-full md:w-64 px-4 py-2 bg-white border border-gray-300 rounded-xl shadow outline-none focus:ring-2 focus:ring-green-500">

                <option value="2" {{ $santri->status == 2 ? 'selected' : '' }}>✅ Diterima</option>
                <option value="1" {{ $santri->status == 1 ? 'selected' : '' }}>❌ Ditolak</option>
            </select>

            <div class="flex flex-col sm:flex-row gap-3 mt-5">

                <!-- SIMPAN -->
                <button type="submit"
                    class="px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white rounded-xl shadow-lg hover:scale-[1.03] transition flex items-center gap-2">
                    💾 Simpan Perubahan
                </button>

                <!-- EDIT -->
                <a href="{{ route('admin.pendaftar.edit', $santri->id) }}"
                    class="px-6 py-3 bg-gradient-to-r from-yellow-400 to-yellow-500 text-gray-900 rounded-xl shadow-lg hover:scale-[1.03] transition flex items-center gap-2">
                    ✏️ Edit Data
                </a>

                <!-- EXPORT -->
                <a href="{{ route('admin.pendaftar.export.single', $santri->id) }}"
                    class="px-6 py-3 bg-blue-600 text-white rounded-xl shadow hover:bg-blue-700 hover:scale-[1.03] transition flex items-center gap-2">
                    📄 Export Excel per Santri
                </a>

            </div>
        </form>
    </div>

</div>

@endsection
