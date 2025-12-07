<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Informasi;
use Illuminate\Support\Facades\Storage;

class InformasiController extends Controller
{
    public function index()
    {
        $informasi = Informasi::latest()->get();
        //return
        return view('admin.informasi.index', compact('informasi'));
    }

    public function create()
    {
        return view('admin.informasi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'nullable|string|max:255',
            'kategori' => 'required|string|max:255',
            'gambar' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['judul', 'isi', 'kategori']);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('informasi', 'public');
        }

        // Cek apakah sudah ada informasi dengan kategori yang sama
        $existingInformasi = Informasi::where('kategori', $data['kategori'])->first();

        if ($existingInformasi) {
            // Jika ada, update data
            $existingInformasi->update($data);
        } else {
            // Jika tidak ada, buat baru
            Informasi::create($data);
        }

        return redirect()->route('admin.informasi.index')->with('success', 'Informasi berhasil disimpan.');
    }


    public function edit($id)
    {
        $informasi = Informasi::find($id); // atau ->where(...)->first()

        if (!$informasi) {
            return redirect()->back()->with('error', 'Informasi tidak ditemukan.');
        }

        return view('admin.informasi.edit', compact('informasi'));
    }
    

    public function update(Request $request, $id)
    {
        
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'nullable|string',
            'kategori' => 'required|string',
            'gambar' => 'nullable|image|max:2048',
        ]);
        
        $informasi = Informasi::findOrFail($id);

        
        $informasi->judul = $request->judul;
        $informasi->isi = $request->isi;
        $informasi->kategori = $request->kategori;

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($informasi->gambar && Storage::disk('public')->exists($informasi->gambar)) {
                Storage::disk('public')->delete($informasi->gambar);
            }

            $path = $request->file('gambar')->store('informasi', 'public');
            $informasi->gambar = $path;
        }

        
        $informasi->save();

        return redirect()->route('admin.informasi.index')->with('successupdate', 'Informasi berhasil diupdate.');
    }


    public function destroy($id)
    {
        $informasi = Informasi::find($id); // atau ->where(...)->first()

        if (!$informasi) {
            return redirect()->back()->with('error', 'Informasi tidak ditemukan.');
        }

        if ($informasi->gambar) {
            Storage::disk('public')->delete($informasi->gambar);
        }

        $informasi->delete();

        return redirect()->back()->with('successhapus', 'Informasi berhasil dihapus.');
    }

    public function landing()
    {
        $informasi = Informasi::latest()->get(); // Ambil data dari DB
        return view('landing', compact('informasi')); // Kirim ke view
    }
}
