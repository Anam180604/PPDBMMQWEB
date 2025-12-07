<!DOCTYPE html>
<html>
<head>
    <title>Data Santri</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h1 { text-align: center; }
        table { width: 100%; border-collapse: collapse; }
        td, th { border: 1px solid #333; padding: 5px; }
    </style>
</head>
<body>
    <h1>Data Santri</h1>
    <table>
        <tr><th>Nama Lengkap</th><td>{{ $santri->nama_lengkap }}</td></tr>
        <tr><th>NISN</th><td>{{ $santri->nisn }}</td></tr>
        <tr><th>NIK</th><td>{{ $santri->nik }}</td></tr>
        <tr><th>Tempat Lahir</th><td>{{ $santri->tempat_lahir }}</td></tr>
        <tr><th>Tanggal Lahir</th><td>{{ $santri->tanggal_lahir }}</td></tr>
        <tr><th>Jenis Kelamin</th><td>{{ $santri->jenis_kelamin }}</td></tr>
        <tr><th>Alamat</th><td>{{ $santri->alamat }}</td></tr>
        <tr><th>Desa</th><td>{{ $santri->desa }}</td></tr>
        <tr><th>Kecamatan</th><td>{{ $santri->kecamatan }}</td></tr>
        <tr><th>Kabupaten</th><td>{{ $santri->kabupaten }}</td></tr>
        <tr><th>Provinsi</th><td>{{ $santri->provinsi }}</td></tr>
        <tr><th>No HP</th><td>{{ $santri->no_hp }}</td></tr>

        <tr><th>No KK</th><td>{{ $santri->no_kk }}</td></tr>

        <tr><th>Nama Ayah</th><td>{{ $santri->nama_ayah }}</td></tr>
        <tr><th>NIK Ayah</th><td>{{ $santri->nik_ayah }}</td></tr>
        <tr><th>Tempat Lahir Ayah</th><td>{{ $santri->tempat_lahir_ayah }}</td></tr>
        <tr><th>Tanggal Lahir Ayah</th><td>{{ $santri->tanggal_lahir_ayah }}</td></tr>
        <tr><th>Pekerjaan Ayah</th><td>{{ $santri->pekerjaan_ayah }}</td></tr>
        <tr><th>Penghasilan Ayah</th><td>{{ $santri->penghasilan_ayah }}</td></tr>

        <tr><th>Nama Ibu</th><td>{{ $santri->nama_ibu }}</td></tr>
        <tr><th>NIK Ibu</th><td>{{ $santri->nik_ibu }}</td></tr>
        <tr><th>Tempat Lahir Ibu</th><td>{{ $santri->tempat_lahir_ibu }}</td></tr>
        <tr><th>Tanggal Lahir Ibu</th><td>{{ $santri->tanggal_lahir_ibu }}</td></tr>
        <tr><th>Pekerjaan Ibu</th><td>{{ $santri->pekerjaan_ibu }}</td></tr>
        <tr><th>Penghasilan Ibu</th><td>{{ $santri->penghasilan_ibu }}</td></tr>
    </table>
</body>
</html>
