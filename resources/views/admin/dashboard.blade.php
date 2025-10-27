@extends('layouts.app')

@section('content')
<div class="d-flex">
  

    <!-- Main Content -->
    <div class="flex-grow-1" style="margin-left:250px;">
        <!-- Header -->
        <header class="d-flex justify-content-between align-items-center border-bottom p-3 bg-white sticky-top">
            <h4 class="fw-bold mb-0">Dashboard</h4>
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

        <!-- Page 1: Statistik -->
        <div class="container-fluid p-4">
            <p class="text-muted">Kelola sistem perbaikan jalan kabupaten</p>
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="card p-3 shadow-sm">
                        <h6>Total Laporan</h6>
                        <h2>156 <span class="text-success fs-6">+12%</span></h2>
                        <i class="bi bi-file-earmark-text fs-2 text-primary"></i>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-3 shadow-sm">
                        <h6>Prioritas Tinggi</h6>
                        <h2>23 <span class="text-success fs-6">+5%</span></h2>
                        <i class="bi bi-exclamation-triangle fs-2 text-danger"></i>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-3 shadow-sm">
                        <h6>Dalam Proses</h6>
                        <h2>45 <span class="text-danger fs-6">-3%</span></h2>
                        <i class="bi bi-clock fs-2 text-warning"></i>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-3 shadow-sm">
                        <h6>Selesai Bulan Ini</h6>
                        <h2>38 <span class="text-success fs-6">+18%</span></h2>
                        <i class="bi bi-check-circle fs-2 text-success"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Page 2: Aksi Cepat -->
        <div class="container-fluid p-4 bg-light">
            <h4 class="fw-bold mb-3">Aksi Cepat</h4>
            <div class="list-group mb-4">
                <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between">Review Laporan Baru <span class="badge bg-primary">8</span></a>
                <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between">Update Prioritas <span class="badge bg-primary">5</span></a>
                <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between">Kelola Pengguna <span class="badge bg-primary">3</span></a>
                <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between">Analisis SPK <span class="badge bg-primary">2</span></a>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card p-3 shadow-sm">
                        <h6>Desa Aktif</h6>
                        <h2>24 Desa</h2>
                        <p class="text-muted">Dari 30 total desa di kabupaten</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card p-3 shadow-sm">
                        <h6>Kepala Desa Terdaftar</h6>
                        <h2>28 Pengguna</h2>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card p-3 shadow-sm">
                        <h6>Anggaran Tersedia</h6>
                        <h2>Rp 2.5M</h2>
                        <p class="text-muted">Untuk perbaikan infrastruktur</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
