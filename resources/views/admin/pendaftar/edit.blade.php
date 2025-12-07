@extends('layouts.admin')
@section('title', 'Edit Santri')

@section('content')
<div class="bg-white shadow-xl rounded-xl p-6 max-w-4xl mx-auto">

    <h2 class="text-2xl font-bold mb-4">✏️ Edit Data Santri</h2>

    <form action="{{ route('admin.pendaftar.update', $santri->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <div>
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-control" 
                       value="{{ $santri->nama_lengkap }}" required>
            </div>

            <div>
                <label>NIK</label>
                <input type="text" name="nik" class="form-control" 
                       value="{{ $santri->nik }}" required>
            </div>

            <div>
                <label>Tempat Lahir</label>
                <input type="text" name="tempat_lahir" class="form-control" 
                       value="{{ $santri->tempat_lahir }}" required>
            </div>

            <div>
                <label>Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" class="form-control" 
                       value="{{ $santri->tanggal_lahir }}" required>
            </div>

            <div>
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-control" required>
                    <option value="Laki-laki" {{ $santri->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ $santri->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>

            <div>
                <label>No Telepon</label>
                <input type="text" name="no_telpon" class="form-control" 
                       value="{{ $santri->no_telpon }}" required>
            </div>

            <div class="md:col-span-2">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" required>{{ $santri->alamat }}</textarea>
            </div>

            <div>
                <label>Nama Wali</label>
                <input type="text" name="nama_wali" class="form-control" 
                       value="{{ $santri->nama_wali }}" required>
            </div>

        </div>

        <hr class="my-6">

        <h3 class="font-bold text-lg mb-2">👨‍👩‍👧 Data Orang Tua</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            {{-- AYAH --}}
            <div>
                <label>Nama Ayah</label>
                <input type="text" name="nama_ayah" class="form-control" 
                       value="{{ $santri->nama_ayah }}">
            </div>

            <div>
                <label>Pekerjaan Ayah</label>
                <input type="text" name="pekerjaan_ayah" class="form-control" 
                       value="{{ $santri->pekerjaan_ayah }}">
            </div>

            <div>
                <label>Penghasilan Ayah (Rp)</label>
                <input type="number" name="penghasilan_ayah" class="form-control" 
                       value="{{ (int) $santri->penghasilan_ayah }}">
            </div>

            {{-- IBU --}}
            <div>
                <label>Nama Ibu</label>
                <input type="text" name="nama_ibu" class="form-control" 
                       value="{{ $santri->nama_ibu }}">
            </div>

            <div>
                <label>Pekerjaan Ibu</label>
                <input type="text" name="pekerjaan_ibu" class="form-control" 
                       value="{{ $santri->pekerjaan_ibu }}">
            </div>

            <div>
                <label>Penghasilan Ibu (Rp)</label>
                <input type="number" name="penghasilan_ibu" class="form-control" 
                       value="{{ (int) $santri->penghasilan_ibu }}">
            </div>

        </div>

        <hr class="my-6">

        <h3 class="font-bold mb-2">📎 Upload Dokumen (Opsional)</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <div>
                <label>Foto</label>
                <input type="file" name="foto" class="form-control">
                @if($santri->foto)
                    <img src="{{ asset('storage/'.$santri->foto) }}" class="w-20 mt-2 rounded">
                @endif
            </div>

            <div>
                <label>Akta Kelahiran</label>
                <input type="file" name="akta_kelahiran" class="form-control">
            </div>

            <div>
                <label>Kartu Keluarga</label>
                <input type="file" name="kartu_keluarga" class="form-control">
            </div>

        </div>

        <div class="mt-6 flex gap-3">
            <button class="btn btn-success px-4">💾 Simpan Perubahan</button>
            <a href="{{ route('admin.pendaftar.show', $santri->id) }}" class="btn btn-secondary px-4">Kembali</a>
        </div>

    </form>

</div>
@endsection
