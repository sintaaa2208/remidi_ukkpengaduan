@extends('layouts.auth')

@section('title', 'Register - Aplikasi Pengaduan Sarana Sekolah')

@section('content')
<div class="auth-header">
    <div class="icon">
        <i class="fas fa-user-plus"></i>
    </div>
    <h1>Daftar Akun Baru</h1>
    <p>Mulai gunakan aplikasi pengaduan sarana sekolah</p>
</div>

<form action="{{ route('register.post') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label for="name" class="form-label">Nama Lengkap</label>
        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
        @error('name')
            <div class="invalid-feedback">
                <i class="fas fa-exclamation-circle"></i> {{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="admin@sekolah.com" required>
        @error('email')
            <div class="invalid-feedback">
                <i class="fas fa-exclamation-circle"></i> {{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Minimal 8 karakter" required>
        @error('password')
            <div class="invalid-feedback">
                <i class="fas fa-exclamation-circle"></i> {{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password" required>
    </div>

    <button type="submit" class="btn btn-auth">
        <i class="fas fa-user-plus"></i> Daftar
    </button>
</form>

<div class="text-center">
    <p>Sudah punya akun? <a href="{{ route('login') }}"><i class="fas fa-sign-in-alt"></i> Masuk di sini</a></p>
</div>

<div class="auth-footer">
    <p><i class="fas fa-copyright"></i> 2026 Aplikasi Pengaduan Sarana Sekolah</p>
</div>
@endsection
