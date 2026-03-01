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
    <!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
           /* === Dashboard Menu Card Modern === */
.menu-card {
    border: none;
    border-radius: 18px;
    transition: all 0.3s ease;
    overflow: hidden;
    position: relative;
    background: linear-gradient(135deg, #ffffff, #f8f9fa);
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

.bg-blue { background: linear-gradient(135deg, #007bff, #0056b3); }
.bg-green { background: linear-gradient(135deg, #28a745, #1e7e34); }
.bg-orange { background: linear-gradient(135deg, #ffc107, #e0a800); }
.bg-red { background: linear-gradient(135deg, #dc3545, #a71d2a); }
.bg-purple { background: linear-gradient(135deg, #6f42c1, #4e2a8e); }

.menu-card small {
    font-size: 0.85rem;
}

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
       /* CSS Kustom untuk memperbaiki layout */
        .sidebar {
       position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            overflow-y: auto;
              body {
            overflow-x: hidden;
              }}
        /* Style untuk password */
.password-hash {
    font-family: monospace;
    font-size: 0.9rem;
    background-color: #f8f9fa;
    padding: 3px 8px;
    border-radius: 4px;
    border: 1px solid #e9ecef;
    max-width: 100%;
    overflow-x: auto;
    white-space: nowrap;
}

.password-hash.showing {
    background-color: #fff3cd;
    border-color: #ffc107;
}

/* Tooltip untuk copy */
.btn-link {
    text-decoration: none;
    color: #6c757d;
    transition: all 0.3s ease;
}

.btn-link:hover {
    color: var(--pupr-blue);
    transform: scale(1.1);
}
       /* Tambahan CSS untuk sidebar (bisa dipindah ke file terpisah) */
   .sidebar-enhanced {
    width: 280px;           /* Atur sesuai keinginan */
    flex-shrink: 0;         /* Mencegah sidebar mengecil */
    position: sticky;
    top: 0;
    height: 5cm;
    overflow-y: auto;       /* Scroll internal jika menu terlalu panjang */
    /* properti lainnya tetap */
}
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
        color: #2b6cb0;
    }
    .sidebar-enhanced .nav-link.active {
        background: linear-gradient(90deg, #4299e1 0%, #667eea 100%);
        color: white !important;
        box-shadow: 0 4px 10px rgba(66, 153, 225, 0.3);
    }
    .sidebar-enhanced .nav-link.active i {
        color: white !important;
    }
    .sidebar-enhanced .nav-link.active:hover {
        transform: translateX(0);
    }
    .sidebar-enhanced .nav-link .icon-wrapper {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 2px;
        background: rgba(66, 153, 225, 0.1);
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
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
       <nav class="bg-white sidebar-enhanced p-2" style="min-height: 100vh;">
    <!-- Logo dan Judul -->
    <div class="logo-area d-flex align-items-center">
        <img src="/image/logo-pupr.png" alt="Logo PUPR" class="img-fluid me-3" style="max-width: 40px; height: auto;">
        <div>
            <h6 class="mb-0 fw-bold" style="color: #2d3748;">Admin PUPR</h6>
            <small class="text-muted" style="font-size: 0.7rem;">SPK Perbaikan Jalan</small>
        </div>
    </div>

    <!-- Menu Utama -->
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
        <div class="main-content flex-grow-1">
     <!-- Header -->
<header class="d-flex justify-content-between align-items-center border-bottom p-3 bg-white sticky-header">
    <h4 class="fw-bold mb-0">@yield('page-title', 'Dashboard')</h4>
    <div class="d-flex align-items-center">
        <div class="me-4">
            <i class="bi bi-calendar"></i> {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y ') }}
        </div>
        
        <!-- DROPDOWN NOTIFIKASI - TEMPATKAN DI SINI -->
        <div class="dropdown me-4">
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
               data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-bell fs-5"></i>
                @if($pendingCount > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" 
                          style="font-size: 0.7rem;">
                        {{ $pendingCount > 99 ? '99+' : $pendingCount }}
                    </span>
                @endif
            </a>
            
            <ul class="dropdown-menu dropdown-menu-end shadow" style="width: 320px;">
                <li>
                    <h6 class="dropdown-header d-flex justify-content-between align-items-center">
                        Notifikasi
                        @if($pendingCount > 0)
                            <span class="badge bg-danger rounded-pill">{{ $pendingCount }} Pending</span>
                        @endif
                    </h6>
                </li>
                
                @forelse($pendingLaporan as $laporan)
                <li>
                    <a class="dropdown-item py-2" href="{{ route('admin.kelolaLaporan', ['id' => $laporan->id]) }}">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 me-2">
                                <i class="bi bi-exclamation-triangle-fill text-warning"></i>
                            </div>
                            <div class="flex-grow-1">
                                <small class="text-muted d-block">{{ $laporan->created_at->diffForHumans() }}</small>
                                <strong>{{ $laporan->nama_jalan }}</strong>
                                <p class="mb-0 text-muted small">
                                    {{ Str::limit($laporan->deskripsi, 50) }}
                                </p>
                                <small class="text-muted">
                                    <i class="bi bi-person"></i> {{ $laporan->user->desa ?? 'Unknown' }}
                                </small>
                            </div>
                        </div>
                    </a>
                </li>
                @empty
                <li>
                    <span class="dropdown-item-text text-muted text-center py-3">
                        <i class="bi bi-check-circle text-success"></i> Tidak ada notifikasi
                    </span>
                </li>
                @endforelse
                
                @if($pendingCount > 5)
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item text-center small" href="{{ route('admin.kelolaLaporan') }}">
                        Lihat semua laporan pending
                    </a>
                </li>
                @endif
            </ul>
        </div>
        
        <!-- Dropdown Profil User (yang sudah ada) -->
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle fs-4 me-2"></i>
                <span>{{ Auth::user()->name ?? 'Admin' }}</span>
            </a>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#"><i class="bi bi-person"></i> Profil</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}" id="logout-form">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>

            <!-- Content -->
            <div class="container-fluid p-4">
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>