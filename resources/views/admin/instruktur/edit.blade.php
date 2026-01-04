@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-gradient-warning text-white py-3">
                <h4 class="mb-0">
                    <i class="fas fa-edit me-2"></i>Edit Instruktur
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

                <form action="{{ route('admin.instruktur.update', $instruktur) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        {{-- Kolom Kiri --}}
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-user me-1"></i>Nama <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="nama" class="form-control shadow-sm"
                                    value="{{ old('nama', $instruktur->nama) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-venus-mars me-1"></i>Jenis Kelamin <span class="text-danger">*</span>
                                </label>
                                <div class="d-flex gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="jenis_kelamin" value="L"
                                            id="jk_L"
                                            {{ old('jenis_kelamin', $instruktur->jenis_kelamin) == 'L' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="jk_L">Laki-laki</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="jenis_kelamin" value="P"
                                            id="jk_P"
                                            {{ old('jenis_kelamin', $instruktur->jenis_kelamin) == 'P' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="jk_P">Perempuan</label>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-envelope me-1"></i>Email
                                </label>
                                <input type="email" name="email" class="form-control shadow-sm"
                                    value="{{ old('email', $instruktur->email) }}" readonly>
                                <small class="text-muted">Email tidak bisa diubah.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-phone me-1"></i>No. HP <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="no_hp" class="form-control shadow-sm"
                                    value="{{ old('no_hp', $instruktur->no_hp) }}" required>
                            </div>
                        </div>

                        {{-- Kolom Kanan --}}
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-book me-1"></i>Keahlian <span class="text-danger">*</span>
                                </label>
                                @php
                                    $kursusOptions = \App\Models\Kursus::all();
                                    $selected = is_array(old('keahlian')) ? old('keahlian') : $selectedKeahlian;
                                @endphp
                                <div class="card border shadow-sm">
                                    <div class="card-body" style="max-height: 200px; overflow-y: auto;">
                                        @foreach ($kursusOptions as $kursus)
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="checkbox" name="keahlian[]"
                                                    value="{{ $kursus->id_kursus }}" id="keahlian_{{ $kursus->id_kursus }}"
                                                    {{ in_array($kursus->id_kursus, $selected) ? 'checked' : '' }}>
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
                                    @foreach (['aktif', 'cuti', 'berhenti'] as $st)
                                        <option value="{{ $st }}"
                                            {{ old('status', $instruktur->status) === $st ? 'selected' : '' }}>
                                            {{ ucfirst($st) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Buttons --}}
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.instruktur.index') }}" class="btn btn-secondary shadow-sm">
                            <i class="fas fa-times me-2"></i>Batal
                        </a>
                        <button type="submit" class="btn btn-success shadow-sm">
                            <i class="fas fa-save me-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .bg-gradient-warning {
            background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #f6c23e;
            box-shadow: 0 0 0 0.2rem rgba(246, 194, 62, 0.25);
        }

        .card {
            border-radius: 12px;
        }

        .gap-3 {
            gap: 1rem;
        }
    </style>
@endpush
