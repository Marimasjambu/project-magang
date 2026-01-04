@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="page-title d-flex justify-content-between align-items-center mb-3">
            <h3 class="mb-0 d-flex align-items-center"><i class="fas fa-archive me-2"></i> Detail Surat
                ({{ ucfirst($arsipSurat->kategori_surat) }})</h3>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.arsip.edit', $arsipSurat) }}" class="btn btn-warning header-btn">Edit</a>
                <form id="formHapusSurat" action="{{ route('admin.arsip.destroy', $arsipSurat) }}" method="POST">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger header-btn" type="button" id="btnHapusSurat">Hapus</button>
                </form>
                <a href="{{ route('admin.arsip.index') }}" class="btn btn-light header-btn">Kembali</a>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <dl class="row gy-2">
                    <dt class="col-sm-3">No Surat</dt>
                    <dd class="col-sm-9 fw-semibold">{{ $arsipSurat->no_surat }}</dd>
                    <dt class="col-sm-3">Tanggal Surat</dt>
                    <dd class="col-sm-9">{{ $arsipSurat->tanggal_surat }}</dd>

                    @if ($arsipSurat->kategori_surat == 'masuk')
                        <dt class="col-sm-3">Pengirim</dt>
                        <dd class="col-sm-9">{{ $arsipSurat->pengirim }}</dd>
                        <dt class="col-sm-3">Penerima</dt>
                        <dd class="col-sm-9">{{ $arsipSurat->penerima }}</dd>
                        <dt class="col-sm-3">Tanggal Diterima</dt>
                        <dd class="col-sm-9">{{ $arsipSurat->tanggal_diterima }}</dd>
                    @else
                        <dt class="col-sm-3">Dari</dt>
                        <dd class="col-sm-9">{{ $arsipSurat->dari }}</dd>
                        <dt class="col-sm-3">Kepada</dt>
                        <dd class="col-sm-9">{{ $arsipSurat->kepada }}</dd>
                    @endif

                    <dt class="col-sm-3">Perihal</dt>
                    <dd class="col-sm-9">{{ $arsipSurat->perihal }}</dd>
                    <dt class="col-sm-3">Deskripsi</dt>
                    <dd class="col-sm-9">{{ $arsipSurat->deskripsi_surat ?? '-' }}</dd>

                    <dt class="col-sm-3">File/Foto</dt>
                    <dd class="col-sm-9">
                        @if ($arsipSurat->file_surat)
                            <a href="{{ asset('storage/' . $arsipSurat->file_surat) }}" target="_blank"
                                class="btn btn-primary btn-sm">
                                <i class="fa fa-eye"></i> Lihat Lampiran
                            </a>
                        @else
                            <span class="text-muted">Tidak ada file/foto</span>
                        @endif
                    </dd>
                </dl>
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

    @push('scripts')
        <script>
            document.getElementById('btnHapusSurat')?.addEventListener('click', () => {
                Swal.fire({
                    icon: 'warning',
                    title: 'Hapus surat ini?',
                    text: 'Tindakan ini tidak dapat dibatalkan.',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'Hapus',
                    cancelButtonText: 'Batal'
                }).then(res => {
                    if (res.isConfirmed) document.getElementById('formHapusSurat').submit();
                });
            });
        </script>
    @endpush
@endsection
