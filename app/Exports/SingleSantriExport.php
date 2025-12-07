<?php

namespace App\Exports;

use App\Models\Santri;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SingleSantriExport implements FromCollection, WithHeadings
{
    protected $santri;

    public function __construct($id)
    {
        $this->santri = Santri::findOrFail($id);
    }

    public function collection()
    {
        return collect([[
            $this->santri->id,
            $this->santri->nama_lengkap,
            $this->santri->nik,
            $this->santri->nisn,
            $this->santri->tempat_lahir,
            $this->santri->tanggal_lahir,
            $this->santri->jenis_kelamin,
            $this->santri->alamat,
            $this->santri->nama_ayah,
            $this->santri->pekerjaan_ayah,
            $this->santri->pendapatan_ayah,
            $this->santri->nama_ibu,
            $this->santri->pekerjaan_ibu,
            $this->santri->pendapatan_ibu,
            $this->santri->nama_wali,
            $this->santri->no_telpon,
            $this->santri->created_at,
        ]]);
    }

    public function headings(): array
    {
        return [
            'ID', 'Nama Lengkap', 'NIK', 'NISN', 'Tempat Lahir', 'Tanggal Lahir',
            'Jenis Kelamin', 'Alamat',
            'Nama Ayah', 'Pekerjaan Ayah', 'Pendapatan Ayah',
            'Nama Ibu', 'Pekerjaan Ibu', 'Pendapatan Ibu',
            'Nama Wali', 'No Telepon', 'Tanggal Daftar'
        ];
    }
}
