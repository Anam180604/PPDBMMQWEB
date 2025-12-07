@extends('layouts.app')

@section('content')

<style>
    /* --- Wrapper --- */
    .detail-container {
        padding: 2rem 5vw;
        background: #f2f2f2;
        min-height: 100vh;
    }

    /* --- Card / Box --- */
    .detail-box {
        background: #ffffff;
        padding: 2rem 2.5rem;
        border-radius: 14px;
        border-top: 6px solid #cc0000;
        box-shadow: 0 6px 20px rgba(0,0,0,0.08);
        opacity: 0;
        transform: translateY(20px);
        transition: 0.6s ease;
    }
    .detail-box.show {
        opacity: 1;
        transform: translateY(0);
    }

    /* --- Title --- */
    .detail-title {
        font-size: 2rem;
        font-weight: 800;
        margin-bottom: 1rem;
        color: #111;
        line-height: 1.3;
    }

    /* --- Meta (kategori + tanggal) --- */
    .detail-meta {
        color: #cc0000;
        font-size: 0.9rem;
        margin-bottom: 1.5rem;
        font-weight: 600;
    }

    /* --- Image --- */
    .detail-img {
        width: 100%;
        max-height: 420px;
        object-fit: cover;
        border-radius: 12px;
        margin-bottom: 1.5rem;
    }

    /* --- Content / Deskripsi --- */
    .content {
        font-size: 1rem;
        line-height: 1.75;
        color: #222;
        text-align: justify;
        text-justify: inter-word;
        margin-bottom: 2rem;
    }

    .content a {
        color: #cc0000;
        font-weight: bold;
    }

    .btn-back {
        background: #cc0000;
        border: none;
        color: #fff;
        padding: 8px 18px;
        border-radius: 6px;
        font-weight: 600;
        transition: 0.25s;
    }
    .btn-back:hover {
        background: #a30000;
    }
</style>

<div class="detail-container">
    <div class="detail-box fade-detail">

        <div class="detail-meta">
            {{ strtoupper($item->kategori) }} • 
            {{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('d M Y') }}
        </div>

        <div class="detail-title">{{ $item->judul }}</div>

        @if($item->gambar)
            <img src="{{ asset('storage/' . $item->gambar) }}" class="detail-img">
        @endif

        <div class="content">
            {!! $item->isi !!}
        </div>

        <a href="{{ route('user.pengumuman') }}" class="btn-back">
            ← Kembali
        </a>

    </div>
</div>

<script>
    window.addEventListener("load", function() {
        const box = document.querySelector(".fade-detail");
        setTimeout(() => {
            box.classList.add("show");
        }, 200);
    });
</script>

@endsection
