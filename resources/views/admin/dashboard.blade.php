@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <!-- Menu Navigasi Modern (tetap) -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <a href="{{ route('admin.kelolaJalan') }}" class="text-decoration-none">
                <div class="card menu-card p-4 h-100">
                    <div class="d-flex align-items-center">
                        <div class="menu-icon bg-blue me-3">
                            <i class="bi bi-building"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1 text-dark">Data Jalan</h5>
                            <small class="text-muted">Kelola data jalan kabupaten</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('admin.kelolaLaporan') }}" class="text-decoration-none">
                <div class="card menu-card p-4 h-100">
                    <div class="d-flex align-items-center">
                        <div class="menu-icon bg-green me-3">
                            <i class="bi bi-file-earmark-text"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1 text-dark">Laporan</h5>
                            <small class="text-muted">Kelola laporan masyarakat</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('admin.prioritasJalan') }}" class="text-decoration-none">
                <div class="card menu-card p-4 h-100">
                    <div class="d-flex align-items-center">
                        <div class="menu-icon bg-orange me-3">
                            <!-- Ganti icon di sini -->
                            <i class="bi bi-graph-up fs-6"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1 text-dark">Perhitungan SPPK</h5>
                            <small class="text-muted">Analisis SPK Prioritas</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>
          <div class="col-md-4">
            <a href="{{ route('admin.HasilPerhitungan') }}" class="text-decoration-none">
                <div class="card menu-card p-4 h-100">
                    <div class="d-flex align-items-center">
                        <div class="menu-icon bg-orange me-3">
                            <!-- Ganti icon di sini -->
                            <i class="bi bi-calculator fs-6"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1 text-dark">Hasil Perhitungan SPK</h5>
                            <small class="text-muted">Lihat hasil perhitungan prioritas jalan</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('admin.kelolaKriteria') }}" class="text-decoration-none">
                <div class="card menu-card p-4 h-100">
                    <div class="d-flex align-items-center">
                        <div class="menu-icon bg-red me-3">
                            <i class="bi bi-bar-chart-line"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1 text-dark">Kelola Kriteria</h5>
                            <small class="text-muted">Atur data kriteria SPK</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('admin.kelolaPengguna') }}" class="text-decoration-none">
                <div class="card menu-card p-4 h-100">
                    <div class="d-flex align-items-center">
                        <div class="menu-icon bg-purple me-3">
                            <i class="bi bi-people"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1 text-dark">Kelola Pengguna</h5>
                            <small class="text-muted">Manajemen pengguna sistem</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- 🔥 Statistik Modern -->
<div class="row g-4 mb-4">

    <!-- Total Laporan -->
    <div class="col-md-3">
        <div class="card stat-card bg-primary text-white shadow border-0">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <small>Total Laporan</small>
                    <h2 class="fw-bold mb-0">{{ $totalLaporan }}</h2>
                </div>
                <i class="bi bi-file-earmark-text fs-1 opacity-75"></i>
            </div>
        </div>
    </div>

    <!-- Total User -->
    <div class="col-md-3">
        <div class="card stat-card bg-success text-white shadow border-0">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <small>Total User</small>
                    <h2 class="fw-bold mb-0">{{ $totalUser }}</h2>
                </div>
                <i class="bi bi-people fs-1 opacity-75"></i>
            </div>
        </div>
    </div>

    <!-- User Online -->
    <div class="col-md-3">
        <div class="card stat-card bg-dark text-white shadow border-0 position-relative">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <small>Kepala Desa Online</small>
                    <h2 class="fw-bold mb-0">{{ $onlineUsers }}</h2>
                    <span class="online-dot"></span>
                </div>
                <i class="bi bi-wifi fs-1 text-success"></i>
            </div>
        </div>
    </div>

    <!-- Laporan Selesai -->
    <div class="col-md-3">
        <div class="card stat-card bg-warning text-dark shadow border-0">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <small>Laporan Selesai</small>
                    <h2 class="fw-bold mb-0">{{ $statusCount['selesai'] ?? 0 }}</h2>
                </div>
                <i class="bi bi-check-circle fs-1"></i>
            </div>
        </div>
    </div>

</div>

    <!-- Baris 2: Detail Status Laporan dan Informasi Tambahan -->
<div class="row g-4">
    <!-- Kolom Kiri: Status Laporan -->
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">
                <i class="bi bi-pie-chart me-2"></i> Status Laporan
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3 pb-2 border-bottom">
                    <span><i class="bi bi-clock-history text-warning me-2"></i>Pending</span>
                    <span class="badge bg-warning text-dark rounded-pill px-3">{{ $statusCount['pending'] ?? 0 }}</span>
                </div>
                <div class="d-flex justify-content-between mb-3 pb-2 border-bottom">
                    <span><i class="bi bi-gear-wide text-primary me-2"></i>Diproses</span>
                    <span class="badge bg-primary rounded-pill px-3">{{ $statusCount['diproses'] ?? 0 }}</span>
                </div>
                <div class="d-flex justify-content-between mb-3 pb-2 border-bottom">
                    <span><i class="bi bi-check-circle text-success me-2"></i>Selesai</span>
                    <span class="badge bg-success rounded-pill px-3">{{ $statusCount['selesai'] ?? 0 }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span><i class="bi bi-x-circle text-danger me-2"></i>Ditolak</span>
                    <span class="badge bg-danger rounded-pill px-3">{{ $statusCount['ditolak'] ?? 0 }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Informasi Tambahan -->
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">
                <i class="bi bi-info-circle me-2"></i> Informasi Tambahan
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3 pb-2 border-bottom">
                    <span><i class="bi bi-building me-2 text-secondary"></i>Total Desa</span>
                    <span class="fw-bold">{{ $totalDesa }}</span>
                </div>
                <div class="d-flex justify-content-between mb-3 pb-2 border-bottom">
                    <span><i class="bi bi-person-badge me-2 text-success"></i>Kepala Desa Online</span>
                    <span class="fw-bold text-success">{{ $onlineUsers }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span><i class="bi bi-calendar-check me-2 text-primary"></i>Laporan Bulan Ini</span>
                    <span class="fw-bold">{{ $laporanBulanIni ?? 0 }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection