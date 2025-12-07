<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Informasi extends Model
{
    protected $table = 'informasis'; // jika memakai nama default plural Laravel, boleh dihapus

    protected $fillable = [
        'judul',
        'isi',
        'kategori',
        'gambar',
        'slug',
    ];

    // Membuat slug otomatis ketika create & update
    protected static function boot()
    {
        parent::boot();

        // Saat membuat data
        static::creating(function ($informasi) {
            $informasi->slug = Str::slug($informasi->judul) . '-' . time();
        });

        // Saat mengupdate (jika judul berubah → slug diperbarui)
        static::updating(function ($informasi) {
            if ($informasi->isDirty('judul')) {
                $informasi->slug = Str::slug($informasi->judul) . '-' . time();
            }
        });
    }
}
