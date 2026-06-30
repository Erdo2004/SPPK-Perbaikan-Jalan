@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <!-- Menu Navigasi Modern (ukuran lebih kecil) -->
<div class="row g-3 mb-4"> <!-- g-4 diganti g-3 untuk mengurangi jarak antar kolom -->
    <div class="col-md-4">
        <a href="{{ route('admin.kelolaJalan') }}" class="text-decoration-none">
            <div class="card menu-card p-3"> <!-- p-4 diubah jadi p-3, h-100 dihapus -->
                <div class="d-flex align-items-center">
                    <div class="menu-icon bg-blue me-3">
                        <i class="bi bi-building fs-5"></i> <!-- ukuran ikon dikurangi -->
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1 text-dark">Data Jalan</h5> <!-- h5 jadi h6 -->
                        <small class="text-muted" style="font-size: 0.8rem;">Kelola data jalan kabupaten</small> <!-- perkecil teks -->
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('admin.kelolaLaporan') }}" class="text-decoration-none">
            <div class="card menu-card p-3">
                <div class="d-flex align-items-center">
                    <div class="menu-icon bg-green me-3">
                        <i class="bi bi-file-earmark-text fs-5"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1 text-dark">Laporan</h5>
                        <small class="text-muted" style="font-size: 0.8rem;">Kelola laporan masyarakat</small>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('admin.prioritasJalan') }}" class="text-decoration-none">
            <div class="card menu-card p-3">
                <div class="d-flex align-items-center">
                    <div class="menu-icon bg-orange me-3">
                        <i class="bi bi-graph-up fs-5"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1 text-dark">Perhitungan SPK</h5>
                        <small class="text-muted" style="font-size: 0.8rem;">Analisis SPK Prioritas</small>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('admin.HasilPerhitungan') }}" class="text-decoration-none">
            <div class="card menu-card p-3">
                <div class="d-flex align-items-center">
                    <div class="menu-icon bg-orange me-3">
                        <i class="bi bi-calculator fs-5"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1 text-dark">Hasil Perhitungan SPK</h5>
                        <small class="text-muted" style="font-size: 0.8rem;">Lihat hasil perhitungan prioritas jalan</small>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('admin.kelolaKriteria') }}" class="text-decoration-none">
            <div class="card menu-card p-3">
                <div class="d-flex align-items-center">
                    <div class="menu-icon bg-red me-3">
                        <i class="bi bi-bar-chart-line fs-5"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1 text-dark">Kelola Kriteria</h5>
                        <small class="text-muted" style="font-size: 0.8rem;">Atur data kriteria SPK</small>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('admin.kelolaPengguna') }}" class="text-decoration-none">
            <div class="card menu-card p-3">
                <div class="d-flex align-items-center">
                    <div class="menu-icon bg-purple me-3">
                        <i class="bi bi-people fs-5"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1 text-dark">Kelola Pengguna</h5>
                        <small class="text-muted" style="font-size: 0.8rem;">Manajemen pengguna sistem</small>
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
  <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white fw-bold">
                    <i class="bi bi-bar-chart-line me-2"></i> Grafik Laporan Per Bulan
                </div>
                <div class="card-body">
                    <canvas id="laporanPerBulanChart" style="max-height: 300px; width: 100%;"></canvas>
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
                   <a href="/admin/kelolaPengguna" class="text-decoration-none text-dark">
                        <span>
                            <i class="bi bi-building me-2 text-secondary"></i>Total Desa
                        </span>
                        </a >
                    <span class="fw-bold">{{ $totalDesa }}</span>
                </div>
                <div class="d-flex justify-content-between mb-3 pb-2 border-bottom">
                    <a href="/admin/kelolaPengguna" class="text-decoration-none text-dark">
                    <span><i class="bi bi-person-badge me-2 text-success"></i>Kepala Desa Online</span>
                    </a>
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
@push('scripts')
    <!-- Chart.js versi 3.9.1 (stabil) -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    <script>
document.addEventListener('DOMContentLoaded', function() {
    const chartData = @json($laporanPerBulan ?? []);
    const canvas = document.getElementById('laporanPerBulanChart');
    
    if (!canvas) return;

    if (chartData.length === 0) {
        canvas.parentElement.innerHTML = '<p class="text-muted text-center py-5">📊 Belum ada data laporan per bulan.</p>';
        return;
    }

    const labels = chartData.map(item => {
        const [tahun, bulan] = item.bulan.split('-');
        const date = new Date(tahun, bulan - 1);
        return date.toLocaleString('id-ID', { month: 'long', year: 'numeric' });
    });

    const data = chartData.map(item => item.jumlah);

    const ctx = canvas.getContext('2d');
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, '#4a90e2');
    gradient.addColorStop(1, '#7dc1ff');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Laporan',
                data: data,
                backgroundColor: gradient,
                borderColor: '#2c6fb0',
                borderWidth: 2,
                borderRadius: 10,
                barPercentage: 0.6,
                categoryPercentage: 0.8,
            }]
        },
        options: {
            onClick: (event, elements) => {
                if (elements.length > 0) {
                    const index = elements[0].index;
                    const bulan = chartData[index].bulan;
                    window.location.href = "{{ route('admin.kelolaLaporan') }}?bulan=" + bulan;
                }
            },
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e293b',
                    titleColor: '#f8fafc',
                    bodyColor: '#cbd5e1',
                    borderColor: '#3b82f6',
                    borderWidth: 2,
                    cornerRadius: 8,
                    callbacks: {
                        label: (context) => ` 📄 Laporan: ${context.raw}`
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        precision: 0,
                        color: '#64748b',
                    },
                    grid: {
                        color: '#e9eef3',
                        drawBorder: false,
                    },
                    title: {
                        display: true,
                        text: 'Jumlah Laporan',
                        color: '#475569',
                    }
                },
                x: {
                    ticks: {
                        color: '#64748b',
                        maxRotation: 45,
                        minRotation: 45
                    },
                    grid: { display: false }
                }
            },
            layout: {
                padding: { top: 20, bottom: 10, left: 10, right: 10 }
            }
        }
    });
});
    </script>
@endpush