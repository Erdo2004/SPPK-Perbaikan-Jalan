@extends('layouts.app')

@section('title', 'Kelola Data Kriteria')
@section('page-title', 'Kelola Data Kriteria')

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <p class="text-muted mb-0">Kelola data kriteria untuk sistem pendukung keputusan</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahKriteriaModal">
            <i class="bi bi-plus-circle me-2"></i>Tambah Kriteria
        </button>
    </div>

    <!-- Info Total Bobot -->
    @if(isset($totalBobot))
    <div class="alert alert-info mb-4">
        <div class="d-flex align-items-center">
            <i class="bi bi-info-circle-fill me-3 fs-4"></i>
            <div>
                <strong>Total Bobot:</strong> {{ number_format($totalBobot, 2) }}
                @if($totalBobot != 1)
                    <span class="text-warning ms-2">
                        <i class="bi bi-exclamation-triangle"></i> 
                        Total bobot harus 1.00 (Saat ini: {{ number_format($totalBobot, 2) }})
                    </span>
                @else
                    <span class="text-success ms-2">
                        <i class="bi bi-check-circle"></i> 
                        Total bobot sudah sesuai (1.00)
                    </span>
                @endif
            </div>
        </div>
    </div>
    @endif

    <!-- Tabel Kriteria -->
    <div class="card shadow-sm mb-5">
        <div class="card-header bg-light fw-bold d-flex justify-content-between align-items-center">
            <span>Daftar Kriteria</span>
            <div class="d-flex align-items-center">
                <div class="input-group input-group-sm me-2" style="width: 250px;">
                    <input type="text" class="form-control" id="searchKriteria" placeholder="Cari kriteria...">
                    <button class="btn btn-outline-secondary" type="button" id="btnSearch">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle" id="kriteriaTable">
                <thead class="table-primary">
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">Kode Kriteria</th>
                        <th>Nama Kriteria</th>
                        <th width="15%">Jenis</th>
                        <th width="15%">Bobot</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($kriteriaData) && count($kriteriaData) > 0)
                        @foreach($kriteriaData as $index => $k)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>{{ $k->kode_kriteria }}</td>
                                <td>{{ $k->nama_kriteria }}</td>
                                <td>
                                    @if($k->jenis_kriteria == 'benefit')
                                        <span class="badge bg-success">Benefit</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Cost</span>
                                    @endif
                                </td>
                                <td class="text-center">{{ number_format($k->bobot, 2) }}</td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-warning me-1" 
                                        onclick="editKriteria(
                                            '{{ $k->id }}',
                                            '{{ $k->kode_kriteria }}',
                                            '{{ $k->nama_kriteria }}',
                                            '{{ $k->jenis_kriteria }}',
                                            '{{ $k->bobot }}'
                                        )"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editKriteriaModal">
                                    <i class="bi bi-pencil"></i> Edit
                                    </button>
                                    <button class="btn btn-sm btn-danger" 
                                            onclick="hapusKriteria({{ $k->id }}, '{{ $k->kode_kriteria }}', '{{ $k->nama_kriteria }}')"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#hapusKriteriaModal">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Tidak ada data kriteria
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL TAMBAH KRITERIA -->
    <div class="modal fade" id="tambahKriteriaModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Tambah Kriteria Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="/kriteria" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Kode Kriteria <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="kode_kriteria" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Kriteria <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nama_kriteria" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jenis Kriteria <span class="text-danger">*</span></label>
                            <select class="form-control" name="jenis_kriteria" required>
                                <option value="">Pilih</option>
                                <option value="benefit">Benefit</option>
                                <option value="cost">Cost</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Bobot Kriteria <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control" name="bobot" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL EDIT KRITERIA -->
<div class="modal fade" id="editKriteriaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">Edit Kriteria</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEditKriteria" method="POST">
    @csrf
    <div class="modal-body">
        <input type="hidden" id="edit_id" name="id">
        
        <div class="mb-3">
            <label>Kode Kriteria</label>
            <input type="text" class="form-control" id="edit_kode" readonly>
        </div>
        
        <div class="mb-3">
            <label>Nama Kriteria <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="edit_nama" name="nama_kriteria" required>
        </div>
        
        <div class="mb-3">
            <label>Jenis Kriteria <span class="text-danger">*</span></label>
            <select class="form-control" id="edit_jenis" name="jenis_kriteria" required>
                <option value="benefit">Benefit</option>
                <option value="cost">Cost</option>
            </select>
        </div>
        
        <div class="mb-3">
            <label>Bobot <span class="text-danger">*</span></label>
            <input type="number" step="0.01" class="form-control" id="edit_bobot" name="bobot" required>
        </div>
    </div>
    <form id="formEditKriteria" method="POST" action="">
    @csrf
    @method('PUT')  <!-- Tambahkan ini -->
    <div class="modal-body">
        <input type="hidden" id="edit_id" name="id">
        <!-- ... field lainnya ... -->
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-warning">Update</button>
    </div>
</form>
</form>
        </div>
    </div>
</div>
    <!-- MODAL HAPUS KRITERIA -->
    <div class="modal fade" id="hapusKriteriaModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <p>Apakah Anda yakin ingin menghapus kriteria?</p>
                    <p class="fw-bold" id="hapus_kode"></p>
                    <p class="fw-bold" id="hapus_nama"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form id="formHapusKriteria" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

<script>
// Fungsi Edit - langsung isi modal tanpa AJAX
function editKriteria(id, kode, nama, jenis, bobot) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_kode').value = kode;
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_jenis').value = jenis;
    document.getElementById('edit_bobot').value = bobot;
    
    // Set action ke rute yang benar (misal: /kriteria/{id})
    document.getElementById('formEditKriteria').action = '/kriteria/' + id;
    
    // Debug opsional
    console.log('Action set to: /kriteria/' + id);
}
// Fungsi Hapus
function hapusKriteria(id, kode, nama) {
    document.getElementById('hapus_kode').innerText = kode;
    document.getElementById('hapus_nama').innerText = nama;
    document.getElementById('formHapusKriteria').action = '/kriteria/' + id;
}

// Fungsi Search
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchKriteria');
    
    function filterTable() {
        const value = searchInput.value.toLowerCase();
        const rows = document.querySelectorAll('#kriteriaTable tbody tr');
        
        rows.forEach(row => {
            if (row.cells.length > 1) {
                const kode = row.cells[1]?.innerText.toLowerCase() || '';
                const nama = row.cells[2]?.innerText.toLowerCase() || '';
                
                if (kode.includes(value) || nama.includes(value)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        });
    }
    
    if (searchInput) {
        searchInput.addEventListener('keyup', filterTable);
    }
});

</script>

