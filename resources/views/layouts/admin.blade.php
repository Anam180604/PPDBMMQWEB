<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - @yield('title')</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <!-- ChartJS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Highlight menu aktif */
        .nav-link.active {
            background-color: #198754 !important;
            color: white !important;
            border-radius: 6px;
        }

        /* Sidebar penuh dan fixed height */
        .sidebar {
            height: 100vh;
            position: sticky;
            top: 0;
        }
    </style>
</head>

<body class="bg-light">

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-3">
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">PPDB Admin</a>

        <div class="ms-auto">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button class="btn btn-danger btn-sm">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">

            {{-- SIDEBAR --}}
            <div class="col-md-2 bg-white p-3 shadow-sm sidebar">

                <ul class="nav flex-column">

                    <li class="nav-item mb-1">
                        <a href="{{ route('admin.dashboard') }}"
                           class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            📊 Dashboard
                        </a>
                    </li>

                    <li class="nav-item mb-1">
                        <a href="{{ route('admin.pendaftar') }}"
                           class="nav-link {{ request()->routeIs('admin.pendaftar*') ? 'active' : '' }}">
                            📄 Data Pendaftar
                        </a>
                    </li>

                    <li class="nav-item mb-1">
                        <a href="{{ route('admin.verifikasi.index') }}"
                           class="nav-link {{ request()->routeIs('admin.verifikasi*') ? 'active' : '' }}">
                            ✅ Verifikasi Santri
                        </a>
                    </li>

                    <li class="nav-item mb-1">
                        <a href="{{ route('admin.informasi.index') }}"
                           class="nav-link {{ request()->routeIs('admin.informasi*') ? 'active' : '' }}">
                            📄 Kelola Informasi
                        </a>
                    </li>

                    <li class="nav-item mb-1">
                        <a href="{{ route('admin.santri.pembayar') }}"
                           class="nav-link {{ request()->routeIs('admin.santri.pembayar') ? 'active' : '' }}">
                            💳 Pembayaran
                        </a>
                    </li>

                </ul>
            </div>

            {{-- MAIN CONTENT --}}
            <div class="col-md-10 p-4">
                @yield('content')
            </div>

        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
