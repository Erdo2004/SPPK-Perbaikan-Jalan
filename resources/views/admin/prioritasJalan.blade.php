@extends('layouts.app')

@section('content')
<div class="d-flex">
    <!-- Sidebar -->
    <nav class="bg-light border-end vh-100 p-3" style="width: 250px; position: fixed;">
        <div class="d-flex align-items-center mb-4">
            <div class="me-2">
                <i class="bi bi-exclamation-triangle-fill fs-3 text-primary"></i>
            </div>
            <div>
                <h6 class="mb-0 fw-bold">Admin Panel</h6>
                <small class="text-muted">SPK Perbaikan Jalan</small>
            </div>
        </div>

        <h6 class="text-muted small">Menu Utama</h6>
        <ul class="nav flex-column mb-3">
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="nav-link">
                    <i class="bi bi-grid"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.kelolaLaporan') }}" class="nav-link">
                    <i class="bi bi-file-earmark-text me-2"></i> Kelola Laporan
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.prioritasJalan') }}" class="nav-link active">
                    <i class="bi bi-graph-up"></i> Prioritas Jalan
                </a>
            </li>
            
            <li class="nav-item"><a href="#" class="nav-link"><i class="bi bi-bar-chart"></i> Analisis SPK</a></li>
            <li class="nav-item"><a href="#" class="nav-link"><i class="bi bi-geo-alt"></i> Desa & Wilayah</a></li>
            <li class="nav-item"><a href="#" class="nav-link"><i class="bi bi-people"></i> Kelola Pengguna</a></li>
        </ul>

        <h6 class="text-muted small">Sistem</h6>
        <ul class="nav flex-column">
            <li class="nav-item"><a href="#" class="nav-link"><i class="bi bi-gear"></i> Pengaturan</a></li>
        </ul>
    </nav>

    <!-- Main Content -->
    <div class="flex-grow-1" style="margin-left:250px;">
        <!-- Header -->
        <header class="d-flex justify-content-between align-items-center border-bottom p-3 bg-white sticky-top">
            <h4 class="fw-bold mb-0">Prioritas Jalan</h4>
            <div class="d-flex align-items-center">
                <div class="me-4">
                    <i class="bi bi-calendar"></i> {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y ') }}
                </div>
                <div class="me-4">
                    <i class="bi bi-bell"></i> Notifikasi
                </div>
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle fs-4 me-2"></i>
                        <span>Admin Kabupaten</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">Profil</a></li>
                        <li><a class="dropdown-item" href="#">Keluar</a></li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Content -->
        <div class="container-fluid p-4">
            <p class="text-muted">Daftar prioritas perbaikan jalan berdasarkan tingkat kerusakan.</p>
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead class="table-primary">
                                <tr>
                                    <th>ID Jalan</th>
                                    <th>Nama Jalan</th>
                                    <th>Kecamatan</th>
                                    <th>Kerusakan</th>
                                    <th>Dimensi</th>
                                    <th>Prioritas</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($jalan as $j)
                                <tr>
                                    <td>{{ $j['id'] }}</td>
                                    <td>{{ $j['nama'] }}</td>
                                    <td>{{ $j['kecamatan'] }}</td>
                                    <td>{{ $j['kerusakan'] }}</td>
                                    <td>{{ $j['dimensi'] }}</td>
                                    <td>
                                        @if($j['prioritas'] === 'Tinggi')
                                            <span class="badge bg-danger">Tinggi</span>
                                        @elseif($j['prioritas'] === 'Sedang')
                                            <span class="badge bg-warning text-dark">Sedang</span>
                                        @else
                                            <span class="badge bg-success">Rendah</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge 
                                            @if(strtolower($j['status']) == 'menunggu review') bg-warning text-dark
                                            @elseif(strtolower($j['status']) == 'diproses') bg-primary
                                            @else bg-success @endif">
                                            {{ $j['status'] }}
                                        </span>
                                    </td>
                                    <td>{{ $j['tanggal'] }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted">Belum ada data jalan prioritas</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
