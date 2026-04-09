@extends('layouts.app')

@section('title', 'Histori Aspirasi - Aplikasi Pengaduan Sarana Sekolah')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h2><i class="fas fa-history"></i> Histori Aspirasi Saya</h2>
        <p class="text-muted">Melihat status penyelesaian, umpan balik, dan riwayat aspirasi Anda.</p>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('user.dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($aspirasis->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID Pelaporan</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th>Feedback</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($aspirasis as $aspirasi)
                            <tr>
                                <td>{{ $aspirasi->id_pelaporan }}</td>
                                <td>{{ $aspirasi->kategori->ket_kategori ?? 'N/A' }}</td>
                                <td>{{ $aspirasi->lokasi }}</td>
                                <td><span class="badge {{ strtolower($aspirasi->status) }}">{{ $aspirasi->status }}</span></td>
                                <td>{{ $aspirasi->feedback ?? '-' }}</td>
                                <td>{{ $aspirasi->created_at->format('d M Y H:i') }}</td>
                                <td>
                                    <a href="{{ route('user.aspirasi.show', $aspirasi->id_aspirasi) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i> Lihat
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-info">
                Belum ada aspirasi yang dibuat.
            </div>
        @endif
    </div>
</div>
@endsection
