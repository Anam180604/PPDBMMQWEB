<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Informasi;

class LandingController extends Controller
{
    // ==============================
    // HALAMAN HOME / LANDING
    // ==============================
    public function index()
    {
        // ambil 3 informasi terbaru untuk halaman utama
        $informasi = Informasi::latest()->take(3)->get();

        return view('landing', compact('informasi'));
    }


    // ==============================
    // HALAMAN TENTANG KAMI
    // ==============================
    public function tentang()
    {
        return view('landing.tentang-kami');
    }


    // ==============================
    // HALAMAN DAFTAR INFORMASI KEGIATAN
    // ==============================
   public function informasiKegiatan()
{
    $informasi = Informasi::latest()->paginate(6);

    return view('landing.informasi-kegiatan', compact('informasi'));
}



    // ==============================
    // HALAMAN DETAIL INFORMASI KEGIATAN
    // ==============================
   public function detailKegiatan($id)
{
    $informasi = Informasi::findOrFail($id);
    return view('landing.informasi-kegiatan-detail', compact('informasi'));
}
public function informasiDetail($jenis)
{
    $data = [
        'harian' => [
            'title' => 'Kegiatan Harian',
            'list' => [
                'Sholat Jama’ah 5 Waktu',
                'Sholat Dhuha berjamaah',
                'Taklimul Qur’an bil Hifdzi dan Bin Nadzri',
                'KBM',
                'Pengajian Kitab Kuning',
                'Kegiatan Bandongan',
                'Madrasah Diniyah',
                'Belajar Bersama'
            ]
        ],
        'mingguan' => [
            'title' => 'Kegiatan Mingguan',
            'list' => [
                'Khataman Al Qur’an',
                'Muhadhoroh',
                'Maulid Diba’i/Barzanji',
                'Pembacaan Rotib Al Atthos dan Al Haddad',
                'Roan Pondok',
                'Ekstra Tilawah',
                'Ekstra Sorogan Ilmu Alat',
                'Ekstra Sorogan Tajwid',
                'Ekstra Rebana',
                'Ekstra Bahasa Arab & Inggris',
            ]
        ],
        'bulanan' => [
            'title' => 'Kegiatan Bulanan',
            'list' => [
                'Maulid Akbar',
                'Khataman Al Qur’an Akbar',
                'Triwulanan Walisantri'
            ]
        ],
        'tahunan' => [
            'title' => 'Kegiatan Tahunan',
            'list' => [
                'Haflah Khotmil Qur’an',
                'Haflah Akhirissanah',
                'Ziarah Waliyyullah'
            ]
        ],
    ];

    if (!isset($data[$jenis])) {
        abort(404);
    }

    return view('landing.informasi-kegiatan-detail', [
        'title' => $data[$jenis]['title'],
        'list' => $data[$jenis]['list']
    ]);
}

}
