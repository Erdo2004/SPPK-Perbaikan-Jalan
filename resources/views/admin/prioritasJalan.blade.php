@extends('layouts.app')

@section('title', 'Perhitungan SPPKJ')
@section('page-title', 'Perhitungan SPPK')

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
            <p class="text-muted mb-0">Perhitungan Prioritas Jalan menggunakan Metode VIKOR</p>
        </div>
        <button class="btn btn-primary" id="btnHitungVikorHeader">
            <i class="bi bi-calculator me-2"></i>Hitung VIKOR
        </button>
    </div>

    <!-- Tabel Jalan -->
    <div class="card shadow-sm">
       <div class="card-header bg-light fw-bold d-flex flex-wrap justify-content-between align-items-center gap-2">
    <span>Daftar Jalan</span>
    <div class="d-flex align-items-center flex-wrap gap-2">
        <!-- Dropdown Filter Kondisi -->
        <div class="dropdown">
            <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" id="filterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-funnel me-1"></i> <span id="filterLabel">Semua</span>
            </button>
            <ul class="dropdown-menu" aria-labelledby="filterDropdown">
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item filter-option" href="#" data-filter="sedang"><i class="bi bi-exclamation-triangle-fill text-warning me-2"></i>Sedang</a></li>
                <li><a class="dropdown-item filter-option" href="#" data-filter="ringan"><i class="bi bi-exclamation-diamond-fill text-warning me-2"></i>Rusak Ringan</a></li>
                <li><a class="dropdown-item filter-option" href="#" data-filter="berat"><i class="bi bi-x-octagon-fill text-danger me-2"></i>Rusak Berat</a></li>
            </ul>
        </div>
        <!-- Pencarian -->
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
                        <tr data-sedang="{{ $item->sedang_km ?? 0 }}" 
                            data-ringan="{{ $item->rusak_ringan_km ?? 0 }}" 
                            data-berat="{{ $item->rusak_berat_km ?? 0 }}">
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
                                <!-- Tombol Edit dan Hapus telah dihapus -->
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
    <div class="modal fade" id="detailJalanModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title"><i class="bi bi-info-circle me-2"></i>Detail Jalan</h5>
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
                        
                        <!-- Kondisi Jalan dengan Persentase -->
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header bg-light fw-bold">Kondisi Jalan</div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="border rounded p-2 text-center bg-success text-white">
                                                <strong>Baik</strong><hr class="my-1">
                                                <span id="detail_baik">0 km</span><br>
                                                <small id="detail_baik_persen">(0%)</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="border rounded p-2 text-center bg-warning">
                                                <strong>Sedang</strong><hr class="my-1">
                                                <span id="detail_sedang">0 km</span><br>
                                                <small id="detail_sedang_persen">(0%)</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="border rounded p-2 text-center bg-warning text-dark">
                                                <strong>Rusak Ringan</strong><hr class="my-1">
                                                <span id="detail_ringan">0 km</span><br>
                                                <small id="detail_ringan_persen">(0%)</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="border rounded p-2 text-center bg-danger text-white">
                                                <strong>Rusak Berat</strong><hr class="my-1">
                                                <span id="detail_berat">0 km</span><br>
                                                <small id="detail_berat_persen">(0%)</small>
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

    <!-- MODAL VIKOR -->
    <div class="modal fade" id="vikorModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-calculator me-2"></i>Perhitungan VIKOR
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Metode VIKOR</strong> - Teknik kompromi untuk perangkingan multi-kriteria
                    </div>

                    <div class="row mb-4">
                        <!-- Kriteria -->
                        <div class="col-md-4">
                            <div class="card h-100">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0">Kriteria</h6>
                                </div>
                                <div class="card-body" id="kriteria-list" style="max-height: 300px; overflow-y: auto;">
                                    <p class="text-muted text-center">Memuat data...</p>
                                </div>
                            </div>
                        </div>

                        <!-- Subkriteria Perkerasan -->
                        <div class="col-md-4">
                            <div class="card h-100">
                                <div class="card-header bg-success text-white">
                                    <h6 class="mb-0">Subkriteria Perkerasan</h6>
                                </div>
                                <div class="card-body" id="subperkerasan-list" style="max-height: 300px; overflow-y: auto;">
                                    <p class="text-muted text-center">Memuat data...</p>
                                </div>
                            </div>
                        </div>

                        <!-- Subkriteria Kondisi -->
                        <div class="col-md-4">
                            <div class="card h-100">
                                <div class="card-header bg-info text-white">
                                    <h6 class="mb-0">Subkriteria Kondisi</h6>
                                </div>
                                <div class="card-body" id="subkondisi-list" style="max-height: 300px; overflow-y: auto;">
                                    <p class="text-muted text-center">Memuat data...</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Jalan yang dipilih -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header bg-secondary text-white">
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

                    <!-- FORM VIKOR -->
                    <form id="formVikor" action="{{ route('admin.hitungVikor') }}" method="POST">
                        @csrf
                        <div id="selectedJalanInputs"></div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary btn-lg" id="btnProsesVikor">
                                <i class="bi bi-play-circle me-2"></i>Mulai Perhitungan
                            </button>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Data dari controller (kriteria & subkriteria)
    var kriteriaData = @json($kriteria ?? []);
    var subPerkerasanData = @json($subPerkerasan ?? []);
    var subKondisiData = @json($subKondisi ?? []);

    // ===== FUNGSI DETAIL dengan PERSENTASE =====
    function isiDetail(nama, kecamatan, panjang, lebar, hotmix, lapen, beton, telford, tanah, baik, sedang, ringan, berat, lhr, akses) {
        const safeValue = (val, defaultValue = '-') => (val !== undefined && val !== null && val !== '') ? val : defaultValue;
        const safeNumber = (val, defaultValue = '0') => (val !== undefined && val !== null && val !== '') ? val : defaultValue;
        
        // Parse sebagai float untuk perhitungan
        const panjangFloat = parseFloat(panjang) || 0;
        const baikFloat = parseFloat(baik) || 0;
        const sedangFloat = parseFloat(sedang) || 0;
        const ringanFloat = parseFloat(ringan) || 0;
        const beratFloat = parseFloat(berat) || 0;

        document.getElementById('detail_nama').innerText = safeValue(nama);
        document.getElementById('detail_kecamatan').innerText = safeValue(kecamatan);
        document.getElementById('detail_panjang').innerText = panjangFloat.toFixed(2) + ' km';
        document.getElementById('detail_lebar').innerText = (parseFloat(safeNumber(lebar)) || 0).toFixed(2) + ' m';
        document.getElementById('detail_lhr').innerText = lhr ? parseInt(lhr).toLocaleString('id-ID') + ' kendaraan/hari' : '0 kendaraan/hari';
        document.getElementById('detail_akses').innerText = safeValue(akses);
        
        document.getElementById('detail_hotmix').innerText = (parseFloat(safeNumber(hotmix)) || 0).toFixed(2) + ' km';
        document.getElementById('detail_lapen').innerText = (parseFloat(safeNumber(lapen)) || 0).toFixed(2) + ' km';
        document.getElementById('detail_beton').innerText = (parseFloat(safeNumber(beton)) || 0).toFixed(2) + ' km';
        document.getElementById('detail_telford').innerText = (parseFloat(safeNumber(telford)) || 0).toFixed(2) + ' km';
        document.getElementById('detail_tanah').innerText = (parseFloat(safeNumber(tanah)) || 0).toFixed(2) + ' km';
        
        // Tampilkan nilai km
        document.getElementById('detail_baik').innerText = baikFloat.toFixed(2) + ' km';
        document.getElementById('detail_sedang').innerText = sedangFloat.toFixed(2) + ' km';
        document.getElementById('detail_ringan').innerText = ringanFloat.toFixed(2) + ' km';
        document.getElementById('detail_berat').innerText = beratFloat.toFixed(2) + ' km';

        // Hitung dan tampilkan persentase
        if (panjangFloat > 0) {
            document.getElementById('detail_baik_persen').innerText = '(' + ((baikFloat / panjangFloat) * 100).toFixed(1) + '%)';
            document.getElementById('detail_sedang_persen').innerText = '(' + ((sedangFloat / panjangFloat) * 100).toFixed(1) + '%)';
            document.getElementById('detail_ringan_persen').innerText = '(' + ((ringanFloat / panjangFloat) * 100).toFixed(1) + '%)';
            document.getElementById('detail_berat_persen').innerText = '(' + ((beratFloat / panjangFloat) * 100).toFixed(1) + '%)';
        } else {
            document.getElementById('detail_baik_persen').innerText = '(0%)';
            document.getElementById('detail_sedang_persen').innerText = '(0%)';
            document.getElementById('detail_ringan_persen').innerText = '(0%)';
            document.getElementById('detail_berat_persen').innerText = '(0%)';
        }
    }

    // ===== FUNGSI PENCARIAN (telah dimodifikasi agar memanggil filterTable) =====
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchJalan');
        if (searchInput) {
            searchInput.addEventListener('keyup', function() {
                filterTable(); // panggil filterTable, bukan fungsi inline
            });
        }
    });

    // ===== FUNGSI FILTER BERDASARKAN KONDISI JALAN =====
let currentFilter = 'all';

function filterTable() {
    const searchValue = document.getElementById('searchJalan')?.value.toLowerCase() || '';
    const rows = document.querySelectorAll('tbody tr');
    rows.forEach(row => {
        if (row.querySelector('td[colspan]')) return;

        const sedang = parseFloat(row.dataset.sedang) || 0;
        const ringan = parseFloat(row.dataset.ringan) || 0;
        const berat = parseFloat(row.dataset.berat) || 0;

        let showByCondition = true;
        if (currentFilter === 'sedang') {
            showByCondition = sedang > 0;
        } else if (currentFilter === 'ringan') {
            showByCondition = ringan > 0;
        } else if (currentFilter === 'berat') {
            showByCondition = berat > 0;
        }

        const nama = row.cells[2]?.textContent.toLowerCase() || '';
        const kecamatan = row.cells[3]?.textContent.toLowerCase() || '';
        const showBySearch = nama.includes(searchValue) || kecamatan.includes(searchValue);

        row.style.display = showByCondition && showBySearch ? '' : 'none';
    });

    // Perbarui status checkbox "Select All" setelah filter
    updateSelectAll();
}


// Update label tombol filter
function updateFilterLabel(filter) {
    const labels = {
        'all': 'Semua',
        'sedang': 'Sedang',
        'ringan': 'Rusak Ringan',
        'berat': 'Rusak Berat'
    };
    document.getElementById('filterLabel').innerText = labels[filter] || 'Semua';
}

// Fungsi untuk memperbarui status checkbox "Select All"
function updateSelectAll() {
    const selectAll = document.getElementById('selectAll');
    if (!selectAll) return;
    const visible = Array.from(document.querySelectorAll('.select-jalan')).filter(cb => {
        const row = cb.closest('tr');
        return row && row.style.display !== 'none';
    });
    const checkedVisible = visible.filter(cb => cb.checked);
    selectAll.checked = visible.length > 0 && checkedVisible.length === visible.length;
}
// Event listener untuk dropdown filter
document.querySelectorAll('.filter-option').forEach(item => {
    item.addEventListener('click', function(e) {
        e.preventDefault();
        // Hapus class active dari semua item
        document.querySelectorAll('.filter-option').forEach(opt => opt.classList.remove('active'));
        // Tambah class active ke item yang dipilih
        this.classList.add('active');
        // Ambil filter value
        currentFilter = this.dataset.filter;
        // Update label tombol
        updateFilterLabel(currentFilter);
        // Filter tabel
        filterTable();
    });
});

// Event listener pencarian (tetap sama, panggil filterTable)
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchJalan');
    if (searchInput) {
        searchInput.addEventListener('keyup', filterTable);
    }
});
    // ===== FUNGSI UNTUK VIKOR =====
    function populateKriteria() {
        let html = '<table class="table table-sm table-bordered"><thead><tr><th>Kode</th><th>Nama</th><th>Jenis</th><th>Bobot</th></tr></thead><tbody>';
        kriteriaData.forEach(k => {
            html += `<tr>
                <td>${k.kode_kriteria || ''}</td>
                <td>${k.nama_kriteria || ''}</td>
                <td><span class="badge ${k.jenis_kriteria === 'benefit' ? 'bg-success' : 'bg-warning'}">${k.jenis_kriteria || ''}</span></td>
                <td>${parseFloat(k.bobot).toFixed(2)}</td>
            </tr>`;
        });
        html += '</tbody></table>';
        document.getElementById('kriteria-list').innerHTML = html;
    }

    function populateSubPerkerasan() {
        let html = '<table class="table table-sm table-bordered"><thead><tr><th>Nama Subkriteria</th><th>Bobot</th></tr></thead><tbody>';
        subPerkerasanData.forEach(s => {
            html += `<tr>
                <td>${s.Kriteria || ''}</td>
                <td>${parseFloat(s.bobot).toFixed(2)}</td>
            </tr>`;
        });
        html += '</tbody></table>';
        document.getElementById('subperkerasan-list').innerHTML = html;
    }

    function populateSubKondisi() {
        let html = '<table class="table table-sm table-bordered"><thead><tr><th>Nama Subkriteria</th><th>Bobot</th></tr></thead><tbody>';
        subKondisiData.forEach(s => {
            html += `<tr>
                <td>${s.kriteria || ''}</td>
                <td>${parseFloat(s.bobot).toFixed(2)}</td>
            </tr>`;
        });
        html += '</tbody></table>';
        document.getElementById('subkondisi-list').innerHTML = html;
    }

    // Event Listener untuk tombol Hitung VIKOR
    document.addEventListener('DOMContentLoaded', function() {
const btnHitung = document.getElementById('btnHitungVikorHeader');
    const vikorModal = new bootstrap.Modal(document.getElementById('vikorModal'));
    const selectedJalanList = document.getElementById('selectedJalanList');
    const btnProses = document.getElementById('btnProsesVikor');
    const selectAll = document.getElementById('selectAll');
    const inputContainer = document.getElementById('selectedJalanInputs'); // pindah ke sini

    if (btnHitung) {
        btnHitung.addEventListener('click', function(e) {
            e.preventDefault();

            // Ambil checkbox yang tercentang dan terlihat
            const selected = Array.from(document.querySelectorAll('.select-jalan:checked')).filter(cb => {
                const row = cb.closest('tr');
                return row && row.style.display !== 'none';
            });

            if (selected.length === 0) {
                alert('Pilih minimal satu jalan!');
                return;
            }

            // Isi data kriteria & subkriteria
            populateKriteria();
            populateSubPerkerasan();
            populateSubKondisi();

            // Tampilkan daftar jalan yang dipilih
            selectedJalanList.innerHTML = '';
            selected.forEach(cb => {
                const nama = cb.dataset.nama;
                const kecamatan = cb.dataset.kecamatan;
                const div = document.createElement('div');
                div.className = 'd-flex justify-content-between align-items-center mb-2 p-2 border-bottom';
                div.innerHTML = `<span>${nama}</span><span class="badge bg-secondary">${kecamatan}</span>`;
                selectedJalanList.appendChild(div);
            });

            // Kosongkan container input
            inputContainer.innerHTML = '';

            // Buat input hidden untuk setiap jalan yang dipilih
            selected.forEach(cb => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'jalan_ids[]';
                input.value = cb.value;
                inputContainer.appendChild(input);
            });

            // Tambahkan input hidden untuk filter
            let filterInput = document.createElement('input');
            filterInput.type = 'hidden';
            filterInput.name = 'filter_kondisi';
            filterInput.value = currentFilter; // 'all', 'sedang', 'ringan', 'berat'
            inputContainer.appendChild(filterInput);

            // Tampilkan modal
            vikorModal.show();
        });
    }


        // Validasi sebelum submit form
        if (btnProses) {
            btnProses.addEventListener('click', function(e) {
                const count = document.querySelectorAll('#selectedJalanList .d-flex').length;
                if (count === 0) {
                    e.preventDefault();
                    alert('Tidak ada jalan yang dipilih.');
                }
                // Jika lolos, form akan submit normal
            });
        }

        // Select All
        if (selectAll) {
            selectAll.addEventListener('change', function() {
                const visible = Array.from(document.querySelectorAll('.select-jalan')).filter(cb => {
                    const row = cb.closest('tr');
                    return row && row.style.display !== 'none';
                });
                visible.forEach(cb => cb.checked = selectAll.checked);
            });
        }

       

        document.querySelectorAll('.select-jalan').forEach(cb => {
            cb.addEventListener('change', updateSelectAll);
        });

        // Initial call
        setTimeout(updateSelectAll, 100);
    });
</script>
@endpush