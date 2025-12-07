@extends('layouts.admin')
@section('title', 'Data Pendaftar')

@section('content')
<div class="mb-4 flex justify-between items-center">
    <h1 class="text-2xl font-bold mb-4">Kelola Data Pendaftar</h1>
     <div class="flex space-x-3">
        <a href="{{ route('admin.pendaftar.export') }}" 
            class="px-4 py-2 bg-green-600 text-white rounded-lg shadow hover:bg-green-700">
            📥 Export Excel
        </a>
    </div>
    <div class="flex space-x-3">
        <a href="{{ route('admin.pendaftar.export', request()->query()) }}"
   class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 shadow">
   📥 Export Excel (Sesuai Filter)
</a>

    </div>
   <form method="GET" action="{{ route('admin.pendaftar') }}" class="flex space-x-2">

        <input type="text" name="search" placeholder="Cari nama, NIK, sekolah..." value="{{ request('search') }}"class="border px-3 py-2 rounded-lg">
            <select name="status" class="border px-3 py-2 rounded-lg">
                <option value="">Semua</option>
                <option value="2" {{ request('status') == 'diterima' ? 'selected' : '' }}>Diterima</option>
                <option value="1" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                <option value="0" {{ request('status') == 'belum' ? 'selected' : '' }}>Belum Diverifikasi</option>
            </select>
        <button class="bg-blue-500 text-white px-4 py-2 rounded-lg">Filter</button>
    </form>
</div>

<div class="bg-white shadow rounded-xl">
    <table class="w-full table-auto">
        <thead class="bg-gray-100">
              
            <tr>
                <th class="px-4 py-2 text-left">Nama</th>
                <th class="px-4 py-2 text-center">NIK</th>
                <th class="px-4 py-2 text-center">No Telepon</th>
                <th class="px-4 py-2 text-center">Status</th>
                <th class="px-4 py-2 text-center">Option</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($santris as $santri)
            <tr class="border-t">
                <td class="px-4 py-2"><a href="{{ route('admin.pendaftar.show', $santri->id) }}">{{ $santri->nama_lengkap }}</a></td><!-- link untuk membuka detil data-->
                <td class="px-4 py-2 text-center">{{ $santri->nik }}</td>
                <td class="px-4 py-2 text-center">{{ $santri->no_telpon }}</td>
                <td class="px-4 py-2 text-center">
                    @if ($santri->status == '2')
                        <span class="text-green-600 font-bold">Diterima</span>
                    @elseif ($santri->status == '1')
                        <span class="text-red-600 font-bold">Ditolak</span>
                    @else
                        <span class="text-yellow-600 font-bold">Belum</span>
                    @endif
                </td>
                <td class="px-4 py-2 text-center">
                    <a href="{{ route('admin.pendaftar.show', $santri->id) }}" 
                    class="inline-flex items-center px-3 py-1 bg-blue-100 text-blue-700 rounded-lg text-sm hover:bg-blue-200 transition"
                    title="Lihat Detail">
                        👁️ <span class="ml-1 hidden sm:inline">Lihat</span>
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $santris->withQueryString()->links() }}
</div>
@endsection
