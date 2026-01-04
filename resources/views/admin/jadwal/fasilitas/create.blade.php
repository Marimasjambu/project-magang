@extends('layouts.app')

@section('content')
    <div class="container-fluid py-3">
        <div class="row justify-content-center">
            <div class="col-12 col-xl-11 col-xxl-10">
                <div class="page-header mb-3">
                    <div class="title-box">
                        <i class="fas fa-calendar-plus me-2"></i>Tambah Booking Fasilitas
                    </div>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-12 col-xl-11 col-xxl-10">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4 p-lg-5">
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>Terjadi Kesalahan:</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach ($errors->all() as $e)
                                        <li>{{ $e }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        {{-- ✅ Perbaikan Route: Ganti ke route yang benar --}}
                        <form method="POST" action="{{ route('admin.jadwal.fasilitas.jadwal.store') }}">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    Fasilitas / Barang <span class="text-danger">*</span>
                                </label>
                                <select name="barang_id" class="form-select @error('barang_id') is-invalid @enderror"
                                    required>
                                    <option value="">-- Pilih Fasilitas --</option>
                                    @foreach ($barangs as $b)
                                        <option value="{{ $b->id_barang }}"
                                            {{ old('barang_id') == $b->id_barang ? 'selected' : '' }}>
                                            {{ $b->nama_barang }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('barang_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold">
                                        Tanggal <span class="text-danger">*</span>
                                    </label>
                                    <input type="date" name="tanggal"
                                        class="form-control @error('tanggal') is-invalid @enderror"
                                        value="{{ old('tanggal') }}" required>
                                    @error('tanggal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold">Jam Mulai</label>
                                    <input type="time" name="jam_mulai"
                                        class="form-control @error('jam_mulai') is-invalid @enderror"
                                        value="{{ old('jam_mulai') }}">
                                    @error('jam_mulai')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Opsional</small>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold">Jam Selesai</label>
                                    <input type="time" name="jam_selesai"
                                        class="form-control @error('jam_selesai') is-invalid @enderror"
                                        value="{{ old('jam_selesai') }}">
                                    @error('jam_selesai')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Opsional</small>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    Judul <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="judul"
                                    class="form-control @error('judul') is-invalid @enderror"
                                    placeholder="Mis. Booking Ruang Lab" value="{{ old('judul') }}" required>
                                @error('judul')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Keterangan</label>
                                <textarea name="keterangan" class="form-control @error('keterangan') is-invalid @enderror"
                                    rows="3" placeholder="Keterangan tambahan (opsional)">{{ old('keterangan') }}</textarea>
                                @error('keterangan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Siswa</label>
                                    <select name="pendaftaran_id" class="form-select @error('pendaftaran_id') is-invalid @enderror">
                                        <option value="">— Tidak ada —</option>
                                        @foreach ($siswa as $s)
                                            <option value="{{ $s->id }}"
                                                {{ old('pendaftaran_id') == $s->id ? 'selected' : '' }}>
                                                {{ $s->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('pendaftaran_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Opsional - Tautkan ke siswa tertentu</small>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Instruktur</label>
                                    <select name="instruktur_id" class="form-select @error('instruktur_id') is-invalid @enderror">
                                        <option value="">— Tidak ada —</option>
                                        @foreach ($instrukturs as $i)
                                            <option value="{{ $i->id }}"
                                                {{ old('instruktur_id') == $i->id ? 'selected' : '' }}>
                                                {{ $i->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('instruktur_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Opsional - Tautkan ke instruktur tertentu</small>
                                </div>
                            </div>

                            <div class="d-flex gap-2 mt-4">
                                <button class="btn btn-success" type="submit">
                                    <i class="fas fa-save me-1"></i>Simpan Booking
                                </button>
                                <a href="{{ route('admin.jadwal.fasilitas') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-1"></i>Batal
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .page-header{
            position:relative;
            width:100%;
            display:flex;
            align-items:center;
            min-height:64px;
            padding:.45rem 0;
        }
        .breadcrumb-box,
        .title-box{
            background:linear-gradient(115deg,#4cd78a,#22b36a);
            color:#fff;
            border-radius:999px;
            padding:.45rem 1.35rem;
            box-shadow:0 8px 18px rgba(44,179,112,.18);
            display:flex;
            align-items:center;
            gap:.45rem;
            white-space:nowrap;
        }
        .breadcrumb-box a{
            color:#fff;
            font-weight:600;
            text-decoration:none;
        }
        .breadcrumb-box a:hover{text-decoration:underline;}
        .title-box{
            position:absolute;
            left:50%;
            top:50%;
            transform:translate(-50%,-50%);
            font-size:1.55rem;
            font-weight:800;
            letter-spacing:.24px;
        }
        @media(max-width:576px){
            .page-header{
                flex-direction:column;
                align-items:center;
                gap:.75rem;
                min-height:auto;
            }
            .title-box{
                position:static;
                transform:none;
                font-size:1.32rem;
            }
        }
    </style>
@endpush
