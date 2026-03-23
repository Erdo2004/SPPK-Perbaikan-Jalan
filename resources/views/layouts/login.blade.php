<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Login - SPK PUPR')</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --pupr-blue: #005BBB;
            --pupr-yellow: #FFD500;
            --pupr-dark-blue: #004299;
            --pupr-light-blue: #E6F0FF;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: 
                linear-gradient(135deg, rgba(0, 91, 187, 0.85) 0%, rgba(0, 66, 153, 0.85) 100%),
                url('https://images.unsplash.com/photo-1541888946425-d81bb19240f5?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-blend-mode: overlay;
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 15px;
            margin: 0;
        }

        .login-container {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
        }

        .login-card {
            background: rgb(255, 255, 255);
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
            width: 100%;
            max-width: 320px;
            padding: 20px;
            border: none;
            position: relative;
            animation: fadeInUp 0.3s ease-out;
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--pupr-blue), var(--pupr-yellow));
            border-radius: 12px 12px 0 0;
        }

        .logo-section {
            text-align: center;
            margin-bottom: 15px;
        }

        .logo-container {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
            padding: 8px 12px;
            background: rgba(0, 91, 187, 0.05);
            border-radius: 8px;
            border: 1px solid rgba(0, 91, 187, 0.1);
        }

        .logo-pupr {
            width: 30px;
            height: 30px;
            object-fit: contain;
        }

        .system-name {
            font-size: 14px;
            font-weight: 700;
            color: var(--pupr-blue);
            margin: 0;
            line-height: 1.2;
        }

        .system-desc {
            font-size: 11px;
            color: var(--pupr-dark-blue);
            margin: 0;
            font-weight: 500;
        }

        .welcome-text {
            text-align: center;
            margin-bottom: 20px;
        }

        .welcome-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--pupr-dark-blue);
            margin-bottom: 4px;
        }

        .welcome-subtitle {
            color: #666;
            font-size: 12px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-label {
            font-weight: 600;
            color: var(--pupr-dark-blue);
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 13px;
        }

        .form-label i {
            color: var(--pupr-blue);
            font-size: 14px;
        }

        .input-group {
            position: relative;
        }

        .form-control {
            border: 1.5px solid #ddd;
            border-radius: 8px;
            padding: 10px 12px 10px 35px;
            font-size: 14px;
            height: 40px;
            transition: all 0.2s;
            width: 100%;
        }

        .form-control:focus {
            border-color: var(--pupr-blue);
            box-shadow: 0 0 0 2px rgba(0, 91, 187, 0.1);
            outline: none;
        }

        .form-control.is-invalid {
            border-color: #dc3545;
        }

        .input-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--pupr-blue);
            font-size: 14px;
            z-index: 1;
        }

        .btn-login {
            background: linear-gradient(135deg, var(--pupr-blue), var(--pupr-dark-blue));
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            width: 100%;
            transition: all 0.2s;
            cursor: pointer;
            margin-top: 5px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-login:hover:not(:disabled) {
            background: linear-gradient(135deg, var(--pupr-dark-blue), var(--pupr-blue));
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 91, 187, 0.25);
        }

        .btn-login:active:not(:disabled) {
            transform: translateY(0);
        }

        .btn-login:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .footer {
            text-align: center;
            margin-top: 15px;
            padding-top: 12px;
            border-top: 1px solid #eee;
        }

        .footer-text {
            color: #777;
            font-size: 11px;
            margin: 0;
            line-height: 1.4;
        }

        /* Alert styles */
        .alert-sm {
            font-size: 11px;
            padding: 6px 10px;
            margin-bottom: 10px;
            border-radius: 6px;
        }

        .alert-info {
            background-color: var(--pupr-light-blue);
            border-color: var(--pupr-blue);
            color: var(--pupr-dark-blue);
        }

        /* Form check */
        .form-check-input:checked {
            background-color: var(--pupr-blue);
            border-color: var(--pupr-blue);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 10px;
            }
            
            .login-card {
                max-width: 300px;
                padding: 15px;
            }
            
            .logo-container {
                gap: 8px;
                padding: 6px 10px;
            }
            
            .logo-pupr {
                width: 25px;
                height: 25px;
            }
            
            .system-name {
                font-size: 13px;
            }
            
            .system-desc {
                font-size: 10px;
            }
            
            .welcome-title {
                font-size: 16px;
            }
            
            .form-control {
                height: 38px;
                padding: 8px 10px 8px 30px;
                font-size: 13px;
            }
            
            .btn-login {
                height: 40px;
                padding: 10px;
                font-size: 13px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <!-- Logo Section -->
            <div class="logo-section">
                <div class="logo-container">
                    <img src="{{ asset('/image/logo-pupr.png') }}" alt="Logo PUPR" class="logo-pupr" onerror="this.src='https://via.placeholder.com/30x30?text=PUPR'">
                    <div class="logo-text">
                        <h1 class="system-name">SPK PUPR</h1>
                        <p class="system-desc">Sistem Pendukung Keputusan</p>
                    </div>
                </div>
            </div>

            <!-- Welcome Text -->
            <div class="welcome-text">
                <h2 class="welcome-title">Selamat Datang</h2>
                <p class="welcome-subtitle">Masuk ke akun Anda untuk melanjutkan</p>
            </div>

            <!-- Content Section -->
            @yield('content')

            <!-- Footer Minimal -->
            <div class="footer">
                <p class="footer-text">
                    © 2024 Kementerian PUPR<br>
                    Kabupaten Manggarai
                </p>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    @yield('scripts')
</body>
</html>