@extends('layouts.app')

@section('title', 'Profil Pengguna - Aplikasi Pengaduan Sarana Sekolah')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h2><i class="fas fa-user-circle"></i> Profil Pengguna</h2>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <p><strong>Nama:</strong> {{ Auth::user()->name }}</p>
        <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
        <p><strong>Role:</strong> {{ Auth::user()->role ?? 'admin' }}</p>
        <p class="mb-0">Halaman ini khusus untuk pengguna biasa, tidak mengandung fitur admin.</p>
    </div>
</div>
@endsection
