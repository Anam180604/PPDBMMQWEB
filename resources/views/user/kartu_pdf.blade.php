<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu Pendaftaran Santri</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #000;
        }

        .container {
            width: 100%;
            padding: 20px;
            border: 2px solid #000;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
        }

        .photo {
            text-align: center;
            margin-top: 10px;
            margin-bottom: 20px;
        }

        .photo img {
            width: 100px;
            height: 130px;
            object-fit: cover;
            border: 1px solid #000;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }

        th, td {
            padding: 6px;
            vertical-align: top;
            text-align: left;
        }

        .section-title {
            background-color: #f2f2f2;
            padding: 6px;
            font-weight: bold;
            margin-top: 20px;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 12px;
        }

        .footer p {
            margin: 2px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>KARTU PENDAFTARAN SANTRI BARU</h2>
            <p>Pondok Pesantren Ma'had Mambaul Qur'an</p>
            <p>Tahun Ajaran 2025/2026</p>
        </div>

        <div class="photo">
            @if($santri->foto && file_exists(public_path('storage/berkas/'.$santri->foto)))
                <img src="{{ public_path('storage/berkas/' . $santri->foto) }}" alt="Foto Santri">
            @else
                <p>[Foto belum tersedia]</p>
            @endif
        </div>

        <div class="section-title">Data Santri</div>
        <table>
            <tr><td>Nama Lengkap</td><td>: {{ $santri->nama_lengkap }}</td></tr>
            <tr><td>NIK</td><td>: {{ $santri->nik }}</td></tr>
            <tr><td>Jenis Kelamin</td><td>: {{ $santri->jenis_kelamin }}</td></tr>
            <tr><td>Tempat, Tanggal Lahir</td><td>: {{ $santri->tempat_lahir }}, {{ $santri->tanggal_lahir }}</td></tr>
            <tr><td>Agama</td><td>: {{ $santri->agama }}</td></tr>
            <tr><td>Anak ke</td><td>: {{ $santri->anak_ke }} dari {{ $santri->jumlah_saudara }} bersaudara</td></tr>
        </table>

        <div class="section-title">Alamat Lengkap</div>
        <table>
            <tr><td>Alamat</td><td>: {{ $santri->alamat }}</td></tr>
            <tr><td>Desa/Kelurahan</td><td>: {{ $santri->desa }}</td></tr>
            <tr><td>Kecamatan</td><td>: {{ $santri->kecamatan }}</td></tr>
            <tr><td>Kabupaten</td><td>: {{ $santri->kabupaten }}</td></tr>
            <tr><td>RT/RW</td><td>: {{ $santri->rt }}/{{ $santri->rw }}</td></tr>
            <tr><td>Kampung</td><td>: {{ $santri->kampung }}</td></tr>
        </table>

        <div class="section-title">Data Orang Tua / Wali</div>
        <table>
            <tr><td>Nama Ayah</td><td>: {{ $santri->nama_ayah }}</td></tr>
            <tr><td>Alamat Ayah</td><td>: {{ $santri->alamat_ayah }}</td></tr>
            <tr><td>Pendidikan Ayah</td><td>: {{ $santri->pendidikan_ayah }}</td></tr>
            <tr><td>Nama Ibu</td><td>: {{ $santri->nama_ibu }}</td></tr>
            <tr><td>Alamat Ibu</td><td>: {{ $santri->alamat_ibu }}</td></tr>
            <tr><td>Pendidikan Ibu</td><td>: {{ $santri->pendidikan_ibu }}</td></tr>
            <tr><td>Nama Wali</td><td>: {{ $santri->nama_wali }}</td></tr>
            <tr><td>Tempat, Tanggal Lahir Wali</td><td>: {{ $santri->tempat_lahir_wali }}, {{ $santri->tanggal_lahir_wali }}</td></tr>
            <tr><td>Pendidikan Wali</td><td>: {{ $santri->pendidikan_wali }}</td></tr>
            <tr><td>Pekerjaan Wali</td><td>: {{ $santri->pekerjaan_wali }}</td></tr>
            <tr><td>Alamat Wali</td><td>: {{ $santri->alamat_wali }}</td></tr>
        </table>

        <div class="footer">
            <p>Diterima tanggal: {{ $santri->diterima_tanggal ? \Carbon\Carbon::parse($santri->diterima_tanggal)->format('d-m-Y') : '-' }}</p>
            <p>TTD Panitia Penerimaan</p>
            <br><br>
            <p>_________________________</p>
        </div>
    </div>
</body>
</html>
