@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto mt-10 bg-white dark:bg-gray-800 p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-4 text-gray-800 dark:text-white">Formulir Pendaftaran Santri</h2>

    @if (session('success'))
        <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- Jika user sudah mengisi formulir --}}
    @if ($santri)
        <div class="mb-6">
            <p class="text-green-600 font-semibold">Anda sudah mengisi formulir pendaftaran.</p>

            {{-- Tampilkan tombol cetak jika foto tersedia --}}
            @if ($santri->foto)
                <a href="{{ route('user.cetak.kartu', $santri->id) }}" class="inline-block mt-3 px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded" target="_blank">
                    Cetak Kartu Pendaftaran
                </a>
            @else
                <p class="text-yellow-600 mt-2">Silakan upload foto terlebih dahulu untuk mencetak kartu.</p>
            @endif
        </div>
    @else
        {{-- Formulir pendaftaran --}}
        <form action="{{ route('user.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Informasi Pribadi --}}
            <h3 class="text-lg font-semibold mt-4 text-gray-700 dark:text-gray-200">Data Pribadi</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                <x-input name="nama_lengkap" label="Nama Lengkap" required />
                <x-input name="nik" label="NIK" required />
                <x-input name="nisn" label="NISN" />
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="w-full border-gray-300 rounded shadow-sm">
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
                <x-input name="tempat_lahir" label="Tempat Lahir" />
                <x-input name="tanggal_lahir" label="Tanggal Lahir" type="date" />
                <x-input name="anak_ke" label="Anak Keberapa" type="number" />
                <x-input name="jumlah_saudara" label="Jumlah Saudara" type="number" />
            </div>

            {{-- Alamat --}}
            <h3 class="text-lg font-semibold mt-6 text-gray-700 dark:text-gray-200">Alamat Lengkap</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                <x-input name="provinsi" placeholder="Provinsi" />
                <x-input name="kabupaten" placeholder="Kabupaten" />
                <x-input name="kecamatan" placeholder="Kecamatan" />
                <x-input name="kelurahan" placeholder="Kelurahan" />
                <x-input name="dusun" placeholder="Dusun" />
                <x-input name="rt" placeholder="RT" />
                <x-input name="rw" placeholder="RW" />
                <x-input name="kode_pos" placeholder="Kode Pos" />
            </div>

            {{-- Riwayat Pendidikan --}}
            <h3 class="text-lg font-semibold mt-6 text-gray-700 dark:text-gray-200">Riwayat Pendidikan</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                <x-input name="sd" placeholder="SD / MI" />
                <x-input name="smp" placeholder="SMP / MTS" />
                <x-input name="sma" placeholder="SMA / MA / SMK" />
                <x-input name="pondok" placeholder="Pondok Pesantren Sebelumnya" />
            </div>

            {{-- Jenjang --}}
            <h3 class="text-lg font-semibold mt-6 text-gray-700 dark:text-gray-200">Jenjang yang Dituju</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Jenjang</label>
                    <select name="jenjang" class="w-full border-gray-300 rounded shadow-sm">
                        <option value="">Pilih Jenjang</option>
                        <option value="SD/MI">SD / MI</option>
                        <option value="SMP/MTS">SMP / MTS</option>
                        <option value="SMA/SMK/MAN">SMA / SMK / MAN</option>
                        <option value="SALAF">SALAF</option>
                    </select>
                </div>
                <x-input name="nama_jenjang" placeholder="Nama Lengkap Jenjang" />
            </div>

            {{-- Upload Foto --}}
            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Upload Foto (3x4)</label>
                <input type="file" name="foto" accept="image/*" class="w-full mt-1 border-gray-300 rounded shadow-sm">
            </div>

            {{-- Submit --}}
            <div class="mt-6">
                <button type="submit" class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded">
                    Kirim Pendaftaran
                </button>
            </div>
        </form>
    @endif
</div>
@endsection
