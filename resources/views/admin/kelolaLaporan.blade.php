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
                <a class="nav-link active" href="{{ route('admin.kelolaLaporan') }}">
                    <i class="bi bi-file-earmark-text me-2"></i>Kelola Laporan
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.prioritasJalan') }}">
                    <i class="bi bi-graph-up"></i> Prioritas Jalan
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.analisis') }}">
                    <i class="bi bi-graph-up"></i> Analis SPK
                </a>
            </li>
            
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
            <h4 class="fw-bold mb-0">Kelola Laporan</h4>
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
            <!-- Filter -->
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <form class="row g-2 align-items-center">
                        <div class="col-md-5">
                            <input type="text" class="form-control" placeholder="Cari ID / lokasi / desa...">
                        </div>
                        <div class="col-md-3">
                            <select class="form-select">
                                <option>Semua Status</option>
                                <option>Menunggu Review</option>
                                <option>Diproses</option>
                                <option>Selesai</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select class="form-select">
                                <option>Semua Prioritas</option>
                                <option>Tinggi</option>
                                <option>Sedang</option>
                                <option>Rendah</option>
                            </select>
                        </div>
                        <div class="col-md-2 text-end">
                            <button type="submit" class="btn btn-primary">Filter</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Table -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="mb-3">Daftar Laporan ({{ count($laporan ?? []) }})</h6>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID & Lokasi</th>
                                    <th>Pelapor</th>
                                    <th>Kerusakan</th>
                                    <th>Dimensi</th>
                                    <th>Prioritas</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($laporan as $l)
                                <tr>
                                    <td>
                                        <strong>{{ $l['id'] }}</strong><br>
                                        <small class="text-muted">{{ $l['lokasi'] }} - {{ $l['desa'] ?? '' }}</small>
                                    </td>
                                    <td>{{ $l['pelapor'] }}</td>
                                    <td>{{ $l['kerusakan'] }}</td>
                                    <td>{{ $l['dimensi'] }}</td>
                                    <td>
                                        <span class="badge 
                                            @if($l['prioritas'] == 'Tinggi') bg-danger
                                            @elseif($l['prioritas'] == 'Sedang') bg-warning text-dark
                                            @else bg-success @endif">
                                            {{ $l['prioritas'] }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge 
                                            @if(strtolower($l['status']) == 'menunggu review') bg-warning text-dark
                                            @elseif(strtolower($l['status']) == 'diproses') bg-primary
                                            @else bg-success @endif">
                                            {{ $l['status'] }}
                                        </span>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($l['tanggal'])->format('d/m/Y') }}</td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-outline-primary" title="Lihat"><i class="bi bi-eye"></i></a>
                                        <a href="#" class="btn btn-sm btn-outline-success" title="Setujui"><i class="bi bi-check-lg"></i></a>
                                        <a href="#" class="btn btn-sm btn-outline-danger" title="Tolak"><i class="bi bi-x-lg"></i></a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted">Belum ada laporan</td>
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
