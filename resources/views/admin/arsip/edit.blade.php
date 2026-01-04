@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="page-title d-flex justify-content-between align-items-center mb-3">
            <h3 class="mb-0 d-flex align-items-center"><i class="fas fa-archive me-2"></i> Edit Surat
                ({{ ucfirst($arsipSurat->kategori_surat) }})</h3>
            <a href="{{ route('admin.arsip.show', $arsipSurat) }}" class="btn btn-light header-btn">Detail</a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <form action="{{ route('admin.arsip.update', $arsipSurat) }}" method="POST" enctype="multipart/form-data"
                    class="row g-3">
                    @csrf @method('PUT')
                    <input type="hidden" name="kategori_surat" value="{{ $arsipSurat->kategori_surat }}">

                    <div class="col-md-6">
                        <label class="form-label">No Surat</label>
                        <input type="text" name="no_surat" class="form-control"
                            value="{{ old('no_surat', $arsipSurat->no_surat) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Surat</label>
                        <input type="date" name="tanggal_surat" class="form-control"
                            value="{{ old('tanggal_surat', $arsipSurat->tanggal_surat) }}" required>
                    </div>

                    @if ($arsipSurat->kategori_surat == 'masuk')
                        <div class="col-md-6"><label class="form-label">Pengirim</label><input type="text"
                                name="pengirim" class="form-control" value="{{ old('pengirim', $arsipSurat->pengirim) }}">
                        </div>
                        <div class="col-md-6"><label class="form-label">Penerima</label><input type="text"
                                name="penerima" class="form-control" value="{{ old('penerima', $arsipSurat->penerima) }}">
                        </div>
                        <div class="col-md-6"><label class="form-label">Tanggal Diterima</label><input type="date"
                                name="tanggal_diterima" class="form-control"
                                value="{{ old('tanggal_diterima', $arsipSurat->tanggal_diterima) }}"></div>
                    @else
                        <div class="col-md-6"><label class="form-label">Dari</label><input type="text" name="dari"
                                class="form-control" value="{{ old('dari', $arsipSurat->dari) }}"></div>
                        <div class="col-md-6"><label class="form-label">Kepada</label><input type="text" name="kepada"
                                class="form-control" value="{{ old('kepada', $arsipSurat->kepada) }}"></div>
                    @endif

                    <div class="col-12"><label class="form-label">Perihal</label><input type="text" name="perihal"
                            class="form-control" value="{{ old('perihal', $arsipSurat->perihal) }}" required></div>
                    <div class="col-12"><label class="form-label">Deskripsi Surat</label>
                        <textarea name="deskripsi_surat" class="form-control">{{ old('deskripsi_surat', $arsipSurat->deskripsi_surat) }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">File/Foto Baru</label>
                        <input type="file" name="file_surat" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                        @if ($arsipSurat->file_surat)
                            <small class="d-block mt-2">
                                <a href="{{ asset('storage/' . $arsipSurat->file_surat) }}" target="_blank"
                                    class="btn btn-info btn-sm">
                                    <i class="fa fa-eye"></i> Lihat Lampiran Saat Ini
                                </a>
                            </small>
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" name="hapus_file" value="1"
                                    id="hapusFile">
                                <label class="form-check-label" for="hapusFile">Hapus file saat ini</label>
                            </div>
                        @endif
                    </div>

                    <div class="col-12 d-flex justify-content-end">
                        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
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
