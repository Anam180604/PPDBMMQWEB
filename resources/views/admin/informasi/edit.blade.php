@extends('layouts.admin')
@section('title', 'Edit Informasi')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Edit Informasi</h1>

    <form action="{{ route('admin.informasi.update', $informasi->id) }}" method="POST" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
                    <label for="kategori" class="form-label">Kategori</label>
                    <input type="text" name="kategori" id="kategori" class="w-full border px-3 py-2 rounded" required>
        </div>
        <div class="mb-4">
            <label for="judul" class="block font-medium mb-1">Judul</label>
            <input type="text" name="judul" id="judul" value="{{ old('judul', $informasi->judul) }}" class="w-full border px-3 py-2 rounded" required>
            @error('judul')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="isi" class="block font-medium mb-1">Konten</label>
            <textarea name="isi" id="isi" rows="6" class="w-full border px-3 py-2 rounded" required>{{ old('isi', $informasi->isi) }}</textarea>
            @error('isi')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-3" id="gambarField">
                    <label for="gambar" class="form-label">Gambar</label>
                    <input type="file" name="gambar" id="gambar" class="form-control">
                    <div id="gambarPreview" class="mt-2"></div>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update</button>
        <a href="{{ route('admin.informasi.index') }}" class="ml-2 text-gray-600">Batal</a>
    </form>
</div>
@endsection
