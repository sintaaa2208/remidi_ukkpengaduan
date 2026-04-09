@extends('layouts.auth')

@section('title', 'Login - Aplikasi Pengaduan Sarana Sekolah')

@section('content')
<div class="auth-header">
    <div class="icon">
        <i class="fas fa-bullhorn"></i>
    </div>
    <h1>Pengaduan Sarana Sekolah</h1>
    <p>Portal Admin</p>
</div>

@if(session('success'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
@endif

<form action="{{ route('login.post') }}" method="POST">
    @csrf
    
    <div class="mb-3">
        <label for="email" class="form-label">Email Sekolah</label>
        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="admin@sekolah.com" required>
        @error('email')
            <div class="invalid-feedback">
                <i class="fas fa-exclamation-circle"></i> {{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Masukkan password" required>
        @error('password')
            <div class="invalid-feedback">
                <i class="fas fa-exclamation-circle"></i> {{ $message }}
            </div>
        @enderror
    </div>

    <button type="submit" class="btn btn-auth">
        <i class="fas fa-sign-in-alt"></i> Login
    </button>
</form>

<div class="text-center">
    <p>Belum punya akun? <a href="{{ route('register') }}"><i class="fas fa-user-plus"></i> Daftar sekarang</a></p>
</div>

<div class="auth-footer">
    <p><i class="fas fa-copyright"></i> 2026 Aplikasi Pengaduan Sarana Sekolah</p>
</div>
@endsection
