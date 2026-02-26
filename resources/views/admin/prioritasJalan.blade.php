@extends('layouts.app')

@section('title', 'Kelola Jalan')
@section('page-title', 'Kelola Jalan')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <p class="text-muted mb-0">Kelola data jalan di kabupaten</p>
        </div>
        <button class="btn btn-primary" id="btnHitungVikorHeader">
            <i class="bi bi-calculator me-2"></i>Hitung VIKOR
        </button>
    </div>

    <!-- Tabel Sederhana -->
    <div class="card shadow-sm">
        <div class="card-header bg-light fw-bold d-flex justify-content-between align-items-center">
            <span>Daftar Jalan</span>
            <div class="d-flex align-items-center">
                <div class="input-group input-group-sm" style="width: 250px;">
                    <input type="text" class="form-control" id="searchJalan" placeholder="Cari jalan...">
                    <button class="btn btn-outline-secondary" type="button">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th width="5%"><input type="checkbox" id="selectAll"></th>
                            <th width="5%">No</th>
                            <th width="20%">Nama Jalan</th>
                            <th width="15%">Kecamatan</th>
                            <th width="10%">Panjang (km)</th>
                            <th width="10%">Lebar (m)</th>
                            <th width="25%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jalan as $index => $item)
                        <tr>
                            <td class="text-center">
                                <input type="checkbox" class="select-jalan" 
                                       value="{{ $item->id }}"
                                       data-nama="{{ $item->Nama_Ruas }}"
                                       data-kecamatan="{{ $item->Kecamatan }}">
                            </td>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $item->Nama_Ruas }}</td>
                            <td>{{ $item->Kecamatan }}</td>
                            <td class="text-center">{{ number_format($item->Panjang_ruas, 2) }}</td>
                            <td class="text-center">{{ number_format($item->Lebar_ruas, 2) }}</td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-info me-1" 
                                        onclick="isiDetail(
                                            '{{ $item->Nama_Ruas }}',
                                            '{{ $item->Kecamatan }}',
                                            '{{ $item->Panjang_ruas }}',
                                            '{{ $item->Lebar_ruas }}',
                                            '{{ $item->Hotmix }}',
                                            '{{ $item->Lapen }}',
                                            '{{ $item->Beton }}',
                                            '{{ $item->Telford }}',
                                            '{{ $item->Tanah }}',
                                            '{{ $item->baik_km }}',
                                            '{{ $item->sedang_km }}',
                                            '{{ $item->rusak_ringan_km }}',
                                            '{{ $item->rusak_berat_km }}',
                                            '{{ $item->lhr }}',
                                            '{{ $item->akses }}'
                                        )" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#detailJalanModal">
                                    <i class="bi bi-eye"></i> Detail
                                </button>
                                
                                <button type="button" class="btn btn-sm btn-warning me-1"
                                        onclick="isiEdit('{{ $item->id }}')"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editJalanModal">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>
                                
                                <button type="button" class="btn btn-sm btn-danger" 
                                        onclick="isiHapus('{{ $item->id }}', '{{ $item->Nama_Ruas }}')"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#hapusJalanModal">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Tidak ada data jalan
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- MODAL DETAIL -->
    <div class="modal fade" id="detailJalanModal" tabindex="-1" aria-labelledby="detailJalanModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="detailJalanModalLabel">
                        <i class="bi bi-info-circle me-2"></i>Detail Jalan
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <!-- Informasi Umum -->
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header bg-light fw-bold">Informasi Umum</div>
                                <div class="card-body">
                                    <table class="table table-sm">
                                        <tr><th width="40%">Nama Jalan:</th><td id="detail_nama">-</td></tr>
                                        <tr><th>Kecamatan:</th><td id="detail_kecamatan">-</td></tr>
                                        <tr><th>Panjang:</th><td id="detail_panjang">- km</td></tr>
                                        <tr><th>Lebar:</th><td id="detail_lebar">- m</td></tr>
                                        <tr><th>LHR:</th><td id="detail_lhr">- kendaraan/hari</td></tr>
                                        <tr><th>Akses:</th><td id="detail_akses">-</td></tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Jenis Perkerasan -->
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header bg-light fw-bold">Jenis Perkerasan (km)</div>
                                <div class="card-body">
                                    <table class="table table-sm">
                                        <tr><th>Hotmix:</th><td id="detail_hotmix">- km</td></tr>
                                        <tr><th>Lapen:</th><td id="detail_lapen">- km</td></tr>
                                        <tr><th>Beton:</th><td id="detail_beton">- km</td></tr>
                                        <tr><th>Telford:</th><td id="detail_telford">- km</td></tr>
                                        <tr><th>Tanah:</th><td id="detail_tanah">- km</td></tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Kondisi Jalan -->
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header bg-light fw-bold">Kondisi Jalan</div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="border rounded p-2 text-center bg-success text-white">
                                                <strong>Baik</strong>
                                                <hr class="my-1">
                                                <span id="detail_baik">0 km</span>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="border rounded p-2 text-center bg-warning">
                                                <strong>Sedang</strong>
                                                <hr class="my-1">
                                                <span id="detail_sedang">0 km</span>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="border rounded p-2 text-center bg-warning text-dark">
                                                <strong>Rusak Ringan</strong>
                                                <hr class="my-1">
                                                <span id="detail_ringan">0 km</span>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="border rounded p-2 text-center bg-danger text-white">
                                                <strong>Rusak Berat</strong>
                                                <hr class="my-1">
                                                <span id="detail_berat">0 km</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal VIKOR -->
    <div class="modal fade" id="vikorModal" tabindex="-1" aria-labelledby="vikorModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="vikorModalLabel">
                        <i class="bi bi-calculator me-2"></i>Perhitungan Perangkingan VIKOR
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Metode VIKOR</strong> - Teknik kompromi untuk perangkingan multi-kriteria
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0">Parameter Kriteria</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Kriteria</th>
                                                <th>Bobot</th>
                                                <th>Tipe</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Tingkat Kerusakan</td>
                                                <td>0.35</td>
                                                <td><span class="badge bg-danger">Cost</span></td>
                                            </tr>
                                            <tr>
                                                <td>LHR</td>
                                                <td>0.25</td>
                                                <td><span class="badge bg-success">Benefit</span></td>
                                            </tr>
                                            <tr>
                                                <td>Panjang Kerusakan</td>
                                                <td>0.20</td>
                                                <td><span class="badge bg-danger">Cost</span></td>
                                            </tr>
                                            <tr>
                                                <td>Jenis Perkerasan</td>
                                                <td>0.20</td>
                                                <td><span class="badge bg-danger">Cost</span></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-success text-white">
                                    <h6 class="mb-0">Jalan yang Dipilih</h6>
                                </div>
                                <div class="card-body">
                                    <div id="selectedJalanList" style="max-height: 200px; overflow-y: auto;">
                                        <p class="text-muted text-center mb-0">Pilih jalan terlebih dahulu</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-center">
                        <button type="button" class="btn btn-primary btn-lg" id="btnProsesVikor">
                            <i class="bi bi-play-circle me-2"></i>Mulai Perhitungan
                        </button>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL EDIT (LENGKAP) -->
    <div class="modal fade" id="editJalanModal" tabindex="-1" aria-labelledby="editJalanModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title" id="editJalanModalLabel">
                        <i class="bi bi-pencil-square me-2"></i>Edit Jalan
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formEditJalan" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <input type="hidden" id="edit_id" name="id">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="bg-light p-2 rounded">Informasi Umum</h6>
                                <div class="mb-3">
                                    <label for="edit_nama" class="form-label">Nama Jalan <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="edit_nama" name="Nama_Ruas" required>
                                </div>
                                <div class="mb-3">
                                    <label for="edit_kecamatan" class="form-label">Kecamatan <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="edit_kecamatan" name="Kecamatan" required>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="edit_panjang" class="form-label">Panjang (km) <span class="text-danger">*</span></label>
                                        <input type="number" step="0.01" class="form-control" id="edit_panjang" name="Panjang_ruas" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="edit_lebar" class="form-label">Lebar (m) <span class="text-danger">*</span></label>
                                        <input type="number" step="0.01" class="form-control" id="edit_lebar" name="Lebar_ruas" required>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <label for="edit_lhr" class="form-label">LHR (kendaraan/hari)</label>
                                        <input type="number" class="form-control" id="edit_lhr" name="lhr" value="0">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="edit_akses" class="form-label">Akses</label>
                                        <select class="form-select" id="edit_akses" name="akses">
                                            <option value="">Pilih Akses</option>
                                            <option value="Kabupaten">Kabupaten</option>
                                            <option value="Provinsi/Kabupaten">Provinsi/Kabupaten</option>
                                            <option value="Nasional/Provinsi/Kabupaten">Nasional/Provinsi/Kabupaten</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <h6 class="bg-light p-2 rounded">Jenis Perkerasan (km)</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="edit_hotmix" class="form-label">Hotmix</label>
                                        <input type="number" step="0.01" class="form-control" id="edit_hotmix" name="Hotmix" value="0">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="edit_lapen" class="form-label">Lapen</label>
                                        <input type="number" step="0.01" class="form-control" id="edit_lapen" name="Lapen" value="0">
                                    </div>
                                    <div class="col-md-6 mt-2">
                                        <label for="edit_beton" class="form-label">Beton</label>
                                        <input type="number" step="0.01" class="form-control" id="edit_beton" name="Beton" value="0">
                                    </div>
                                    <div class="col-md-6 mt-2">
                                        <label for="edit_telford" class="form-label">Telford</label>
                                        <input type="number" step="0.01" class="form-control" id="edit_telford" name="Telford" value="0">
                                    </div>
                                    <div class="col-md-6 mt-2">
                                        <label for="edit_tanah" class="form-label">Tanah</label>
                                        <input type="number" step="0.01" class="form-control" id="edit_tanah" name="Tanah" value="0">
                                    </div>
                                </div>
                                
                                <h6 class="bg-light p-2 rounded mt-3">Kondisi Jalan (km)</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="edit_baik" class="form-label">Baik</label>
                                        <input type="number" step="0.01" class="form-control" id="edit_baik" name="baik_km" value="0">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="edit_sedang" class="form-label">Sedang</label>
                                        <input type="number" step="0.01" class="form-control" id="edit_sedang" name="sedang_km" value="0">
                                    </div>
                                    <div class="col-md-6 mt-2">
                                        <label for="edit_ringan" class="form-label">Rusak Ringan</label>
                                        <input type="number" step="0.01" class="form-control" id="edit_ringan" name="rusak_ringan_km" value="0">
                                    </div>
                                    <div class="col-md-6 mt-2">
                                        <label for="edit_berat" class="form-label">Rusak Berat</label>
                                        <input type="number" step="0.01" class="form-control" id="edit_berat" name="rusak_berat_km" value="0">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-save me-1"></i>Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL HAPUS -->
    <div class="modal fade" id="hapusJalanModal" tabindex="-1" aria-labelledby="hapusJalanModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="hapusJalanModalLabel">
                        <i class="bi bi-exclamation-triangle me-2"></i>Konfirmasi Hapus
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <i class="bi bi-trash text-danger fs-1 mb-3 d-block"></i>
                    <p>Apakah Anda yakin ingin menghapus jalan:</p>
                    <p class="fw-bold" id="hapus_nama">-</p>
                    <p class="text-muted small">Data yang dihapus tidak dapat dikembalikan!</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form id="formHapusJalan" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash me-1"></i>Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

<script>
// FUNGSI GLOBAL untuk mengisi modal
function isiDetail(nama, kecamatan, panjang, lebar, hotmix, lapen, beton, telford, tanah, baik, sedang, ringan, berat, lhr, akses) {
    // Fungsi untuk meng-handle nilai yang undefined atau null
    const safeValue = (val, defaultValue = '-') => {
        return (val !== undefined && val !== null && val !== '') ? val : defaultValue;
    };
    
    const safeNumber = (val, defaultValue = '0') => {
        return (val !== undefined && val !== null && val !== '') ? val : defaultValue;
    };
    
    document.getElementById('detail_nama').innerText = safeValue(nama);
    document.getElementById('detail_kecamatan').innerText = safeValue(kecamatan);
    document.getElementById('detail_panjang').innerText = (parseFloat(safeNumber(panjang)) || 0).toFixed(2) + ' km';
    document.getElementById('detail_lebar').innerText = (parseFloat(safeNumber(lebar)) || 0).toFixed(2) + ' m';
    document.getElementById('detail_lhr').innerText = lhr ? parseInt(lhr).toLocaleString('id-ID') + ' kendaraan/hari' : '0 kendaraan/hari';
    document.getElementById('detail_akses').innerText = safeValue(akses);
    
    document.getElementById('detail_hotmix').innerText = (parseFloat(safeNumber(hotmix)) || 0).toFixed(2) + ' km';
    document.getElementById('detail_lapen').innerText = (parseFloat(safeNumber(lapen)) || 0).toFixed(2) + ' km';
    document.getElementById('detail_beton').innerText = (parseFloat(safeNumber(beton)) || 0).toFixed(2) + ' km';
    document.getElementById('detail_telford').innerText = (parseFloat(safeNumber(telford)) || 0).toFixed(2) + ' km';
    document.getElementById('detail_tanah').innerText = (parseFloat(safeNumber(tanah)) || 0).toFixed(2) + ' km';
    
    document.getElementById('detail_baik').innerText = (parseFloat(safeNumber(baik)) || 0).toFixed(2) + ' km';
    document.getElementById('detail_sedang').innerText = (parseFloat(safeNumber(sedang)) || 0).toFixed(2) + ' km';
    document.getElementById('detail_ringan').innerText = (parseFloat(safeNumber(ringan)) || 0).toFixed(2) + ' km';
    document.getElementById('detail_berat').innerText = (parseFloat(safeNumber(berat)) || 0).toFixed(2) + ' km';
}

function isiEdit(id) {
    fetch('/admin/jalan/get/' + id)
        .then(res => res.json())
        .then(result => {
            if(result.success) {
                const data = result.data;
                document.getElementById('edit_id').value = data.id;
                document.getElementById('edit_nama').value = data.Nama_Ruas;
                document.getElementById('edit_kecamatan').value = data.Kecamatan;
                document.getElementById('edit_panjang').value = data.Panjang_ruas;
                document.getElementById('edit_lebar').value = data.Lebar_ruas;
                document.getElementById('edit_hotmix').value = data.Hotmix;
                document.getElementById('edit_lapen').value = data.Lapen;
                document.getElementById('edit_beton').value = data.Beton;
                document.getElementById('edit_telford').value = data.Telford;
                document.getElementById('edit_tanah').value = data.Tanah;
                document.getElementById('edit_baik').value = data.baik_km;
                document.getElementById('edit_sedang').value = data.sedang_km;
                document.getElementById('edit_ringan').value = data.rusak_ringan_km;
                document.getElementById('edit_berat').value = data.rusak_berat_km;
                document.getElementById('edit_lhr').value = data.lhr;
                document.getElementById('edit_akses').value = data.akses;
                document.getElementById('formEditJalan').action = '/admin/jalan/update/' + id;
            }
        });
}

function isiHapus(id, nama) {
    document.getElementById('hapus_nama').innerText = nama;
    document.getElementById('formHapusJalan').action = '/admin/jalan/hapus/' + id;
}

// Search function
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchJalan');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const searchValue = this.value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                if (row.querySelector('td[colspan]')) return;
                
                const nama = row.cells[2]?.textContent.toLowerCase() || '';
                const kecamatan = row.cells[3]?.textContent.toLowerCase() || '';
                
                row.style.display = (nama.includes(searchValue) || kecamatan.includes(searchValue)) ? '' : 'none';
            });
            
            // Update select all status setelah search
            updateSelectAll();
        });
    }
});

// ========== VIKOR Modal Functionality ==========
document.addEventListener('DOMContentLoaded', function() {
    const btnHitungVikor = document.getElementById('btnHitungVikorHeader');
    const vikorModal = new bootstrap.Modal(document.getElementById('vikorModal'));
    const selectedJalanList = document.getElementById('selectedJalanList');
    const btnProsesVikor = document.getElementById('btnProsesVikor');
    const selectAllCheckbox = document.getElementById('selectAll');
    
    // Buka modal VIKOR dan tampilkan jalan yang dipilih
    if (btnHitungVikor) {
        btnHitungVikor.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Kumpulkan semua checkbox yang dicentang (hanya yang visible)
            const selectedCheckboxes = Array.from(document.querySelectorAll('.select-jalan:checked')).filter(cb => {
                // Pastikan barisnya visible (tidak disembunyikan oleh search)
                const row = cb.closest('tr');
                return row && row.style.display !== 'none';
            });
            
            if (selectedCheckboxes.length === 0) {
                alert('Pilih minimal satu jalan terlebih dahulu!');
                return;
            }
            
            // Kosongkan list sebelumnya
            selectedJalanList.innerHTML = '';
            
            // Tampilkan data jalan yang dipilih
            selectedCheckboxes.forEach(cb => {
                const nama = cb.dataset.nama;
                const kecamatan = cb.dataset.kecamatan;
                const div = document.createElement('div');
                div.className = 'd-flex justify-content-between align-items-center mb-2 p-2 border-bottom';
                div.innerHTML = `
                    <span>${nama}</span>
                    <span class="badge bg-secondary">${kecamatan}</span>
                `;
                selectedJalanList.appendChild(div);
            });
            
            // Jika tidak ada list (misalnya error), tampilkan pesan default
            if (selectedJalanList.children.length === 0) {
                selectedJalanList.innerHTML = '<p class="text-muted text-center mb-0">Pilih jalan terlebih dahulu</p>';
            }
            
            // Tampilkan modal
            vikorModal.show();
        });
    }
    
    // Tombol proses perhitungan (sementara hanya alert)
    if (btnProsesVikor) {
        btnProsesVikor.addEventListener('click', function() {
            const selectedCount = document.querySelectorAll('#selectedJalanList .d-flex').length;
            if (selectedCount === 0) {
                alert('Tidak ada jalan yang dipilih untuk dihitung.');
                return;
            }
            alert(`Perhitungan VIKOR akan diproses untuk ${selectedCount} jalan yang dipilih.\n\nFitur perhitungan sedang dalam pengembangan.`);
            // Di sini nanti bisa kirim data ke server via AJAX
        });
    }
    
    // Update select all checkbox jika ada perubahan
    document.querySelectorAll('.select-jalan').forEach(cb => {
        cb.addEventListener('change', function() {
            updateSelectAll();
        });
    });
    
    function updateSelectAll() {
        if (!selectAllCheckbox) return;
        const visibleCheckboxes = Array.from(document.querySelectorAll('.select-jalan')).filter(cb => {
            const row = cb.closest('tr');
            return row && row.style.display !== 'none';
        });
        const checkedVisible = visibleCheckboxes.filter(cb => cb.checked);
        selectAllCheckbox.checked = visibleCheckboxes.length > 0 && checkedVisible.length === visibleCheckboxes.length;
    }
    
    // Select all functionality
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            const visibleCheckboxes = Array.from(document.querySelectorAll('.select-jalan')).filter(cb => {
                const row = cb.closest('tr');
                return row && row.style.display !== 'none';
            });
            visibleCheckboxes.forEach(cb => {
                cb.checked = selectAllCheckbox.checked;
            });
        });
    }
    
    // Panggil updateSelectAll saat pertama kali load
    setTimeout(updateSelectAll, 100);
});
</script>