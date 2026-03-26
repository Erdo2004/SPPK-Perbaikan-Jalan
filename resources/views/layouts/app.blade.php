<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SPK PUPR</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        html {
            scroll-behavior: smooth;
        }

        /* Sidebar desktop (≥768px) */
        .sidebar-desktop {
            width: 280px;
            background: white;
            min-height: 100vh;
            position: sticky;
            top: 0;
            overflow-y: auto;
        }

        /* Offcanvas sidebar mobile */
        .offcanvas.offcanvas-start {
            width: 280px !important;
        }

        /* Header sticky */
        .sticky-header {
            position: sticky;
            top: 0;
            z-index: 1020;
            background: white;
        }

        /* Main content */
        .main-content {
            flex: 1;
            min-width: 0;
        }

        /* Menu card styles (dari dashboard) */
        .menu-card {
            border: none;
            border-radius: 18px;
            transition: all 0.3s ease;
            overflow: hidden;
            position: relative;
            background: linear-gradient(135deg, #5a5e88, #f8f9fa);
        }
        .menu-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.15);
        }
        .menu-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: white;
        }
        .bg-blue { background: linear-gradient(135deg, #b8cce2, #2b67a7); }
        .bg-green { background: linear-gradient(135deg, #28a745, #1e7e34); }
        .bg-orange { background: linear-gradient(135deg, #ffc107, #e0a800); }
        .bg-red { background: linear-gradient(135deg, #dc3545, #a71d2a); }
        .bg-purple { background: linear-gradient(135deg, #6f42c1, #4e2a8e); }

        .menu-card::after {
            content: "";
            position: absolute;
            width: 120px;
            height: 120px;
            background: rgba(0,0,0,0.03);
            border-radius: 50%;
            bottom: -40px;
            right: -40px;
        }

        /* Sidebar enhanced styles */
        .sidebar-enhanced .nav-link {
            border-radius: 10px;
            margin: 4px 8px;
            padding: 12px 16px;
            color: #4a5568;
            font-weight: 500;
            transition: all 0.2s;
        }
        .sidebar-enhanced .nav-link i {
            font-size: 1.2rem;
            width: 24px;
            text-align: center;
            color: #718096;
            transition: all 0.2s;
        }
        .sidebar-enhanced .nav-link:hover {
            background: rgba(66, 153, 225, 0.1);
            color: #2b6cb0;
            transform: translateX(5px);
        }
        .sidebar-enhanced .nav-link:hover i {
            color: #637d99;
        }
        .sidebar-enhanced .nav-link.active {
            background: linear-gradient(90deg, #4299e1 0%, #667eea 100%);
            color: white !important;
            box-shadow: 0 4px 10px rgba(66, 153, 225, 0.3);
        }
        .sidebar-enhanced .nav-link.active i {
            color: white !important;
        }
        .sidebar-enhanced .nav-link .icon-wrapper {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            background: rgba(4, 51, 90, 0.1);
            border-radius: 8px;
            margin-right: 10px;
            transition: all 0.2s;
        }
        .sidebar-enhanced .nav-link:hover .icon-wrapper {
            background: rgba(66, 153, 225, 0.2);
        }
        .sidebar-enhanced .nav-link.active .icon-wrapper {
            background: rgba(255,255,255,0.2);
        }
        .sidebar-enhanced .menu-header {
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            padding-left: 16px;
            margin-top: 20px;
            margin-bottom: 8px;
        }
        .sidebar-enhanced .logo-area {
            padding: 12px 16px;
            border-bottom: 1px solid #edf2f7;
            margin-bottom: 10px;
        }

        .sidebar-desktop {
            position: sticky;
            top: 0;
            height: 100vh; /* pastikan tingginya penuh layar */
            align-self: flex-start; /* penting jika parent flex */
            overflow-y: auto; /* jika sidebar lebih panjang, bisa scroll di dalamnya */
        }

        .sticky-header {
            position: sticky;
            top: 0;
            z-index: 1020;
            background: white;
            align-self: flex-start;
        }
        .pagination {
            gap: 5px;
        }
        .page-item .page-link {
            border-radius: 8px;
            margin: 0 2px;
            color: #495057;
            border: 1px solid #dee2e6;
            transition: all 0.2s;
        }
        .page-item.active .page-link {
            background: linear-gradient(135deg, #0d6efd, #0b5ed7);
            border-color: #0d6efd;
            color: white;
        }
        .page-item .page-link:hover {
            background-color: #e9ecef;
            border-color: #dee2e6;
            color: #0d6efd;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
        }
        .page-item.disabled .page-link {
            color: #6c757d;
            background-color: #f8f9fa;
            border-color: #dee2e6;
        }

        /* ========== DARK MODE STYLES ========== */
        body.dark-mode {
            background-color: #121212;
            color: #e0e0e0;
        }
        body.dark-mode .sticky-header {
            background-color: #1f1f1f;
            border-bottom-color: #333;
        }
        body.dark-mode .sidebar-desktop {
            background-color: #1e1e1e;
            border-right: 1px solid #2c2c2c;
        }
        body.dark-mode .offcanvas {
            background-color: #1e1e1e;
            color: #e0e0e0;
        }
        body.dark-mode .offcanvas-header,
        body.dark-mode .offcanvas-body {
            background-color: #1e1e1e;
        }
        body.dark-mode .sidebar-enhanced .nav-link {
            color: #ccc;
        }
        body.dark-mode .sidebar-enhanced .nav-link i {
            color: #aaa;
        }
        body.dark-mode .sidebar-enhanced .nav-link:hover {
            background: rgba(66, 153, 225, 0.2);
            color: #90cdf4;
        }
        body.dark-mode .sidebar-enhanced .nav-link.active {
            background: linear-gradient(90deg, #2c5282, #5a67d8);
        }
        body.dark-mode .sidebar-enhanced .logo-area {
            border-bottom-color: #2c2c2c;
        }
        body.dark-mode .menu-card {
            background: linear-gradient(135deg, #2d3748, #1a202c);
            color: #e2e8f0;
        }
        body.dark-mode .card, 
        body.dark-mode .table,
        body.dark-mode .table-striped>tbody>tr:nth-of-type(odd)>*,
        body.dark-mode .modal-content,
        body.dark-mode .dropdown-menu,
        body.dark-mode .bg-white {
            background-color: #1f1f1f !important;
            color: #e0e0e0 !important;
            border-color: #333 !important;
        }
        body.dark-mode .table td, 
        body.dark-mode .table th {
            border-color: #333;
        }
        body.dark-mode .btn-outline-secondary {
            color: #ccc;
            border-color: #555;
        }
        body.dark-mode .btn-outline-secondary:hover {
            background-color: #333;
            color: white;
        }
        body.dark-mode .text-muted {
            color: #aaa !important;
        }
        body.dark-mode .border-bottom,
        body.dark-mode .border-top,
        body.dark-mode .border-start,
        body.dark-mode .border-end {
            border-color: #2c2c2c !important;
        }
        body.dark-mode .pagination .page-link {
            background-color: #2d2d2d;
            border-color: #3a3a3a;
            color: #ddd;
        }
        body.dark-mode .pagination .page-link:hover {
            background-color: #3a3a3a;
            color: #fff;
        }
        body.dark-mode .dropdown-item {
            color: #ddd;
        }
        body.dark-mode .dropdown-item:hover {
            background-color: #2c2c2c;
            color: #fff;
        }
        body.dark-mode .bg-light {
            background-color: #2c2c2c !important;
        }
        body.dark-mode .bg-primary.bg-opacity-10 {
            background-color: #2b4f8c !important;
        }
        body.dark-mode .bg-primary.bg-opacity-10 .text-primary {
            color: #90cdf4 !important;
        }
        body.dark-mode .bg-warning.bg-opacity-25 {
            background-color: #6b4c1a !important;
        }
        body.dark-mode .text-dark {
            color: #f0f0f0 !important;
        }
        body.dark-mode .text-secondary {
            color: #bbb !important;
        }
        /* Tambahan untuk form, input, select */
        body.dark-mode .form-control,
        body.dark-mode .form-select,
        body.dark-mode input,
        body.dark-mode textarea {
            background-color: #2c2c2c;
            border-color: #444;
            color: #e0e0e0;
        }
        body.dark-mode .form-control:focus,
        body.dark-mode .form-select:focus {
            background-color: #2c2c2c;
            border-color: #0d6efd;
            color: #fff;
        }
        body.dark-mode .btn-primary {
            background-color: #2b6cb0;
            border-color: #2b6cb0;
        }
        body.dark-mode .btn-primary:hover {
            background-color: #2c5282;
        }
    </style>
</head>
<body>
    <!-- Offcanvas Sidebar untuk Mobile -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarMobile" aria-labelledby="sidebarMobileLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="sidebarMobileLabel">
                <img src="/image/logo-pupr.png" alt="Logo PUPR" style="max-width: 30px; height: auto;" class="me-2">
                Admin PUPR
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-0">
            <!-- Sidebar Enhanced Mobile -->
            <nav class="sidebar-enhanced">
                <div class="menu-header text-muted fw-semibold">MENU UTAMA</div>
                <ul class="nav flex-column mb-3">
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" 
                           class="nav-link d-flex align-items-center {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="bi bi-grid me-3"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.kelolaJalan') }}" 
                           class="nav-link d-flex align-items-center {{ request()->routeIs('admin.kelolaJalan') ? 'active' : '' }}">
                            <i class="bi bi-building me-3"></i> Data Jalan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.kelolaLaporan') }}"
                           class="nav-link d-flex align-items-center {{ request()->routeIs('admin.kelolaLaporan') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-text me-3"></i> Laporan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.prioritasJalan') }}" 
                           class="nav-link d-flex align-items-center {{ request()->routeIs('admin.prioritasJalan') ? 'active' : '' }}">
                            <i class="bi bi-graph-up me-3"></i> Perhitungan SPPK
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.HasilPerhitungan') }}" 
                           class="nav-link d-flex align-items-center {{ request()->routeIs('admin.HasilPerhitungan') ? 'active' : '' }}">
                            <span class="icon-wrapper me-2">
                                <i class="bi bi-calculator fs-6"></i>
                            </span>
                            <span>Hasil Perhitungan SPK</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.kelolaKriteria') }}" 
                           class="nav-link d-flex align-items-center {{ request()->routeIs('admin.kelolaKriteria') ? 'active' : '' }}">
                            <i class="bi bi-bar-chart-line me-3"></i> Kelola Data Kriteria
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.kelolaPengguna') }}" 
                           class="nav-link d-flex align-items-center {{ request()->routeIs('admin.kelolaPengguna') ? 'active' : '' }}">
                            <i class="bi bi-people me-3"></i> Kelola Pengguna
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>

    <div class="d-flex">
        <!-- Sidebar Desktop (≥768px) -->
        <nav class="sidebar-desktop bg-white sidebar-enhanced p-2 d-none d-md-block">
            <div class="logo-area d-flex align-items-center">
                <img src="/image/logo-pupr.png" alt="Logo PUPR" class="img-fluid me-3" style="max-width: 40px; height: auto;">
                <div>
                    <h6 class="mb-0 fw-bold" style="color: #2d3748;">Admin PUPR</h6>
                    <small class="text-muted" style="font-size: 0.7rem;">SPK Perbaikan Jalan</small>
                </div>
            </div>
            <div class="menu-header text-muted fw-semibold">MENU UTAMA</div>
            <ul class="nav flex-column mb-3">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" 
                       class="nav-link d-flex align-items-center {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid me-3"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.kelolaJalan') }}" 
                       class="nav-link d-flex align-items-center {{ request()->routeIs('admin.kelolaJalan') ? 'active' : '' }}">
                        <i class="bi bi-building me-3"></i> Data Jalan
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.kelolaLaporan') }}"
                       class="nav-link d-flex align-items-center {{ request()->routeIs('admin.kelolaLaporan') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-text me-3"></i> Laporan
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.prioritasJalan') }}" 
                       class="nav-link d-flex align-items-center {{ request()->routeIs('admin.prioritasJalan') ? 'active' : '' }}">
                        <i class="bi bi-graph-up me-3"></i> Perhitungan SPPK
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.HasilPerhitungan') }}" 
                       class="nav-link d-flex align-items-center {{ request()->routeIs('admin.HasilPerhitungan') ? 'active' : '' }}">
                        <span class="icon-wrapper me-2">
                            <i class="bi bi-calculator fs-6"></i>
                        </span>
                        <span>Hasil Perhitungan SPK</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.kelolaKriteria') }}" 
                       class="nav-link d-flex align-items-center {{ request()->routeIs('admin.kelolaKriteria') ? 'active' : '' }}">
                        <i class="bi bi-bar-chart-line me-3"></i> Kelola Data Kriteria
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.kelolaPengguna') }}" 
                       class="nav-link d-flex align-items-center {{ request()->routeIs('admin.kelolaPengguna') ? 'active' : '' }}">
                        <i class="bi bi-people me-3"></i> Kelola Pengguna
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <header class="d-flex flex-wrap justify-content-between align-items-center border-bottom p-3 bg-white sticky-header">
                <div class="d-flex align-items-center">
                    <!-- Tombol Hamburger untuk Mobile (hanya muncul di <768px) -->
                    <button class="btn btn-link text-dark p-0 me-2 d-md-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMobile" aria-controls="sidebarMobile">
                        <i class="bi bi-list fs-3"></i>
                    </button>
                    <h4 class="fw-bold mb-0">@yield('page-title', 'Dashboard')</h4>
                </div>
                
                <div class="d-flex align-items-center gap-3">
                    <!-- Tanggal (sembunyikan di mobile agar tidak berantakan) -->
                    <div class="d-none d-sm-inline text-muted small">
                        <i class="bi bi-calendar me-1"></i> {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y ') }}
                    </div>
                    
                    <!-- DROPDOWN NOTIFIKASI -->
                    <div class="dropdown">
                        @php
                            use App\Models\Laporan;
                            $pendingCount = Laporan::where('status', 'pending')->count();
                            $pendingLaporan = Laporan::with('user')
                                              ->where('status', 'pending')
                                              ->orderBy('created_at', 'desc')
                                              ->limit(5)
                                              ->get();
                        @endphp
                        
                        <a href="#" class="position-relative text-dark text-decoration-none" 
                           data-bs-toggle="dropdown" aria-expanded="false" id="notificationDropdown">
                            <i class="bi bi-bell fs-5"></i>
                            @if($pendingCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" 
                                      style="font-size: 0.65rem; padding: 0.25rem 0.4rem;">
                                    {{ $pendingCount > 99 ? '99+' : $pendingCount }}
                                </span>
                            @endif
                        </a>
                        
                        <ul class="dropdown-menu dropdown-menu-end shadow py-2" aria-labelledby="notificationDropdown" style="width: 320px; max-width: 90vw; border-radius: 12px; border: none;">
                            <li class="px-3 py-2 bg-light rounded-top d-flex justify-content-between align-items-center">
                                <span class="fw-semibold">Notifikasi</span>
                                @if($pendingCount > 0)
                                    <span class="badge bg-danger rounded-pill">{{ $pendingCount }} Pending</span>
                                @endif
                            </li>
                            
                            @forelse($pendingLaporan as $laporan)
                            <li>
                                <a class="dropdown-item py-3 px-3 border-bottom" href="{{ route('admin.kelolaLaporan', ['id' => $laporan->id]) }}" style="white-space: normal;">
                                    <div class="d-flex gap-3">
                                        <div class="flex-shrink-0">
                                            <span class="badge bg-warning bg-opacity-25 text-warning p-2 rounded-circle">
                                                <i class="bi bi-exclamation-triangle-fill"></i>
                                            </span>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <strong class="text-dark">{{ $laporan->nama_jalan }}</strong>
                                                <small class="text-muted ms-2">{{ $laporan->created_at->diffForHumans() }}</small>
                                            </div>
                                            <p class="mb-1 text-muted small">{{ Str::limit($laporan->deskripsi, 60) }}</p>
                                            <small class="text-muted">
                                                <i class="bi bi-person me-1"></i> {{ $laporan->user->desa ?? 'Unknown' }}
                                            </small>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            @empty
                            <li>
                                <div class="dropdown-item-text text-muted text-center py-4">
                                    <i class="bi bi-check-circle text-success fs-4 d-block mb-2"></i>
                                    Tidak ada notifikasi
                                </div>
                            </li>
                            @endforelse
                            
                            @if($pendingCount > 5)
                            <li class="text-center py-2">
                                <a class="dropdown-item small text-primary" href="{{ route('admin.kelolaLaporan') }}">
                                    Lihat semua laporan pending
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>

                    <!-- TOMBOL DARK MODE TOGGLE -->
                    <button id="darkModeToggle" class="btn btn-outline-secondary rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i id="darkModeIcon" class="bi bi-moon-stars-fill fs-5"></i>
                    </button>
                    
                    <!-- Dropdown Profil User -->
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" id="profileDropdown">
                            <div class="d-flex align-items-center gap-2">
                                <div class="bg-primary bg-opacity-10 p-2 rounded-circle">
                                    <i class="bi bi-person-circle fs-5 text-primary"></i>
                                </div>
                                <span class="d-none d-md-inline fw-medium">Admin</span>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow py-2" aria-labelledby="profileDropdown" style="min-width: 200px; border-radius: 12px; border: none;">
                            <li class="px-3 py-2 bg-light rounded-top">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-person-circle fs-4"></i>
                                    <div>
                                        <div class="fw-semibold">{{ Auth::user()->name ?? 'Admin' }}</div>
                                        <small class="text-muted">{{ Auth::user()->email }}</small>
                                    </div>
                                </div>
                            </li>
                            
                            <li>
                                <form method="POST" action="{{ route('logout') }}" id="logout-form">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>
            
            <!-- Content -->
            <div class="container-fluid p-3 p-md-4">
                @yield('content')
            </div>
        </div>
    </div>

    @stack('scripts')
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Dark Mode Script -->
    <script>
        (function() {
            // Cek preferensi dari localStorage
            const darkModePreference = localStorage.getItem('darkMode');
            const body = document.body;
            const toggleButton = document.getElementById('darkModeToggle');
            const iconElement = document.getElementById('darkModeIcon');
            
            // Fungsi untuk mengaktifkan dark mode
            function enableDarkMode() {
                body.classList.add('dark-mode');
                localStorage.setItem('darkMode', 'enabled');
                if (iconElement) {
                    iconElement.classList.remove('bi-moon-stars-fill');
                    iconElement.classList.add('bi-sun-fill');
                }
            }
            
            // Fungsi untuk menonaktifkan dark mode
            function disableDarkMode() {
                body.classList.remove('dark-mode');
                localStorage.setItem('darkMode', 'disabled');
                if (iconElement) {
                    iconElement.classList.remove('bi-sun-fill');
                    iconElement.classList.add('bi-moon-stars-fill');
                }
            }
            
            // Cek preferensi sistem jika belum ada di localStorage
            if (darkModePreference === 'enabled') {
                enableDarkMode();
            } else if (darkModePreference === 'disabled') {
                disableDarkMode();
            } else {
                // Jika belum ada, cek preferensi sistem
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (prefersDark) {
                    enableDarkMode();
                } else {
                    disableDarkMode();
                }
            }
            
            // Event listener untuk tombol toggle
            if (toggleButton) {
                toggleButton.addEventListener('click', function() {
                    if (body.classList.contains('dark-mode')) {
                        disableDarkMode();
                    } else {
                        enableDarkMode();
                    }
                });
            }
            
            // Opsional: mendengarkan perubahan preferensi sistem secara real-time
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function(e) {
                // Hanya terapkan jika user belum menyimpan preferensi manual
                if (!localStorage.getItem('darkMode')) {
                    if (e.matches) {
                        enableDarkMode();
                    } else {
                        disableDarkMode();
                    }
                }
            });
        })();
    </script>
</body>
</html>