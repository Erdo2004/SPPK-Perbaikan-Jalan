<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Laporan - SPK PUPR</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        :root {
            --pupr-blue: #005BBB;
            --pupr-yellow: #FFD500;
            --pupr-dark-blue: #004299;
            --pupr-light-blue: #E6F0FF;
            --gray-50: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-600: #475569;
            --gray-800: #1e293b;
            --pupr-navy: #0e1c4f;
            --gradient-primary: linear-gradient(135deg, #005BBB 0%, #0a2472 100%);
        }
        
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, var(--pupr-light-blue) 0%, #ffffff 100%);
            min-height: 100vh;
            padding-top: 90px; /* untuk navbar fixed */
        }

        /* Navbar Modern (salin dari layout 1) */
        .navbar-modern {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05);
            padding: 15px 0;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            border-bottom: 1px solid rgba(0, 91, 187, 0.1);
            transition: all 0.3s ease;
        }

        .navbar-modern.scrolled {
            padding: 10px 0;
            background: rgba(255, 255, 255, 0.98);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            background: white;
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 30px rgba(0, 91, 187, 0.15);
            border: 2px solid var(--pupr-yellow);
        }

        .brand-logo img {
            height: 40px;
            width: auto;
        }

        .brand-text {
            font-weight: 800;
            font-size: 1.3rem;
            color: var(--pupr-navy);
            letter-spacing: -0.5px;
            line-height: 1.2;
        }

        .brand-text small {
            font-size: 0.7rem;
            font-weight: 500;
            color: #64748b;
            display: block;
            letter-spacing: 0.5px;
        }

        .navbar-nav {
            gap: 5px;
        }

        .nav-item .nav-link {
            color: #46576f;
            font-weight: 600;
            padding: 10px 18px;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .nav-item .nav-link i {
            margin-right: 8px;
            font-size: 1.1rem;
            color: var(--pupr-blue);
            transition: all 0.3s ease;
        }

        .nav-item .nav-link:hover {
            background: var(--pupr-light-blue);
            color: var(--pupr-blue);
            transform: translateY(-2px);
        }

        .nav-item .nav-link:hover i {
            transform: scale(1.1);
        }

        .nav-item .nav-link.active {
            background: var(--gradient-primary);
            color: white;
            box-shadow: 0 10px 30px rgba(0, 91, 187, 0.15);
        }

        .nav-item .nav-link.active i {
            color: white;
        }

        /* User Profile Button */
        .user-profile-btn {
            background: linear-gradient(135deg, #f8fafc, #f1f5f9);
            border: 1px solid rgba(0, 91, 187, 0.1);
            border-radius: 100px;
            padding: 8px 20px 8px 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
        }

        .user-profile-btn:hover {
            background: white;
            border-color: var(--pupr-blue);
            box-shadow: 0 10px 25px rgba(0, 91, 187, 0.15);
            transform: translateY(-2px);
        }

        .user-avatar-mini {
            width: 32px;
            height: 32px;
            background: var(--gradient-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 0.9rem;
            box-shadow: 0 4px 10px rgba(0, 91, 187, 0.3);
        }

        .user-name {
            font-weight: 700;
            color: #1e293b;
            font-size: 0.95rem;
        }

        .user-name i {
            color: var(--pupr-blue);
            font-size: 0.8rem;
            margin-left: 5px;
            opacity: 0.7;
        }

        .profile-dropdown {
            border: none;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            padding: 10px;
            min-width: 200px;
            margin-top: 15px !important;
            border: 1px solid rgba(59, 113, 171, 0.1);
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
        }

        .profile-dropdown .dropdown-item {
            padding: 12px 20px;
            border-radius: 12px;
            font-weight: 600;
            color: #dc3545;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-dropdown .dropdown-item i {
            font-size: 1.2rem;
            color: #dc3545;
        }

        .profile-dropdown .dropdown-item:hover {
            background: linear-gradient(135deg, #fee, #ffe5e5);
            color: #b91c1c;
            transform: translateX(5px);
        }

        .profile-dropdown .dropdown-item:hover i {
            transform: scale(1.1);
        }

        /* Konten form */
        .form-container {
            max-width: 800px;
            margin: 2rem auto;
        }

        .form-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 91, 187, 0.1);
            border: 1px solid var(--gray-200);
            overflow: hidden;
        }

        .form-header {
           background: linear-gradient(135deg, #6a7f94 0%, #2b3b49 100%);
            color: rgb(254, 243, 243);
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }

        .form-header::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(230, 42, 42, 0.1) 0%, transparent 70%);
        }

        .header-content {
            position: relative;
            z-index: 2;
        }

        .form-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .form-subtitle {
            opacity: 0.9;
            margin-bottom: 0;
        }

        .user-badge {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-body {
            padding: 2.5rem;
        }

        .form-section {
            margin-bottom: 2.5rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid var(--gray-200);
        }

        .form-section:last-of-type {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .section-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--pupr-blue);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .form-label {
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-label .required {
            color: #dc3545;
        }

        .form-control, .form-select {
            border: 2px solid var(--gray-200);
            border-radius: 12px;
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: white;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--pupr-blue);
            box-shadow: 0 0 0 0.2rem rgba(0, 91, 187, 0.1);
        }

        .input-group-text {
            background: var(--pupr-light-blue);
            border: 2px solid var(--gray-200);
            border-left: none;
            color: var(--pupr-blue);
            font-weight: 600;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--pupr-blue) 0%, var(--pupr-dark-blue) 100%);
            border: none;
            padding: 0.875rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 91, 187, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 91, 187, 0.4);
        }

        .btn-outline-secondary {
            border: 2px solid var(--gray-300);
            color: var(--gray-600);
            padding: 0.875rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-outline-secondary:hover {
            border-color: var(--gray-400);
            background: var(--gray-100);
            transform: translateY(-2px);
        }

        .info-card {
            background: var(--pupr-light-blue);
            border: 1px solid var(--pupr-blue);
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 1rem;
        }

        .info-card h6 {
            color: var(--pupr-blue);
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .info-card p {
            margin: 0;
            font-size: 0.9rem;
            color: var(--gray-600);
        }

        @media (max-width: 768px) {
            body {
                padding-top: 80px;
            }
            .form-body {
                padding: 1.5rem;
            }
            .form-header {
                padding: 1.5rem;
            }
            .form-title {
                font-size: 1.5rem;
            }
        }
        
    </style>
</head>
<body>
    <!-- Navbar Modern (sama dengan layout lain) -->
    <nav class="navbar-modern navbar navbar-expand-lg" id="mainNav">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <div class="brand-logo">
                    <img src="{{ asset('/image/logo-pupr.png') }}" alt="Logo PUPR">
                </div>
                <div class="brand-text">
                    SPK PUPR
                    <small>Kabupaten Manggarai</small>
                </div>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" 
                    style="border: none; box-shadow: none;">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">
                            <i class="bi bi-house-door"></i> Beranda
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('lapor.create') }}">
                            <i class="bi bi-pencil-square"></i> Buat Laporan
                        </a>
                    </li>
                    @auth
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('laporan.saya') }}">
                            <i class="bi bi-file-text"></i> Laporanku
                        </a>
                    </li>
                    @endauth
                </ul>
                
                @auth
                <div class="dropdown">
                    <div class="user-profile-btn" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="user-avatar-mini">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <span class="user-name">
                            {{ Auth::user()->name }} <i class="bi bi-chevron-down"></i>
                        </span>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end profile-dropdown">
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="bi bi-box-arrow-right"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
                @else
                <div class="d-flex gap-2">
                    <a href="{{ route('login') }}" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Login
                    </a>
                    <a href="{{ route('home') }}" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold" 
                       style="background: var(--gradient-primary); border: none;">
                        <i class="bi bi-house-door me-2"></i>Beranda
                    </a>
                </div>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container form-container">
        <div class="form-card">
            <!-- Header -->
            <div class="form-header">
                <div class="header-content">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h1 class="form-title">📝 Laporan Kerusakan Jalan</h1>
                            <p class="form-subtitle">Laporkan kerusakan jalan di wilayah Anda</p>
                        </div>
                        <span class="user-badge">
                            <i class="bi bi-person-circle"></i>
                            {{ Auth::user()->name ?? Auth::user()->nama ?? 'User' }} | {{ Auth::user()->desa ?? 'Desa' }}
                        </span>
                   </div>
                </div>
            </div>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Terjadi kesalahan:</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <!-- Form Body -->
            <div class="form-body">
                <form action="{{ route('KepalaDesa.laporan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Info User -->
                    <div class="info-card">
                        <h6><i class="bi bi-info-circle me-2"></i>Informasi Pelapor</h6>
                        <p class="mb-1"><strong>Nama:</strong> {{ Auth::user()->name ?? Auth::user()->nama ?? 'Tidak tersedia' }}</p>
                        <p class="mb-1"><strong>Email:</strong> {{ Auth::user()->email ?? 'Tidak tersedia' }}</p>
                        <p class="mb-1"><strong>Desa:</strong> {{ Auth::user()->desa ?? 'Wae Rana' }}</p>
                        <p class="mb-0"><strong>Role:</strong> {{ Auth::user()->role ?? 'Kepala Desa' }}</p>
                        <!-- Hidden input untuk user_id -->
                        <input type="hidden" name="user_id" value="{{ Auth::id() }}">
                    </div>

                    <!-- Data Jalan Section -->
                    <div class="form-section">
                        <h3 class="section-title">
                            <i class="bi bi-geo-alt"></i>
                            Data Jalan
                        </h3>
                        
                        <div class="row g-3">
                            <select name="ruas_jalan_id" 
        id="ruas_jalan_id" 
        class="form-select text-dark" 
        required>
    <option value="">-- Pilih Ruas Jalan --</option>

    @foreach($ruasJalan as $jalan)
        <option value="{{ $jalan->id }}">
            {{ $jalan->Nama_Ruas }}
        </option>
    @endforeach
</select>

                            <div class="col-md-6">
                                <label for="panjang" class="form-label">
                                    <i class="bi bi-arrows-expand"></i>
                                    Panjang Kerusakan (meter)
                                    <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="number" name="panjang" id="panjang" class="form-control" placeholder="0" min="1" max="10000" step="0.1" required>
                                    <span class="input-group-text">meter</span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="lhr" class="form-label">
                                    <i class="bi bi-car-front"></i>
                                    LHR (Lalu Lintas Harian Rata-rata)
                                    <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="number" name="lhr" id="lhr" class="form-control" placeholder="0" min="1" max="100000" required>
                                    <span class="input-group-text">kendaraan/hari</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Jenis Kerusakan Section -->
                    <div class="form-section">
                        <h3 class="section-title">
                            <i class="bi bi-tools"></i>
                            Jenis Kerusakan
                        </h3>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="jenis_kerusakan" class="form-label">
                                    <i class="bi bi-exclamation-triangle"></i>
                                    Tingkat Kerusakan
                                    <span class="required">*</span>
                                </label>
                                <select name="jenis_kerusakan" id="jenis_kerusakan" class="form-select" required onchange="updateStatusBadge()">
                                    <option value="">-- Pilih Tingkat Kerusakan --</option>
                                    <option value="sedang">Sedang</option>
                                    <option value="rusak">Rusak</option>
                                    <option value="rusak_parah">Rusak Parah</option>
                                </select>
                                <div id="statusBadge" class="mt-2" style="display: none;"></div>
                            </div>

                            <div class="col-md-6">
                                <label for="jenis_perkerasan" class="form-label">
                                    <i class="bi bi-palette"></i>
                                    Jenis Perkerasan
                                    <span class="required">*</span>
                                </label>
                                <select name="jenis_perkerasan" id="jenis_perkerasan" class="form-select" required>
                                    <option value="">-- Pilih Jenis Perkerasan --</option>
                                    <option value="hotmix">Hotmix</option>
                                    <option value="lapen">Lapen (Makadam)</option>
                                    <option value="beton">Beton</option>
                                    <option value="kerikil">Kerikil</option>
                                    <option value="tanah">Tanah/Belum Tembus</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Detail Tambahan Section -->
                    <div class="form-section">
                        <h3 class="section-title">
                            <i class="bi bi-card-text"></i>
                            Informasi Tambahan
                        </h3>
                        
                        <div class="mb-4">
                            <label for="deskripsi" class="form-label">
                                <i class="bi bi-chat-left-text"></i>
                                Deskripsi Kerusakan
                                <span class="required">*</span>
                            </label>
                            <textarea name="deskripsi" id="deskripsi" rows="4" class="form-control" placeholder="Jelaskan secara detail kondisi kerusakan jalan, lokasi tepatnya, dampak terhadap lalu lintas, dan informasi lain yang relevan..." required></textarea>
                            <div class="form-text">Panjang deskripsi minimal 30 karakter</div>
                        </div>

                        <div class="mb-3">
                            <label for="foto" class="form-label">
                                <i class="bi bi-camera"></i>
                                Foto Dokumentasi (Opsional)
                            </label>
                            <input type="file" name="foto" id="foto" class="form-control" accept="image/*">
                            <div class="form-text">Format: JPG, PNG, JPEG (Maks. 5MB)</div>
                        </div>

                        <div class="mb-3">
                            <label for="koordinat" class="form-label">
                                <i class="bi bi-geo"></i>
                                Koordinat GPS (Opsional)
                            </label>
                            <input type="text" name="koordinat" id="koordinat" class="form-control" placeholder="Contoh: -8.620000, 120.450000">
                            <div class="form-text">Koordinat latitude,longitude (gunakan aplikasi maps untuk mendapatkan koordinat)</div>
                        </div>
                    </div>

                    <!-- Preview Section -->
                    <div class="form-section">
                        <h3 class="section-title">
                            <i class="bi bi-eye"></i>
                            Preview Laporan
                        </h3>
                        
                        <div class="alert alert-info">
                            <h6 class="alert-heading">Ringkasan Laporan Anda:</h6>
                            <div id="previewContent" class="mt-2">
                                <p class="mb-1"><strong>Nama Jalan:</strong> <span id="previewNamaJalan">-</span></p>
                                <p class="mb-1"><strong>Panjang Kerusakan:</strong> <span id="previewPanjang">-</span> meter</p>
                                <p class="mb-1"><strong>LHR:</strong> <span id="previewLHR">-</span> kendaraan/hari</p>
                                <p class="mb-1"><strong>Tingkat Kerusakan:</strong> <span id="previewKerusakan">-</span></p>
                                <p class="mb-1"><strong>Jenis Perkerasan:</strong> <span id="previewPerkerasan">-</span></p>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between align-items-center pt-3">
                       <!-- Tombol Batal -->
                        <a href="{{ route('lapor.create') }}" 
                        class="btn btn-outline-danger px-4 rounded-pill shadow-sm">
                            <i class="bi bi-x-circle me-2"></i>
                            Batal
                        </a>

                        <!-- Tombol Submit -->
                        <button type="submit" class="btn btn-primary px-4 rounded-pill shadow-sm">
                            <i class="bi bi-check-circle me-2"></i>
                            Kirim Laporan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const nav = document.getElementById('mainNav');
            if (window.scrollY > 50) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });

        // Update status badge based on damage level
        function updateStatusBadge() {
            const select = document.getElementById('jenis_kerusakan');
            const badgeContainer = document.getElementById('statusBadge');
            const value = select.value;
            
            if (value) {
                let badgeClass, badgeText;
                
                switch(value) {
                    case 'sedang':
                        badgeClass = 'status-sedang';
                        badgeText = '🟡 Kerusakan Sedang - Perlu perbaikan rutin';
                        break;
                    case 'rusak':
                        badgeClass = 'status-rusak';
                        badgeText = '🟠 Kerusakan Berat - Perlu perbaikan segera';
                        break;
                    case 'rusak_parah':
                        badgeClass = 'status-rusak-parah';
                        badgeText = '🔴 Rusak Parah - Berbahaya untuk dilalui';
                        break;
                }
                
                badgeContainer.innerHTML = `<span class="status-badge ${badgeClass}">${badgeText}</span>`;
                badgeContainer.style.display = 'block';
            } else {
                badgeContainer.style.display = 'none';
            }
            
            updatePreview();
        }

        // Real-time preview update
        function updatePreview() {
            const ruasJalanSelect = document.getElementById('ruas_jalan_id');

            document.getElementById('previewNamaJalan').textContent =
                ruasJalanSelect.options[ruasJalanSelect.selectedIndex]?.text || '-';
            
            document.getElementById('previewPanjang').textContent = 
                document.getElementById('panjang').value || '-';
            
            document.getElementById('previewLHR').textContent = 
                document.getElementById('lhr').value || '-';
            
            const kerusakanSelect = document.getElementById('jenis_kerusakan');
            document.getElementById('previewKerusakan').textContent = 
                kerusakanSelect.options[kerusakanSelect.selectedIndex].text || '-';
            
            const perkerasanSelect = document.getElementById('jenis_perkerasan');
            document.getElementById('previewPerkerasan').textContent = 
                perkerasanSelect.options[perkerasanSelect.selectedIndex].text || '-';
        }

        // Add event listeners for real-time preview
        document.getElementById('ruas_jalan_id').addEventListener('change', updatePreview);
        document.getElementById('panjang').addEventListener('input', updatePreview);
        document.getElementById('lhr').addEventListener('input', updatePreview);
        document.getElementById('jenis_kerusakan').addEventListener('change', updatePreview);
        document.getElementById('jenis_perkerasan').addEventListener('change', updatePreview);

        // Real-time character count for description
        document.getElementById('deskripsi').addEventListener('input', function() {
            const count = this.value.length;
            const minLength = 30;
            const formText = this.parentElement.querySelector('.form-text');
            
            if (count < minLength) {
                formText.innerHTML = `Panjang deskripsi: ${count}/30 karakter (minimal ${minLength} karakter)`;
                formText.className = 'form-text text-danger';
            } else {
                formText.innerHTML = `Panjang deskripsi: ${count} karakter ✓`;
                formText.className = 'form-text text-success';
            }
            
            updatePreview();
        });

        // Initialize preview
        updatePreview();

        $(document).ready(function() {
    $('#ruas_jalan_id').select2({
        placeholder: 'Ketik nama jalan...',
        allowClear: true,
        width: '100%'
    });
});
    </script>
    
</body>
</html>