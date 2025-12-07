@extends('layouts.admin')

@section('content')
<div class="container">
    <h1 class="mb-4">Kelola Informasi</h1>

    {{-- Form Tambah / Edit Informasi --}}
    <div class="card mb-4">
        <div class="card-header">
            {{ isset($edit) ? 'Edit Informasi' : 'Tambah Informasi' }}
        </div>
        <div class="card-body">
            <form action="{{ isset($edit) ? route('admin.informasi.update', $edit->id) : route('admin.informasi.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if(isset($edit)) @method('PUT') @endif

                <div class="mb-3">
                    <label for="kategori" class="form-label">Kategori</label>
                    <select name="kategori" id="kategori" class="form-select" onchange="updateFormFields()">
                        <option value="">-- Pilih Kategori --</option>
                        <option value="hero_slider" {{ old('kategori', $edit->kategori ?? '') == 'hero_slider' ? 'selected' : '' }}>Hero Slider (gambar saja)</option>
                        <option value="tentang" {{ old('kategori', $edit->kategori ?? '') == 'tentang' ? 'selected' : '' }}>Tentang (teks dan gambar)</option>
                        <option value="berita_acara" {{ old('kategori', $edit->kategori ?? '') == 'berita_acara' ? 'selected' : '' }}>Berita Acara (gambar dan teks)</option>
                        <option value="alur_pendaftaran" {{ old('kategori', $edit->kategori ?? '') == 'alur_pendaftaran' ? 'selected' : '' }}>Alur Pendaftaran</option>
                        <option value="fasilitas" {{ old('kategori', $edit->kategori ?? '') == 'fasilitas' ? 'selected' : '' }}>Fasilitas</option>
                    </select>
                </div>

                <div class="mb-3" id="judulField">
                    <label for="judul" class="form-label">Judul</label>
                    <input type="text" name="judul" id="judul" class="form-control" value="{{ old('judul', $edit->judul ?? '') }}">
                </div>

                <div class="mb-3" id="isiField">
                    <label for="isi" class="form-label">Isi / Deskripsi</label>
                    <textarea name="isi" id="isi" class="form-control" rows="4">{{ old('isi', $edit->isi ?? '') }}</textarea>
                </div>

                <div class="mb-3" id="gambarField">
                    <label for="gambar" class="form-label">Gambar</label>
                    <input type="file" name="gambar" id="gambar" class="form-control">
                    @if(isset($edit) && $edit->gambar)
                        <img src="{{ asset('storage/' . $edit->gambar) }}" class="mt-2 img-thumbnail" width="200">
                    @endif
                </div>

                <button type="submit" class="btn btn-success">{{ isset($edit) ? 'Update' : 'Simpan' }}</button>
                @if(isset($edit))
                    <a href="{{ route('admin.informasi.index') }}" class="btn btn-secondary">Batal</a>
                @endif
            </form>
        </div>
    </div>

    {{-- Tabel Data Informasi --}}
    <div class="card">
        <div class="card-header">Daftar Informasi</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Kategori</th>
                        <th>Judul</th>
                        <th>Isi</th>
                        <th>Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($informasi as $info)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><span class="badge bg-info">{{ $info->kategori }}</span></td>
                        <td>{{ $info->judul }}</td>
                        <td>{!! Str::limit(strip_tags($info->isi), 80) !!}</td>
                        <td>
                            @if($info->gambar)
                                <img src="{{ asset('storage/' . $info->gambar) }}" width="100">
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.informasi.edit', $info->id) }}" class="btn btn-sm btn-warning mb-1">Edit</a>
                            <form action="{{ route('admin.informasi.destroy', $info->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Script untuk tampilkan field sesuai kategori --}}
<script>
    function updateFormFields() {
        const kategori = document.getElementById('kategori').value;
        const isiField = document.getElementById('isiField');
        const gambarField = document.getElementById('gambarField');
        const judulField = document.getElementById('judulField');

        // Reset visibility
        isiField.style.display = 'none';
        gambarField.style.display = 'none';
        judulField.style.display = 'block';

        if (kategori === 'hero_slider') {
            gambarField.style.display = 'block';
        } else if (kategori === 'tentang' || kategori === 'berita_acara' || kategori === 'fasilitas' || kategori === 'alur_pendaftaran') {
            isiField.style.display = 'block';
            gambarField.style.display = 'block';
        }
    }

    // Jalankan saat halaman dimuat
    document.addEventListener('DOMContentLoaded', updateFormFields);
</script>
@endsection
