@extends('layouts.app')

@section('content')
    <div class="container bg-light border p-4 shadow rounded-3">
        <h1 class="h4 mb-3 text-center">Detail Sertifikat</h1>

        <div class="row">
            <div class="col-md-6">
                <p><strong>NIS:</strong> {{ $sertifikat->siswa->nis ?? '-' }}</p>
                <p><strong>Nama:</strong> {{ $sertifikat->siswa->pendaftaran->nama ?? '-' }}</p>
                <p><strong>Kursus:</strong> {{ $sertifikat->siswa->pendaftaran->kursus->nama_kursus ?? '-' }}</p>
            </div>
            <div class="col-md-6">
                <p><strong>Jenis Paket:</strong> {{ $sertifikat->siswa->pendaftaran->paket->jenis_paket ?? '-' }}</p>
                <p><strong>No Hp:</strong> {{ $sertifikat->siswa->pendaftaran->no_hp ?? '-' }}</p>
                <p><strong>No Sertifikat:</strong> {{ $sertifikat->no_sertif }}</p>
                <p><strong>Status:</strong>
                    @php $st = $sertifikat->status; @endphp
                    @if ($st == 'diproses')
                        <span class="badge rounded-pill bg-warning text-dark px-3">Diproses</span>
                    @elseif($st == 'selesai')
                        <span class="badge rounded-pill bg-success px-3">Selesai</span>
                    @elseif($st == 'dihubungi')
                        <span class="badge rounded-pill bg-info text-dark px-3">Dihubungi</span>
                    @elseif($st == 'sudah diambil')
                        <span class="badge rounded-pill bg-secondary px-3">Sudah Diambil</span>
                    @else
                        <span class="badge rounded-pill bg-light text-dark px-3">{{ ucfirst($st) }}</span>
                    @endif
                </p>
            </div>
        </div>

        <div class="mt-4">
            <a href="{{ route('admin.sertifikat.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
            <form method="POST" action="{{ route('admin.sertifikat.destroy', $sertifikat->id_sertifikat) }}" class="d-inline-block ms-2" onsubmit="return confirm('Yakin ingin menghapus sertifikat ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash me-1"></i> Hapus
                </button>
            </form>
        </div>

        @if ($sertifikat->siswa)
            <div class="row mt-4">
                <div class="col-12">
                    <h4 class="mb-3">Nilai Siswa</h4>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-1"></i> Nilai hanya bisa diubah oleh instruktur yang bersangkutan.
                    </div>
                    @if ($sertifikat->siswa->nilai_sikap || $sertifikat->siswa->nilai_tugas || $sertifikat->siswa->nilai_teori || $sertifikat->siswa->nilai_praktik)
                        <table class="table table-hover align-middle">
                            <thead class="table-head-blue">
                                <tr>
                                    <th>Komponen Nilai</th>
                                    <th>Nilai</th>
                                    <th>Bobot</th>
                                    <th>Kontribusi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Nilai Sikap dan Kedisiplinan</td>
                                    <td>{{ $sertifikat->siswa->nilai_sikap ?? '-' }}</td>
                                    <td>10%</td>
                                    <td>{{ $sertifikat->siswa->nilai_sikap ? number_format($sertifikat->siswa->nilai_sikap * 0.1, 2) : '-' }}</td>
                                </tr>
                                <tr>
                                    <td>Nilai Tugas</td>
                                    <td>{{ $sertifikat->siswa->nilai_tugas ?? '-' }}</td>
                                    <td>20%</td>
                                    <td>{{ $sertifikat->siswa->nilai_tugas ? number_format($sertifikat->siswa->nilai_tugas * 0.2, 2) : '-' }}</td>
                                </tr>
                                <tr>
                                    <td>Nilai Teori</td>
                                    <td>{{ $sertifikat->siswa->nilai_teori ?? '-' }}</td>
                                    <td>20%</td>
                                    <td>{{ $sertifikat->siswa->nilai_teori ? number_format($sertifikat->siswa->nilai_teori * 0.2, 2) : '-' }}</td>
                                </tr>
                                <tr>
                                    <td>Nilai Ujian Praktek</td>
                                    <td>{{ $sertifikat->siswa->nilai_praktik ?? '-' }}</td>
                                    <td>50%</td>
                                    <td>{{ $sertifikat->siswa->nilai_praktik ? number_format($sertifikat->siswa->nilai_praktik * 0.5, 2) : '-' }}</td>
                                </tr>
                                <tr class="table-light">
                                    <td><strong>Total Nilai Akhir</strong></td>
                                    <td colspan="2"></td>
                                    <td><strong>
                                        @php
                                            $total = 0;
                                            if ($sertifikat->siswa->nilai_sikap) { $total += $sertifikat->siswa->nilai_sikap * 0.1; }
                                            if ($sertifikat->siswa->nilai_tugas) { $total += $sertifikat->siswa->nilai_tugas * 0.2; }
                                            if ($sertifikat->siswa->nilai_teori) { $total += $sertifikat->siswa->nilai_teori * 0.2; }
                                            if ($sertifikat->siswa->nilai_praktik) { $total += $sertifikat->siswa->nilai_praktik * 0.5; }
                                        @endphp
                                        {{ $total > 0 ? number_format($total, 2) : '-' }}
                                    </strong></td>
                                </tr>
                            </tbody>
                        </table>
                    @else
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-1"></i> Belum ada nilai yang dimasukkan untuk siswa ini.
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>
@endsection

@push('styles')
<style>
    .table-head-blue th {
        background-color: #4e73df;
        color: #fff;
        border-color: #3e5ec9 !important;
        font-weight: 600;
    }
    .table tbody td { border-bottom: 2px solid #e6e9f2; }
</style>
@endpush
