@extends('layouts.app')

@section('content')
<div class="container mx-auto">
   <h3 class="text-2xl font-semibold text-green-700 mb-6 border-b pb-2">
       Form Step 2 - Data Orang Tua / Wali
   </h3>

<form action="{{ route('user.form.step2.store') }}" method="POST" class="space-y-5 bg-white p-6 rounded-lg shadow-md">
    @csrf

    {{-- ====================== DATA AYAH ====================== --}}
    <h4 class="text-lg font-semibold text-gray-800">A. Data Ayah</h4>

    <div>
        <label class="block text-sm font-medium text-gray-700">Nama Ayah</label>
        <input type="text" name="nama_ayah"
               class="mt-1 w-full border border-gray-300 rounded-md p-2"
               value="{{ old('nama_ayah', $santri->nama_ayah) }}">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Penghasilan Ayah</label>
        <input type="number" name="penghasilan_ayah"
               class="mt-1 w-full border border-gray-300 rounded-md p-2"
               placeholder="Contoh: 1000000"
               value="{{ old('penghasilan_ayah', $santri->penghasilan_ayah) }}">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Pekerjaan Ayah</label>
        <input type="text" name="pekerjaan_ayah"
               class="mt-1 w-full border border-gray-300 rounded-md p-2"
               value="{{ old('pekerjaan_ayah', $santri->pekerjaan_ayah) }}">
    </div>


    {{-- ====================== DATA IBU ====================== --}}
    <h4 class="text-lg font-semibold text-gray-800 pt-4">B. Data Ibu</h4>

    <div>
        <label class="block text-sm font-medium text-gray-700">Nama Ibu</label>
        <input type="text" name="nama_ibu"
               class="mt-1 w-full border border-gray-300 rounded-md p-2"
               value="{{ old('nama_ibu', $santri->nama_ibu) }}">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Penghasilan Ibu</label>
        <input type="number" name="penghasilan_ibu"
               class="mt-1 w-full border border-gray-300 rounded-md p-2"
               placeholder="Contoh: 1000000"
               value="{{ old('penghasilan_ibu', $santri->penghasilan_ibu) }}">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Pekerjaan Ibu</label>
        <input type="text" name="pekerjaan_ibu"
               class="mt-1 w-full border border-gray-300 rounded-md p-2"
               value="{{ old('pekerjaan_ibu', $santri->pekerjaan_ibu) }}">
    </div>


    {{-- ====================== DATA WALI ====================== --}}
    <h4 class="text-lg font-semibold text-gray-800 pt-4">C. Data Wali</h4>

    <div>
        <label class="block text-sm font-medium text-gray-700">Nama Wali</label>
        <input type="text" name="nama_wali"
               class="mt-1 w-full border border-gray-300 rounded-md p-2"
               value="{{ old('nama_wali', $santri->nama_wali) }}">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Nomor Telepon Wali</label>
        <input type="text" name="no_telpon"
               class="mt-1 w-full border border-gray-300 rounded-md p-2"
               value="{{ old('no_telpon', $santri->no_telpon) }}">
    </div>

    {{-- ====================== TOMBOL ====================== --}}
    <div class="pt-4">
        <button type="submit"
                class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2 rounded-md shadow">
            Lanjut
        </button>
    </div>

</form>
</div>
@endsection
