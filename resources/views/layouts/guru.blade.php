<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Guru Panel')</title>

    {{-- VITE (Bootstrap CSS dengan tema kustom) --}}
    @vite(['resources/sass/app.scss'])

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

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
            .brand-text {
                display: none;
            }
            .brand-icon {
                display: flex;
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
            .brand-text {
                display: block;
            }
            .brand-icon {
                display: none;
            }
        }

        .brand-icon {
            width: 40px;
            height: 40px;
            background-color: #0d6efd;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 18px;
            text-decoration: none;
        }

        .brand-icon:hover {
            background-color: #0b5ed7;
            color: white;
        }

        /* Avatar profile di navbar */
        .profile-avatar {
            width: 38px;
            height: 38px;
            object-fit: cover;
            border-radius: 50%;
        }
    </style>

    @stack('styles')
</head>

<body class="bg-light">

<!-- DESKTOP SIDEBAR -->
<div class="sidebar-desktop">
    <div class="p-3 bg-white border-bottom">
        <div class="fw-semibold fs-5">Guru Panel</div>
        <small class="text-secondary">Menu Navigasi</small>
    </div>
    <div class="p-3">
        <div class="gap-1 nav flex-column">
            <a href="{{ route('guru.dashboard') }}"
               class="nav-link px-3 py-2 rounded {{ request()->routeIs('guru.dashboard') ? 'active bg-primary text-white' : 'text-secondary' }}">
                <i class="bi bi-grid me-2"></i> Dashboard
            </a>
            <a href="{{ route('guru.jadwal') }}"
               class="nav-link px-3 py-2 rounded {{ request()->routeIs('guru.jadwal') ? 'active bg-primary text-white' : 'text-secondary' }}">
                <i class="bi bi-calendar-week me-2"></i> Jadwal
            </a>
            <a href="{{ route('guru.absensi.index') }}"
               class="nav-link px-3 py-2 rounded {{ request()->routeIs('guru.absensi.*') ? 'active bg-primary text-white' : 'text-secondary' }}">
                <i class="bi bi-check2-square me-2"></i> Absensi
            </a>
            <a href="{{ route('guru.profil') }}"
               class="nav-link px-3 py-2 rounded {{ request()->routeIs('guru.profil') ? 'active bg-primary text-white' : 'text-secondary' }}">
                <i class="bi bi-person me-2"></i> Profil
            </a>
        </div>
    </div>
</div>

<!-- NAVBAR -->
<nav class="px-3 py-2 bg-white shadow-sm navbar navbar-expand-lg border-bottom sticky-top px-lg-4">
    <div class="p-0 container-fluid">
        <!-- Left Section -->
        <div class="gap-3 d-flex align-items-center">
            <button class="p-0 btn btn-outline-secondary btn-toggle-sidebar rounded-circle d-flex align-items-center justify-content-center"
                    style="width: 40px; height: 40px;"
                    type="button"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#sidebarMobile">
                <i class="bi bi-list fs-5"></i>
            </button>

            <!-- Brand Icon (Desktop Only) -->
            <a href="{{ route('guru.dashboard') }}" class="brand-icon text-decoration-none">
                <i class="bi bi-person-badge fs-5"></i>
            </a>

            <!-- Brand Text (Mobile Only) -->
            <a href="{{ route('guru.dashboard') }}" class="brand-text text-decoration-none">
                <span class="fw-bold fs-5 text-dark">Guru Panel</span>
            </a>
        </div>

        <!-- Profile Dropdown dengan Foto -->
        <div class="dropdown">
            <button class="gap-2 p-0 bg-transparent border-0 btn dropdown-toggle d-flex align-items-center"
                    type="button"
                    id="userDropdown"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">
                <!-- Foto Profil -->
                @php
                    $user = Auth::user();
                    $fotoProfil = $user->foto_profil ? asset('storage/' . $user->foto_profil) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=0D6EFD&color=fff&size=38&bold=true';
                @endphp
                <img src="{{ $fotoProfil }}"
                     class="border profile-avatar"
                     alt="Foto Profil">
                <div class="text-start d-none d-md-block">
                    <div class="fw-semibold small">{{ $user->name ?? 'Guru' }}</div>
                    <div class="text-secondary small">{{ $user->nip ?? '-' }}</div>
                </div>
            </button>
            <ul class="mt-2 shadow-sm dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                <li>
                    <a class="gap-2 dropdown-item d-flex align-items-center" href="{{ route('guru.profil') }}">
                        <i class="bi bi-person fs-5"></i>
                        <span>Profil Saya</span>
                    </a>
                </li>
                <li><hr class="my-1 dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="gap-2 dropdown-item d-flex align-items-center text-danger" type="submit">
                            <i class="bi bi-box-arrow-right fs-5"></i>
                            <span>Keluar</span>
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- MOBILE SIDEBAR -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarMobile" style="width: 280px;">
    <div class="bg-white offcanvas-header border-bottom">
        <div>
            <div class="fw-semibold fs-5">Guru Panel</div>
            <small class="text-secondary">Menu Navigasi</small>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="p-0 offcanvas-body">
        <div class="gap-1 p-3 nav flex-column">
            <a href="{{ route('guru.dashboard') }}" class="px-3 py-2 rounded nav-link text-secondary">
                <i class="bi bi-grid me-2"></i> Dashboard
            </a>
            <a href="{{ route('guru.jadwal') }}" class="px-3 py-2 rounded nav-link text-secondary">
                <i class="bi bi-calendar-week me-2"></i> Jadwal
            </a>
            <a href="{{ route('guru.absensi.index') }}" class="px-3 py-2 rounded nav-link text-secondary">
                <i class="bi bi-check2-square me-2"></i> Absensi
            </a>
            <a href="{{ route('guru.profil') }}" class="px-3 py-2 rounded nav-link text-secondary">
                <i class="bi bi-person me-2"></i> Profil
            </a>
        </div>
    </div>
</div>

<!-- MAIN CONTENT -->
<main class="main-content">
    <div class="p-3 container-fluid p-lg-4">
        @yield('content')
    </div>
</main>

<!-- SCRIPTS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Inisialisasi dropdown
        var dropdownElement = document.getElementById('userDropdown');
        if (dropdownElement) {
            new bootstrap.Dropdown(dropdownElement);
        }

        // Active sidebar menu
        const currentUrl = window.location.pathname;
        document.querySelectorAll('.sidebar-desktop .nav-link, #sidebarMobile .nav-link').forEach(link => {
            const href = link.getAttribute('href');
            if (href && href !== '#') {
                if (currentUrl === href || currentUrl.startsWith(href + '/')) {
                    link.classList.add('active', 'bg-primary', 'text-white');
                } else {
                    link.classList.remove('active', 'bg-primary', 'text-white');
                }
            }
        });

        // Mobile sidebar close on click
        const offcanvasElement = document.getElementById('sidebarMobile');
        if (offcanvasElement) {
            document.querySelectorAll('#sidebarMobile .nav-link').forEach(link => {
                link.addEventListener('click', () => {
                    if (window.innerWidth < 992) {
                        const bsOffcanvas = bootstrap.Offcanvas.getInstance(offcanvasElement);
                        if (bsOffcanvas) {
                            bsOffcanvas.hide();
                        }
                    }
                });
            });
        }
    });
</script>

@stack('scripts')

</body>
</html>
