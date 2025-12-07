@extends('layouts.admin')

@section('content')
<div class="container">
    <h1 class="text-2xl font-bold mb-4">Kelola Informasi</h1>

    {{-- Alert Success --}}
    @if (session('successhapus'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('successhapus') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Form Tambah/Edit --}}
    <div class="card mb-4">
        <div class="card-body">
            <form id="informasiForm" action="{{ route('admin.informasi.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="id" id="infoId"> {{-- Untuk edit --}}
                
                <div class="mb-3">
                    <label for="kategori" class="form-label">Kategori</label>
                    <input type="text" name="kategori" id="kategori" class="form-control" required>
                </div>

                <div class="mb-3" id="judulField">
                    <label for="judul" class="form-label">Judul</label>
                    <input type="text" name="judul" id="judul" class="form-control">
                </div>

                <div class="mb-3" id="isiField">
                    <label for="isi" class="form-label">Isi / Deskripsi</label>
                    <textarea name="isi" id="isi" class="form-control" rows="4"></textarea>
                </div>

                <div class="mb-3" id="gambarField">
                    <label for="gambar" class="form-label">Gambar</label>
                    <input type="file" name="gambar" id="gambar" class="form-control">
                    <div id="gambarPreview" class="mt-2"></div>
                </div>

                <button type="submit" class="btn btn-success">Simpan</button>
                <button type="button" id="resetForm" class="btn btn-secondary">Batal</button>
            </form>
        </div>
    </div>

    {{-- Tabel Data --}}
    <div class="card">
        <div class="card-header">Daftar Informasi</div>
        <div class="card-body table-responsive bg-white shadow rounded-xl">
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
                            <button class="btn btn-sm btn-warning mb-1 btn-edit"
                                data-id="{{ $info->id }}"
                                data-kategori="{{ $info->kategori }}"
                                data-judul="{{ $info->judul }}"
                                data-isi="{{ $info->isi }}"
                                data-gambar="{{ $info->gambar ? asset('storage/' . $info->gambar) : '' }}"
                            ><a href="{{ route('admin.informasi.edit', $info->id) }}">Edit</a></button>
                            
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

{{-- JS Edit Handler --}}
@push('scripts')
<script>
    document.querySelectorAll('.btn-edit').forEach(button => {
        button.addEventListener('click', function () {
            document.getElementById('infoId').value = this.dataset.id;
            document.getElementById('kategori').value = this.dataset.kategori;
            document.getElementById('judul').value = this.dataset.judul;
            document.getElementById('isi').value = this.dataset.isi;

            if (this.dataset.gambar) {
                document.getElementById('gambarPreview').innerHTML = `<img src="${this.dataset.gambar}" width="100">`;
            } else {
                document.getElementById('gambarPreview').innerHTML = '';
            }

            document.getElementById('informasiForm').action = `/admin/informasi/${this.dataset.id}`;
            const methodInput = document.querySelector('input[name="_method"]');
            if (!methodInput) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = '_method';
                input.value = 'PUT';
                document.getElementById('informasiForm').appendChild(input);
            }
        });
    });

    document.getElementById('resetForm').addEventListener('click', function () {
        document.getElementById('infoId').value = '';
        document.getElementById('kategori').value = '';
        document.getElementById('judul').value = '';
        document.getElementById('isi').value = '';
        document.getElementById('gambarPreview').innerHTML = '';
        document.getElementById('informasiForm').action = '{{ route('admin.informasi.store') }}';
        const methodInput = document.querySelector('input[name="_method"]');
        if (methodInput) methodInput.remove();
    });
</script>
@endpush

@endsection
