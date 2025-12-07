<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Santri extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'alamat',
        'tanggal_lahir',
        'foto',
        'status',
        'nisn','nik','tempat_lahir','jenis_kelamin','desa','kecamatan','kabupaten','provinsi','no_hp','no_kk',
        'nama_ayah','nik_ayah','tempat_lahir_ayah','tanggal_lahir_ayah','pekerjaan_ayah','penghasilan_ayah',
        'nama_ibu','nik_ibu','tempat_lahir_ibu','tanggal_lahir_ibu','pekerjaan_ibu','penghasilan_ibu',
        'akta_kelahiran','kartu_keluarga','file_nisn','nama_wali','no_telpon',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tanggal_lahir_ayah' => 'date',
        'tanggal_lahir_ibu' => 'date',
        'created_at' => 'datetime',
        'penghasilan_ayah' => 'integer',
        'penghasilan_ibu' => 'integer',
    ];

    // formatted penghasilan (Rp 1.000.000)
    public function getPenghasilanAyahFormattedAttribute()
    {
        if ($this->penghasilan_ayah === null || $this->penghasilan_ayah === '') {
            return null;
        }

        return 'Rp ' . number_format((int) $this->penghasilan_ayah, 0, ',', '.');
    }

    public function getPenghasilanIbuFormattedAttribute()
    {
        if ($this->penghasilan_ibu === null || $this->penghasilan_ibu === '') {
            return null;
        }

        return 'Rp ' . number_format((int) $this->penghasilan_ibu, 0, ',', '.');
    }

    // relationship contoh
    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class);
    }
}
