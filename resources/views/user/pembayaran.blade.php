@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-green-50 py-10">
    <div class="w-full max-w-2xl bg-white rounded-lg shadow-md p-6">
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-green-700">Detail Pembayaran Santri</h2>
            <p class="text-sm text-gray-600">Rincian pembayaran pendaftaran santri yang telah diterima</p>
        </div>

        <h5 class="font-semibold text-lg text-gray-800 mb-4 text-center">
            Nama: {{ $santri->nama_lengkap }}
        </h5>

        <table class="w-full text-sm text-left border border-gray-200 mb-6">
            <thead class="bg-green-100 text-green-800">
                <tr>
                    <th class="px-4 py-2">Jenis Biaya</th>
                    <th class="px-4 py-2 text-right">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="px-4 py-2">Uang Pangkal</td>
                    <td class="px-4 py-2 text-right">Rp {{ number_format($biaya['uang_pangkal'], 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="px-4 py-2">SPP Bulanan (pertama)</td>
                    <td class="px-4 py-2 text-right">Rp {{ number_format($biaya['spp'], 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="px-4 py-2">Uang Seragam</td>
                    <td class="px-4 py-2 text-right">Rp {{ number_format($biaya['seragam'], 0, ',', '.') }}</td>
                </tr>
            </tbody>
            <tfoot class="bg-gray-100 font-bold text-green-700">
                <tr>
                    <td class="px-4 py-2">Total</td>
                    <td class="px-4 py-2 text-right">Rp {{ number_format($biaya['total'], 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

        <div class="text-center">
            <a href="#" class="inline-block bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700 transition">
                💳 Lanjut ke Pembayaran
            </a>
        </div>
    </div>
</div>
@endsection
