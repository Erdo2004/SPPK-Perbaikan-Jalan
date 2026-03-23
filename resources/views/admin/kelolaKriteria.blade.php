@extends('layouts.app')

@section('title', 'Kelola Data Kriteria dan Subkriteria')
@section('page-title', 'Kelola Data Kriteria & Subkriteria Perkerasan')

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

    <!-- Info Total Bobot Kriteria -->
    @if(isset($totalBobotKriteria))
    <div class="alert alert-info mb-4">
        <div class="d-flex align-items-center">
            <i class="bi bi-info-circle-fill me-3 fs-4"></i>
            <div>
                <strong>Total Bobot Kriteria:</strong> {{ number_format($totalBobotKriteria, 2) }}
                @if($totalBobotKriteria != 1)
                    <span class="text-warning ms-2">
                        <i class="bi bi-exclamation-triangle"></i> 
                        Total bobot harus 1.00 (Saat ini: {{ number_format($totalBobotKriteria, 2) }})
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
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#tambahKriteriaModal">
                <i class="bi bi-plus-circle me-2"></i>Tambah Kriteria
            </button>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle" id="kriteriaTable">
                <thead class="table-primary">
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">Kode</th>
                        <th>Nama Kriteria</th>
                        <th width="12%">Jenis</th>
                        <th width="10%">Bobot</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kriteriaData ?? [] as $index => $k)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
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
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            Tidak ada data kriteria
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Info Total Bobot Subkriteria -->
    @if(isset($totalBobotSub))
    <div class="alert alert-info mb-4">
        <div class="d-flex align-items-center">
            <i class="bi bi-info-circle-fill me-3 fs-4"></i>
            <div>
                <strong>Total Bobot Subkriteria:</strong> {{ number_format($totalBobotSub, 2) }}
                @if($totalBobotSub != 1)
                    <span class="text-warning ms-2">
                        <i class="bi bi-exclamation-triangle"></i> 
                        Total bobot harus 1.00 (Saat ini: {{ number_format($totalBobotSub, 2) }})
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

    <!-- Tabel SubKriteria Perkerasan -->
    <div class="card shadow-sm mb-5">
        <div class="card-header bg-light fw-bold d-flex justify-content-between align-items-center">
            <span>Daftar SubKriteria Perkerasan</span>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#tambahSubModal">
                <i class="bi bi-plus-circle me-2"></i>Tambah Subkriteria
            </button>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle" id="subKriteriaTable">
                <thead class="table-primary">
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">ID</th>
                        <th>Nama SubKriteria</th>
                        <th width="15%">Bobot</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subKriteriaData ?? [] as $index => $s)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $s->id }}</td>
                        <td>{{ $s->Kriteria }}</td>
                        <td class="text-center">{{ number_format($s->bobot, 2) }}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-warning me-1" 
                                onclick="editSubKriteria(
                                    '{{ $s->id }}',
                                    '{{ $s->Kriteria }}',
                                    '{{ $s->bobot }}'
                                )"
                                data-bs-toggle="modal" 
                                data-bs-target="#editSubModal">
                                <i class="bi bi-pencil"></i> Edit
                            </button>
                            <button class="btn btn-sm btn-danger" 
                                onclick="hapusSubKriteria({{ $s->id }}, '{{ $s->Kriteria }}')"
                                data-bs-toggle="modal" 
                                data-bs-target="#hapusSubModal">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            Tidak ada data subkriteria
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Info Total Bobot Subkriteria Kondisi -->
@if(isset($totalBobotKondisi))
<div class="alert alert-info mb-4">
    <div class="d-flex align-items-center">
        <i class="bi bi-info-circle-fill me-3 fs-4"></i>
        <div>
            <strong>Total Bobot Subkriteria Kondisi:</strong> {{ number_format($totalBobotKondisi, 2) }}
            @if($totalBobotKondisi != 1)
                <span class="text-warning ms-2">
                    <i class="bi bi-exclamation-triangle"></i> 
                    Total bobot harus 1.00 (Saat ini: {{ number_format($totalBobotKondisi, 2) }})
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

<!-- Tabel SubKriteria Kondisi -->
<div class="card shadow-sm mb-5">
    <div class="card-header bg-light fw-bold d-flex justify-content-between align-items-center">
        <span>Daftar SubKriteria Kondisi</span>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#tambahSubKondisiModal">
            <i class="bi bi-plus-circle me-2"></i>Tambah Subkriteria Kondisi
        </button>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped align-middle" id="subKriteriaKondisiTable">
            <thead class="table-primary">
                <tr>
                    <th width="5%">No</th>
                    <th width="15%">ID</th>
                    <th>Nama SubKriteria Kondisi</th>
                    <th width="15%">Bobot</th>
                    <th width="20%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subKriteriaKondisiData ?? [] as $index => $s)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $s->id }}</td>
                    <td>{{ $s->kriteria }}</td> <!-- kolom 'kriteria' di tabel kondisi -->
                    <td class="text-center">{{ number_format($s->bobot, 2) }}</td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-warning me-1" 
                            onclick="editSubKondisi(
                                '{{ $s->id }}',
                                '{{ $s->kriteria }}',
                                '{{ $s->bobot }}'
                            )"
                            data-bs-toggle="modal" 
                            data-bs-target="#editSubKondisiModal">
                            <i class="bi bi-pencil"></i> Edit
                        </button>
                        <button class="btn btn-sm btn-danger" 
                            onclick="hapusSubKondisi({{ $s->id }}, '{{ $s->kriteria }}')"
                            data-bs-toggle="modal" 
                            data-bs-target="#hapusSubKondisiModal">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                        Tidak ada data subkriteria kondisi
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
    <!-- ========== MODAL UNTUK KRITERIA ========== -->
    <!-- Modal Tambah Kriteria -->
    <div class="modal fade" id="tambahKriteriaModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Tambah Kriteria Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.kriteria.store') }}" method="POST">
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

    <!-- Modal Edit Kriteria -->
    <div class="modal fade" id="editKriteriaModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title">Edit Kriteria</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formEditKriteria" method="POST" action="">
                    @csrf
                    @method('PUT')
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
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Hapus Kriteria -->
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
                    <form id="formHapusKriteria" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- ========== MODAL UNTUK SUBKRITERIA ========== -->
    <!-- Modal Tambah Subkriteria -->
    <div class="modal fade" id="tambahSubModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Tambah Subkriteria Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.subkriteria_perkerasan.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Subkriteria <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="Kriteria" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Bobot <span class="text-danger">*</span></label>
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

    <!-- Modal Edit Subkriteria -->
    <div class="modal fade" id="editSubModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title">Edit Subkriteria</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formEditSub" method="POST" action="">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <input type="hidden" id="edit_sub_id" name="id">
                        <div class="mb-3">
                            <label>Nama Subkriteria <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_sub_kriteria" name="Kriteria" required>
                        </div>
                        <div class="mb-3">
                            <label>Bobot <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control" id="edit_sub_bobot" name="bobot" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Hapus Subkriteria -->
    <div class="modal fade" id="hapusSubModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <p>Apakah Anda yakin ingin menghapus subkriteria?</p>
                    <p class="fw-bold" id="hapus_sub_nama"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form id="formHapusSub" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- ========== MODAL UNTUK SUBKRITERIA KONDISI ========== -->
<!-- Modal Tambah Subkriteria Kondisi -->
<div class="modal fade" id="tambahSubKondisiModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Tambah Subkriteria Kondisi Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.subkriteria_kondisi.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Subkriteria Kondisi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="kriteria" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Bobot <span class="text-danger">*</span></label>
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

<!-- Modal Edit Subkriteria Kondisi -->
<div class="modal fade" id="editSubKondisiModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">Edit Subkriteria Kondisi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEditSubKondisi" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <input type="hidden" id="edit_sub_kondisi_id" name="id">
                    <div class="mb-3">
                        <label>Nama Subkriteria Kondisi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_sub_kondisi_kriteria" name="kriteria" required>
                    </div>
                    <div class="mb-3">
                        <label>Bobot <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" class="form-control" id="edit_sub_kondisi_bobot" name="bobot" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Hapus Subkriteria Kondisi -->
<div class="modal fade" id="hapusSubKondisiModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <p>Apakah Anda yakin ingin menghapus subkriteria kondisi?</p>
                <p class="fw-bold" id="hapus_sub_kondisi_nama"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="formHapusSubKondisi" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// ===== FUNGSI UNTUK KRITERIA =====
function editKriteria(id, kode, nama, jenis, bobot) {
    console.log('editKriteria dipanggil:', id, kode, nama, jenis, bobot);
    const form = document.getElementById('formEditKriteria');
    form.action = '/admin/kriteria/' + id;
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_kode').value = kode;
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_jenis').value = jenis;
    document.getElementById('edit_bobot').value = bobot;
}

function hapusKriteria(id, kode, nama) {
    document.getElementById('hapus_kode').innerText = kode;
    document.getElementById('hapus_nama').innerText = nama;
    document.getElementById('formHapusKriteria').action = '/admin/kriteria/' + id;
}

// Pencarian tabel kriteria
document.addEventListener('DOMContentLoaded', function() {
    const searchKriteria = document.getElementById('searchKriteria');
    if (searchKriteria) {
        searchKriteria.addEventListener('keyup', function() {
            const value = this.value.toLowerCase();
            const rows = document.querySelectorAll('#kriteriaTable tbody tr');
            rows.forEach(row => {
                const kode = row.cells[1]?.innerText.toLowerCase() || '';
                const nama = row.cells[2]?.innerText.toLowerCase() || '';
                row.style.display = (kode.includes(value) || nama.includes(value)) ? '' : 'none';
            });
        });
    }
});

// ===== FUNGSI UNTUK SUBKRITERIA =====
function editSubKriteria(id, kriteria, bobot) {
    console.log('editSubKriteria dipanggil:', id, kriteria, bobot);
    const form = document.getElementById('formEditSub');
    form.action = '/admin/subkriteria-perkerasan/' + id;
    document.getElementById('edit_sub_id').value = id;
    document.getElementById('edit_sub_kriteria').value = kriteria;
    document.getElementById('edit_sub_bobot').value = bobot;
}

function hapusSubKriteria(id, nama) {
    document.getElementById('hapus_sub_nama').innerText = nama;
    document.getElementById('formHapusSub').action = '/admin/subkriteria-perkerasan/' + id;
}

// Pencarian tabel subkriteria
document.addEventListener('DOMContentLoaded', function() {
    const searchSub = document.getElementById('searchSubKriteria');
    if (searchSub) {
        searchSub.addEventListener('keyup', function() {
            const value = this.value.toLowerCase();
            const rows = document.querySelectorAll('#subKriteriaTable tbody tr');
            rows.forEach(row => {
                const nama = row.cells[2]?.innerText.toLowerCase() || '';
                row.style.display = nama.includes(value) ? '' : 'none';
            });
        });
    }
});
// ===== FUNGSI UNTUK SUBKRITERIA KONDISI =====
function editSubKondisi(id, kriteria, bobot) {
    console.log('editSubKondisi dipanggil:', id, kriteria, bobot);
    const form = document.getElementById('formEditSubKondisi');
    form.action = '/admin/subkriteria-kondisi/' + id;
    document.getElementById('edit_sub_kondisi_id').value = id;
    document.getElementById('edit_sub_kondisi_kriteria').value = kriteria;
    document.getElementById('edit_sub_kondisi_bobot').value = bobot;
}

function hapusSubKondisi(id, nama) {
    document.getElementById('hapus_sub_kondisi_nama').innerText = nama;
    document.getElementById('formHapusSubKondisi').action = '/admin/subkriteria-kondisi/' + id;
}

// Pencarian tabel subkriteria kondisi
document.addEventListener('DOMContentLoaded', function() {
    const searchKondisi = document.getElementById('searchSubKondisi');
    if (searchKondisi) {
        searchKondisi.addEventListener('keyup', function() {
            const value = this.value.toLowerCase();
            const rows = document.querySelectorAll('#subKriteriaKondisiTable tbody tr');
            rows.forEach(row => {
                const nama = row.cells[2]?.innerText.toLowerCase() || '';
                row.style.display = nama.includes(value) ? '' : 'none';
            });
        });
    }
});
// Validasi total bobot (opsional, bisa dikembangkan untuk masing-masing tabel)
</script>
@endpush