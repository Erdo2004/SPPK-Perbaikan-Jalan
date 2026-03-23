@extends('layouts.login')

@section('content')
    <!-- Debug Info (akan tampil jika ada) -->
    @if(isset($columns))
        <div class="alert alert-info alert-sm py-1 px-2 mb-2" style="font-size: 11px;">
            <strong>Struktur Tabel:</strong> {{ implode(', ', $columns) }}
        </div>
    @endif

    @if(isset($sampleUser))
        <div class="alert alert-light alert-sm py-1 px-2 mb-2" style="font-size: 11px;">
            <strong>Contoh User:</strong> 
            {{ $sampleUser->email ?? 'N/A' }}
        </div>
    @endif

    <!-- Tampilkan Error jika ada -->
    @if($errors->any())
        <div class="alert alert-danger alert-sm py-1 px-2 mb-2" style="font-size: 11px;">
            <i class="bi bi-exclamation-triangle me-1"></i>
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Tampilkan Success jika ada -->
    @if(session('success'))
        <div class="alert alert-success alert-sm py-1 px-2 mb-2" style="font-size: 11px;">
            <i class="bi bi-check-circle me-1"></i>
            {{ session('success') }}
        </div>
    @endif

    <!-- FORM LOGIN -->
    <form id="loginForm" action="{{ route('login.submit') }}" method="POST">
        @csrf
        
        <!-- Email Field -->
        <div class="form-group">
            <label class="form-label">
                <i class="bi bi-envelope-fill"></i>
                Email
            </label>
            <div class="input-group">
                <i class="bi bi-envelope-fill input-icon"></i>
                <input type="email" 
                       name="email" 
                       class="form-control @error('email') is-invalid @enderror" 
                       placeholder="nama@email.com" 
                       value="{{ old('email') }}"
                       required 
                       autofocus>
            </div>
            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Password Field -->
        <div class="form-group">
            <label class="form-label">
                <i class="bi bi-lock-fill"></i>
                Password
            </label>
            <div class="input-group">
                <i class="bi bi-lock-fill input-icon"></i>
                <input type="password" 
                       name="password" 
                       class="form-control @error('password') is-invalid @enderror" 
                       placeholder="Masukkan password" 
                       required>
            </div>
            @error('password')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" name="remember" id="remember">
                <label class="form-check-label" for="remember">
                    Ingat saya
                </label>
            </div>
            @if(Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="forgot-link">
                    Lupa Password?
                </a>
            @endif
        </div>
        
        <!-- Login Button dengan Spinner -->
        <button type="submit" class="btn-login w-100" id="loginButton">
            <span class="btn-text">Masuk ke Sistem</span>
            <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
        </button>
    </form>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('loginForm');
        const submitBtn = document.getElementById('loginButton');
        const btnText = submitBtn.querySelector('.btn-text');
        const spinner = submitBtn.querySelector('.spinner-border');
        
        // Auto-hide alerts after 5 seconds
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(alert => {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
        
        // Form submission handling
        form.addEventListener('submit', function(e) {
            const email = form.querySelector('input[name="email"]').value.trim();
            const password = form.querySelector('input[name="password"]').value;
            
            if (!email || !password) {
                e.preventDefault();
                alert('Harap isi email dan password');
                return;
            }
            
            // Email format validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                e.preventDefault();
                alert('Format email tidak valid');
                return;
            }
            
            // Tampilkan spinner dan nonaktifkan tombol
            btnText.textContent = 'Memproses...';
            spinner.classList.remove('d-none');
            submitBtn.disabled = true;
        });
        
        // Auto-focus on email field
        form.querySelector('input[name="email"]').focus();
    });
</script>
@endsection

