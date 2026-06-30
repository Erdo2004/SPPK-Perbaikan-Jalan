@extends('layouts.login')

@section('content')

    <!-- Error -->
    @if($errors->any())
        <div class="alert alert-danger alert-sm py-1 px-2 mb-2" style="font-size: 11px;">
            <i class="bi bi-exclamation-triangle me-1"></i>
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Success -->
    @if(session('success'))
        <div class="alert alert-success alert-sm py-1 px-2 mb-2" style="font-size: 11px;">
            <i class="bi bi-check-circle me-1"></i>
            {{ session('success') }}
        </div>
    @endif

    <!-- FORM RESET PASSWORD -->
    <form id="resetForm" method="POST" action="{{ route('password.update') }}">
        @csrf

        <!-- Token -->
        <input type="hidden" name="token" value="{{ $token }}">

        <!-- Email -->
        <div class="form-group">
            <label class="form-label">
                <i class="bi bi-envelope-fill"></i>
                Email
            </label>
            <div class="input-group">
                <i class="bi bi-envelope-fill input-icon"></i>
                <input type="email" 
                       name="email" 
                       class="form-control"
                       value="{{ $email ?? old('email') }}" 
                       required readonly>
            </div>
        </div>

        <!-- Password Baru -->
        <div class="form-group">
            <label class="form-label">
                <i class="bi bi-lock-fill"></i>
                Password Baru
            </label>
            <div class="input-group">
                <i class="bi bi-lock-fill input-icon"></i>
                <input type="password" 
                       name="password" 
                       class="form-control"
                       placeholder="Masukkan password baru"
                       required>
            </div>
        </div>

        <!-- Konfirmasi Password -->
        <div class="form-group">
            <label class="form-label">
                <i class="bi bi-lock-fill"></i>
                Konfirmasi Password
            </label>
            <div class="input-group">
                <i class="bi bi-lock-fill input-icon"></i>
                <input type="password" 
                       name="password_confirmation" 
                       class="form-control"
                       placeholder="Ulangi password"
                       required>
            </div>
        </div>

        <!-- Button -->
        <button type="submit" class="btn-login w-100" id="resetButton">
            <span class="btn-text">Reset Password</span>
            <span class="spinner-border spinner-border-sm d-none"></span>
        </button>

    </form>

@endsection


@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('resetForm');
    const btn = document.getElementById('resetButton');
    const text = btn.querySelector('.btn-text');
    const spinner = btn.querySelector('.spinner-border');

    form.addEventListener('submit', function(e) {
        const pass = form.querySelector('input[name="password"]').value;
        const confirm = form.querySelector('input[name="password_confirmation"]').value;

        if (pass !== confirm) {
            e.preventDefault();
            alert('Password tidak sama!');
            return;
        }

        text.textContent = 'Memproses...';
        spinner.classList.remove('d-none');
        btn.disabled = true;
    });

    // auto hide alert
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(el => {
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 500);
        });
    }, 5000);
});
</script>
@endsection