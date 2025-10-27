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

    <!-- Custom CSS -->
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
</head>
<body>

    <!-- ✅ Navbar Utama -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-white" href="{{ route('admin.dashboard') }}">SPK PUPR</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a href="{{ route('admin.kelolaLaporan') }}" 
                           class="nav-link {{ request()->routeIs('admin.kelolaLaporan') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-text me-2"></i> Kelola Laporan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.prioritasJalan') }}" 
                           class="nav-link {{ request()->routeIs('admin.prioritasJalan') ? 'active' : '' }}">
                            <i class="bi bi-signpost-split me-2"></i> Prioritas Jalan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.analisis') }}" 
                           class="nav-link {{ request()->routeIs('admin.analisis') ? 'active' : '' }}">
                            <i class="bi bi-graph-up me-2"></i> Analisis SPK
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ✅ Konten Dinamis -->
    <main>
        @yield('content')
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JS -->
    <script src="{{ asset('js/custom.js') }}"></script>
</body>
</html>
