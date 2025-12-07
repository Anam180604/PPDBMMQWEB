@extends('layouts.app')

@section('content')
<div class="flex">
    @include('layouts.sidebar')
    <div class="flex-1 p-6">
        <h1 class="text-3xl font-bold mb-6">Verifikasi Santri</h1>
        @if(session('success'))
            <div class="bg-green-500 text-white p-3 mb-4">{{ session('success') }}</div>
        @endif

        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-200">
                    <th class="p-3 border">Nama</th>
                    <th class="p-3 border">Alamat</th>
                    <th class="p-3 border">Status</th>
                    <th class="p-3 border">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($santri as $s)
                <tr>
                    <td class="p-3 border">{{ $s->nama_lengkap }}</td>
                    <td class="p-3 border">{{ $s->alamat }}</td>
                    <td class="p-3 border">{{ ucfirst($s->status) }}</td>
                    <td class="p-3 border">
                        <form action="{{ route('admin.updateStatus', $s->id) }}" method="POST" class="inline">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="border p-1 rounded">
                                <option value="pending" {{ $s->status=='pending'?'selected':'' }}>Pending</option>
                                <option value="verified" {{ $s->status=='verified'?'selected':'' }}>Verified</option>
                            </select>
                            <button type="submit" class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600">Update</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
