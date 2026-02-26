@extends('layouts.app')

@section('title', 'Kelola Laporan')
@section('page-title', 'Kelola Laporan')

@section('content')

 
</script>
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
        $selesai = App\Models\Laporan::where('status', 'ditolak')->count();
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

<div class="modal fade" id="modalEditBaru" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">Edit Laporan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formEditBaru">
                    <input type="hidden" id="editIdBaru">
                    
                    <div class="mb-3">
                        <label>Nama Jalan</label>
                        <input type="text" class="form-control" id="editJalanBaru">
                    </div>
                    
                    <div class="mb-3">
                        <label>Status</label>
                        <select class="form-select" id="editStatusBaru">
                            <option value="pending">Pending</option>
                            <option value="proses">Proses</option>
                            <option value="selesai">Selesai</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-warning" onclick="updateLaporanBaru()">Update</button>
            </div>
        </div>
    </div>
</div>


<script>
// Fungsi edit sederhana
window.editLaporan = function(id) {
    alert('Edit dipanggil untuk ID: ' + id);
    
    // Tampilkan ID di modal
    document.getElementById('editIdDisplay').textContent = id;
    
    // Tampilkan modal
    const modal = new bootstrap.Modal(document.getElementById('editModal'));
    modal.show();
};
</script>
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
                            <strong>#{{ $l->id }}</strong><br>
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
                            <span class="badge bg-info">{{ ucfirst(str_replace('_', ' ', $l->jenis_kerusakan)) }}</span>
                            <br>
                            <small>{{ $l->jenis_perkerasan }}</small>
                        </td>
                        <td>{{ $l->panjang }} m</td>
                        <td>{{ number_format($l->lhr) }}</td>
                        <td>
                            @php
                                $statusValue = $l->status ?? 'pending';
                                $statusClass = match($statusValue) {
                                    'pending' => 'bg-warning',
                                    'proses' => 'bg-info',
                                    'selesai' => 'bg-success',
                                    default => 'bg-secondary'
                                };
                                $statusText = match($statusValue) {
                                    'pending' => 'Pending',
                                    'proses' => 'Proses',
                                    'selesai' => 'Selesai',
                                    default => ucfirst($statusValue)
                                };
                            @endphp
                            <span class="badge {{ $statusClass }} px-3 py-2">{{ $statusText }}</span>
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

<!-- MODAL DETAIL LAPORAN -->
<div class="modal fade" id="detailLaporanModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
    
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title"><i class="bi bi-info-circle me-2"></i>Detail Laporan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold text-muted small">ID LAPORAN</label>
                        <p id="detailId" class="mb-0 fs-5">-</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold text-muted small">TANGGAL LAPORAN</label>
                        <p id="detailTanggal" class="mb-0 fs-5">-</p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold text-muted small">NAMA JALAN</label>
                        <p id="detailJalan" class="mb-0 fs-5">-</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold text-muted small">DESA</label>
                        <p id="detailDesa" class="mb-0 fs-5">-</p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold text-muted small">PELAPOR</label>
                        <p id="detailPelapor" class="mb-0 fs-5">-</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold text-muted small">EMAIL</label>
                        <p id="detailEmail" class="mb-0 fs-5">-</p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="fw-bold text-muted small">JENIS KERUSAKAN</label>
                        <p id="detailJenisKerusakan" class="mb-0 fs-5">-</p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="fw-bold text-muted small">JENIS PERKERASAN</label>
                        <p id="detailJenisPerkerasan" class="mb-0 fs-5">-</p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="fw-bold text-muted small">STATUS</label>
                        <p id="detailStatus" class="mb-0 fs-5">-</p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="fw-bold text-muted small">PANJANG</label>
                        <p id="detailPanjang" class="mb-0 fs-5">-</p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="fw-bold text-muted small">LHR</label>
                        <p id="detailLHR" class="mb-0 fs-5">-</p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="fw-bold text-muted small">KOORDINAT</label>
                        <p id="detailKoordinat" class="mb-0 fs-5">-</p>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="fw-bold text-muted small">DESKRIPSI</label>
                    <p id="detailDeskripsi" class="mb-0 p-3 bg-light rounded">-</p>
                </div>
                
                <div class="mb-3" id="fotoContainer" style="display: none;">
                    <label class="fw-bold text-muted small">FOTO</label>
                    <br>
                    <img id="detailFoto" src="" alt="Foto Laporan" class="img-fluid rounded border" style="max-height: 200px;">
                </div>
                
                <div class="mb-3">
                    <label class="fw-bold text-muted small">CATATAN ADMIN</label>
                    <p id="detailCatatan" class="mb-0 p-3 bg-light rounded">-</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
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
        <option value="diproses">Diproses</option>  <!-- BUKAN proses -->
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

<script>
window.editLaporan = function(id) {
    fetch('/laporan/' + id)
    .then(response => response.json())
    .then(l => {
        console.log('Data laporan:', l);
        
        // Langsung gunakan l sebagai object laporan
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
</script>
<!-- MODAL DETAIL -->
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title"><i class="bi bi-info-circle me-2"></i>Detail Laporan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="30%">ID Laporan</th>
                        <td id="detail_id">-</td>
                    </tr>
                    <tr>
                        <th>Nama Jalan</th>
                        <td id="detail_nama_jalan">-</td>
                    </tr>
                    <tr>
                        <th>Desa</th>
                        <td id="detail_desa">-</td>
                    </tr>
                    <tr>
                        <th>Pelapor</th>
                        <td id="detail_pelapor">-</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td id="detail_email">-</td>
                    </tr>
                    <tr>
                        <th>Tanggal</th>
                        <td id="detail_tanggal">-</td>
                    </tr>
                    <tr>
                        <th>Jenis Kerusakan</th>
                        <td id="detail_jenis_kerusakan">-</td>
                    </tr>
                    <tr>
                        <th>Jenis Perkerasan</th>
                        <td id="detail_jenis_perkerasan">-</td>
                    </tr>
                    <tr>
                        <th>Panjang</th>
                        <td id="detail_panjang">-</td>
                    </tr>
                    <tr>
                        <th>LHR</th>
                        <td id="detail_lhr">-</td>
                    </tr>
                    <tr>
                        <th>Koordinat</th>
                        <td id="detail_koordinat">-</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td id="detail_status">-</td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td id="detail_deskripsi">-</td>
                    </tr>
                    <tr>
                        <th>Catatan Admin</th>
                        <td id="detail_catatan">-</td>
                    </tr>
                </table>
                
                <div class="mt-3" id="foto_container" style="display: none;">
                    <label class="fw-bold">Foto</label>
                    <br>
                    <img id="detail_foto" src="" alt="Foto Laporan" class="img-fluid rounded border" style="max-height: 200px;">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<script>
/// FUNGSI DETAIL
window.detailLaporan = function(id) {
    console.log('Mengambil data untuk ID:', id);
    
    fetch('/laporan/' + id)
    .then(response => response.json())
    .then(data => {
        console.log('Data dari server:', data);
        
        // Ambil data laporan (langsung dari response)
        const l = data;
        
        // Isi data dengan cara langsung
        document.getElementById('detail_id').innerHTML = '<strong>#' + (l.id || '-') + '</strong>';
        document.getElementById('detail_nama_jalan').textContent = l.nama_jalan || '-';
        document.getElementById('detail_desa').textContent = l.user?.desa || l.desa || '-';
        document.getElementById('detail_pelapor').textContent = l.user?.name || '-';
        document.getElementById('detail_email').textContent = l.user?.email || '-';
        
        // Tanggal
        if (l.tanggal_laporan) {
            const date = new Date(l.tanggal_laporan);
            document.getElementById('detail_tanggal').textContent = date.toLocaleDateString('id-ID', {
                day: '2-digit',
                month: 'long',
                year: 'numeric'
            });
        } else {
            document.getElementById('detail_tanggal').textContent = '-';
        }
        
        document.getElementById('detail_jenis_kerusakan').textContent = l.jenis_kerusakan ? l.jenis_kerusakan.replace('_', ' ') : '-';
        document.getElementById('detail_jenis_perkerasan').textContent = l.jenis_perkerasan || '-';
        document.getElementById('detail_panjang').textContent = l.panjang ? l.panjang + ' m' : '-';
        document.getElementById('detail_lhr').textContent = l.lhr ? l.lhr.toLocaleString() : '-';
        document.getElementById('detail_koordinat').textContent = l.koordinat || '-';
        document.getElementById('detail_deskripsi').textContent = l.deskripsi || '-';
        document.getElementById('detail_catatan').textContent = l.catatan_admin || '-';
        
        // Status badge
        let statusClass = 'bg-warning';
        let statusText = 'Pending';
        
        if (l.status === 'diproses') {
            statusClass = 'bg-info';
            statusText = 'Diproses';
        } else if (l.status === 'selesai') {
            statusClass = 'bg-success';
            statusText = 'Selesai';
        } else if (l.status === 'ditolak') {
            statusClass = 'bg-danger';
            statusText = 'Ditolak';
        }
        
        document.getElementById('detail_status').innerHTML = `<span class="badge ${statusClass} px-3 py-2">${statusText}</span>`;
        
        // Foto
        const fotoContainer = document.getElementById('foto_container');
        const fotoElement = document.getElementById('detail_foto');
        
        if (fotoContainer && fotoElement) {
            if (l.foto) {
                fotoElement.src = '/' + l.foto;
                fotoContainer.style.display = 'block';
            } else {
                fotoContainer.style.display = 'none';
            }
        }
        
        // Tampilkan modal
        const modal = new bootstrap.Modal(document.getElementById('detailModal'));
        modal.show();
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Gagal mengambil data: ' + error.message);
    });
};
window.hapusLaporan = function(id, jalan) {
    if (confirm('Yakin ingin menghapus laporan "' + jalan + '"?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/laporan/hapus/' + id;
        form.style.display = 'none';
        
        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '_token';
        csrf.value = '{{ csrf_token() }}';
        
        const method = document.createElement('input');
        method.type = 'hidden';
        method.name = '_method';
        method.value = 'DELETE';
        
        form.appendChild(csrf);
        form.appendChild(method);
        document.body.appendChild(form);
        form.submit();
    }
};
</script>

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
<script\>
// FUNGSI HAPUS
window.hapusLaporan = function(id, jalan) {
    if (confirm('Yakin ingin menghapus laporan "' + jalan + '"?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/laporan/hapus/' + id;
        form.style.display = 'none';
        
        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '_token';
        csrf.value = '{{ csrf_token() }}';
        
        const method = document.createElement('input');
        method.type = 'hidden';
        method.name = '_method';
        method.value = 'DELETE';
        
        form.appendChild(csrf);
        form.appendChild(method);
        document.body.appendChild(form);
        form.submit();
    }
};

// Test fungsi
console.log('Fungsi siap:', {
    edit: typeof window.editLaporan,
    detail: typeof window.detailLaporan,
    hapus: typeof window.hapusLaporan
});
</script>

@endpush
@push('styles')
<style>
<style>
/* Memperbaiki tampilan modal detail */
#detailLaporanModal .modal-content {
    border: none;
    border-radius: 12px;
    overflow: hidden;
}

#detailLaporanModal .modal-header {
    padding: 1rem 1.5rem;
}

#detailLaporanModal .modal-body {
    padding: 1.5rem;
    max-height: 70vh;
    overflow-y: auto;
}

#detailLaporanModal .modal-body::-webkit-scrollbar {
    width: 5px;
}

#detailLaporanModal .modal-body::-webkit-scrollbar-thumb {
    background: #ccc;
    border-radius: 5px;
}

/* Membuat label lebih rapi */
#detailLaporanModal .fw-bold.text-muted.small {
    display: block;
    margin-bottom: 0.2rem;
    font-size: 0.7rem;
    letter-spacing: 0.3px;
}

/* Memperbaiki tampilan value */
#detailLaporanModal .fs-5 {
    font-size: 1rem !important;
    font-weight: 500;
    padding: 0.3rem 0;
    border-bottom: 1px dashed #eee;
}

/* Membuat background untuk deskripsi dan catatan */
#detailLaporanModal .bg-light.rounded {
    background-color: #f8f9fa !important;
    padding: 0.8rem !important;
    border-left: 3px solid #0d6efd;
    font-size: 0.95rem;
    line-height: 1.5;
}

/* Memperbaiki tampilan foto */
#detailLaporanModal #fotoContainer {
    text-align: center;
    padding: 0.5rem;
    background-color: #f8f9fa;
    border-radius: 8px;
}

#detailLaporanModal #detailFoto {
    max-height: 200px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

/* Membuat row lebih rapat */
#detailLaporanModal .row {
    margin-bottom: 0.5rem;
}

#detailLaporanModal .mb-3 {
    margin-bottom: 1rem !important;
}

/* Styling untuk badge status */
#detailLaporanModal #detailStatus span {
    display: inline-block;
    padding: 0.4rem 1rem !important;
    font-size: 0.85rem;
    font-weight: 500;
    border-radius: 20px;
}

/* Warna badge */
#detailLaporanModal #detailStatus .bg-warning {
    background-color: #ffc107 !important;
    color: #000 !important;
}

#detailLaporanModal #detailStatus .bg-info {
    background-color: #0dcaf0 !important;
    color: #000 !important;
}

#detailLaporanModal #detailStatus .bg-success {
    background-color: #198754 !important;
    color: #fff !important;
}

#detailLaporanModal #detailStatus .bg-danger {
    background-color: #dc3545 !important;
    color: #fff !important;
}

/* Hover effect untuk setiap baris */
#detailLaporanModal .col-md-4, 
#detailLaporanModal .col-md-6 {
    transition: all 0.2s ease;
    padding: 0 0.5rem;
}

/* Membuat garis pemisah antar section */
#detailLaporanModal .row:not(:last-child) {
    border-bottom: 1px solid #f0f0f0;
    padding-bottom: 0.5rem;
}

/* Responsif untuk mobile */
@media (max-width: 768px) {
    #detailLaporanModal .modal-body {
        padding: 1rem;
    }
    
    #detailLaporanModal .fs-5 {
        font-size: 0.95rem !important;
    }
    
    #detailLaporanModal .row {
        margin-bottom: 0.25rem;
    }
    
    #detailLaporanModal .col-md-4,
    #detailLaporanModal .col-md-6 {
        margin-bottom: 0.5rem;
    }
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
</style>
</style>
@endpush