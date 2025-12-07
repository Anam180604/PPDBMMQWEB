@extends('layouts.app')

@section('content')
<div class="container mx-auto">
   <h3 class="text-2xl font-semibold text-green-700 mb-6 border-b pb-2">Form Step 1 - Biodata & Alamat Santri</h3>

<form action="{{ route('user.form.step1.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5 bg-white p-6 rounded-lg shadow-md">
    @csrf

    <div>
        <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
        <input type="text" name="nama_lengkap" class="mt-1 w-full border border-gray-300 rounded-md p-2" value="{{ old('nama_lengkap', $santri->nama_lengkap) }}">
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700">NISN</label>
            <input type="text" name="nisn" class="mt-1 w-full border border-gray-300 rounded-md p-2" value="{{ old('nisn', $santri->nisn) }}">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">NIK</label>
            <input type="text" name="nik" class="mt-1 w-full border border-gray-300 rounded-md p-2" value="{{ old('nik', $santri->nik) }}">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700">Tempat Lahir</label>
            <input type="text" name="tempat_lahir" class="mt-1 w-full border border-gray-300 rounded-md p-2" value="{{ old('tempat_lahir', $santri->tempat_lahir) }}">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" class="mt-1 w-full border border-gray-300 rounded-md p-2" value="{{ old('tanggal_lahir', $santri->tanggal_lahir) }}">
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Jenis Kelamin</label>
        <select name="jenis_kelamin" class="mt-1 w-full border border-gray-300 rounded-md p-2">
            <option value="">-- Pilih --</option>
            <option value="Laki-laki" {{ old('jenis_kelamin', $santri->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
            <option value="Perempuan" {{ old('jenis_kelamin', $santri->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
        </select>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700">No. HP</label>
            <input type="text" name="no_hp" class="mt-1 w-full border border-gray-300 rounded-md p-2" value="{{ old('no_hp', $santri->no_hp) }}">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Alamat Lengkap</label>
            <input type="text" name="alamat" class="mt-1 w-full border border-gray-300 rounded-md p-2" placeholder="Contoh: Jl. Pesantren No. 5" value="{{ old('alamat', $santri->alamat) }}">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
        <div>
            <label class="block text-sm font-medium text-gray-700">Desa</label>
            <input type="text" name="desa" class="mt-1 w-full border border-gray-300 rounded-md p-2" value="{{ old('desa', $santri->desa) }}">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Kecamatan</label>
            <input type="text" name="kecamatan" class="mt-1 w-full border border-gray-300 rounded-md p-2" value="{{ old('kecamatan', $santri->kecamatan) }}">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
        <div>
            <label class="block text-sm font-medium text-gray-700">Kabupaten</label>
            <input type="text" name="kabupaten" class="mt-1 w-full border border-gray-300 rounded-md p-2" value="{{ old('kabupaten', $santri->kabupaten) }}">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Provinsi</label>
            <input type="text" name="provinsi" class="mt-1 w-full border border-gray-300 rounded-md p-2" value="{{ old('provinsi', $santri->provinsi) }}">
        </div>
    </div>

    <div class="pt-4">
        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2 rounded-md shadow">
            Lanjut
        </button>
    </div>
</form>
</div>
@endsection
