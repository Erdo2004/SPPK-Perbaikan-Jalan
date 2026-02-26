<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Saya - SPK PUPR</title>
    
    <!-- Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --pupr-blue: #005BBB;
            --pupr-yellow: #FFD500;
            --pupr-dark-blue: #0a2472;
            --pupr-navy: #0e1c4f;
            --pupr-light-blue: #e6f0ff;
            --pupr-gold: #ffd966;
            --pupr-green: #28a745;
            --pupr-orange: #fd7e14;
            --pupr-red: #dc3545;
            --gradient-primary: linear-gradient(135deg, #005BBB 0%, #0a2472 100%);
            --gradient-gold: linear-gradient(135deg, #FFD500 0%, #ffb347 100%);
            --shadow-sm: 0 4px 6px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 10px 30px rgba(0, 91, 187, 0.15);
            --shadow-lg: 0 20px 40px rgba(0, 91, 187, 0.2);
            --shadow-hover: 0 30px 50px rgba(0, 91, 187, 0.25);
        }
        
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            line-height: 1.7;
            background: #f8f8fa;
            padding-top: 90px;
            color: #1e293b;
        }
        
        /* Navbar Modern */
        .navbar-modern {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05);
            padding: 15px 0;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            border-bottom: 1px solid rgba(0, 91, 187, 0.1);
            transition: all 0.3s ease;
        }

        .navbar-modern.scrolled {
            padding: 10px 0;
            background: rgba(255, 255, 255, 0.98);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            background: white;
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow-md);
            border: 2px solid var(--pupr-yellow);
        }

        .brand-logo img {
            height: 40px;
            width: auto;
        }

        .brand-text {
            font-weight: 800;
            font-size: 1.3rem;
            color: var(--pupr-navy);
            letter-spacing: -0.5px;
            line-height: 1.2;
        }

        .brand-text small {
            font-size: 0.7rem;
            font-weight: 500;
            color: #64748b;
            display: block;
            letter-spacing: 0.5px;
        }

        /* Navbar Menu */
        .navbar-nav {
            gap: 5px;
        }

        .nav-item .nav-link {
            color: #334155;
            font-weight: 600;
            padding: 10px 18px;
            border-radius: 12px;
            transition: all 0.3s ease;
            position: relative;
            font-size: 0.95rem;
        }

        .nav-item .nav-link i {
            margin-right: 8px;
            font-size: 1.1rem;
            color: var(--pupr-blue);
            transition: all 0.3s ease;
        }

        .nav-item .nav-link:hover {
            background: var(--pupr-light-blue);
            color: var(--pupr-blue);
            transform: translateY(-2px);
        }

        .nav-item .nav-link:hover i {
            transform: scale(1.1);
        }

        .nav-item .nav-link.active {
            background: var(--gradient-primary);
            color: white;
            box-shadow: var(--shadow-md);
        }

        .nav-item .nav-link.active i {
            color: white;
        }

        /* User Profile Button */
        .user-profile-btn {
            background: linear-gradient(135deg, #f8fafc, #f1f5f9);
            border: 1px solid rgba(0, 91, 187, 0.1);
            border-radius: 100px;
            padding: 8px 20px 8px 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
        }

        .user-profile-btn:hover {
            background: white;
            border-color: var(--pupr-blue);
            box-shadow: 0 10px 25px rgba(0, 91, 187, 0.15);
            transform: translateY(-2px);
        }

        .user-avatar-mini {
            width: 32px;
            height: 32px;
            background: var(--gradient-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 0.9rem;
            box-shadow: 0 4px 10px rgba(0, 91, 187, 0.3);
        }

        .user-name {
            font-weight: 700;
            color: #1e293b;
            font-size: 0.95rem;
        }

        .user-name i {
            color: var(--pupr-blue);
            font-size: 0.8rem;
            margin-left: 5px;
            opacity: 0.7;
        }

        /* Dropdown Menu - Hanya Logout */
        .profile-dropdown {
            border: none;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            padding: 10px;
            min-width: 200px;
            margin-top: 15px !important;
            border: 1px solid rgba(59, 113, 171, 0.1);
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
        }

        .profile-dropdown .dropdown-item {
            padding: 12px 20px;
            border-radius: 12px;
            font-weight: 600;
            color: #dc3545;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-dropdown .dropdown-item i {
            font-size: 1.2rem;
            color: #dc3545;
            transition: all 0.3s ease;
        }

        .profile-dropdown .dropdown-item:hover {
            background: linear-gradient(135deg, #fee, #ffe5e5);
            color: #b91c1c;
            transform: translateX(5px);
        }

        .profile-dropdown .dropdown-item:hover i {
            transform: scale(1.1);
        }

        /* Style untuk halaman laporan */
        .page-header {
            background: linear-gradient(135deg, var(--pupr-blue) 0%, var(--pupr-navy) 100%);
            color: white;
            padding: 60px 0 40px;
            margin-bottom: 40px;
            border-radius: 0 0 30px 30px;
            text-align: center;
        }

        .page-header h1 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .page-header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .container-custom {
            max-width: 900px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .laporan-card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 5px solid var(--pupr-yellow);
            box-shadow: var(--shadow-md);
            transition: all 0.3s ease;
        }
        
        .laporan-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }
        
        .status-badge {
            font-size: 12px;
            padding: 5px 15px;
            border-radius: 50px;
            font-weight: 600;
            display: inline-block;
        }
        
        .status-pending { background: #fff3cd; color: #856404; }
        .status-diproses { background: #cce5ff; color: #004085; }
        .status-selesai { background: #d4edda; color: #155724; }
        .status-ditolak { background: #f8d7da; color: #721c24; }
        
        .text-muted { color: #64748b; font-size: 0.9rem; }
        
        .btn-custom {
            padding: 6px 15px;
            font-size: 0.9rem;
            border-radius: 50px;
            text-decoration: none;
            display: inline-block;
            margin-left: 8px;
            border: 1px solid transparent;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-outline-secondary {
            border-color: #94a3b8;
            color: #475569;
            background: white;
        }
        
        .btn-outline-primary {
            border-color: var(--pupr-blue);
            color: var(--pupr-blue);
            background: white;
        }
        
        .btn-outline-danger {
            border-color: var(--pupr-red);
            color: var(--pupr-red);
            background: white;
        }
        
        .btn-outline-secondary:hover,
        .btn-outline-primary:hover,
        .btn-outline-danger:hover {
            color: white;
            transform: translateY(-2px);
        }
        
        .btn-outline-secondary:hover { background: #475569; border-color: #475569; }
        .btn-outline-primary:hover { background: var(--pupr-blue); border-color: var(--pupr-blue); }
        .btn-outline-danger:hover { background: var(--pupr-red); border-color: var(--pupr-red); }
        
        .btn-primary-custom {
            background: var(--gradient-primary);
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
            box-shadow: var(--shadow-md);
            transition: all 0.3s ease;
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-hover);
            color: white;
        }

        hr {
            margin: 20px 0;
            border: 0;
            border-top: 1px solid #e2e8f0;
        }
    </style>
</head>
<body>
    <!-- Navbar Modern & Elegan (sama persis dengan halaman informasi) -->
    <nav class="navbar-modern navbar navbar-expand-lg" id="mainNav">
        <div class="container">
            <a class="navbar-brand" href="#home">
                <div class="brand-logo">
                    <img src="{{ asset('/image/logo-pupr.png') }}" alt="Logo PUPR">
                </div>
                <div class="brand-text">
                    SPK PUPR
                    <small>Kabupaten Manggarai</small>
                </div>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" 
                    style="border: none; box-shadow: none;">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">
                            <i class="bi bi-house-door"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#alur">
                            <i class="bi bi-diagram-3"></i> Alur Proses
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#status">
                            <i class="bi bi-pie-chart"></i> Status
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#aktivitas">
                            <i class="bi bi-activity"></i> Aktivitas
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#kontak">
                            <i class="bi bi-envelope"></i> Kontak
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('lapor.create') }}">
                            <i class="bi bi-pencil-square"></i> Buat Laporan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('laporan.saya') ? 'active' : '' }}" 
                           href="{{ route('laporan.saya') }}">
                            <i class="bi bi-file-text"></i> Laporanku
                        </a>
                    </li>
                </ul>
                
                <!-- User Profile - Hanya Nama & Logout -->
                @auth
                <div class="dropdown">
                    <div class="user-profile-btn" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="user-avatar-mini">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <span class="user-name">
                            {{ Auth::user()->name }} <i class="bi bi-chevron-down"></i>
                        </span>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end profile-dropdown">
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="bi bi-box-arrow-right"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
                @else
                <div class="d-flex gap-2">
                    <a href="{{ route('login') }}" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Login
                    </a>
                    <a href="{{ route('home') }}" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold" 
                       style="background: var(--gradient-primary); border: none;">
                        <i class="bi bi-house-door me-2"></i>Beranda
                    </a>
                </div>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <h1 class="fw-bold">Laporan Saya</h1>
            <p class="lead">Daftar laporan perbaikan jalan yang telah Anda buat</p>
        </div>
    </div>

    <!-- Daftar Laporan -->
    <div class="container-custom mb-5">
        @forelse($laporan ?? [] as $item)
            <div class="laporan-card" data-aos="fade-up">
                <div class="d-flex flex-wrap justify-content-between align-items-start mb-3">
                    <h5 class="fw-bold mb-0" style="color: var(--pupr-navy);">{{ $item->nama_jalan }}</h5>
                    @php
                        if($item->status == 'pending') $badgeClass = 'status-pending';
                        elseif($item->status == 'diproses') $badgeClass = 'status-diproses';
                        elseif($item->status == 'selesai') $badgeClass = 'status-selesai';
                        else $badgeClass = 'status-ditolak';
                    @endphp
                    <span class="status-badge {{ $badgeClass }}">{{ ucfirst($item->status) }}</span>
                </div>
                
                <div class="d-flex flex-wrap gap-3 text-muted mb-3">
                    <span><i class="bi bi-calendar3 me-1"></i> {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') }}</span>
                    <span><i class="bi bi-exclamation-triangle me-1"></i> {{ ucfirst(str_replace('_', ' ', $item->jenis_kerusakan)) }}</span>
                    <span><i class="bi bi-rulers me-1"></i> {{ $item->panjang }} m</span>
                </div>
                
                <p class="text-secondary mb-3">{{ Str::limit($item->deskripsi, 120) }}</p>
                
                @if($item->catatan_admin)
                    <div class="bg-light p-3 rounded mb-3" style="border-left: 4px solid var(--pupr-blue);">
                        <i class="bi bi-chat-dots text-primary me-2"></i>
                        <strong>Catatan Admin:</strong> {{ $item->catatan_admin }}
                    </div>
                @endif
                
                <hr>
                
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <small class="text-muted">
                        <i class="bi bi-clock-history me-1"></i> 
                        {{ \Carbon\Carbon::parse($item->updated_at)->diffForHumans() }}
                    </small>
                    <div>
                        <!-- LINK LANGSUNG -->
                        <a href="/laporan/{{ $item->id }}" class="btn-custom btn-outline-secondary">
                            <i class="bi bi-eye me-1"></i> Detail
                        </a>
                        
                        @if($item->status == 'pending')
                            <a href="/laporan/{{ $item->id }}/edit" class="btn-custom btn-outline-primary">
                                <i class="bi bi-pencil me-1"></i> Edit
                            </a>
                            
                            <form method="POST" action="/laporan/{{ $item->id }}" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-custom btn-outline-danger" 
                                        onclick="return confirm('Yakin ingin menghapus laporan ini?')">
                                    <i class="bi bi-trash me-1"></i> Hapus
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                <i class="bi bi-file-earmark-text" style="font-size: 4rem; color: #cbd5e1;"></i>
                <h4 class="mt-3 fw-bold" style="color: var(--pupr-navy);">Belum Ada Laporan</h4>
                <p class="text-muted mb-4">Anda belum membuat laporan perbaikan jalan.</p>
                <a href="/buatLaporan" class="btn-primary-custom">
                    <i class="bi bi-plus-circle me-2"></i>Buat Laporan Baru
                </a>
            </div>
        @endforelse
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            once: true,
            offset: 50
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const nav = document.getElementById('mainNav');
            if (window.scrollY > 50) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });
    </script>
</body>
</html>