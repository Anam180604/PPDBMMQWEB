@extends('layouts.app')

@section('content')

<style>
    /* --- Container --- */
    .news-wrapper {
        padding: 2rem 5vw;
        background: #f2f2f2;
        min-height: 100vh;
    }

    /* --- CNN Style Card (Horizontal) --- */
    .news-card {
        display: flex;
        gap: 1.2rem;
        background: #ffffff;
        border-radius: 12px;
        padding: 15px;
        box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        transition: 0.3s ease;
        opacity: 0;
        transform: translateY(20px);
    }

    .news-card.show {
        opacity: 1;
        transform: translateY(0);
    }

    .news-card:hover {
        transform: scale(1.01);
        box-shadow: 0 6px 20px rgba(0,0,0,0.12);
    }

    /* --- Image --- */
    .news-img {
        width: 240px;
        height: 160px;
        object-fit: cover;
        border-radius: 10px;
        flex-shrink: 0;
    }

    /* --- Title --- */
    .news-title {
        font-size: 1.25rem;
        font-weight: 700;
        line-height: 1.4;
        color: #111;
        margin-bottom: 8px;
    }

    /* --- Category badge --- */
    .news-badge {
        background: #cc0000;
        color: #fff;
        font-weight: bold;
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 0.75rem;
        text-transform: uppercase;
    }

    /* --- Date --- */
    .news-date {
        color: #777;
        font-size: 0.85rem;
        margin-bottom: 6px;
    }

    /* --- Excerpt --- */
    .news-excerpt {
        font-size: 0.9rem;
        color: #444;
    }

    /* --- Button --- */
    .news-btn {
        display: inline-block;
        margin-top: 10px;
        padding: 6px 12px;
        border: 1px solid #cc0000;
        border-radius: 5px;
        font-size: 0.85rem;
        color: #cc0000;
        font-weight: 600;
        transition: 0.25s;
        text-decoration: none;
    }
    .news-btn:hover {
        background: #cc0000;
        color: white;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .news-card {
            flex-direction: column;
        }
        .news-img {
            width: 100%;
            height: 200px;
        }
    }
</style>


<div class="news-wrapper">

    <h2 class="text-center mb-4 fw-bold" style="color:#cc0000">📢 Pengumuman Terbaru</h2>

    <div class="d-flex flex-column gap-4">

        @forelse($informasi as $item)
            <div class="news-card fade-scroll">

                @if($item->gambar)
                    <img src="{{ asset('storage/' . $item->gambar) }}" class="news-img">
                @endif

                <div>
                    <span class="news-badge">{{ strtoupper($item->kategori) }}</span>

                    <div class="news-date">
                        {{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('d M Y') }}
                    </div>

                    <div class="news-title">{{ $item->judul }}</div>

                    <div class="news-excerpt">
                        {{ Str::limit(strip_tags($item->isi), 150, '...') }}
                    </div>

                    <a href="{{ route('user.pengumuman.detail', $item->id) }}" class="news-btn">
                        Baca Selengkapnya →
                    </a>
                </div>

            </div>
        @empty
            <div class="alert alert-info text-center">
                Belum ada pengumuman tersedia.
            </div>
        @endforelse

    </div>
</div>

<script>
    // Fade-in on scroll
    const elements = document.querySelectorAll(".fade-scroll");

    function scrollAnimation() {
        elements.forEach(el => {
            const pos = el.getBoundingClientRect().top;
            if (pos < window.innerHeight - 100) {
                el.classList.add("show");
            }
        });
    }

    window.addEventListener("scroll", scrollAnimation);
    window.addEventListener("load", scrollAnimation);
</script>

@endsection
