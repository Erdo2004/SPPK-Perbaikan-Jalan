@extends('layouts.app')

@section('content')
<div class="d-flex">
    <!-- Sidebar -->
    <nav class="bg-light border-end vh-100 p-3" style="width: 250px; position: fixed; overflow-y: auto;">
        <div class="d-flex align-items-center mb-4">
            <i class="bi bi-exclamation-triangle-fill fs-3 text-primary me-2"></i>
            <div>
                <h6 class="mb-0 fw-bold">Admin Panel</h6>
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
                <a href="{{ route('admin.kelolaLaporan') }}" 
                   class="nav-link {{ request()->routeIs('admin.kelolaLaporan') ? 'active fw-bold text-primary' : '' }}">
                    <i class="bi bi-file-earmark-text me-2"></i> Kelola Laporan
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.prioritasJalan') }}" 
                   class="nav-link {{ request()->routeIs('admin.prioritasJalan') ? 'active fw-bold text-primary' : '' }}">
                    <i class="bi bi-graph-up"></i> Prioritas Jalan
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.analisis') }}" 
                   class="nav-link {{ request()->routeIs('admin.analisis') ? 'active fw-bold text-primary' : '' }}">
                    <i class="bi bi-bar-chart-line"></i> Analisis SPK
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
            <li class="nav-item"><a href="#" class="nav-link"><i class="bi bi-gear"></i> Pengaturan</a></li>
        </ul>
    </nav>

    <!-- Main Content -->
    <div class="flex-grow-1" style="margin-left: 250px; overflow-y: auto; height: 100vh;">
        <div class="container-fluid py-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold">Analisis SPK</h2>
                    <p class="text-muted">Hasil analisis prioritas perbaikan jalan kabupaten</p>
                </div>
                <span class="text-muted">
                    <i class="bi bi-calendar-event"></i> {{ $tanggalSekarang }}
                </span>
            </div>

            <!-- Statistik Ringkas -->
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="card p-3 shadow-sm border-start border-primary border-4">
                        <h6>Total Laporan</h6>
                        <h3>156 <small class="text-success">+12%</small></h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-3 shadow-sm border-start border-danger border-4">
                        <h6>Prioritas Tinggi</h6>
                        <h3>23 <small class="text-success">+5%</small></h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-3 shadow-sm border-start border-warning border-4">
                        <h6>Dalam Proses</h6>
                        <h3>45 <small class="text-danger">-3%</small></h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-3 shadow-sm border-start border-success border-4">
                        <h6>Selesai Bulan Ini</h6>
                        <h3>38 <small class="text-success">+18%</small></h3>
                    </div>
                </div>
            </div>

            <!-- Tabel Analisis -->
            <div class="card shadow-sm mb-5">
                <div class="card-header bg-light fw-bold">
                    Hasil Analisis Prioritas Jalan
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-primary">
                            <tr>
                                <th>Nama Jalan</th>
                                <th>Desa</th>
                                <th>Kerusakan</th>
                                <th>Status</th>
                                <th>Prioritas</th>
                                <th>Tanggal</th>
                                <th>Pelapor</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($laporan as $l)
                                <tr>
                                    <td>{{ $l['nama'] }}</td>
                                    <td>{{ $l['desa'] }}</td>
                                    <td>{{ $l['kerusakan'] }}</td>
                                    <td>{{ $l['status'] }}</td>
                                    <td>
                                        @if($l['prioritas'] == 'Tinggi')
                                            <span class="badge bg-danger">Tinggi</span>
                                        @elseif($l['prioritas'] == 'Sedang')
                                            <span class="badge bg-warning text-dark">Sedang</span>
                                        @else
                                            <span class="badge bg-success">Rendah</span>
                                        @endif
                                    </td>
                                    <td>{{ $l['tanggal'] }}</td>
                                    <td>{{ $l['pelapor'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Footer -->
            <footer class="text-center text-muted small py-3 border-top">
                © {{ date('Y') }} Dinas PUPR Kabupaten | Sistem Pendukung Keputusan
            </footer>
        </div>
    </div>
</div>
@endsection
