<?php

namespace App\Exports;

use App\Models\Santri;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class SantriExport implements FromCollection, WithHeadings, WithColumnFormatting, WithMapping
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        $query = Santri::query();

        // ========== FILTER ==========
        if ($this->request->filled('status')) {
            $query->where('status', $this->request->status);
        }

        if ($this->request->filled('gender')) {
            $query->where('jenis_kelamin', $this->request->gender);
        }

        if ($this->request->filled('tanggal_awal') && $this->request->filled('tanggal_akhir')) {
            $query->whereBetween('created_at', [
                $this->request->tanggal_awal,
                $this->request->tanggal_akhir
            ]);
        }

        return $query->get();
    }

    public function map($row): array
    {
        return [
            $row->id,
            $row->nama_lengkap,
            $row->nik,
            $row->nisn,
            $row->tempat_lahir,
            $row->tanggal_lahir,
            $row->jenis_kelamin,
            $row->alamat,

            $row->nama_ayah,
            $row->pekerjaan_ayah,
            (int) ($row->penghasilan_ayah ?? 0),

            $row->nama_ibu,
            $row->pekerjaan_ibu,
            (int) ($row->penghasilan_ibu ?? 0),

            $row->nama_wali,
            $row->no_telpon,
            $row->created_at,
        ];
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Lengkap',
            'NIK',
            'NISN',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Jenis Kelamin',
            'Alamat',

            'Nama Ayah',
            'Pekerjaan Ayah',
            'Penghasilan Ayah',

            'Nama Ibu',
            'Pekerjaan Ibu',
            'Penghasilan Ibu',

            'Nama Wali',
            'No Telepon',
            'Tanggal Daftar',
        ];
    }

    public function columnFormats(): array
    {
        return [
            'K' => '"Rp" #,##0', // Kolom Penghasilan Ayah
            'N' => '"Rp" #,##0', // Kolom Penghasilan Ibu
        ];
    }
}
