@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="text-center mb-4">
        <h2 class="text-success fw-bold">🕌 Status Pendaftaran Santri</h2>
        <p class="text-muted">Pondok Pesantren Al-Hikmah</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($santri)
    <form action="{{ route('santri.update', $santri->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-4">
            <!-- Foto & Profil -->
            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center">
                        @if($santri->foto)
                            <img src="{{ asset('storage/berkas/' . $santri->foto) }}" class="rounded shadow-sm mb-3" width="150" height="200" style="object-fit: cover;" alt="Pas Foto">
                        @else
                            <div class="text-muted mb-3">Belum Upload Foto</div>
                        @endif
                        <input type="file" name="foto" class="form-control mt-2">
                    </div>
                </div>
            </div>

            <!-- Biodata Santri -->
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="mb-3 fw-semibold">📝 Biodata Santri</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" class="form-control" value="{{ $santri->nama_lengkap }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">NIK</label>
                                <input type="text" name="nik" class="form-control" value="{{ $santri->nik }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control" value="{{ $santri->tempat_lahir }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control" value="{{ $santri->tanggal_lahir }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-select">
                                    <option value="Laki-laki" {{ $santri->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="Perempuan" {{ $santri->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Alamat Lengkap</label>
                                <textarea name="alamat" class="form-control" rows="3">{{ $santri->alamat }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Orang Tua -->
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="fw-semibold">👨 Data Ayah</h5>
                        <div class="mb-3">
                            <label class="form-label">Nama Ayah</label>
                            <input type="text" name="nama_ayah" class="form-control" value="{{ $santri->nama_ayah }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="fw-semibold">👩 Data Ibu</h5>
                        <div class="mb-3">
                            <label class="form-label">Nama Ibu</label>
                            <input type="text" name="nama_ibu" class="form-control" value="{{ $santri->nama_ibu }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tombol Aksi -->
        <div class="text-end mt-4">
            <button type="submit" class="btn btn-success shadow-sm">
                💾 Simpan Perubahan
            </button>
            <a href="{{ route('santri.cetak') }}" target="_blank" class="btn btn-outline-primary ms-2 shadow-sm">
                📄 Download Kartu Pendaftaran
            </a>
        </div>
    </form>

    @else
        <div class="alert alert-warning text-center mt-5">Data belum tersedia. Silakan isi formulir terlebih dahulu.</div>
    @endif
</div>
@endsection
