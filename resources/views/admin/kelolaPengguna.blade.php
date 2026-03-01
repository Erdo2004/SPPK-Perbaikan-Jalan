@extends('layouts.app')

@section('title', 'Kelola Pengguna')
@section('page-title', 'Kelola Pengguna')

@section('content')
<!-- ALERT SUCCESS & ERROR -->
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

<!-- HEADER & TOMBOL TAMBAH -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p class="text-muted mb-0">Kelola data pengguna sistem</p>
    </div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahPenggunaModal">
        <i class="bi bi-plus-circle me-2"></i>Tambah Pengguna
    </button>
</div>

<!-- STATISTIK -->
<div class="row mb-4 g-3">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="rounded-circle bg-primary bg-opacity-10 p-3 me-3">
                    <i class="bi bi-people-fill text-primary fs-3"></i>
                </div>
                <div>
                    <span class="text-muted small">TOTAL PENGGUNA</span>
                    <h3 class="mb-0 fw-bold">{{ $pengguna->count() }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="rounded-circle bg-success bg-opacity-10 p-3 me-3">
                    <i class="bi bi-shield-lock-fill text-success fs-3"></i>
                </div>
                <div>
                    <span class="text-muted small">ADMIN</span>
                    <h3 class="mb-0 fw-bold">{{ $pengguna->where('role', 'admin')->count() }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="rounded-circle bg-info bg-opacity-10 p-3 me-3">
                    <i class="bi bi-house-door-fill text-info fs-3"></i>
                </div>
                <div>
                    <span class="text-muted small">KEPALA DESA</span>
                    <h3 class="mb-0 fw-bold">{{ $pengguna->where('role', 'kepala_desa')->count() }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- TABEL PENGGUNA -->
<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">Daftar Pengguna</h5>
            <div class="input-group input-group-sm" style="width: 250px;">
                <input type="text" class="form-control" id="searchInput" placeholder="Cari pengguna...">
                <button class="btn btn-outline-secondary" type="button" id="searchButton">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </div>
    </div>
    
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="penggunaTable">
                <thead class="bg-light">
                    <tr>
                        <th class="text-center">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Desa</th>
                        <th>Status</th>
                        <th>Telepon</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengguna as $index => $user)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2" 
                                     style="width: 35px; height: 35px; background-color: #{{ substr(md5($user->name), 0, 6) }} !important;">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <span class="fw-semibold">{{ $user->name }}</span>
                            </div>
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @php
                                $roleClass = $user->role == 'admin' ? 'bg-danger' : ($user->role == 'kepala_desa' ? 'bg-success' : 'bg-secondary');
                                $roleText = $user->role == 'admin' ? 'Admin' : ($user->role == 'kepala_desa' ? 'Kepala Desa' : 'User');
                            @endphp
                            <span class="badge {{ $roleClass }} px-3 py-2">{{ $roleText }}</span>
                        </td>
                        <td>{{ $user->desa ?? '-' }}</td>
                     <td>
                @php
                    $lastActivity = $user->last_activity;
                    $isOnline = $lastActivity && \Carbon\Carbon::parse($lastActivity)->gt(now()->subMinutes(5));
                @endphp
                @if($isOnline)
                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                        <i class="bi bi-circle-fill me-1" style="font-size: 0.6rem;"></i> Online
                    </span>
                @else
                    <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2">
                        <i class="bi bi-circle me-1" style="font-size: 0.6rem;"></i> Offline
                    </span>
                @endif
</td>
                        <td>{{ $user->telepon ?? '-' }}</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <!-- DETAIL -->
                                <button type="button" class="btn btn-sm btn-outline-info" onclick="detailPengguna({{ $user->id }})" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </button>
                                
                                <!-- EDIT -->
                                <button type="button" class="btn btn-sm btn-outline-warning" onclick="editPengguna({{ $user->id }})" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                
                                <!-- HAPUS -->
                                @if($user->id != auth()->id() && !$isOnline)
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="hapusPengguna({{ $user->id }}, '{{ $user->name }}')" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                            <p class="mb-0">Tidak ada data pengguna</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white py-3">
        <small class="text-muted" id="tableInfo">Total {{ $pengguna->count() }} pengguna</small>
    </div>
</div>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="tambahPenggunaModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Tambah Pengguna</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ url('/pengguna/tambah') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Password <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" name="password" required>
                            <small class="text-muted">Minimal 6 karakter</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Telepon</label>
                            <input type="text" class="form-control" name="telepon">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Role <span class="text-danger">*</span></label>
                            <select class="form-control" name="role" required>
                                <option value="">Pilih</option>
                                <option value="admin">Admin</option>
                                <option value="kepala_desa">Kepala Desa</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Desa</label>
                            <input type="text" class="form-control" name="desa">
                            <small class="text-muted">Khusus Kepala Desa</small>
                        </div>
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

<!-- MODAL EDIT -->
<div class="modal fade" id="editPenggunaModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title"><i class="bi bi-pencil me-2"></i>Edit Pengguna</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditPengguna" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <input type="hidden" id="edit_id" name="id">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="edit_name" name="name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" id="edit_email" name="email" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Password (kosongkan jika tidak diubah)</label>
                            <input type="password" class="form-control" id="edit_password" name="password">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Telepon</label>
                            <input type="text" class="form-control" id="edit_telepon" name="telepon">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Role</label>
                            <select class="form-control" id="edit_role" name="role" required>
                                <option value="admin">Admin</option>
                                <option value="kepala_desa">Kepala Desa</option>
                                <option value="user">User</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Desa</label>
                            <input type="text" class="form-control" id="edit_desa" name="desa">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select class="form-control" id="edit_status" name="status" required>
                                <option value="Aktif">Aktif</option>
                                <option value="Tidak Aktif">Tidak Aktif</option>
                            </select>
                        </div>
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

<!-- MODAL HAPUS -->
<div class="modal fade" id="hapusPenggunaModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="bi bi-exclamation-triangle me-2"></i>Konfirmasi Hapus</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="bi bi-person-x text-danger fs-1 mb-3 d-block"></i>
                <p class="mb-2">Yakin ingin menghapus pengguna:</p>
                <p class="fw-bold fs-5 mb-2" id="hapus_nama">-</p>
                <p class="text-muted small">Data tidak bisa dikembalikan!</p>
            </div>
            <div class="modal-footer justify-content-center border-0 pt-0">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
                <form id="formHapusPengguna" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger px-4">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- MODAL DETAIL -->
<div class="modal fade" id="detailPenggunaModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title"><i class="bi bi-person-badge me-2"></i>Detail Pengguna</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3" 
                         style="width: 80px; height: 80px; font-size: 32px;">
                        <span id="detail_avatar">A</span>
                    </div>
                    <h5 id="detail_nama_lengkap" class="mb-1">-</h5>
                    <p class="text-muted mb-0" id="detail_email">-</p>
                </div>
                
                <div class="bg-light p-3 rounded">
                    <div class="row mb-2">
                        <div class="col-4 text-muted">Role</div>
                        <div class="col-8" id="detail_role_badge"></div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 text-muted">Desa</div>
                        <div class="col-8" id="detail_desa">-</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 text-muted">Status</div>
                        <div class="col-8" id="detail_status_badge"></div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 text-muted">Telepon</div>
                        <div class="col-8" id="detail_telepon">-</div>
                    </div>
                    <!-- TAMBAHKAN INI - FIELD PASSWORD -->
                    <div class="row mb-2">
                        <div class="col-4 text-muted">Password</div>
                        <div class="col-8">
                            <div class="d-flex align-items-center">
                                <span class="password-hash me-2" id="detail_password_hash">-</span>
                                <button class="btn btn-sm btn-link p-0 me-1" onclick="togglePasswordVisibility()" title="Tampilkan/Sembunyikan">
                                    <i class="bi bi-eye" id="togglePasswordIcon"></i>
                                </button>
                                
                            </div>
                            <small class="text-muted d-block mt-1">Hash password (encrypted)</small>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 text-muted">Terdaftar</div>
                        <div class="col-8" id="detail_terdaftar">-</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<!-- JAVASCRIPT -->
<script>
// Variabel global untuk menyimpan password hash
let currentPasswordHash = '';

// FUNGSI DETAIL
function detailPengguna(id) {
    fetch('/pengguna/' + id)
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const user = data.data;
            
            // Simpan password hash
            currentPasswordHash = user.password || '';
            
            document.getElementById('detail_avatar').textContent = user.name.charAt(0).toUpperCase();
            document.getElementById('detail_nama_lengkap').textContent = user.name;
            document.getElementById('detail_email').textContent = user.email;
            document.getElementById('detail_desa').textContent = user.desa || '-';
            document.getElementById('detail_telepon').textContent = user.telepon || '-';
            
            // Tampilkan password hash (disembunyikan sebagian)
            if (user.password) {
                // Tampilkan hanya 20 karakter pertama dan terakhir
                const hashLength = user.password.length;
                const visiblePart = user.password.substring(0, 15) + '...' + user.password.substring(hashLength - 15);
                document.getElementById('detail_password_hash').textContent = visiblePart;
                document.getElementById('detail_password_hash').setAttribute('data-full-hash', user.password);
            } else {
                document.getElementById('detail_password_hash').textContent = '-';
            }
            
            // Role badge
            let roleClass = user.role == 'admin' ? 'bg-danger' : (user.role == 'kepala_desa' ? 'bg-success' : 'bg-secondary');
            let roleText = user.role == 'admin' ? 'Admin' : (user.role == 'kepala_desa' ? 'Kepala Desa' : 'User');
            document.getElementById('detail_role_badge').innerHTML = `<span class="badge ${roleClass} px-3 py-2">${roleText}</span>`;
            
            // Status badge
            let statusClass = user.status == 'Aktif' ? 'bg-success' : 'bg-danger';
            document.getElementById('detail_status_badge').innerHTML = `<span class="badge ${statusClass} px-3 py-2">${user.status}</span>`;
            
            // Tanggal terdaftar
            if (user.created_at) {
                const date = new Date(user.created_at);
                document.getElementById('detail_terdaftar').textContent = date.toLocaleDateString('id-ID', {
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric'
                });
            }
            
            // Reset icon mata
            const eyeIcon = document.getElementById('togglePasswordIcon');
            if (eyeIcon) {
                eyeIcon.classList.remove('bi-eye-slash');
                eyeIcon.classList.add('bi-eye');
            }
            
            new bootstrap.Modal(document.getElementById('detailPenggunaModal')).show();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Gagal mengambil data pengguna');
    });
}

// FUNGSI TOGGLE PASSWORD (Tampilkan/Sembunyikan hash penuh)
function togglePasswordVisibility() {
    const passwordSpan = document.getElementById('detail_password_hash');
    const eyeIcon = document.getElementById('togglePasswordIcon');
    
    if (passwordSpan.classList.contains('showing')) {
        // Kembali ke tampilan terpotong
        const fullHash = passwordSpan.getAttribute('data-full-hash') || currentPasswordHash;
        if (fullHash) {
            const hashLength = fullHash.length;
            const visiblePart = fullHash.substring(0, 15) + '...' + fullHash.substring(hashLength - 15);
            passwordSpan.textContent = visiblePart;
        }
        passwordSpan.classList.remove('showing');
        eyeIcon.classList.remove('bi-eye-slash');
        eyeIcon.classList.add('bi-eye');
    } else {
        // Tampilkan hash penuh
        const fullHash = passwordSpan.getAttribute('data-full-hash') || currentPasswordHash;
        if (fullHash) {
            passwordSpan.textContent = fullHash;
        }
        passwordSpan.classList.add('showing');
        eyeIcon.classList.remove('bi-eye');
        eyeIcon.classList.add('bi-eye-slash');
    }
}

// FUNGSI COPY PASSWORD
function copyPassword() {
    const fullHash = document.getElementById('detail_password_hash').getAttribute('data-full-hash') || currentPasswordHash;
    
    if (!fullHash) {
        alert('Tidak ada password untuk disalin');
        return;
    }
    
    navigator.clipboard.writeText(fullHash).then(() => {
        // Tampilkan notifikasi sukses
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true
        });
        
        Toast.fire({
            icon: 'success',
            title: 'Password berhasil disalin'
        });
    }).catch(err => {
        console.error('Error copying password:', err);
        alert('Gagal menyalin password');
    });
}

// FUNGSI EDIT
function editPengguna(id) {
    fetch('/pengguna/' + id)
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const user = data.data;
            
            document.getElementById('edit_name').value = user.name;
            document.getElementById('edit_email').value = user.email;
            document.getElementById('edit_telepon').value = user.telepon || '';
            document.getElementById('edit_role').value = user.role;
            document.getElementById('edit_desa').value = user.desa || '';
            document.getElementById('edit_status').value = user.status;
            document.getElementById('edit_password').value = '';
            
            document.getElementById('formEditPengguna').action = '/pengguna/update/' + id;
            
            new bootstrap.Modal(document.getElementById('editPenggunaModal')).show();
        }
    });
}

// FUNGSI HAPUS
function hapusPengguna(id, nama) {
    document.getElementById('hapus_nama').textContent = nama;
    document.getElementById('formHapusPengguna').action = '/pengguna/hapus/' + id;
    new bootstrap.Modal(document.getElementById('hapusPenggunaModal')).show();
}

// FUNGSI SEARCH
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const value = this.value.toLowerCase();
            const rows = document.querySelectorAll('#penggunaTable tbody tr');
            let visible = 0;
            let total = 0;
            
            rows.forEach(row => {
                if (row.querySelector('td[colspan]')) return;
                total++;
                
                if (row.textContent.toLowerCase().includes(value)) {
                    row.style.display = '';
                    visible++;
                } else {
                    row.style.display = 'none';
                }
            });
            
            document.getElementById('tableInfo').textContent = `Menampilkan ${visible} dari ${total} pengguna`;
        });
    }
});
// Setelah dapat user, hitung online
let lastActivity = user.last_activity;
let isOnline = lastActivity && new Date(lastActivity) > new Date(Date.now() - 5*60000);
let onlineBadge = isOnline 
    ? '<span class="badge bg-success bg-opacity-10 text-success"><i class="bi bi-circle-fill me-1"></i>Online</span>' 
    : '<span class="badge bg-secondary bg-opacity-10 text-secondary"><i class="bi bi-circle me-1"></i>Offline</span>';
document.getElementById('detail_online_badge').innerHTML = onlineBadge;
</script>
@endsection