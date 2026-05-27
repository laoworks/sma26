<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kepala Sekolah Panel')</title>

    <!-- Vite (Breeze) -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-light bg-white border-bottom">

    <div class="container-fluid">

        <!-- LEFT -->
        <div class="d-flex align-items-center">

            <button class="btn btn-primary"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#sidebarKepsek">

                <i class="bi bi-list"></i>
            </button>

            <div class="ms-3 fw-semibold">
                Kepala Sekolah
            </div>

        </div>

        <!-- PROFILE -->
        <div class="dropdown">

            <button class="btn d-flex align-items-center gap-2 border-0 bg-transparent p-0"
                    data-bs-toggle="dropdown">

                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center"
                     style="width: 38px; height: 38px;">
                    K
                </div>

                <div class="text-start d-none d-md-block">
                    <div class="fw-semibold small">Kepala Sekolah</div>
                    <div class="text-muted" style="font-size: 12px;">Administrator</div>
                </div>

            </button>

            <ul class="dropdown-menu dropdown-menu-end">

                <li><a class="dropdown-item" href="#">Profil</a></li>
                <li><a class="dropdown-item" href="#">Pengaturan</a></li>

                <li><hr class="dropdown-divider"></li>

                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item text-danger">Logout</button>
                    </form>
                </li>

            </ul>

        </div>

    </div>

</nav>

<!-- SIDEBAR -->
<div class="offcanvas offcanvas-start"
     tabindex="-1"
     id="sidebarKepsek">

    <!-- HEADER -->
    <div class="offcanvas-header border-bottom">

        <div>
            <div class="fw-semibold">Kepala Sekolah</div>
            <small class="text-muted">Menu Navigasi</small>
        </div>

        <button class="btn-close" data-bs-dismiss="offcanvas"></button>

    </div>

    <!-- BODY -->
    <div class="offcanvas-body">

        <div class="d-flex flex-column gap-1">

            <a href="{{ route('kepsek.dashboard') }}"
               class="nav-link px-3 py-2 rounded {{ request()->routeIs('kepsek.dashboard') ? 'active bg-primary text-white' : 'text-dark' }}">

                <i class="bi bi-grid me-2"></i>
                Dashboard
            </a>

            <a href="#"
               class="nav-link px-3 py-2 rounded text-dark">

                <i class="bi bi-bar-chart me-2"></i>
                Rekap Absensi
            </a>

            <a href="#"
               class="nav-link px-3 py-2 rounded text-dark">

                <i class="bi bi-file-earmark-text me-2"></i>
                Laporan Guru
            </a>

            <a href="#"
               class="nav-link px-3 py-2 rounded text-dark">

                <i class="bi bi-calendar-week me-2"></i>
                Jadwal Mengajar
            </a>

            <a href="#"
               class="nav-link px-3 py-2 rounded text-dark">

                <i class="bi bi-person me-2"></i>
                Profil
            </a>

        </div>

    </div>

</div>

<!-- CONTENT -->
<main class="container-fluid py-4">

    @yield('content')

</main>

</body>
</html>
