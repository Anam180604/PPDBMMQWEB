<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu Pendaftaran Santri</title>

    <style>
        body {
            font-family: "Arial", sans-serif;
            font-size: 13px;
            color: #333;
            padding: 25px;
        }

        .card {
            border: 2px solid #1b5e20;
            padding: 25px;
            border-radius: 10px;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header h2 {
            margin: 0;
            font-size: 22px;
            color: #1b5e20;
            font-weight: bold;
        }

        .header p {
            margin: 5px 0 10px 0;
            font-size: 13px;
            color: #444;
        }

        .line {
            border-top: 2px solid #1b5e20;
            margin: 10px auto 20px;
            width: 70%;
        }

        .section-title {
            background: #1b5e20;
            color: white;
            padding: 4px 10px;
            border-radius: 4px;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
            display: inline-block;
        }

        .info-table {
            width: 100%;
            margin-bottom: 15px;
        }

        .info-table td {
            padding: 4px 0;
            vertical-align: top;
        }

        .label {
            width: 180px;
            font-weight: bold;
        }

        .photo {
            position: absolute;
            top: 130px;
            right: 50px;
            border: 2px solid #1b5e20;
            width: 110px;
            height: 140px;
            border-radius: 4px;
            object-fit: cover;
        }

        .footer {
            margin-top: 40px;
            text-align: right;
            font-size: 13px;
            font-style: italic;
        }
    </style>
</head>
<body>

<div class="card">

    {{-- FOTO SANTRI --}}
    @if ($santri->foto)
        <img src="{{ public_path('storage/' . $santri->foto) }}" class="photo">
    @endif

    {{-- HEADER --}}
    <div class="header">
        <h2>KARTU PENDAFTARAN SANTRI BARU</h2>
        <p>Pondok Pesantren Ma'had Mamba'ul Qur'an</p>
        <div class="line"></div>
    </div>

    {{-- BIODATA --}}
    <div class="section-title">Biodata Santri</div>

    <table class="info-table">
        <tr><td class="label">Nama Lengkap</td><td>: {{ $santri->nama_lengkap }}</td></tr>
        <tr><td class="label">NIK</td><td>: {{ $santri->nik }}</td></tr>
        <tr><td class="label">NISN</td><td>: {{ $santri->nisn }}</td></tr>
        <tr>
            <td class="label">Tempat, Tanggal Lahir</td>
            <td>: {{ $santri->tempat_lahir }},
                {{ $santri->tanggal_lahir ? \Carbon\Carbon::parse($santri->tanggal_lahir)->format('d-m-Y') : '-' }}
            </td>
        </tr>
        <tr><td class="label">Jenis Kelamin</td><td>: {{ $santri->jenis_kelamin }}</td></tr>
        <tr><td class="label">No HP</td><td>: {{ $santri->no_hp }}</td></tr>
        <tr>
            <td class="label">Alamat Lengkap</td>
            <td>:
                {{ $santri->alamat }},
                Desa {{ $santri->desa }},
                Kec. {{ $santri->kecamatan }},
                Kab. {{ $santri->kabupaten }},
                Prov. {{ $santri->provinsi }}
            </td>
        </tr>
    </table>

    {{-- ORANG TUA --}}
    <div class="section-title">Data Orang Tua</div>

    <table class="info-table">
        <tr><td class="label">Nama Ayah</td><td>: {{ $santri->nama_ayah }}</td></tr>
        <tr><td class="label">Pekerjaan Ayah</td><td>: {{ $santri->pekerjaan_ayah }}</td></tr>
        <tr>
            <td class="label">Penghasilan Ayah</td>
            <td>:
                @if ($santri->penghasilan_ayah)
                    Rp {{ number_format($santri->penghasilan_ayah, 0, ',', '.') }}
                @else
                    -
                @endif
            </td>
        </tr>

        <tr><td class="label">Nama Ibu</td><td>: {{ $santri->nama_ibu }}</td></tr>
        <tr><td class="label">Pekerjaan Ibu</td><td>: {{ $santri->pekerjaan_ibu }}</td></tr>
        <tr>
            <td class="label">Penghasilan Ibu</td>
            <td>:
                @if ($santri->penghasilan_ibu)
                    Rp {{ number_format($santri->penghasilan_ibu, 0, ',', '.') }}
                @else
                    -
                @endif
            </td>
        </tr>

        <tr><td class="label">Nama Wali</td><td>: {{ $santri->nama_wali }}</td></tr>
        <tr><td class="label">No Telepon Wali</td><td>: {{ $santri->no_telpon }}</td></tr>
    </table>

    {{-- FOOTER --}}
    <div class="footer">
        Tanggal Pendaftaran: {{ $santri->created_at->format('d-m-Y') }}
    </div>

</div>

</body>
</html>
