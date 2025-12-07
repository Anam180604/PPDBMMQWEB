<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Santri;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index()
    {
        $pembayaran = Pembayaran::with('santri')->latest()->paginate(10);
        return view('admin.pembayaran.index', compact('pembayaran'));
    }

    public function create()
    {
        $santris = Santri::all();
        return view('admin.pembayaran.create', compact('santris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'santri_id' => 'required|exists:santris,id',
            'jenis_pembayaran' => 'required|string',
            'jumlah' => 'required|numeric',
            'tanggal_bayar' => 'required|date',
            'status' => 'required|in:lunas,belum',
        ]);

        Pembayaran::create($request->all());

        return redirect()->route('admin.pembayaran.index')->with('success', 'Pembayaran berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        Pembayaran::findOrFail($id)->delete();
        return back()->with('success', 'Data pembayaran berhasil dihapus.');
    }

    public function santriPembayar()
    {

        $santris = Santri::has('pembayaran')->with('pembayaran')->get();
        return view('admin.pembayaran.index', compact('santris'));
    }

}
