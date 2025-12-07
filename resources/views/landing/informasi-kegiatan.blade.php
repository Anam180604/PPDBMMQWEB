@extends('layouts.app') 

@section('content')

<style>
    .page-wrapper {
        background: #f2f2f2;
        min-height: 100vh;
        padding: 2.5rem 6vw;
    }

    .section-title {
        font-size: 2rem;
        font-weight: 800;
        color: #cc0000;
        margin-bottom: 1.2rem;
        position: relative;
    }

    .section-title::after {
        content: "";
        width: 90px;
        height: 4px;
        background: #cc0000;
        position: absolute;
        left: 0;
        bottom: -6px;
        border-radius: 6px;
    }

    .info-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        transition: 0.3s ease-in-out;
    }

    .info-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 28px rgba(0,0,0,0.15);
    }

    .info-img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .info-body {
        padding: 18px;
    }

    .info-title {
        font-size: 1.25rem;
        font-weight: 700;
        margin-bottom: 8px;
        color: #222;
    }

    .btn-detail {
        display: inline-block;
        background: #cc0000;
        color: #fff;
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 0.9rem;
        font-weight: 600;
        transition: 0.25s;
    }

    .btn-detail:hover {
        background: #a30000;
    }
</style>

<div class="page-wrapper">

    <h1 class="section-title">Informasi Kegiatan</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- Kegiatan Harian -->
        <div class="info-card">
            <img src="{{ asset('img/mmq2.jpg') }}" class="info-img">

            <div class="info-body">
                <div class="info-title">Kegiatan Harian</div>
               <a href="{{ route('informasi.jenis', 'harian') }}" class="btn-detail">Baca Selengkapnya →</a>
            </div>
        </div>

        <!-- Kegiatan Mingguan -->
        <div class="info-card">
            <img src="{{ asset('img/mmq3.jpg') }}" class="info-img">

            <div class="info-body">
                <div class="info-title">Kegiatan Mingguan</div>
               <a href="{{ route('informasi.jenis', 'mingguan') }}" class="btn-detail">Baca Selengkapnya →</a>
            </div>
        </div>

        <!-- Kegiatan Bulanan -->
        <div class="info-card">
            <img src="{{ asset('img/mmq4.jpg') }}" class="info-img">

            <div class="info-body">
                <div class="info-title">Kegiatan Bulanan</div>
               <a href="{{ route('informasi.jenis', 'bulanan') }}" class="btn-detail">Baca Selengkapnya →</a>
            </div>
        </div>

        <!-- Kegiatan Tahunan -->
        <div class="info-card">
            <img src="{{ asset('img/mmq6.jpg') }}" class="info-img">

            <div class="info-body">
                <div class="info-title">Kegiatan Tahunan</div>
                <a href="{{ route('informasi.jenis', 'tahunan') }}" class="btn-detail">Baca Selengkapnya →</a>
            </div>
        </div>

    </div>

</div>

@endsection
