@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-primary text-white">
                        <h3 class="m-0 font-weight-bold">
                            <i class="fas fa-eye"></i> Detail Siswa
                        </h3>
                    </div>
                    <div class="card-body">
                        <!-- Informasi Utama -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card border-left-primary shadow h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                    NIS
                                                </div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                    {{ $siswa->nis }}
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fas fa-id-card fa-2x text-gray-300"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card border-left-success shadow h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                    Status
                                                </div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                    @if ($siswa->status == 'aktif')
                                                        <span class="badge badge-success badge-lg">Aktif</span>
                                                    @elseif($siswa->status == 'lulus')
                                                        <span class="badge badge-primary badge-lg">Lulus</span>
                                                    @elseif($siswa->status == 'alumni')
                                                        <span class="badge badge-secondary badge-lg">Alumni</span>
                                                    @elseif($siswa->status == 'berhenti')
                                                        <span class="badge badge-danger badge-lg">Berhenti</span>
                                                    @else
                                                        <span class="badge badge-light badge-lg">{{ ucfirst($siswa->status) }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fas fa-info-circle fa-2x text-gray-300"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informasi Pribadi -->
                        <div class="row">
                            <div class="col-md-8">
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h6 class="m-0 font-weight-bold text-primary">
                                            <i class="fas fa-user"></i> Informasi Pribadi
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label class="text-muted small">Nama Lengkap</label>
                                                    <p class="mb-0 font-weight-bold">{{ $siswa->pendaftaran->nama ?? '-' }}</p>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label class="text-muted small">Nama Orang Tua</label>
                                                    <p class="mb-0 font-weight-bold">{{ $siswa->nama_ortu ?? '-' }}</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label class="text-muted small">Email</label>
                                                    <p class="mb-0">{{ $siswa->pendaftaran->email ?? '-' }}</p>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label class="text-muted small">No HP</label>
                                                    <p class="mb-0">{{ $siswa->pendaftaran->no_hp ?? '-' }}</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label class="text-muted small">Tanggal Lahir</label>
                                                    <p class="mb-0">
                                                        {{ optional($siswa->pendaftaran->tanggal_lahir)->format('d M Y') ?? '-' }}
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label class="text-muted small">Ijazah</label>
                                                    <p class="mb-0">
                                                        @if ($siswa->ijasah)
                                                            <span class="badge badge-info">{{ $siswa->ijasah }}</span>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group mb-3">
                                                    <label class="text-muted small">Instruktur</label>
                                                    <p class="mb-0">{{ $siswa->instruktur->nama ?? 'Belum ditentukan' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Informasi Kursus -->
                            <div class="col-md-4">
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h6 class="m-0 font-weight-bold text-primary">
                                            <i class="fas fa-book"></i> Informasi Kursus
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group mb-3">
                                            <label class="text-muted small">Kursus</label>
                                            <p class="mb-0 font-weight-bold">
                                                {{ $siswa->pendaftaran->kursus->nama_kursus ?? '-' }}
                                            </p>
                                        </div>

                                        <div class="form-group mb-3">
                                            <label class="text-muted small">Jenis Paket</label>
                                            <p class="mb-0">{{ $siswa->pendaftaran->paket->jenis_paket ?? '-' }}</p>
                                        </div>

                                        <div class="form-group mb-0">
                                            <label class="text-muted small">Sistem Belajar</label>
                                            <p class="mb-0">{{ $siswa->pendaftaran->paket->sistemBelajar->jenis ?? '-' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="{{ route('admin.siswa.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.siswa.edit', $siswa->id_siswa) }}" class="btn btn-warning">
                                    <i class="fas fa-edit"></i> Edit Data
                                </a>
                                <form method="POST" action="{{ route('admin.siswa.destroy', $siswa->id_siswa) }}" onsubmit="return confirm('Yakin ingin menghapus siswa ini beserta akun usernya?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection