@extends('layouts.app')

@section('title', 'Detail Aspirasi Saya - Aplikasi Pengaduan Sarana Sekolah')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h2><i class="fas fa-eye"></i> Detail Aspirasi Saya</h2>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('user.aspirasi.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali ke Histori
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Informasi Aspirasi</h5>
            </div>
            <div class="card-body">
                <p><strong>ID Pelaporan:</strong> {{ $aspirasi->id_pelaporan }}</p>
                <p><strong>Kategori:</strong> {{ $aspirasi->kategori->ket_kategori ?? 'N/A' }}</p>
                <p><strong>Lokasi:</strong> {{ $aspirasi->lokasi }}</p>
                <p><strong>Keterangan:</strong> {{ $aspirasi->ket }}</p>
                <p><strong>Status:</strong> <span class="badge {{ strtolower($aspirasi->status) }}">{{ $aspirasi->status }}</span></p>
                <p><strong>Feedback:</strong> {{ $aspirasi->feedback ?? 'Belum ada feedback' }}</p>
                <p><strong>Tanggal Laporan:</strong> {{ $aspirasi->created_at->format('d M Y H:i') }}</p>
                @if($aspirasi->foto)
                    <p><strong>Foto Bukti:</strong></p>
                    <img src="{{ route('aspirasi.foto', ['path' => $aspirasi->foto]) }}" alt="Foto Bukti" class="img-fluid rounded" style="max-width: 100%;">
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Informasi Siswa</h5>
            </div>
            <div class="card-body">
                <p><strong>Nama:</strong> {{ $userSiswa->nama_siswa ?? 'N/A' }}</p>
                <p><strong>NIS:</strong> {{ $userSiswa->nis ?? 'N/A' }}</p>
                <p><strong>Kelas:</strong> {{ $userSiswa->kelas ?? 'N/A' }}</p>
                <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
