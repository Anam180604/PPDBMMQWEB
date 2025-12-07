<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Santri;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf; 
use App\Models\Informasi;

class SantriController extends Controller
{
    // DASHBOARD USER
    public function dashboard()
    {
        $santri = Santri::where('user_id', auth()->id())->first();
        return view('user.status', compact('santri'));
    }

    public function update(Request $request, $id)
    {
        $santri = Santri::findOrFail($id);

        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable',
            'nik' => 'nullable',
            'alamat' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $santri->fill($request->only([
            'nama_lengkap', 'tempat_lahir', 'tanggal_lahir',
            'jenis_kelamin', 'nik', 'alamat',
            'nama_ayah', 'nama_ibu'
        ]));

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $filename = time() . '.' . $foto->getClientOriginalExtension();
            $foto->storeAs('public/berkas', $filename);
            $santri->foto = $filename;
        }

        $santri->save();

        return redirect()->route('dashboard')->with('success', 'Data berhasil diperbarui!');
    }

    // STEP 1
    public function showStep1()
    {
        $santri = Santri::firstOrNew(['user_id' => Auth::id()]);
        return view('user.form.step1', compact('santri'));
    }

    public function storeStep1(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap'     => 'required|string|max:255',
            'nisn'             => 'required|string|max:20',
            'nik'              => 'required|string|max:20',
            'jenis_kelamin'    => 'required|string|in:Laki-laki,Perempuan',
            'tempat_lahir'     => 'required|string|max:100',
            'tanggal_lahir'    => 'required|date',
            'no_hp'            => 'nullable|string|max:20',
            'alamat'           => 'nullable|string|max:255',
            'desa'             => 'nullable|string|max:100',
            'kecamatan'        => 'nullable|string|max:100',
            'kabupaten'        => 'nullable|string|max:100',
            'provinsi'         => 'nullable|string|max:100',
        ]);

        $validated['user_id'] = Auth::id();

        Santri::updateOrCreate(['user_id' => Auth::id()], $validated);

        return redirect()->route('user.form.step2');
    }

    // STEP 2
    public function showStep2()
    {
        $santri = Santri::where('user_id', Auth::id())->firstOrFail();
        return view('user.form.step2', compact('santri'));
    }

    public function storeStep2(Request $request)
    {
        $validated = $request->validate([
            'nama_ayah'        => 'required|string|max:255',
            'penghasilan_ayah' => 'nullable|string|max:255',
            'pekerjaan_ayah'   => 'nullable|string|max:255',
            'nama_ibu'         => 'nullable|string|max:255',
            'penghasilan_ibu'  => 'nullable|string|max:255',
            'pekerjaan_ibu'    => 'nullable|string|max:255',
            'nama_wali'        => 'nullable|string|max:255',
            'no_telpon'        => 'nullable|string|max:20',
        ]);
        
        $santri = Santri::where('user_id', Auth::id())->firstOrFail();
        $santri->update($validated);

        return redirect()->route('user.form.step3');
    }

    // STEP 3
    public function showStep3()
    {
        $santri = Santri::where('user_id', Auth::id())->firstOrFail();
        return view('user.form.step3', compact('santri'));
    }

    public function storeStep3(Request $request)
    {
        $validated = $request->validate([
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'akta_kelahiran' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'kartu_keluarga' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $santri = Santri::where('user_id', Auth::id())->firstOrFail();

        if ($request->hasFile('foto')) {
            $santri['foto'] = $request->file('foto')->store('santri', 'public');
        }

        if ($request->hasFile('akta_kelahiran')) {
            $santri['akta_kelahiran'] = $request->file('akta_kelahiran')->store('santri', 'public');
        }

        if ($request->hasFile('kartu_keluarga')) {
            $santri['kartu_keluarga'] = $request->file('kartu_keluarga')->store('santri', 'public');
        }

        $santri->save();

        return redirect()->route('user.overviewdatasantri', $santri->id);
    }

    public function overviewdatasantri($id)
    {
        $santri = Santri::where('user_id', Auth::id())->firstOrFail();
        return view('user.status', compact('santri'));
    }

    // ================================
    //   CETAK PDF
    // ================================
    public function cetakKartu()
    {
        $santri = Santri::where('user_id', auth()->id())->first();

        if (!$santri) abort(404);

        $pdf = PDF::loadView('user.cetak', compact('santri'));
        return $pdf->stream('kartu-pendaftaran.pdf');
    }

    // ================================
    //  INI YANG KAMU MINTA (DITAMBAHKAN)
    // ================================
    public function alurPendaftaran()
    {
        return view('user.form.landing');
    }

    // ================================
    //   STATUS PENDAFTARAN
    // ================================
    public function statusPendaftaran()
    {
        $user = auth()->user();
        $santri = Santri::where('user_id', $user->id)->first();

        if (!$santri) {
            return redirect()->route('user.form.step1')
                ->with('error', 'Silakan lengkapi pendaftaran terlebih dahulu.');
        }

        return view('user.status', compact('santri'));
    }
}
