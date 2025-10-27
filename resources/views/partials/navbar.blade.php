<!-- resources/views/partials/navbar.blade.php -->

<nav class="bg-light border-end vh-100 p-3" style="width: 250px; position: fixed; z-index: 2000;">
    <div class="d-flex align-items-center mb-4">
        <div class="me-2">
            <i class="bi bi-exclamation-triangle-fill fs-3 text-primary"></i>
        </div>
        <div>
            <h6 class="mb-0 fw-bold">ADMIN PUPR</h6>
            <small class="text-muted">SPK Perbaikan Jalan</small>
        </div>
    </div>

    <h6 class="text-muted small">Menu Utama</h6>
    <ul class="nav flex-column mb-3">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-grid"></i> Dashboard
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.kelolaLaporan') ? 'active' : '' }}" href="{{ route('admin.kelolaLaporan') }}">
                <i class="bi bi-file-earmark-text me-2"></i> Kelola Laporan
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.prioritasJalan') ? 'active' : '' }}" href="{{ route('admin.prioritasJalan') }}">
                <i class="bi bi-graph-up"></i> Prioritas Jalan
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.analisis') ? 'active' : '' }}" href="{{ route('admin.analisis') }}">
                <i class="bi bi-bar-chart"></i> Analisis SPK
            </a>
        </li>

        <li class="nav-item">
            <a href="#" class="nav-link"><i class="bi bi-geo-alt"></i> Desa & Wilayah</a>
        </li>
        <li class="nav-item">
            <a href="#" class="nav-link"><i class="bi bi-people"></i> Kelola Pengguna</a>
        </li>
    </ul>

    <h6 class="text-muted small">Sistem</h6>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a href="#" class="nav-link"><i class="bi bi-gear"></i> Pengaturan</a>
        </li>
    </ul>
</nav>
