<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $fillable = [
        'santri_id', 'jenis_pembayaran', 'jumlah', 'tanggal_bayar', 'status'
    ];

    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }
}
