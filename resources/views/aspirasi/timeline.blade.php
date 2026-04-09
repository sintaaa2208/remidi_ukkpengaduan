@extends('layouts.app')

@section('title', 'Timeline Aspirasi - Aplikasi Pengaduan Sarana Sekolah')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h2><i class="fas fa-history"></i> Timeline Aspirasi Bulanan</h2>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('aspirasi.index') }}" class="btn btn-secondary">
            <i class="fas fa-list"></i> Kembali ke Daftar
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        @if($timelineData->count() > 0)
            <div class="timeline">
                @php
                    $months = ['01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April', 
                              '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
                              '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'];
                @endphp
                @foreach($timelineData as $yearMonth => $aspirations)
                    @php
                        [$year, $month] = explode('-', $yearMonth);
                        $monthName = $months[$month];
                    @endphp
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-calendar-alt"></i> {{ $monthName }} {{ $year }}
                                <span class="badge bg-light text-dark float-end">{{ $aspirations->count() }} Aspirasi</span>
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="timeline-items">
                                @foreach($aspirations as $aspirasi)
                                    <div class="timeline-item mb-4 pb-4 border-bottom" style="border-bottom: 1px solid #e9ecef !important;">
                                        <div class="row">
                                            <div class="col-md-1 text-center">
                                                <div class="timeline-marker">
                                                    @if($aspirasi->status === 'Selesai')
                                                        <span class="badge bg-success" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                                                            <i class="fas fa-check"></i>
                                                        </span>
                                                    @elseif($aspirasi->status === 'Proses')
                                                        <span class="badge bg-info" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                                                            <i class="fas fa-hourglass-half"></i>
                                                        </span>
                                                    @else
                                                        <span class="badge bg-warning" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                                                            <i class="fas fa-clock"></i>
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-md-11">
                                                <div class="timeline-content">
                                                    <div class="row mb-2">
                                                        <div class="col-md-6">
                                                            <h6 class="mb-1">
                                                                <strong>ID #{{ $aspirasi->id_pelaporan }}</strong> - {{ $aspirasi->siswa->nama_siswa ?? 'N/A' }}
                                                            </h6>
                                                            <p class="text-muted mb-1">
                                                                <small>
                                                                    <i class="fas fa-folder"></i> {{ $aspirasi->kategori->ket_kategori ?? 'N/A' }}
                                                                </small>
                                                            </p>
                                                        </div>
                                                        <div class="col-md-6 text-end">
                                                            <span class="badge {{ strtolower($aspirasi->status) }}">
                                                                {{ $aspirasi->status }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <p class="mb-1">
                                                        <small><i class="fas fa-map-marker-alt"></i> <strong>Lokasi:</strong> {{ $aspirasi->lokasi }}</small>
                                                    </p>
                                                    <p class="mb-1">
                                                        <small><i class="fas fa-file-alt"></i> <strong>Keterangan:</strong> {{ $aspirasi->ket }}</small>
                                                    </p>
                                                    <p class="mb-2">
                                                        <small class="text-muted">
                                                            <i class="fas fa-calendar"></i> {{ $aspirasi->created_at->format('d M Y H:i') }}
                                                        </small>
                                                    </p>
                                                    <div>
                                                        <a href="{{ route('aspirasi.show', $aspirasi->id_aspirasi) }}" class="btn btn-sm btn-info">
                                                            <i class="fas fa-eye"></i> Lihat Detail
                                                        </a>
                                                        <a href="{{ route('aspirasi.edit', $aspirasi->id_aspirasi) }}" class="btn btn-sm btn-warning">
                                                            <i class="fas fa-edit"></i> Edit
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-info" role="alert">
                <i class="fas fa-info-circle"></i> Belum ada data aspirasi untuk ditampilkan.
            </div>
        @endif
    </div>
</div>

<style>
    .timeline-marker {
        position: relative;
        padding: 10px;
    }

    .timeline-item {
        padding-left: 0;
    }

    .timeline-content {
        background-color: #f8f9fa;
        padding: 15px;
        border-radius: 6px;
        border-left: 4px solid #3498db;
    }

    .badge.menunggu {
        background-color: #f39c12 !important;
        color: white;
    }

    .badge.proses {
        background-color: #3498db !important;
        color: white;
    }

    .badge.selesai {
        background-color: #27ae60 !important;
        color: white;
    }
</style>
@endsection
