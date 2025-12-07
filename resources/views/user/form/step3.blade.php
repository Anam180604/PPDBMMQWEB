@extends('layouts.app')

@section('content')
<div class="container max-w-3xl mx-auto bg-white p-6 rounded-lg shadow">
    <h2 class="text-2xl font-semibold text-green-700 mb-6 border-b pb-2">Formulir Pendaftaran - Step 3: Upload Dokumen</h2>

    <form action="{{ route('user.form.step3.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf

        {{-- Pas Foto --}}
        <div>
            <label for="foto" class="block text-sm font-medium text-gray-700 mb-1">Upload Pas Foto 3x4 (wajib)</label>
            <input type="file" name="foto" id="foto" accept="image/*"
                class="w-full border border-gray-300 rounded-md p-2 @error('foto') border-red-500 @enderror"
                {{ $santri->foto ? '' : 'required' }}>
            @error('foto')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror

            {{-- Preview jika sudah upload --}}
            @if($santri->foto)
                <div class="mt-3">
                    <img src="{{ asset('storage/berkas/' . $santri->foto) }}" alt="Foto Santri" class="max-h-48 border p-2">
                    <p class="text-sm text-gray-500 mt-1">Foto yang sudah diunggah</p>
                </div>
            @else
                <div class="mt-3">
                    <img id="preview-foto" src="#" alt="Preview Foto" style="max-height: 200px; display: none; border: 1px solid #ccc; padding: 4px;">
                    <p class="text-sm text-gray-500 mt-1">Preview Pas Foto 3x4</p>
                </div>
            @endif
        </div>

        {{-- Akta Kelahiran --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Scan / Foto Akta Kelahiran</label>
            <input type="file" name="akta_kelahiran" accept="image/*,.pdf" class="w-full border border-gray-300 rounded-md p-2">
            @if($santri->akta_kelahiran)
                <p class="text-sm text-green-600 mt-1">File sebelumnya: {{ $santri->akta_kelahiran }}</p>
            @endif
        </div>

        {{-- Kartu Keluarga --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Scan / Foto Kartu Keluarga</label>
            <input type="file" name="kartu_keluarga" accept="image/*,.pdf" class="w-full border border-gray-300 rounded-md p-2">
            @if($santri->kartu_keluarga)
                <p class="text-sm text-green-600 mt-1">File sebelumnya: {{ $santri->kartu_keluarga }}</p>
            @endif
        </div>

    

        {{-- Dokumen Tambahan (Jika Ada di Migration) --}}
        @if(Schema::hasColumn('santris', 'dokumen'))
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Dokumen Tambahan (opsional)</label>
            <input type="file" name="dokumen" accept="image/*,.pdf" class="w-full border border-gray-300 rounded-md p-2">
            @if($santri->dokumen)
                <p class="text-sm text-green-600 mt-1">File sebelumnya: {{ $santri->dokumen }}</p>
            @endif
        </div>
        @endif

        <div class="pt-4">
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2 rounded-md shadow">
                Simpan & Selesai
            </button>
        </div>
    </form>
</div>

<script>
    document.getElementById("foto").onchange = function (e) {
        const [file] = e.target.files;
        if (file) {
            const preview = document.getElementById("preview-foto");
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        }
    };
</script>
@endsection
