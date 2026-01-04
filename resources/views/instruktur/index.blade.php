@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <div class="mb-4">
            <h2 class="text-primary fw-bold mb-0">
                <i class="fas fa-tachometer-alt me-2"></i>Dashboard Instruktur
            </h2>
        </div>

        <div class="row g-4 mb-4 justify-content-center">
            <div class="col-12 col-md-6 col-xl-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-primary bg-gradient text-white rounded-circle p-3">
                                    <i class="fas fa-users fa-2x"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="text-muted small text-uppercase fw-bold">Total Siswa</div>
                                <div class="h2 mb-0 fw-bold">{{ $jumlahSiswa ?? 0 }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-0">
                        <a href="{{ route('instruktur.nilai.index') }}" class="text-primary small">
                            Lihat Detail <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-xl-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-warning bg-gradient text-white rounded-circle p-3">
                                    <i class="fas fa-clock fa-2x"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="text-muted small text-uppercase fw-bold">Jadwal Minggu Ini</div>
                                <div class="h2 mb-0 fw-bold">{{ $jadwalMingguIni ?? 0 }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-0">
                        <a href="{{ route('instruktur.jadwal.index') }}" class="text-warning small">
                            Lihat Jadwal <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-xl-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-info bg-gradient text-white rounded-circle p-3">
                                    <i class="fas fa-star fa-2x"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div clasys="text-muted small text-uppercase fw-bold">Siswa Sudah Dinilai</div>
                                <div class="h2 mb-0 fw-bold">{{ $totalNilai ?? 0 }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-0">
                        <a href="{{ route('instruktur.nilai.index') }}" class="text-info small">
                            Kelola Nilai <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="mb-0 text-primary fw-bold">
                            <i class="fas fa-calendar-day me-2"></i>Jadwal Hari Ini
                        </h5>
                    </div>
                    <div class="card-body">
                        @if (isset($jadwalList) && count($jadwalList) > 0)
                            <div class="list-group list-group-flush">
                                @foreach ($jadwalList as $jadwal)
                                    @php
                                        // Jika tidak ada field tanggal karena sudah difilter "hari ini", anggap true
                                        $isToday = isset($jadwal->tanggal)
                                            ? \Carbon\Carbon::parse($jadwal->tanggal)->isToday()
                                            : true;
                                    @endphp
                                    <div class="list-group-item px-0 {{ $isToday ? 'bg-today rounded-3 px-3 py-2' : '' }}">
                                        <div class="d-flex align-items-start">
                                            <div class="flex-shrink-0">
                                                <div class="badge bg-primary fs-6 p-2">
                                                    {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }}
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="mb-1 fw-bold">{{ $jadwal->nama_siswa }}</h6>
                                                <p class="mb-1 text-muted small">
                                                    <i class="far fa-clock me-1"></i>
                                                    {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} -
                                                    @if ($jadwal->jam_selesai)
                                                        Selesai {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}
                                                    @else
                                                        Selesai
                                                    @endif
                                                </p>
                                                @if ($jadwal->status)
                                                    @if ($jadwal->status == 'selesai')
                                                        <span class="badge bg-success">Selesai</span>
                                                    @elseif($jadwal->status == 'batal')
                                                        <span class="badge bg-danger">Batal</span>
                                                    @else
                                                        <span class="badge bg-primary">Terjadwal</span>
                                                    @endif
                                                @endif
                                            </div>
                                            <div class="flex-shrink-0">
                                                <a href="{{ route('instruktur.jadwal.edit', $jadwal->id) }}"
                                                    class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Tidak ada jadwal hari ini</p>
                                <a href="{{ route('instruktur.jadwal.index') }}" class="btn btn-primary">
                                    <i class="fas fa-calendar me-1"></i>Lihat Semua Jadwal
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="mb-0 text-primary fw-bold">
                            <i class="fas fa-info-circle me-2"></i>Informasi
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info border-0 mb-3">
                            <div class="d-flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-lightbulb fa-lg me-2"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <p class="mb-0">Berikan nilai setelah siswa menyelesaikan semua pertemuan. Nilai ini
                                        adalah nilai akhir yang akan tertera di sertifikat.</p>
                                </div>
                            </div>
                        </div>
                        <div class="alert alert-warning border-0 mb-0">
                            <div class="d-flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-exclamation-triangle fa-lg me-2"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <p class="mb-0">Jika ada perubahan jadwal, segera diskusikan dengan siswa.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    /* Jaga lebar maksimal agar tidak terlalu melebar di layar besar */
    .container-fluid.py-4 { max-width: 1400px; }
</style>
@endpush
