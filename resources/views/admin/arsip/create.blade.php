@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="page-title d-flex justify-content-between align-items-center mb-3">
            <h3 class="mb-0 d-flex align-items-center"><i class="fas fa-archive me-2"></i> Surat {{ ucfirst($kategori) }} Baru
            </h3>
            <a href="{{ route('admin.arsip.index') }}" class="btn btn-light header-btn">Kembali</a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <form action="{{ route('admin.arsip.store', $kategori) }}" method="POST" enctype="multipart/form-data"
                    class="row g-3">
                    @csrf
                    <input type="hidden" name="kategori_surat" value="{{ $kategori }}">

                    <div class="col-md-6">
                        <label class="form-label">Nomor Surat</label>
                        <input type="text" name="no_surat" class="form-control @error('no_surat') is-invalid @enderror"
                            value="{{ old('no_surat') }}" required>
                        @error('no_surat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Surat</label>
                        <input type="date" name="tanggal_surat"
                            class="form-control @error('tanggal_surat') is-invalid @enderror"
                            value="{{ old('tanggal_surat') }}" required>
                        @error('tanggal_surat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    @if ($kategori === 'masuk')
                        <div class="col-md-6">
                            <label class="form-label">Pengirim</label>
                            <input type="text" name="pengirim"
                                class="form-control @error('pengirim') is-invalid @enderror" value="{{ old('pengirim') }}"
                                required>
                            @error('pengirim')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Penerima</label>
                            <input type="text" name="penerima"
                                class="form-control @error('penerima') is-invalid @enderror" value="{{ old('penerima') }}">
                            @error('penerima')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Diterima</label>
                            <input type="date" name="tanggal_diterima"
                                class="form-control @error('tanggal_diterima') is-invalid @enderror"
                                value="{{ old('tanggal_diterima') }}" required>
                            @error('tanggal_diterima')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @else
                        <div class="col-md-6">
                            <label class="form-label">Dari</label>
                            <input type="text" name="dari" class="form-control @error('dari') is-invalid @enderror"
                                value="{{ old('dari') }}" required>
                            @error('dari')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kepada</label>
                            <input type="text" name="kepada" class="form-control @error('kepada') is-invalid @enderror"
                                value="{{ old('kepada') }}" required>
                            @error('kepada')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif

                    <div class="col-12">
                        <label class="form-label">Perihal</label>
                        <input type="text" name="perihal" class="form-control @error('perihal') is-invalid @enderror"
                            value="{{ old('perihal') }}" required>
                        @error('perihal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Deskripsi Surat</label>
                        <textarea name="deskripsi_surat" rows="3" class="form-control @error('deskripsi_surat') is-invalid @enderror">{{ old('deskripsi_surat') }}</textarea>
                        @error('deskripsi_surat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">File/Foto (PDF/JPG/PNG)</label>
                        <input type="file" name="file_surat"
                            class="form-control @error('file_surat') is-invalid @enderror" accept=".pdf,.jpg,.jpeg,.png">
                        @error('file_surat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 d-flex justify-content-end">
                        <button class="btn btn-primary" type="submit">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        @if (session('success'))
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: @json(session('success')),
                    confirmButtonColor: '#3085d6'
                });
            </script>
        @endif
        @if (session('error'))
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: @json(session('error')),
                    confirmButtonColor: '#d33'
                });
            </script>
        @endif
    @endpush

    @push('styles')
        <style>
            .page-title {
                background: linear-gradient(90deg, #4e73df, #2f4fd6);
                color: #fff;
                border-radius: 12px;
                padding: .85rem 1.25rem
            }

            .header-btn {
                border: 0;
                border-radius: 10px;
                font-weight: 600
            }
        </style>
    @endpush
@endsection
