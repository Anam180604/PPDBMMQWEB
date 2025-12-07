<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Santri;
use Illuminate\Http\Request;
use App\Exports\SantriExport;
use App\Exports\SingleSantriExport;
use Maatwebsite\Excel\Facades\Excel;

class AdminSantriController extends Controller
{
    // ====================== LIST PENDAFTAR ======================
    public function index(Request $request)
    {
        $query = Santri::query();

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%$search%")
                    ->orWhere('nik', 'like', "%$search%")
                    ->orWhere('nisn', 'like', "%$search%");
            });
        }

        $santris = $query->latest()->paginate(10);

        return view('admin.pendaftar.index', compact('santris'));
    }

    // ====================== DETAIL PENDAFTAR ======================
    public function show($id)
    {
        $santri = Santri::findOrFail($id);
        return view('admin.pendaftar.show', compact('santri'));
    }

    // ====================== EDIT PENDAFTAR ======================
    public function edit($id)
    {
        $santri = Santri::findOrFail($id);
        return view('admin.pendaftar.edit', compact('santri'));
    }

    // ====================== UPDATE PENDAFTAR ======================
    public function update(Request $request, $id)
    {
        $santri = Santri::findOrFail($id);

        $request->validate([
            'nama_lengkap'      => 'required|string|max:255',
            'nik'               => 'required|string|max:20',
            'nisn'              => 'nullable|string|max:20',

            'tempat_lahir'      => 'required|string|max:100',
            'tanggal_lahir'     => 'required|date',
            'jenis_kelamin'     => 'required|string',

            'alamat'            => 'required|string',

            'nama_wali'         => 'required|string|max:255',
            'no_telpon'         => 'required|string|max:20',

            // Orang tua
            'nama_ayah'         => 'nullable|string|max:255',
            'pekerjaan_ayah'    => 'nullable|string|max:255',
            'penghasilan_ayah'  => 'nullable|numeric',

            'nama_ibu'          => 'nullable|string|max:255',
            'pekerjaan_ibu'     => 'nullable|string|max:255',
            'penghasilan_ibu'   => 'nullable|numeric',

            // Files
            'foto'              => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'akta_kelahiran'    => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'kartu_keluarga'    => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        // Update semua field kecuali file
        $santri->update($request->except(['foto', 'akta_kelahiran', 'kartu_keluarga']));

        // Upload foto
        if ($request->hasFile('foto')) {
            $santri->foto = $request->file('foto')->store('foto', 'public');
        }

        // Upload akta
        if ($request->hasFile('akta_kelahiran')) {
            $santri->akta_kelahiran = $request->file('akta_kelahiran')->store('akta', 'public');
        }

        // Upload KK
        if ($request->hasFile('kartu_keluarga')) {
            $santri->kartu_keluarga = $request->file('kartu_keluarga')->store('kk', 'public');
        }

        $santri->save();

        return redirect()
            ->route('admin.pendaftar.show', $santri->id)
            ->with('success', 'Data santri berhasil diperbarui.');
    }

    // ====================== VERIFIKASI ======================
    public function verifikasi(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:1,2',
        ]);

        $santri = Santri::findOrFail($id);
        $santri->status = $request->status;
        $santri->save();

        return back()->with('success', 'Status santri berhasil diperbarui');
    }

    // ====================== EXPORT EXCEL (FILTER) ======================
    public function exportExcel(Request $request)
    {
        return Excel::download(new SantriExport($request), 'data-pendaftar.xlsx');
    }

    // ====================== EXPORT PER SANTRI ======================
    public function exportSingle($id)
    {
        return Excel::download(new SingleSantriExport($id), 'detail-santri.xlsx');
    }
}
