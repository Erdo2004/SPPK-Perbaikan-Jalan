<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK Perbaikan Jalan - PUPR</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --pupr-blue: #98b2cd;
            --pupr-yellow: #c1af56;
            --pupr-dark-blue: #004299;
            --pupr-light-blue: #E6F0FF;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
        }
        
        .navbar-brand img {
            height: 40px;
        }
        
        .hero-section {
            background: linear-gradient(135deg, var(--pupr-blue) 0%, var(--pupr-dark-blue) 100%);
            color: rgb(5, 5, 6);
            padding: 100px 0;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0,0 L100,0 L100,100 Z" fill="rgba(255,255,255,0.1)"/></svg>');
            background-size: cover;
        }
        
        .section-title {
            position: relative;
            margin-bottom: 3rem;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--pupr-yellow);
            border-radius: 2px;
        }
        
        .feature-card {
            border: none;
            border-radius: 12px;
            transition: transform 0.3s, box-shadow 0.3s;
            overflow: hidden;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
        
        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: var(--pupr-blue);
        }
        
        .stats-section {
            background-color: var(--pupr-light-blue);
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            color: var(--pupr-blue);
        }
        
        .btn-pupr {
            background-color: var(--pupr-blue);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-pupr:hover {
            background-color: var(--pupr-dark-blue);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 91, 187, 0.3);
        }
        
        .btn-warning {
            background-color: var(--pupr-yellow);
            color: #333;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-warning:hover {
            background-color: #e6c100;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(255, 213, 0, 0.3);
        }
        
        .accordion-button:not(.collapsed) {
            background-color: var(--pupr-light-blue);
            color: var(--pupr-blue);
        }
        
        .accordion-button:focus {
            box-shadow: 0 0 0 0.25rem rgba(0, 91, 187, 0.25);
        }
        
        footer {
            background: linear-gradient(135deg, var(--pupr-dark-blue) 0%, #5177a6 100%);
            color: white;
        }
        
        .contact-info {
            background-color: var(--pupr-light-blue);
            border-radius: 10px;
            padding: 20px;
        }
        
        .map-container {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
/* Simple & Functional CTA Section */
.cta-section {
    background: linear-gradient(135deg, var(--pupr-blue) 0%, var(--pupr-dark-blue) 100%);
    color: white;
    padding: 80px 0;
    position: relative;
    text-align: center;
}

.cta-section::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: var(--pupr-yellow);
}

.cta-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 1rem;
    color: white;
}

.cta-subtitle {
    font-size: 1.2rem;
    margin-bottom: 2.5rem;
    opacity: 0.9;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
    line-height: 1.6;
}

.cta-btn {
    background: var(--pupr-yellow);
    color: #1a202c;
    border: none;
    padding: 15px 40px;
    border-radius: 8px;
    font-weight: 700;
    font-size: 1.1rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    display: inline-flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
}

.cta-btn:hover {
    background: #ffed4a;
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
    color: #1a202c;
}

.cta-btn:active {
    transform: translateY(-1px);
}

.cta-stats {
    display: flex;
    justify-content: center;
    gap: 3rem;
    margin-top: 3rem;
    flex-wrap: wrap;
}

.cta-stat {
    text-align: center;
}

.cta-stat-number {
    font-size: 2rem;
    font-weight: 700;
    color: var(--pupr-yellow);
    display: block;
}

.cta-stat-label {
    font-size: 0.9rem;
    opacity: 0.8;
    margin-top: 5px;
}

/* Responsive */
@media (max-width: 768px) {
    .cta-section {
        padding: 60px 0;
    }
    
    .cta-title {
        font-size: 2rem;
    }
    
    .cta-subtitle {
        font-size: 1.1rem;
        margin-bottom: 2rem;
    }
    
    .cta-btn {
        padding: 12px 30px;
        font-size: 1rem;
    }
    
    .cta-stats {
        gap: 2rem;
        margin-top: 2rem;
    }
    
    .cta-stat-number {
        font-size: 1.8rem;
    }
}

@media (max-width: 576px) {
    .cta-title {
        font-size: 1.8rem;
    }
    
    .cta-subtitle {
        font-size: 1rem;
    }
    
    .cta-stats {
        gap: 1.5rem;
    }
    
    .cta-stat-number {
        font-size: 1.6rem;
    }
}
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="{{ asset('/image/logo-pupr.png') }}" alt="Logo PUPR" class="me-2">
                <span class="fw-bold" style="color: var(--pupr-blue);">SPK Perbaikan Jalan</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#home">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Fitur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#stats">Statistik</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#registration">Pendaftaran</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-pupr ms-2" href="{{ route('login') }}">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="container position-relative">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-3">Sistem Pendukung Keputusan</h1>
                    <h2 class="h3 mb-4">Perbaikan Jalan</h2>
                    <p class="lead mb-4">
                        Platform digital untuk mendukung pengambilan keputusan dalam menentukan prioritas perbaikan jalan di Kabupaten Manggarai
                    </p>
                    <div class="d-flex flex-column flex-sm-row gap-3">
                        <a href="{{ route('login') }}" class="btn btn-warning btn-lg px-4">
                            <i class="fas fa-sign-in-alt me-2"></i>Login Sekarang
                        </a>
                        <a href="#features" class="btn btn-outline-light btn-lg px-4">
                            <i class="fas fa-info-circle me-2"></i>Pelajari Lebih Lanjut
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="https://images.unsplash.com/photo-1541888946425-d81bb19240f5?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80" 
                         alt="Infrastruktur Jalan" class="img-fluid rounded shadow-lg">
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title fw-bold">Fitur Unggulan</h2>
                <p class="text-muted">Solusi komprehensif untuk manajemen perbaikan jalan yang efisien dan transparan</p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="card feature-card h-100 text-center p-4">
                        <div class="card-body">
                            <div class="feature-icon">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <h5 class="card-title fw-bold">Pelaporan Digital</h5>
                            <p class="card-text text-muted">Kepala desa dapat melaporkan kerusakan jalan secara digital dengan mudah dan cepat.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card feature-card h-100 text-center p-4">
                        <div class="card-body">
                            <div class="feature-icon">
                                <i class="fas fa-chart-bar"></i>
                            </div>
                            <h5 class="card-title fw-bold">Analisis Prioritas</h5>
                            <p class="card-text text-muted">Sistem otomatis menentukan prioritas berdasarkan kriteria objektif dan terukur.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card feature-card h-100 text-center p-4">
                        <div class="card-body">
                            <div class="feature-icon">
                                <i class="fas fa-database"></i>
                            </div>
                            <h5 class="card-title fw-bold">Data Terpusat</h5>
                            <p class="card-text text-muted">Semua data laporan tersimpan secara terpusat dan terintegrasi.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card feature-card h-100 text-center p-4">
                        <div class="card-body">
                            <div class="feature-icon">
                                <i class="fas fa-bolt"></i>
                            </div>
                            <h5 class="card-title fw-bold">Proses Cepat</h5>
                            <p class="card-text text-muted">Mengurangi waktu pengambilan keputusan secara signifikan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section id="stats" class="py-5 stats-section">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-4 mb-4">
                    <h3 class="stat-number">50+</h3>
                    <p class="text-muted fw-medium">Desa Terdaftar</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h3 class="stat-number">200+</h3>
                    <p class="text-muted fw-medium">Laporan Diproses</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h3 class="stat-number">95%</h3>
                    <p class="text-muted fw-medium">Tingkat Kepuasan</p>
                </div>
            </div>
        </div>
    </section>

<!-- Simple & Functional CTA Section -->
<section class="cta-section">
    <div class="container">
        <h2 class="cta-title">Siap Memulai?</h2>
        <p class="cta-subtitle">
            Bergabung dengan sistem digital Dinas PUPR untuk mempercepat perbaikan jalan di daerah Anda
        </p>
        
        <a href="#registration" class="cta-btn">
            <i class="fas fa-user-plus"></i>
            Daftar Sekarang
        </a>

        <!-- Quick Stats -->
        <div class="cta-stats">
            <div class="cta-stat">
                <span class="cta-stat-number">50+</span>
                <span class="cta-stat-label">Desa Terdaftar</span>
            </div>
            <div class="cta-stat">
                <span class="cta-stat-number">200+</span>
                <span class="cta-stat-label">Laporan Diproses</span>
            </div>
            <div class="cta-stat">
                <span class="cta-stat-number">95%</span>
                <span class="cta-stat-label">Kepuasan</span>
            </div>
        </div>
    </div>
</section>

    <!-- Registration Section -->
    <section id="registration" class="py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <h2 class="text-center section-title mb-4">Cara Pendaftaran Akun</h2>
                    
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <ol class="list-group list-group-numbered border-0">
                                <li class="list-group-item border-0 d-flex align-items-start mb-3">
                                    <div class="ms-2 me-auto">
                                        <div class="fw-bold h5">Kunjungi Kantor Dinas PUPR Manggarai</div>
                                        <div class="contact-info mt-3">
                                            <div class="mb-3">
                                                <i class="fas fa-map-marker-alt me-2 text-primary"></i>
                                                <strong>Alamat:</strong>
                                                <div class="ms-4 mt-1 text-muted">
                                                    9FRG+W2C, Jl. Adi Sucipto, Tenda, Kec. Langke Rembong, Kabupaten Manggarai, Nusa Tenggara Tim.
                                                </div>
                                            </div>
                                            
                                            <div class="jam-operasional">
                                                <div class="accordion" id="accordionJam">
                                                    <div class="accordion-item border-0">
                                                        <h2 class="accordion-header">
                                                            <button class="accordion-button collapsed bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#jamBuka">
                                                                <i class="fas fa-clock me-2 text-primary"></i><strong>Jam Operasional</strong>
                                                            </button>
                                                        </h2>
                                                        <div id="jamBuka" class="accordion-collapse collapse" data-bs-parent="#accordionJam">
                                                            <div class="accordion-body bg-white">
                                                                <table class="table table-sm mb-2">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td class="fw-bold">Senin - Kamis</td>
                                                                            <td>08.00–16.00</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="fw-bold">Jumat</td>
                                                                            <td>08.00–16.00</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="fw-bold">Sabtu - Minggu</td>
                                                                            <td class="text-muted">Tutup</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li class="list-group-item border-0 d-flex align-items-start mb-3">
                                    <div class="ms-2 me-auto">
                                        <div class="fw-bold h5">Isi Formulir Pendaftaran</div>
                                        Isi formulir yang disediakan oleh petugas dengan data yang valid dan lengkap.
                                    </div>
                                </li>
                                <li class="list-group-item border-0 d-flex align-items-start mb-3">
                                    <div class="ms-2 me-auto">
                                        <div class="fw-bold h5">Tunggu Verifikasi</div>
                                        Data Anda akan diverifikasi oleh admin dalam 1-2 hari kerja.
                                    </div>
                                </li>
                                <li class="list-group-item border-0 d-flex align-items-start mb-3">
                                    <div class="ms-2 me-auto">
                                        <div class="fw-bold h5">Terima Akun</div>
                                        Anda akan mendapatkan username dan password melalui SMS/telepon setelah verifikasi selesai.
                                    </div>
                                </li>
                                <li class="list-group-item border-0 d-flex align-items-start">
                                    <div class="ms-2 me-auto">
                                        <div class="fw-bold h5">Login ke Sistem</div>
                                        Gunakan username dan password yang diberikan untuk login ke sistem SPK Perbaikan Jalan.
                                    </div>
                                </li>
                            </ol>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <div class="alert alert-info border-0 shadow-sm">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Informasi:</strong> Butuh bantuan? Hubungi admin di kantor desa atau telepon (021) 1234-5678
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <div class="d-flex align-items-center mb-3">
                        <img src="{{ asset('/image/logo-pupr.png') }}" alt="Logo PUPR" height="40" class="me-2">
                        <span class="fw-bold fs-5">SPK Perbaikan Jalan</span>
                    </div>
                    <p class="text-light">
                        Sistem Pendukung Keputusan untuk menentukan prioritas perbaikan jalan di Kabupaten Manggarai.
                    </p>
                </div>
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h5 class="fw-bold mb-3">Kontak</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            Dinas PUPR Kabupaten Manggarai
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-phone me-2"></i>
                            (021) 1234-5678
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-envelope me-2"></i>
                            info@pupr-manggarai.go.id
                        </li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h5 class="fw-bold mb-3">Tautan Cepat</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#home" class="text-light text-decoration-none">Beranda</a></li>
                        <li class="mb-2"><a href="#features" class="text-light text-decoration-none">Fitur</a></li>
                        <li class="mb-2"><a href="#registration" class="text-light text-decoration-none">Pendaftaran</a></li>
                        <li class="mb-2"><a href="{{ route('login') }}" class="text-light text-decoration-none">Login</a></li>
                    </ul>
                </div>
            </div>
            <hr class="my-4 bg-light">
            <div class="text-center">
                <p class="mb-0">© 2024 Sistem Pendukung Keputusan Perbaikan Jalan. Dinas PUPR Kabupaten Manggarai.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>