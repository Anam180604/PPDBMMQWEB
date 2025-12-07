<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu Pendaftaran Santri</title>

    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; }
        .kartu { width: 800px; margin: 0 auto; padding: 20px; border: 2px solid #000; }
        .header { text-align: center; border-bottom: 2px solid #000; margin-bottom: 20px; }
        .header h2 { margin: 0; }
        .foto { float: right; width: 3cm; height: 4cm; border: 1px solid #000; object-fit: cover; }
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table td { padding: 6px 10px; vertical-align: top; }
        .section-title { margin-top: 20px; font-weight: bold; border-top: 1px solid #000; padding-top: 10px; }
        .clearfix::after { content: ""; display: table; clear: both; }
    </style>

</head>
<body>

<div class="kartu">

    <div class="header">
        <h2>KARTU PENDAFTARAN SANTRI BARU</h2>
        <p>Pondok Pesantren MMQ</p>
    </div>

    <div class="clearfix">

        {{-- Foto: gunakan public_path agar DomPDF bisa baca file --}}
        @if ($santri->foto)
            <img src="{{ public_path('storage/' . $santri->foto) }}" class="foto">
        @endif

        <table class="data-table">
            <tr>
                <td><strong>Nama Lengkap</strong></td>
                <td>: {{ $santri->nama_lengkap }}</td>
            </tr>
            <tr>
                <td><strong>NIK</strong></td>
                <td>: {{ $santri->nik }}</td>
            </tr>
            <tr>
                <td><strong>NISN</strong></td>
                <td>: {{ $santri->nisn }}</td>
            </tr>
            <tr>
                <td><strong>Tempat, Tanggal Lahir</strong></td>
                <td>:
                    {{ $santri->tempat_lahir }},
                    {{ $santri->tanggal_lahir ? $santri->tanggal_lahir->format('d-m-Y') : '-' }}
                </td>
            </tr>
            <tr>
                <td><strong>Jenis Kelamin</strong></td>
                <td>: {{ $santri->jenis_kelamin }}</td>
            </tr>
            <tr>
                <td><strong>No HP</strong></td>
                <td>: {{ $santri->no_hp }}</td>
            </tr>
            <tr>
                <td><strong>Alamat Lengkap</strong></td>
                <td>:
                    {{ $santri->alamat }},
                    Desa {{ $santri->desa }},
                    Kec {{ $santri->kecamatan }},
                    Kab {{ $santri->kabupaten }},
                    Prov {{ $santri->provinsi }}
                </td>
            </tr>
        </table>

    </div>

    <div class="section-title">Data Orang Tua</div>

    <table class="data-table">
        <tr><td colspan="2"><strong>A. Data Ayah</strong></td></tr>
        <tr><td>Nama Ayah</td><td>: {{ $santri->nama_ayah }}</td></tr>
        <tr><td>NIK</td><td>: {{ $santri->nik_ayah }}</td></tr>
        <tr><td>Tempat, Tgl Lahir</td>
            <td>:
                {{ $santri->tempat_lahir_ayah }},
                {{ $santri->tanggal_lahir_ayah ? $santri->tanggal_lahir_ayah->format('d-m-Y') : '-' }}
            </td>
        </tr>
        <tr><td>Pekerjaan</td><td>: {{ $santri->pekerjaan_ayah }}</td></tr>
        <tr><td>Penghasilan</td><td>: {{ $santri->penghasilan_ayah_formatted ?? '-' }}</td></tr>

        <tr><td colspan="2" class="section-title"><strong>B. Data Ibu</strong></td></tr>
        <tr><td>Nama Ibu</td><td>: {{ $santri->nama_ibu }}</td></tr>
        <tr><td>NIK</td><td>: {{ $santri->nik_ibu }}</td></tr>
        <tr><td>Tempat, Tgl Lahir</td>
            <td>:
                {{ $santri->tempat_lahir_ibu }},
                {{ $santri->tanggal_lahir_ibu ? $santri->tanggal_lahir_ibu->format('d-m-Y') : '-' }}
            </td>
        </tr>
        <tr><td>Pekerjaan</td><td>: {{ $santri->pekerjaan_ibu }}</td></tr>
        <tr><td>Penghasilan</td><td>: {{ $santri->penghasilan_ibu_formatted ?? '-' }}</td></tr>

        <tr><td colspan="2" class="section-title"><strong>C. Data Wali</strong></td></tr>
        <tr><td>Nama Wali</td><td>: {{ $santri->nama_wali }}</td></tr>
        <tr><td>No Telpon</td><td>: {{ $santri->no_telpon }}</td></tr>
    </table>

    <div class="section-title">Tanggal Pendaftaran</div>
    <p><strong>{{ $santri->created_at->format('d F Y') }}</strong></p>

</div>

</body>
</html>
