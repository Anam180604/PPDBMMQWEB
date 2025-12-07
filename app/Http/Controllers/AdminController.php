<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Santri;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function index()
    {
        // Statistik
        $total     = Santri::count();
        $diterima  = Santri::where('status', 2)->count();
        $ditolak   = Santri::where('status', 1)->count();
        $belum     = Santri::where('status', 0)->count();

        // 7 hari terakhir
        $dates = collect(range(0, 6))->map(function ($daysAgo) {
            return now()->subDays($daysAgo)->format('Y-m-d');
        })->reverse();

        $labels = $dates->map(fn($date) => Carbon::parse($date)->translatedFormat('d M'));

        $data = $dates->map(function ($date) {
            return Santri::whereDate('created_at', $date)->count();
        });

        // 10 terbaru
        $terbaru = Santri::latest()->take(10)->get();

        return view('admin.dashboard', compact(
            'total',
            'diterima',
            'ditolak',
            'belum',
            'labels',
            'data',
            'terbaru'
        ));
    }

    public function listSantri(Request $request)
    {
        $query = Santri::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%$search%")
                  ->orWhere('nik', 'like', "%$search%")
                  ->orWhere('asal_sekolah', 'like', "%$search%");
            });
        }

        $santris = $query->latest()->paginate(10);

        return view('admin.pendaftar.index', compact('santris'));
    }

    public function showSantri($id)
    {
        $santri = Santri::findOrFail($id);
        return view('admin.pendaftar.show', compact('santri'));
    }

    public function verifikasiSantri(Request $request, $id)
    {
        $santri = Santri::findOrFail($id);

        $request->validate([
            'status' => 'required|in:1,2',
        ]);

        $santri->status = $request->status;
        $santri->save();

        return redirect()->route('admin.pendaftar')
            ->with('success', 'Status santri berhasil diperbarui.');
    }

    public function indexverifikasi()
    {
        $santris = Santri::paginate();
        return view('admin.pendaftar.index', compact('santris'));
    }

    public function verifikasi($id)
    {
        $santri = Santri::findOrFail($id);
        $santri->status = 'diterima';
        $santri->save();

        return redirect()->back()->with('success', 'Santri berhasil diverifikasi.');
    }
}
