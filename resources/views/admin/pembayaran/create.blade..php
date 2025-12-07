@extends('layouts.admin')

@section('title', 'Tambah Pembayaran')

@section('content')
<div class="container mx-auto p-4 max-w-2xl">
    <h2 class="text-2xl font-bold mb-4">Tambah Data Pembayaran</h2>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc pl-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.pembayaran.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block mb-1 font-semibold">Santri</label>
            <select name="santri_id" class="w-full border border-gray-300 rounded px-3 py-2" required>
                <option value="">-- Pilih Santri --</option>
                @foreach ($santris as $santri)
                    <option value="{{ $santri->id }}">{{ $santri->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-semibold">Jenis Pembayaran</label>
            <input type="text" name="jenis_pembayaran" class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-semibold">Jumlah (Rp)</label>
            <input type="number" name="jumlah" class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-semibold">Tanggal Bayar</label>
            <input type="date" name="tanggal_bayar" class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-semibold">Status</label>
            <select name="status" class="w-full border border-gray-300 rounded px-3 py-2" required>
                <option value="lunas">Lunas</option>
                <option value="belum">Belum</option>
            </select>
        </div>

        <div class="flex justify-between">
            <a href="{{ route('admin.pembayaran.index') }}" class="text-gray-600 hover:underline">← Kembali</a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Simpan</button>
        </div>
    </form>
</div>
@endsection
