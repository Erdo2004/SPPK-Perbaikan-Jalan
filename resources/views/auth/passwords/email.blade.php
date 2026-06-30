@extends('layouts.login')

@section('content')
<div class="card p-4">
    <h5 class="mb-3">Reset Password</h5>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="form-group mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">
            Kirim Link Reset
        </button>

        <!-- Tombol Kembali yang lebih menarik -->
        <div class="text-center mt-3">
            <a href="{{ route('login') }}" class="btn btn-outline-secondary w-100 d-flex align-items-center justify-content-center gap-2">
                <i class="bi bi-arrow-left-circle"></i>
                Kembali ke Login
            </a>
        </div>
    </form>
</div>
@endsection