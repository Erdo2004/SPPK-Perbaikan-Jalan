@extends('layouts.app')

@section('title', 'Kelola Laporan')
@section('page-title', 'Kelola Laporan')

@section('content')
<!-- ALERT -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p class="text-muted mb-0">Kelola laporan kerusakan jalan dari masyarakat</p>
    </div>
    <div>
        <!-- EXPORT DENGAN PARAMETER SEARCH -->
        <a href="{{ url('/export-laporan-aman?search=' . request('search')) }}" class="btn btn-outline-secondary me-2">
            <i class="bi bi-download me-1"></i>Export
        </a>
        <button class="btn btn-outline-secondary" onclick="window.print()">
            <i class="bi bi-printer me-1"></i>Print
        </button>
    </div>
</div>

<!-- STATISTIK -->
<div class="row mb-4 g-3">
    @php
        $total = $laporan->total();
        $pending = App\Models\Laporan::where('status', 'pending')->count();
        $proses = App\Models\Laporan::where('status', 'diproses')->count();
        $selesai = App\Models\Laporan::where('status', 'selesai')->count();
    @endphp
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="rounded-circle bg-primary bg-opacity-10 p-3 me-3">
                    <i class="bi bi-file-text text-primary fs-3"></i>
                </div>
                <div>
                    <span class="text-muted small">TOTAL LAPORAN</span>
                    <h3 class="mb-0 fw-bold">{{ $total }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="rounded-circle bg-warning bg-opacity-10 p-3 me-3">
                    <i class="bi bi-hourglass-split text-warning fs-3"></i>
                </div>
                <div>
                    <span class="text-muted small">PENDING</span>
                    <h3 class="mb-0 fw-bold">{{ $pending }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="rounded-circle bg-info bg-opacity-10 p-3 me-3">
                    <i class="bi bi-gear text-info fs-3"></i>
                </div>
                <div>
                    <span class="text-muted small">PROSES</span>
                    <h3 class="mb-0 fw-bold">{{ $proses }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="rounded-circle bg-success bg-opacity-10 p-3 me-3">
                    <i class="bi bi-check-circle text-success fs-3"></i>
                </div>
                <div>
                    <span class="text-muted small">SELESAI</span>
                    <h3 class="mb-0 fw-bold">{{ $selesai }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SEARCH -->
<div class="card mb-4 shadow-sm">
    <div class="card-body">
        <form action="{{ url('/admin/kelolaLaporan') }}" method="GET" id="searchForm">
            <div class="row g-3">
                <div class="col-md-10">
                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" class="form-control" name="search" id="searchInput" 
                               placeholder="Cari berdasarkan ID, nama jalan, desa, atau pelapor..." 
                               value="{{ request('search') }}">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i>Cari
                        </button>
                    </div>
                </div>
                <div class="col-md-2">
                    <a href="{{ url('/admin/kelolaLaporan') }}" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-arrow-repeat me-1"></i>Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- TABEL LAPORAN -->
<div class="card shadow-sm">
    <div class="card-header bg-light fw-bold d-flex justify-content-between align-items-center">
        <span>Daftar Laporan</span>
        <span class="badge bg-primary">{{ $laporan->total() }} Laporan</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="laporanTable">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>ID & Jalan</th>
                        <th>Desa</th>
                        <th>Pelapor</th>
                        <th>Kerusakan</th>
                        <th>Panjang</th>
                        <th>LHR</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporan as $index => $l)
                    <tr>
                        <td>{{ $laporan->firstItem() + $index }}</td>
                        <td>
                            <strong>{{ $l->id }}</strong><br>
                            <small class="text-muted">{{ $l->nama_jalan }}</small>
                        </td>
                        <td>{{ $l->user->desa ?? '-' }}</td>
                        <td>
                            <div>
                                <strong>{{ $l->user->name ?? '-' }}</strong>
                                <br>
                                <small class="text-muted">{{ $l->user->email ?? '' }}</small>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-info-subtle text-info-emphasis rounded-pill">{{ ucfirst(str_replace('_', ' ', $l->jenis_kerusakan)) }}</span>
                            <br>
                            <small>{{ $l->jenis_perkerasan }}</small>
                        </td>
                        <td>{{ $l->panjang }} m</td>
                        <td>{{ number_format($l->lhr) }}</td>
                        <td>
                            @php
                                $statusValue = $l->status ?? 'pending';
                                $statusClass = match($statusValue) {
                                    'pending' => 'bg-warning-subtle text-warning-emphasis',
                                    'diproses' => 'bg-info-subtle text-info-emphasis',
                                    'selesai' => 'bg-success-subtle text-success-emphasis',
                                    default => 'bg-secondary-subtle text-secondary-emphasis'
                                };
                                $statusText = match($statusValue) {
                                    'pending' => 'Pending',
                                    'diproses' => 'Diproses',
                                    'selesai' => 'Selesai',
                                    default => ucfirst($statusValue)
                                };
                            @endphp
                            <span class="badge {{ $statusClass }} px-3 py-2 rounded-pill">{{ $statusText }}</span>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($l->tanggal_laporan)->format('d/m/Y') }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <!-- EDIT -->
                                <button type="button" class="btn btn-sm btn-outline-warning" 
                                        onclick="editLaporan({{ $l->id }})">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <!-- DETAIL -->
                                <button type="button" class="btn btn-sm btn-outline-info" 
                                        onclick="detailLaporan({{ $l->id }})">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <!-- HAPUS -->
                                <button type="button" class="btn btn-sm btn-outline-danger" 
                                        onclick="hapusLaporan({{ $l->id }}, '{{ $l->nama_jalan }}')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            Belum ada laporan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white py-3">
        <div class="d-flex justify-content-between align-items-center">
            <small class="text-muted">
                Menampilkan {{ $laporan->firstItem() ?? 0 }} - {{ $laporan->lastItem() ?? 0 }} 
                dari {{ $laporan->total() }} laporan
            </small>
            {{ $laporan->links() }}
        </div>
    </div>
</div>

<!-- MODAL EDIT LENGKAP -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title"><i class="bi bi-pencil me-2"></i>Edit Laporan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editForm" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <input type="hidden" id="editId" name="id">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Nama Jalan</label>
                            <input type="text" class="form-control" id="editJalan" name="nama_jalan" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Desa</label>
                            <input type="text" class="form-control" id="editDesa" name="desa" readonly>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Panjang (m)</label>
                            <input type="number" step="0.01" class="form-control" id="editPanjang" name="panjang" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">LHR</label>
                            <input type="number" class="form-control" id="editLHR" name="lhr" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Koordinat</label>
                            <input type="text" class="form-control" id="editKoordinat" name="koordinat">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Jenis Kerusakan</label>
                            <select class="form-select" id="editJenisKerusakan" name="jenis_kerusakan" required>
                                <option value="sedang">Sedang</option>
                                <option value="rusak">Rusak</option>
                                <option value="rusak_parah">Rusak Parah</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Jenis Perkerasan</label>
                            <input type="text" class="form-control" id="editJenisPerkerasan" name="jenis_perkerasan" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select" id="editStatus" name="status" required>
                                <option value="pending">Pending</option>
                                <option value="diproses">Diproses</option>
                                <option value="selesai">Selesai</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Deskripsi</label>
                        <textarea class="form-control" id="editDeskripsi" name="deskripsi" rows="3" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Catatan Admin</label>
                        <textarea class="form-control" id="editCatatan" name="catatan_admin" rows="2"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" form="editForm" class="btn btn-warning">
                    <i class="bi bi-check-circle me-1"></i>Update Laporan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL DETAIL LAPORAN (ELEGAN) -->
<div class="modal fade" id="detailLaporanModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">
            <!-- Header dengan gradien biru -->
            <div class="modal-header bg-gradient-primary text-white border-0 py-3">
                <h5 class="modal-title fw-semibold">
                    <i class="bi bi-file-earmark-text me-2"></i>Detail Laporan
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <!-- Area Foto dengan background soft (hanya muncul jika ada foto) -->
                <div id="fotoContainer" class="w-100 bg-soft-gray text-center p-4" style="display: none; background: #f8fafc;">
                    <img id="detailFoto" src="" alt="Foto Laporan" class="img-fluid rounded-3 shadow-sm" style="max-height: 320px; object-fit: contain;">
                </div>
                
                <!-- Konten Detail dengan padding rapi -->
                <div class="p-4">
                    <!-- Header info (ID dan Tanggal) dalam satu baris dengan border bawah -->
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom border-light">
                        <div>
                            <span class="text-muted small text-uppercase tracking-wide">ID Laporan</span>
                            <p id="detailId" class="fw-bold fs-5 mb-0 text-primary"></p>
                        </div>
                        <div class="text-end">
                            <span class="text-muted small text-uppercase tracking-wide">Tanggal</span>
                            <p id="detailTanggal" class="fw-bold mb-0">-</p>
                        </div>
                    </div>

                    <!-- Grid 2 kolom untuk informasi umum dengan card ringan -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="info-card p-3 bg-light rounded-3">
                                <i class="bi bi-signpost-split text-primary me-1"></i>
                                <span class="text-muted small d-block">Nama Jalan</span>
                                <p id="detailJalan" class="fw-semibold mb-0">-</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-card p-3 bg-light rounded-3">
                                <i class="bi bi-geo-alt text-primary me-1"></i>
                                <span class="text-muted small d-block">Desa</span>
                                <p id="detailDesa" class="fw-semibold mb-0">-</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-card p-3 bg-light rounded-3">
                                <i class="bi bi-person-circle text-primary me-1"></i>
                                <span class="text-muted small d-block">Pelapor</span>
                                <p id="detailPelapor" class="fw-semibold mb-0">-</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-card p-3 bg-light rounded-3">
                                <i class="bi bi-envelope text-primary me-1"></i>
                                <span class="text-muted small d-block">Email</span>
                                <p id="detailEmail" class="fw-semibold mb-0 text-truncate">-</p>
                            </div>
                        </div>
                    </div>

                    <!-- Informasi teknis dalam bentuk badge (3 kolom) -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <div class="border rounded-3 p-3 text-center h-100">
                                <span class="text-muted small d-block">Jenis Kerusakan</span>
                                <span id="detailJenisKerusakan" class="badge bg-warning-subtle text-warning-emphasis fs-6 px-3 py-2 rounded-pill mt-1">-</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="border rounded-3 p-3 text-center h-100">
                                <span class="text-muted small d-block">Perkerasan</span>
                                <span id="detailJenisPerkerasan" class="badge bg-info-subtle text-info-emphasis fs-6 px-3 py-2 rounded-pill mt-1">-</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="border rounded-3 p-3 text-center h-100">
                                <span class="text-muted small d-block">Status</span>
                                <span id="detailStatus" class="badge fs-6 px-3 py-2 rounded-pill mt-1">-</span>
                            </div>
                        </div>
                    </div>

                    <!-- Detail teknis lainnya (grid 3 kolom) dengan garis bawah -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <div class="border-bottom pb-2">
                                <span class="text-muted small">Panjang (m)</span>
                                <p id="detailPanjang" class="fw-semibold mb-0">-</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="border-bottom pb-2">
                                <span class="text-muted small">LHR (kendaraan/hari)</span>
                                <p id="detailLHR" class="fw-semibold mb-0">-</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="border-bottom pb-2">
                                <span class="text-muted small">Koordinat</span>
                                <p id="detailKoordinat" class="fw-semibold mb-0 text-truncate">-</p>
                            </div>
                        </div>
                    </div>

                    <!-- Deskripsi dan Catatan Admin dengan card terpisah -->
                    <div class="mb-3">
                        <label class="text-muted small fw-semibold mb-1">
                            <i class="bi bi-chat-text me-1"></i>Deskripsi
                        </label>
                        <div class="bg-light p-3 rounded-3">
                            <p id="detailDeskripsi" class="mb-0">-</p>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="text-muted small fw-semibold mb-1">
                            <i class="bi bi-pencil me-1"></i>Catatan Admin
                        </label>
                        <div class="bg-light p-3 rounded-3">
                            <p id="detailCatatan" class="mb-0">-</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light border-0 py-3">
                <button type="button" class="btn btn-outline-secondary px-4 rounded-pill" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i>Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL HAPUS LAPORAN -->
<div class="modal fade" id="hapusLaporanModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="bi bi-exclamation-triangle me-2"></i>Konfirmasi Hapus</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="bi bi-trash text-danger fs-1 mb-3 d-block"></i>
                <h5 class="mb-3">Yakin ingin menghapus laporan ini?</h5>
                <p class="mb-2"><strong>ID:</strong> <span id="hapusId" class="text-danger fw-bold"></span></p>
                <p class="mb-2"><strong>Jalan:</strong> <span id="hapusJalan" class="text-danger fw-bold"></span></p>
                <p class="text-muted small mt-3">Data laporan akan dihapus permanen dari database dan tidak dapat dikembalikan.</p>
            </div>
            <div class="modal-footer justify-content-center border-0 pt-0 pb-4">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i>Batal
                </button>
                <form id="formHapusLaporan" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger px-4">
                        <i class="bi bi-trash me-1"></i>Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Fungsi edit
    window.editLaporan = function(id) {
        fetch('/laporan/' + id)
        .then(response => response.json())
        .then(l => {
            document.getElementById('editId').value = l.id || '';
            document.getElementById('editJalan').value = l.nama_jalan || '';
            document.getElementById('editDesa').value = l.user?.desa || l.desa || '';
            document.getElementById('editPanjang').value = l.panjang || '';
            document.getElementById('editLHR').value = l.lhr || '';
            document.getElementById('editKoordinat').value = l.koordinat || '';
            document.getElementById('editJenisKerusakan').value = l.jenis_kerusakan || 'sedang';
            document.getElementById('editJenisPerkerasan').value = l.jenis_perkerasan || '';
            document.getElementById('editStatus').value = l.status || 'pending';
            document.getElementById('editDeskripsi').value = l.deskripsi || '';
            document.getElementById('editCatatan').value = l.catatan_admin || '';
            
            document.getElementById('editForm').action = '/laporan/update/' + id;
            
            new bootstrap.Modal(document.getElementById('editModal')).show();
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Gagal mengambil data');
        });
    };

    // Fungsi detail
    window.detailLaporan = function(id) {
        fetch('/laporan/' + id)
        .then(response => response.json())
        .then(l => {
            // Isi data
            document.getElementById('detailId').innerHTML = '<strong>#' + (l.id || '-') + '</strong>';
            document.getElementById('detailJalan').textContent = l.nama_jalan || '-';
            document.getElementById('detailDesa').textContent = l.user?.desa || l.desa || '-';
            document.getElementById('detailPelapor').textContent = l.user?.name || '-';
            document.getElementById('detailEmail').textContent = l.user?.email || '-';
            
            // Tanggal
            if (l.tanggal_laporan) {
                const date = new Date(l.tanggal_laporan);
                document.getElementById('detailTanggal').textContent = date.toLocaleDateString('id-ID', {
                    day: '2-digit', month: 'long', year: 'numeric'
                });
            } else {
                document.getElementById('detailTanggal').textContent = '-';
            }
            
            document.getElementById('detailJenisKerusakan').textContent = l.jenis_kerusakan ? l.jenis_kerusakan.replace('_', ' ') : '-';
            document.getElementById('detailJenisPerkerasan').textContent = l.jenis_perkerasan || '-';
            document.getElementById('detailPanjang').textContent = l.panjang ? l.panjang + ' m' : '-';
            document.getElementById('detailLHR').textContent = l.lhr ? l.lhr.toLocaleString() : '-';
            document.getElementById('detailKoordinat').textContent = l.koordinat || '-';
            document.getElementById('detailDeskripsi').textContent = l.deskripsi || '-';
            document.getElementById('detailCatatan').textContent = l.catatan_admin || '-';
            
            // Status badge
            let statusClass = 'bg-warning-subtle text-warning-emphasis', statusText = 'Pending';
            if (l.status === 'diproses') { statusClass = 'bg-info-subtle text-info-emphasis'; statusText = 'Diproses'; }
            else if (l.status === 'selesai') { statusClass = 'bg-success-subtle text-success-emphasis'; statusText = 'Selesai'; }
           
            document.getElementById('detailStatus').innerHTML = `<span class="badge ${statusClass} px-3 py-2 rounded-pill">${statusText}</span>`;
            
            // Foto
            const fotoContainer = document.getElementById('fotoContainer');
            const fotoElement = document.getElementById('detailFoto');
            if (l.foto_url) {
                fotoElement.src = l.foto_url;
                fotoContainer.style.display = 'block';
            } else {
                fotoContainer.style.display = 'none';
            }
            
            // Tampilkan modal
            new bootstrap.Modal(document.getElementById('detailLaporanModal')).show();
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Gagal mengambil data: ' + error.message);
        });
    };

    // Fungsi hapus menggunakan modal
    window.hapusLaporan = function(id, jalan) {
        document.getElementById('hapusId').textContent = id;
        document.getElementById('hapusJalan').textContent = jalan;
        document.getElementById('formHapusLaporan').action = '/laporan/hapus/' + id;
        new bootstrap.Modal(document.getElementById('hapusLaporanModal')).show();
    };
</script>
@endpush

@push('styles')
<style>
    /* Gradien dan warna kustom */
    .bg-gradient-primary {
        background: linear-gradient(135deg, #0d6efd, #0b5ed7);
    }
    .bg-soft-gray {
        background-color: #f8fafc;
    }
    .tracking-wide {
        letter-spacing: 0.5px;
    }

    /* Info Card - diperkecil dan lebih elegan */
    .info-card {
        transition: all 0.2s;
        border-left: 4px solid #93a2b9;
        border-radius: 8px;
        padding: 0.75rem 1rem;
        background-color: #ffffff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }
    .info-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    }

    /* Label dalam info card */
    .info-card .text-muted.small {
        font-size: 0.7rem;
        line-height: 1.2;
    }

    /* Nilai dalam info card */
    .info-card p {
        font-size: 0.9rem;
        margin-bottom: 0;
        font-weight: 500;
    }

    /* Badge dengan warna lembut dan ukuran lebih kecil */
    .badge.bg-warning-subtle {
        background-color: #fff3cd;
        color: #856404;
        font-size: 0.8rem;
        padding: 0.35rem 0.8rem;
        border-radius: 50px;
    }
    .badge.bg-info-subtle {
        background-color: #d1ecf1;
        color: #0c5460;
        font-size: 0.8rem;
        padding: 0.35rem 0.8rem;
        border-radius: 50px;
    }
    .badge.bg-success-subtle {
        background-color: #d4edda;
        color: #155724;
        font-size: 0.8rem;
        padding: 0.35rem 0.8rem;
        border-radius: 50px;
    }
    .badge.bg-danger-subtle {
        background-color: #f8d7da;
        color: #842029;
        font-size: 0.8rem;
        padding: 0.35rem 0.8rem;
        border-radius: 50px;
    }

    /* Border container untuk badge */
    .border.rounded-3.p-3 {
        padding: 0.75rem !important;
    }

    /* Mengurangi jarak antar baris */
    .row.g-3 {
        --bs-gutter-y: 0.75rem;
    }
    .row.g-3.mb-4 {
        margin-bottom: 1.5rem !important;
    }

    /* Memperkecil teks pada detail teknis */
    .border-bottom.pb-2 span {
        font-size: 0.7rem;
    }
    .border-bottom.pb-2 p {
        font-size: 0.9rem;
        margin-bottom: 0.2rem;
    }

    /* Deskripsi dan catatan admin */
    .bg-light.p-3.rounded-3 {
        padding: 0.75rem !important;
        font-size: 0.9rem;
    }

    /* Animasi modal */
    #detailLaporanModal .modal-content {
        animation: slideIn 0.3s ease;
    }
    @keyframes slideIn {
        from {
            transform: translateY(-30px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    /* Pagination styling - lebih rapi */
    .pagination {
        gap: 4px;
        flex-wrap: wrap;
        justify-content: center;
    }

    .page-item .page-link {
        border-radius: 10px;
        margin: 0 2px;
        padding: 0.5rem 0.85rem;
        color: #495057;
        border: 1px solid #dee2e6;
        background-color: white;
        transition: all 0.2s ease-in-out;
        font-weight: 500;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }

    .page-item .page-link:hover {
        background-color: #f1f5f9;
        border-color: #cbd5e1;
        color: #0d6efd;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(13, 110, 253, 0.1);
        z-index: 2;
    }

    .page-item.active .page-link {
        background: linear-gradient(135deg, #0d6efd, #0b5ed7);
        border-color: #0d6efd;
        color: white;
        box-shadow: 0 4px 10px rgba(13, 110, 253, 0.3);
    }

    .page-item.disabled .page-link {
        color: #adb5bd;
        background-color: #f8f9fa;
        border-color: #dee2e6;
        pointer-events: none;
        opacity: 0.7;
        transform: none;
        box-shadow: none;
    }

    .page-item:first-child .page-link,
    .page-item:last-child .page-link {
        font-size: 1.1rem;
        line-height: 1;
        padding: 0.5rem 1rem;
    }

    @media (max-width: 576px) {
        .page-item .page-link {
            padding: 0.4rem 0.7rem;
            font-size: 0.9rem;
        }
        .pagination {
            gap: 2px;
        }
    }

    /* Responsif */
    @media (max-width: 768px) {
        .modal-body .p-4 {
            padding: 1rem !important;
        }
        .info-card .fs-5 {
            font-size: 1rem !important;
        }
        .info-card p {
            font-size: 0.85rem;
        }
    }
</style>
@endpush