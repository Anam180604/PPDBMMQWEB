@extends('layouts.user') {{-- Asumsikan layout user sudah disiapkan dengan sidebar modern --}}

@section('title', 'Formulir Pendaftaran')

@section('content')
<div class="p-6 bg-white rounded shadow-md">
    <h2 class="text-2xl font-bold mb-6">Formulir Pendaftaran Santri</h2>

    <form action="{{ route('user.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        {{-- --- BIODATA --- --}}
        <div>
            <h3 class="text-xl font-semibold mb-4">Biodata Diri</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-input name="nama" label="Nama Lengkap" required />
                <x-input name="nik" label="NIK" required />
                <x-input name="nisn" label="NISN" required />
                <div>
                    <label class="block mb-1 font-medium">Jenis Kelamin</label>
                    <select name="jenis_kelamin" required class="w-full rounded border-gray-300">
                        <option value="">Pilih</option>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                <x-input name="tempat_lahir" label="Tempat Lahir" required />
                <x-input type="date" name="tanggal_lahir" label="Tanggal Lahir" required />
                <x-input name="anak_ke" label="Anak ke-" type="number" required />
                <x-input name="jumlah_saudara" label="Jumlah Saudara" type="number" required />
            </div>
        </div>

        {{-- --- ALAMAT --- --}}
        <div>
            <h3 class="text-xl font-semibold mb-4">Alamat Lengkap</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-input name="provinsi" label="Provinsi" required />
                <x-input name="kabupaten" label="Kabupaten" required />
                <x-input name="kecamatan" label="Kecamatan" required />
                <x-input name="kelurahan" label="Kelurahan" required />
                <x-input name="dusun" label="Dusun" />
                <x-input name="rt" label="RT" required />
                <x-input name="rw" label="RW" required />
                <x-input name="kode_pos" label="Kode Pos" required />
            </div>
        </div>

        {{-- --- RIWAYAT PENDIDIKAN --- --}}
        <div>
            <h3 class="text-xl font-semibold mb-4">Riwayat Pendidikan</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-input name="sd" label="SD / MI" />
                <x-input name="smp" label="SMP / MTs" />
                <x-input name="sma" label="SMA / MA / SMK" />
                <x-input name="pondok" label="Pondok Pesantren Sebelumnya" />
            </div>
        </div>

        {{-- --- JENJANG YANG DITEMPUH --- --}}
        <div>
            <h3 class="text-xl font-semibold mb-4">Jenjang Pendidikan yang Dituju</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-input name="jenjang_dituju" label="Contoh: SMP / MTS / SALAF / SMA / MA / SMK" required />
                <x-input name="nama_jenjang_dituju" label="Nama Lembaga" required />
            </div>
        </div>

        {{-- --- UPLOAD FOTO --- --}}
        <div>
            <h3 class="text-xl font-semibold mb-4">Upload Foto</h3>
            <input type="file" name="foto" accept="image/*" required class="block w-full mt-1 text-sm text-gray-700 border rounded">
        </div>

        <div class="pt-6">
            <button type="submit" class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white font-bold rounded">
                Simpan Pendaftaran
            </button>
        </div>
    </form>
</div>
@endsection
