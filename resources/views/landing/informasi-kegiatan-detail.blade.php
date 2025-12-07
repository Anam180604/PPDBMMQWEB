@extends('layouts.app')

@section('content')

<style>
    .page-wrapper {
        background: #f2f2f2;
        min-height: 100vh;
        padding: 2rem 6vw;
    }

    .detail-card {
        background: white;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    }

    .section-title {
        font-size: 2rem;
        font-weight: 800;
        color: #cc0000;
        margin-bottom: 1rem;
    }

    ul li {
        margin-bottom: 6px;
        font-size: 1.1rem;
    }
</style>

<div class="page-wrapper">
    <div class="detail-card">

        <h1 class="section-title">{{ $title }}</h1>

        <ul class="list-disc pl-6 mt-4">
            @foreach($list as $kegiatan)
                <li>{{ $kegiatan }}</li>
            @endforeach
        </ul>

        <a href="{{ route('informasi.kegiatan') }}" 
           class="inline-block mt-6 px-4 py-2 bg-red-600 text-white rounded-lg">
            ← Kembali
        </a>
    </div>
</div>

@endsection
