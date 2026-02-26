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
        /* CSS Kustom untuk memperbaiki layout */
        body {
            overflow-x: hidden;
        }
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
        .sidebar {
            width: 250px;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
        }
        
        .main-content {
            margin-left: 250px;
            min-height: 100vh;
        }
        
        /* Sticky header */
        .sticky-header {
            position: sticky;
            top: 0;
            z-index: 999;
        }
        
        /* Responsif untuk mobile */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <nav class="bg-white sidebar p-3">
            <div class="d-flex align-items-center mb-4">
                <img src="/image/logo-pupr.png" alt="Logo PUPR" class="img-fluid me-3" style="max-width: 30px; height: auto;">
                <div>
                    <h6 class="mb-0 fw-bold">Admin PUPR</h6>
                    <small class="text-muted">SPK Perbaikan Jalan</small>
                </div>
            </div>
            <h6 class="text-muted small">Menu Utama</h6>
            <ul class="nav flex-column mb-3">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" 
                       class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active fw-bold text-primary' : '' }}">
                        <i class="bi bi-grid"></i> Dashboard
                    </a>
                </li>
                       <li class="nav-item">
                            <a href="{{ route('admin.kelolaJalan') }}" 
                            class="nav-link {{ request()->routeIs('admin.kelolaJalan') ? 'active fw-bold text-primary' : '' }}">
                                <i class="bi bi-building me-2"></i> Data Jalan
                            </a>
                        </li>
                <li class="nav-item">
                <a href="{{ route('admin.kelolaLaporan') }}"
                class="nav-link {{ request()->routeIs('admin.kelolaLaporan') ? 'active fw-bold text-primary' : '' }}">
                    <i class="bi bi-file-earmark-text me-2"></i> Laporan
                </a>
            </li>
   
                <li class="nav-item">
                    <a href="{{ route('admin.prioritasJalan') }}" 
                       class="nav-link {{ request()->routeIs('admin.prioritasJalan') ? 'active fw-bold text-primary' : '' }}">
                        <i class="bi bi-graph-up"></i> Prioritas Jalan
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.kelolaKriteria') }}" 
                       class="nav-link {{ request()->routeIs('admin.kelolaKriteria') ? 'active fw-bold text-primary' : '' }}">
                        <i class="bi bi-bar-chart-line"></i> Kelola Data Kriteria
                    </a>
                </li>
               
                <li class="nav-item">
                <a href="{{ route('admin.kelolaPengguna') }}" 
                class="nav-link {{ request()->routeIs('admin.kelolaPengguna') ? 'active fw-bold text-primary' : '' }}">
                    <i class="bi bi-people"></i> Kelola Pengguna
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