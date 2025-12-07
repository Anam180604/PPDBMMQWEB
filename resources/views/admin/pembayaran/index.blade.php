@extends('layouts.admin')

@section('content')
<div class="container">
    <h1 class="text-2xl font-bold mb-4">Kelola Pembayaran</h1>
    <div class="card shadow-sm border rounded">
        <div class="card-header bg-light border-bottom px-4 py-3">
            <h2 class="text-lg font-semibold text-gray-800">Daftar Pembayaran</h2>
        </div>
        <div class="card-body p-4">
            @if($santris->isEmpty())
                <div class="text-center text-muted py-4">Belum ada data.</div>
            @else
                <div class="table-responsive bg-white shadow rounded-xl">
                    <table class="table table-bordered w-full text-sm text-gray-700">
                        <thead class="bg-gray-100 text-gray-800">
                            <tr>
                                <th class="px-3 py-2">#</th>
                                <th class="px-3 py-2">Kategori</th>
                                <th class="px-3 py-2">Judul</th>
                                <th class="px-3 py-2">Isi</th>
                                <th class="px-3 py-2">Gambar</th>
                                <th class="px-3 py-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($santris as $index => $santri)
                                <tr>
                                    <td class="px-3 py-2">{{ $index + 1 }}</td>
                                    <td class="px-3 py-2">{{ $santri->kategori ?? '-' }}</td>
                                    <td class="px-3 py-2">{{ $santri->judul ?? '-' }}</td>
                                    <td class="px-3 py-2">{{ \Illuminate\Support\Str::limit($santri->isi, 50) }}</td>
                                    <td class="px-3 py-2">
                                        @if($santri->gambar)
                                            <img src="{{ asset('storage/' . $santri->gambar) }}" alt="Gambar" class="h-12 rounded border">
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-3 py-2 text-center">
                                        <a href="{{ route('admin.santri.show', $santri->id) }}"
                                           class="btn btn-sm btn-primary">Detail</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
