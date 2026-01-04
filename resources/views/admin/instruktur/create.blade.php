@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-gradient-success text-white py-3">
                <h4 class="mb-0">
                    <i class="fas fa-plus me-2"></i>Tambah Instruktur Baru
                </h4>
            </div>

            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                        <strong><i class="fas fa-exclamation-triangle me-2"></i>Terjadi Kesalahan!</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form action="{{ route('admin.instruktur.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        {{-- Kolom Kiri --}}
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-user me-1"></i>Nama <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="nama" class="form-control shadow-sm"
                                    value="{{ old('nama') }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-venus-mars me-1"></i>Jenis Kelamin <span class="text-danger">*</span>
                                </label>
                                <div class="d-flex gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="jenis_kelamin" value="L"
                                            id="jk_L" {{ old('jenis_kelamin') == 'L' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="jk_L">Laki-laki</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="jenis_kelamin" value="P"
                                            id="jk_P" {{ old('jenis_kelamin') == 'P' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="jk_P">Perempuan</label>
                                    </div>
                                </div>
                                @error('jenis_kelamin')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-envelope me-1"></i>Email <span class="text-danger">*</span>
                                </label>
                                <input type="email" name="email"
                                    class="form-control shadow-sm @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message == 'The email has already been taken.' ? 'Email sudah terdaftar' : $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-lock me-1"></i>Password <span class="text-danger">*</span>
                                </label>
                                <input type="password" name="password"
                                    class="form-control shadow-sm @error('password') is-invalid @enderror" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Minimal 8 karakter.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-lock me-1"></i>Konfirmasi Password <span class="text-danger">*</span>
                                </label>
                                <input type="password" name="password_confirmation" class="form-control shadow-sm" required>
                                <small class="text-muted">Ulangi password untuk konfirmasi.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-phone me-1"></i>No. HP <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="no_hp" class="form-control shadow-sm"
                                    value="{{ old('no_hp') }}" required>
                            </div>
                        </div>

                        {{-- Kolom Kanan --}}
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-book me-1"></i>Keahlian <span class="text-danger">*</span>
                                </label>
                                <div class="card border shadow-sm">
                                    <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                                        @foreach ($kursusOptions as $kursus)
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="checkbox" name="keahlian[]"
                                                    value="{{ $kursus->id_kursus }}"
                                                    id="keahlian_{{ $kursus->id_kursus }}"
                                                    {{ is_array(old('keahlian')) && in_array($kursus->id_kursus, old('keahlian')) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="keahlian_{{ $kursus->id_kursus }}">
                                                    {{ $kursus->nama_kursus }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                @error('keahlian')
                                    <div class="text-danger small mt-1">Pilih minimal satu keahlian.</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-info-circle me-1"></i>Status <span class="text-danger">*</span>
                                </label>
                                <select name="status" class="form-select shadow-sm" required>
                                    <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="cuti" {{ old('status') == 'cuti' ? 'selected' : '' }}>Cuti</option>
                                    <option value="berhenti" {{ old('status') == 'berhenti' ? 'selected' : '' }}>Berhenti
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Buttons --}}
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('admin.instruktur.index') }}" class="btn btn-secondary shadow-sm">
                            <i class="fas fa-times me-2"></i>Batal
                        </a>
                        <button type="submit" class="btn btn-primary shadow-sm">
                            <i class="fas fa-save me-2"></i>Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .bg-gradient-success {
            background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #1cc88a;
            box-shadow: 0 0 0 0.2rem rgba(28, 200, 138, 0.25);
        }

        .card {
            border-radius: 12px;
        }

        .gap-3 {
            gap: 1rem;
        }
    </style>
@endpush
