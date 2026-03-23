@extends('layouts.app')

@section('title', 'Kelola Jalan')
@section('page-title', 'Kelola Jalan')

@section('content')
<style>
/* Paksa tampilan di modal detail */
#detailJalanModal .table td,
#detailJalanModal .table th {
    color: #212529 !important;
    background-color: transparent !important;
}
#detailJalanModal .table tr {
    display: table-row !important;
    visibility: visible !important;
}
#detailJalanModal .table {
    background-color: white !important;
}
#detailJalanModal [style*="display: none"] {
    display: table-row !important;
}
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p class="text-muted mb-0">Kelola data jalan di kabupaten</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahJalanModal">
        <i class="bi bi-plus-circle me-2"></i>Tambah Jalan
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
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $item->Nama_Ruas }}</td>
                        <td>{{ $item->Kecamatan }}</td>
                        <td class="text-center">{{ number_format($item->Panjang_ruas, 2) }}</td>
                        <td class="text-center">{{ number_format($item->Lebar_ruas, 2) }}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-info btn-detail" 
                                    data-id="{{ $item->id }}"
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
                        <td colspan="6" class="text-center text-muted py-4">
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
                                            <strong>Baik</strong><hr class="my-1">
                                            <span id="detail_baik">0 km</span><br>
                                            <span id="detail_baik_persen">0%</span>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="border rounded p-2 text-center bg-warning">
                                            <strong>Sedang</strong><hr class="my-1">
                                            <span id="detail_sedang">0 km</span><br>
                                            <span id="detail_sedang_persen">0%</span>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="border rounded p-2 text-center bg-warning text-dark">
                                            <strong>Rusak Ringan</strong><hr class="my-1">
                                            <span id="detail_ringan">0 km</span><br>
                                            <span id="detail_ringan_persen">0%</span>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="border rounded p-2 text-center bg-danger text-white">
                                            <strong>Rusak Berat</strong><hr class="my-1">
                                            <span id="detail_berat">0 km</span><br>
                                            <span id="detail_berat_persen">0%</span>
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

<!-- MODAL TAMBAH -->
<div class="modal fade" id="tambahJalanModal" tabindex="-1" aria-labelledby="tambahJalanModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="tambahJalanModalLabel">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Jalan Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.jalan.tambah') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <!-- Kolom kiri: Informasi Umum -->
                        <div class="col-md-6">
                            <h6 class="bg-light p-2 rounded">Informasi Umum</h6>
                            <div class="mb-3">
                                <label for="Nama_Ruas" class="form-label">Nama Jalan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Nama_Ruas" name="Nama_Ruas" required>
                            </div>
                            <div class="mb-3">
                                <label for="kecamatan" class="form-label">Kecamatan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="kecamatan" name="kecamatan" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="panjang" class="form-label">Panjang (km) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" class="form-control" id="panjang" name="panjang" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="lebar" class="form-label">Lebar (m) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" class="form-control" id="lebar" name="lebar" required>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <label for="lhr" class="form-label">LHR (kendaraan/hari)</label>
                                    <input type="number" class="form-control" id="lhr" name="lhr" value="0">
                                </div>
                                <div class="col-md-6">
                                    <label for="akses" class="form-label">Akses</label>
                                    <select class="form-select" id="akses" name="akses">
                                        <option value="">Pilih Akses</option>
                                        <option value="Kabupaten">Kabupaten</option>
                                        <option value="Provinsi/Kabupaten">Provinsi/Kabupaten</option>
                                        <option value="Nasional/Provinsi/Kabupaten">Nasional/Provinsi/Kabupaten</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <!-- Kolom kanan: Jenis Perkerasan dan Kondisi Jalan -->
                        <div class="col-md-6">
                            <h6 class="bg-light p-2 rounded">Jenis Perkerasan (km)</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="hotmix" class="form-label">Hotmix</label>
                                    <input type="number" step="0.01" class="form-control" id="hotmix" name="hotmix" value="0">
                                </div>
                                <div class="col-md-6">
                                    <label for="lapen" class="form-label">Lapen</label>
                                    <input type="number" step="0.01" class="form-control" id="lapen" name="lapen" value="0">
                                </div>
                                <div class="col-md-6 mt-2">
                                    <label for="beton" class="form-label">Beton</label>
                                    <input type="number" step="0.01" class="form-control" id="beton" name="beton" value="0">
                                </div>
                                <div class="col-md-6 mt-2">
                                    <label for="telford" class="form-label">Telford</label>
                                    <input type="number" step="0.01" class="form-control" id="telford" name="telford" value="0">
                                </div>
                                <div class="col-md-6 mt-2">
                                    <label for="tanah" class="form-label">Tanah</label>
                                    <input type="number" step="0.01" class="form-control" id="tanah" name="tanah" value="0">
                                </div>
                            </div>

                            <h6 class="bg-light p-2 rounded mt-3">Kondisi Jalan (km)</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="baik" class="form-label">Baik (km)</label>
                                    <input type="number" step="0.01" class="form-control" id="baik" name="baik" value="0">
                                </div>
                                <div class="col-md-6">
                                    <label for="sedang" class="form-label">Sedang (km)</label>
                                    <input type="number" step="0.01" class="form-control" id="sedang" name="sedang" value="0">
                                </div>
                                <div class="col-md-6 mt-2">
                                    <label for="ringan" class="form-label">Rusak Ringan (km)</label>
                                    <input type="number" step="0.01" class="form-control" id="ringan" name="ringan" value="0">
                                </div>
                                <div class="col-md-6 mt-2">
                                    <label for="berat" class="form-label">Rusak Berat (km)</label>
                                    <input type="number" step="0.01" class="form-control" id="berat" name="berat" value="0">
                                </div>
                            </div>

                            <h6 class="bg-light p-2 rounded mt-3">Kondisi Jalan (%)</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="baik_persen" class="form-label">Baik (%)</label>
                                    <input type="number" step="0.01" class="form-control" id="baik_persen" name="baik_persen" value="0">
                                </div>
                                <div class="col-md-6">
                                    <label for="sedang_persen" class="form-label">Sedang (%)</label>
                                    <input type="number" step="0.01" class="form-control" id="sedang_persen" name="sedang_persen" value="0">
                                </div>
                                <div class="col-md-6 mt-2">
                                    <label for="ringan_persen" class="form-label">Rusak Ringan (%)</label>
                                    <input type="number" step="0.01" class="form-control" id="ringan_persen" name="rusak_ringan_persen" value="0">
                                </div>
                                <div class="col-md-6 mt-2">
                                    <label for="berat_persen" class="form-label">Rusak Berat (%)</label>
                                    <input type="number" step="0.01" class="form-control" id="berat_persen" name="rusak_berat_persen" value="0">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EDIT -->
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
                                    <label for="edit_baik" class="form-label">Baik (km)</label>
                                    <input type="number" step="0.01" class="form-control" id="edit_baik" name="baik_km" value="0">
                                </div>
                                <div class="col-md-6">
                                    <label for="edit_sedang" class="form-label">Sedang (km)</label>
                                    <input type="number" step="0.01" class="form-control" id="edit_sedang" name="sedang_km" value="0">
                                </div>
                                <div class="col-md-6 mt-2">
                                    <label for="edit_ringan" class="form-label">Rusak Ringan (km)</label>
                                    <input type="number" step="0.01" class="form-control" id="edit_ringan" name="rusak_ringan_km" value="0">
                                </div>
                                <div class="col-md-6 mt-2">
                                    <label for="edit_berat" class="form-label">Rusak Berat (km)</label>
                                    <input type="number" step="0.01" class="form-control" id="edit_berat" name="rusak_berat_km" value="0">
                                </div>
                            </div>

                            <h6 class="bg-light p-2 rounded mt-3">Kondisi Jalan (%)</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="edit_baik_persen" class="form-label">Baik (%)</label>
                                    <input type="number" step="0.01" class="form-control" id="edit_baik_persen" name="baik_persen" value="0">
                                </div>
                                <div class="col-md-6">
                                    <label for="edit_sedang_persen" class="form-label">Sedang (%)</label>
                                    <input type="number" step="0.01" class="form-control" id="edit_sedang_persen" name="sedang_persen" value="0">
                                </div>
                                <div class="col-md-6 mt-2">
                                    <label for="edit_ringan_persen" class="form-label">Rusak Ringan (%)</label>
                                    <input type="number" step="0.01" class="form-control" id="edit_ringan_persen" name="rusak_ringan_persen" value="0">
                                </div>
                                <div class="col-md-6 mt-2">
                                    <label for="edit_berat_persen" class="form-label">Rusak Berat (%)</label>
                                    <input type="number" step="0.01" class="form-control" id="edit_berat_persen" name="rusak_berat_persen" value="0">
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
// Helper: mengisi teks dengan aman
function setText(id, value) {
    const el = document.getElementById(id);
    if (el) {
        el.innerText = value;
    } else {
        console.warn(`Elemen dengan ID "${id}" tidak ditemukan!`);
    }
}

// Helper: format km
function formatKm(val) {
    const num = parseFloat(val);
    return (isNaN(num) ? 0 : num).toFixed(2) + ' km';
}

// Helper: format meter
function formatMeter(val) {
    const num = parseFloat(val);
    return (isNaN(num) ? 0 : num).toFixed(2) + ' m';
}

// Helper: format LHR
function formatLhr(val) {
    const num = parseInt(val);
    return (isNaN(num) ? 0 : num).toLocaleString('id-ID') + ' kendaraan/hari';
}

// Fungsi utama untuk mengambil data detail
function isiDetailById(id) {
    fetch('/admin/jalan/get/' + id)
        .then(response => response.json())
        .then(result => {
            console.log('Data diterima:', result);
            if (result.success) {
                const d = result.data;

                setText('detail_nama', d.Nama_Ruas ?? '-');
                setText('detail_kecamatan', d.Kecamatan ?? '-');
                setText('detail_panjang', formatKm(d.Panjang_ruas));
                setText('detail_lebar', formatMeter(d.Lebar_ruas));
                setText('detail_lhr', formatLhr(d.lhr));
                setText('detail_akses', d.akses ?? '-');

                setText('detail_hotmix', formatKm(d.Hotmix));
                setText('detail_lapen', formatKm(d.Lapen));
                setText('detail_beton', formatKm(d.Beton));
                setText('detail_telford', formatKm(d.Telford));
                setText('detail_tanah', formatKm(d.Tanah));

                setText('detail_baik', formatKm(d.baik_km));
                setText('detail_sedang', formatKm(d.sedang_km));
                setText('detail_ringan', formatKm(d.rusak_ringan_km));
                setText('detail_berat', formatKm(d.rusak_berat_km));

                setText('detail_baik_persen', (d.baik_persen ?? '0') + '%');
                setText('detail_sedang_persen', (d.sedang_persen ?? '0') + '%');
                setText('detail_ringan_persen', (d.rusak_ringan_persen ?? '0') + '%');
                setText('detail_berat_persen', (d.rusak_berat_persen ?? '0') + '%');
            } else {
                alert('Data tidak ditemukan');
            }
        })
        .catch(error => {
            console.error('Fetch error:', error);
            alert('Terjadi kesalahan koneksi');
        });
}

// Event delegation untuk tombol detail
document.addEventListener('DOMContentLoaded', function() {
    const tbody = document.querySelector('tbody');
    if (tbody) {
        tbody.addEventListener('click', function(e) {
            const detailBtn = e.target.closest('.btn-detail');
            if (detailBtn) {
                const id = detailBtn.getAttribute('data-id');
                if (id) {
                    isiDetailById(id);
                }
            }
        });
    }

    // Search function
    const searchInput = document.getElementById('searchJalan');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const searchValue = this.value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr');
            rows.forEach(row => {
                if (row.querySelector('td[colspan]')) return;
                const nama = row.cells[1]?.textContent.toLowerCase() || '';
                const kecamatan = row.cells[2]?.textContent.toLowerCase() || '';
                row.style.display = (nama.includes(searchValue) || kecamatan.includes(searchValue)) ? '' : 'none';
            });
        });
    }
});

// Fungsi edit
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
                document.getElementById('edit_baik_persen').value = data.baik_persen ?? 0;
                document.getElementById('edit_sedang_persen').value = data.sedang_persen ?? 0;
                document.getElementById('edit_ringan_persen').value = data.rusak_ringan_persen ?? 0;
                document.getElementById('edit_berat_persen').value = data.rusak_berat_persen ?? 0;
                document.getElementById('edit_lhr').value = data.lhr;
                document.getElementById('edit_akses').value = data.akses;
                document.getElementById('formEditJalan').action = '/admin/jalan/update/' + id;
            }
        });
}

// Fungsi hapus
function isiHapus(id, nama) {
    document.getElementById('hapus_nama').innerText = nama;
    document.getElementById('formHapusJalan').action = '/admin/jalan/hapus/' + id;
}
</script>