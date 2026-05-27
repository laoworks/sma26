<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Panel')</title>

    {{-- VITE (Hanya untuk CSS Bootstrap yang sudah dikompilasi dengan tema kustom) --}}
    @vite(['resources/sass/app.scss'])

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    {{-- DataTables CSS --}}
    <link href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css" rel="stylesheet">

    <style>
        @media (min-width: 992px) {
            .sidebar-desktop {
                position: fixed;
                top: 0;
                left: 0;
                width: 260px;
                height: 100vh;
                background: white;
                border-right: 1px solid #dee2e6;
                z-index: 1030;
                overflow-y: auto;
            }
            .main-content {
                margin-left: 260px;
            }
            .btn-toggle-sidebar {
                display: none;
            }
            .offcanvas-start {
                display: none;
            }
        }

        @media (max-width: 991.98px) {
            .sidebar-desktop {
                display: none;
            }
            .main-content {
                margin-left: 0;
            }
            .btn-toggle-sidebar {
                display: block;
            }
        }
    </style>

    @stack('styles')
</head>

<body class="bg-light">

<!-- DESKTOP SIDEBAR -->
<div class="sidebar-desktop">
    <div class="p-3 border-bottom bg-white">
        <div class="fw-semibold fs-5">Admin Panel</div>
        <small class="text-secondary">Menu Navigasi</small>
    </div>
    <div class="p-3">
        <div class="nav flex-column gap-1">
            <a href="{{ route('admin.dashboard') }}"
               class="nav-link px-3 py-2 rounded {{ request()->routeIs('admin.dashboard') ? 'active bg-primary text-white' : 'text-secondary' }}">
                <i class="bi bi-grid me-2"></i> Dashboard
            </a>
            <a href="{{ route('admin.guru.index') }}"
               class="nav-link px-3 py-2 rounded {{ request()->routeIs('admin.guru.*') ? 'active bg-primary text-white' : 'text-secondary' }}">
                <i class="bi bi-people me-2"></i> Data Guru
            </a>
            <a href="{{ route('admin.kelas.index') }}"
               class="nav-link px-3 py-2 rounded {{ request()->routeIs('admin.kelas.*') ? 'active bg-primary text-white' : 'text-secondary' }}">
                <i class="bi bi-building me-2"></i> Kelas
            </a>
            <a href="{{ route('admin.mapel.index') }}"
               class="nav-link px-3 py-2 rounded {{ request()->routeIs('admin.mapel.*') ? 'active bg-primary text-white' : 'text-secondary' }}">
                <i class="bi bi-book me-2"></i> Mata Pelajaran
            </a>
            <a href="{{ route('admin.jadwal.index') }}"
               class="nav-link px-3 py-2 rounded {{ request()->routeIs('admin.jadwal.*') ? 'active bg-primary text-white' : 'text-secondary' }}">
                <i class="bi bi-calendar-week me-2"></i> Jadwal
            </a>
            <a href="{{ route('admin.absensi.index') }}"
               class="nav-link px-3 py-2 rounded {{ request()->routeIs('admin.absensi.*') ? 'active bg-primary text-white' : 'text-secondary' }}">
                <i class="bi bi-check2-square me-2"></i> Absensi
            </a>
            <a href="{{ route('admin.rekap.index') }}"
               class="nav-link px-3 py-2 rounded {{ request()->routeIs('admin.rekap.*') ? 'active bg-primary text-white' : 'text-secondary' }}">
                <i class="bi bi-bar-chart me-2"></i> Rekap
            </a>
        </div>
    </div>
</div>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-white border-bottom shadow-sm sticky-top px-3 px-lg-4 py-2">
    <div class="container-fluid p-0">

        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-outline-secondary btn-toggle-sidebar rounded-circle d-flex align-items-center justify-content-center p-0"
                    style="width: 40px; height: 40px;"
                    type="button"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#sidebarMobile">
                <i class="bi bi-list fs-5"></i>
            </button>
            <a href="{{ route('admin.dashboard') }}" class="text-decoration-none">
                <span class="fw-bold fs-5 text-dark">Sistem Sekolah</span>
            </a>
        </div>

        <div class="dropdown">
            <button class="btn dropdown-toggle d-flex align-items-center gap-2 border-0 bg-transparent p-1 rounded-circle"
                    type="button"
                    id="userDropdown"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center"
                     style="width: 38px; height: 38px;">
                    <span class="fw-bold">{{ substr(Auth::user()->name ?? 'Admin', 0, 1) }}</span>
                </div>
                <div class="text-start d-none d-md-block">
                    <div class="fw-semibold small">{{ Auth::user()->name ?? 'Admin' }}</div>
                    <div class="text-secondary small">{{ Auth::user()->role ?? 'Administrator' }}</div>
                </div>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm mt-2" aria-labelledby="userDropdown">
                <li><a class="dropdown-item d-flex align-items-center gap-2 py-2" href="{{ route('profile.edit') }}"><i class="bi bi-person fs-5"></i> Profil Saya</a></li>
                <li><a class="dropdown-item d-flex align-items-center gap-2 py-2" href="#"><i class="bi bi-gear fs-5"></i> Pengaturan</a></li>
                <li><hr class="dropdown-divider my-1"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item d-flex align-items-center gap-2 py-2 text-danger" type="submit"><i class="bi bi-box-arrow-right fs-5"></i> Keluar</button>
                    </form>
                </li>
            </ul>
        </div>

    </div>
</nav>

<!-- MOBILE SIDEBAR -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarMobile" style="width: 280px;">
    <div class="offcanvas-header border-bottom bg-white">
        <div>
            <div class="fw-semibold fs-5">Admin Panel</div>
            <small class="text-secondary">Menu Navigasi</small>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-0">
        <div class="nav flex-column gap-1 p-3">
            <a href="{{ route('admin.dashboard') }}" class="nav-link px-3 py-2 rounded text-secondary">Dashboard</a>
            <a href="{{ route('admin.guru.index') }}" class="nav-link px-3 py-2 rounded text-secondary">Data Guru</a>
            <a href="{{ route('admin.kelas.index') }}" class="nav-link px-3 py-2 rounded text-secondary">Kelas</a>
            <a href="{{ route('admin.mapel.index') }}" class="nav-link px-3 py-2 rounded text-secondary">Mata Pelajaran</a>
            <a href="{{ route('admin.jadwal.index') }}" class="nav-link px-3 py-2 rounded text-secondary">Jadwal</a>
            <a href="{{ route('admin.absensi.index') }}" class="nav-link px-3 py-2 rounded text-secondary">Absensi</a>
            <a href="{{ route('admin.rekap.index') }}" class="nav-link px-3 py-2 rounded text-secondary">Rekap</a>
        </div>
    </div>
</div>

<!-- MAIN CONTENT -->
<main class="main-content">
    <div class="container-fluid p-3 p-lg-4">
        @yield('content')
    </div>
</main>

{{-- HANYA CDN, TIDAK PAKAI VITE UNTUK JS --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Inisialisasi dropdown manual
        var dropdownElement = document.getElementById('userDropdown');
        if (dropdownElement) {
            new bootstrap.Dropdown(dropdownElement);
            console.log('Dropdown initialized');
        }

        // Test klik
        dropdownElement.addEventListener('click', function() {
            console.log('Dropdown clicked');
        });

        // Active sidebar menu
        const currentUrl = window.location.pathname;
        document.querySelectorAll('.sidebar-desktop .nav-link, #sidebarMobile .nav-link').forEach(link => {
            const href = link.getAttribute('href');
            if (href && href !== '#') {
                if (currentUrl === href || (currentUrl.startsWith(href) && href !== '/')) {
                    link.classList.add('active', 'bg-primary', 'text-white');
                }
            }
        });

        // Mobile sidebar close
        const offcanvasElement = document.getElementById('sidebarMobile');
        if (offcanvasElement) {
            document.querySelectorAll('#sidebarMobile .nav-link').forEach(link => {
                link.addEventListener('click', () => {
                    if (window.innerWidth < 992) {
                        bootstrap.Offcanvas.getInstance(offcanvasElement)?.hide();
                    }
                });
            });
        }
    });
</script>

@stack('scripts')

</body>
</html>
