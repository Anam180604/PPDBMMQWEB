<?php

namespace App\Http\Controllers;

use App\Models\Informasi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PengumumanController extends Controller
{
    public function index()
    {
        $informasi = Informasi::latest()->get();
        return view('user.pengumuman', compact('informasi'));
    }

  public function detail($id)
{
    $item = Informasi::findOrFail($id);
    return view('user.pengumuman-detail', compact('item'));
}

}
