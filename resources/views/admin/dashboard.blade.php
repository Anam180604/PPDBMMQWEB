@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

{{-- ====================== DARK MODE STYLE ====================== --}}
<style>
    :root {
        --bg: #ffffff;
        --text: #1a1a1a;
        --card: rgba(255,255,255,0.5);
    }

    body.dark-mode {
        --bg: #1a1a1a;
        --text: #e6e6e6;
        --card: rgba(0,0,0,0.4);
    }

    body {
        background: var(--bg);
        color: var(--text);
        transition: 0.3s;
    }

    .stat-card {
        background: var(--card);
        backdrop-filter: blur(18px);
        border-radius: 18px;
        padding: 25px;
        transition: 0.35s;
        border: 1px solid rgba(255,255,255,0.25);
    }
    .stat-card:hover { transform: translateY(-5px); }

    .dark-toggle {
        cursor: pointer;
        font-size: 22px;
        position: absolute;
        top: 10px;
        right: 18px;
        z-index: 20;
    }

    .table-dark-mode {
        background: #222 !important;
        color: #fff !important;
    }
</style>

{{-- ====================== DARK MODE TOGGLE BUTTON ====================== --}}
<div class="dark-toggle text-end">
    <i id="darkIcon" class="bi bi-moon-fill"></i>
</div>

<script>
    // Load saved mode
    if (localStorage.getItem("dark-mode") === "enabled") {
        document.body.classList.add("dark-mode");
        document.getElementById("darkIcon").className = "bi bi-sun-fill";
    }

    document.getElementById("darkIcon").onclick = function () {
        document.body.classList.toggle("dark-mode");

        if (document.body.classList.contains("dark-mode")) {
            this.className = "bi bi-sun-fill";
            localStorage.setItem("dark-mode", "enabled");
        } else {
            this.className = "bi bi-moon-fill";
            localStorage.setItem("dark-mode", "disabled");
        }
    }
</script>


{{-- ====================== HEADER ====================== --}}
<div class="mb-4 p-4 rounded-3 shadow-lg bg-success text-white">
    <h2 class="text-3xl fw-bold mb-1">📊 Dashboard Admin</h2>
    <p class="opacity-75 mb-0">Data perkembangan pendaftaran santri</p>
</div>


{{-- ====================== STATISTIK TOP ====================== --}}
<div class="row g-4 mb-4">

    <div class="col-md-3">
        <div class="stat-card text-dark">
            <div class="d-flex justify-content-between">
                <div>
                    <h5>Total Pendaftar</h5>
                    <p class="fs-2 fw-bold">{{ $total }}</p>
                </div>
                <i class="bi bi-people-fill fs-1 opacity-75"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card text-dark" style="background:rgba(0,150,0,0.30);">
            <div class="d-flex justify-content-between">
                <div>
                    <h5>Diterima</h5>
                    <p class="fs-2 fw-bold">{{ $diterima }}</p>
                </div>
                <i class="bi bi-check-circle-fill fs-1"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card text-dark" style="background:rgba(220,53,69,0.40);">
            <div class="d-flex justify-content-between">
                <div>
                    <h5>Ditolak</h5>
                    <p class="fs-2 fw-bold">{{ $ditolak }}</p>
                </div>
                <i class="bi bi-x-circle-fill fs-1"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card text-dark" style="background:rgba(255,193,7,0.35);">
            <div class="d-flex justify-content-between">
                <div>
                    <h5>Belum Diverifikasi</h5>
                    <p class="fs-2 fw-bold">{{ $belum }}</p>
                </div>
                <i class="bi bi-hourglass-split fs-1"></i>
            </div>
        </div>
    </div>
</div>


{{-- ====================== GRAFIK AREA ====================== --}}
<div class="row g-4">

    {{-- Grafik Line --}}
    <div class="col-md-8">
        <div class="card shadow-lg border-0" style="border-radius:20px;">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">📈 Grafik Pendaftaran (7 Hari Terakhir)</h5>
                <canvas id="grafikPendaftaran" height="140"></canvas>
            </div>
        </div>
    </div>

    {{-- Donut Chart --}}
    <div class="col-md-4">
        <div class="card shadow-lg border-0" style="border-radius:20px;">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">🧁 Statistik Status Pendaftar</h5>
                <canvas id="donutChart" height="200"></canvas>
            </div>
        </div>
    </div>

</div>


{{-- ====================== TABEL 10 PENDAFTAR TERBARU ====================== --}}
<div class="card shadow-lg mt-4 border-0" style="border-radius:20px;">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-3">📄 10 Pendaftar Terbaru</h5>

        <table class="table table-hover table-bordered mt-3" id="recentTable">
            <thead class="table-success">
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Tanggal Daftar</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>

                @foreach ($terbaru as $t)
                <tr>
                    <td>{{ $t->name }}</td>
                    <td>{{ $t->email }}</td>
                    <td>{{ $t->created_at->format('d M Y') }}</td>
                    <td>
                        @if($t->status == 'diterima')
                            <span class="badge bg-success">Diterima</span>
                        @elseif($t->status == 'ditolak')
                            <span class="badge bg-danger">Ditolak</span>
                        @else
                            <span class="badge bg-warning text-dark">Proses</span>
                        @endif
                    </td>
                </tr>
                @endforeach

            </tbody>
        </table>

    </div>
</div>



{{-- ====================== SCRIPT CHART ====================== --}}
<script>
    /* ---- LINE CHART ---- */
    const ctx = document.getElementById('grafikPendaftaran').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($labels) !!},
            datasets: [{
                label: 'Pendaftar',
                data: {!! json_encode($data) !!},
                borderColor: '#0c8f4d',
                backgroundColor: 'rgba(12,143,77,0.25)',
                borderWidth: 3,
                tension: 0.4,
                pointRadius: 5,
                fill: true
            }]
        }
    });

    /* ---- DONUT CHART ---- */
    const donut = document.getElementById('donutChart').getContext('2d');
    new Chart(donut, {
        type: 'doughnut',
        data: {
            labels: ['Diterima', 'Ditolak', 'Proses'],
            datasets: [{
                data: [{{ $diterima }}, {{ $ditolak }}, {{ $belum }}],
                backgroundColor: ['#28a745', '#dc3545', '#ffc107'],
                hoverOffset: 8
            }]
        }
    });
</script>

@endsection
