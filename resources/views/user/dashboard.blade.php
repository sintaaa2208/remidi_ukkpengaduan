@extends('layouts.app')

@section('title', 'Dashboard Pengguna - Aplikasi Pengaduan Sarana Sekolah')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h2><i class="fas fa-home"></i> Dashboard Pengguna</h2>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h5>Selamat datang, {{ Auth::user()->name }}!</h5>
        <p class="mb-0">Anda masuk sebagai pengguna biasa. Halaman admin dan halaman pengguna sekarang dipisahkan.</p>
        <div class="mt-4">
            <a href="{{ route('user.aspirasi.create') }}" class="btn btn-success">
                <i class="fas fa-plus-circle"></i> Buat Aspirasi Baru
            </a>
        </div>
    </div>
</div>
@endsection
