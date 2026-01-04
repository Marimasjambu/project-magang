@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="page-title d-flex justify-content-between align-items-center mb-3">
            <h3 class="mb-0 d-flex align-items-center">
                <i class="fas fa-archive me-2"></i> Arsip Surat
            </h3>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.arsip.create', 'masuk') }}" class="btn btn-light header-btn btn-masuk">+ Surat
                    Masuk</a>
                <a href="{{ route('admin.arsip.create', 'keluar') }}" class="btn btn-success header-btn">+ Surat Keluar</a>
            </div>
        </div>

        <div class="row align-items-center g-2 mb-3">
            <div class="col-md-6">
                <input type="text" id="searchBox" class="form-control" placeholder="Ketik untuk cari surat...">
            </div>
            <div class="col-md-6 d-flex justify-content-end">
                @include('atasan.laporan.partials.filter', [
                    'action' => route('admin.arsip.index'),
                    'bulan' => request('bulan'),
                    'tahun' => request('tahun'),
                    'month' => request('month'),
                ])
            </div>
        </div>

        <div class="card shadow-sm mb-4 border-0">
            <div class="card-header bg-white border-0"><strong>Surat Masuk</strong></div>
            <div class="card-body table-responsive">
                <table class="table table-modern align-middle mb-0">
                    <thead class="sticky-top">
                        <tr>
                            <th style="width: 220px;">No. Surat</th>
                            <th style="width: 140px;">Tgl Surat</th>
                            <th>Pengirim</th>
                            <th>Penerima</th>
                            <th>Perihal</th>
                            <th style="width: 84px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyMasuk">
                        @forelse($suratMasuk as $s)
                            <tr class="masuk-item"
                                data-name="{{ Str::lower(trim($s->no_surat . ' ' . $s->pengirim . ' ' . $s->penerima . ' ' . $s->perihal)) }}">
                                <td class="fw-semibold">{{ $s->no_surat }}</td>
                                <td class="text-nowrap">{{ $s->tanggal_surat }}</td>
                                <td class="truncate">{{ $s->pengirim }}</td>
                                <td class="truncate">{{ $s->penerima }}</td>
                                <td class="truncate">{{ $s->perihal }}</td>
                                <td class="text-nowrap">
                                    <a href="{{ route('admin.arsip.show', $s) }}" class="btn btn-icon btn-outline-primary"
                                        title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Belum ada surat masuk</td>
                            </tr>
                        @endforelse
                        <tr id="notFoundMasuk" style="display:none;">
                            <td colspan="6" class="text-center text-muted">Tidak ada surat masuk yang cocok.</td>
                        </tr>
                    </tbody>
                </table>

                @if ($suratMasuk->hasPages())
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <small class="text-muted">
                            Menampilkan {{ $suratMasuk->firstItem() }}–{{ $suratMasuk->lastItem() }} dari
                            {{ $suratMasuk->total() }} data
                        </small>
                        <div>{{ $suratMasuk->appends(request()->query())->links('pagination::bootstrap-5') }}</div>
                    </div>
                @endif
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0"><strong>Surat Keluar</strong></div>
            <div class="card-body table-responsive">
                <table class="table table-modern align-middle mb-0">
                    <thead class="sticky-top">
                        <tr>
                            <th style="width: 220px;">No. Surat</th>
                            <th style="width: 140px;">Tgl Surat</th>
                            <th>Dari</th>
                            <th>Kepada</th>
                            <th>Perihal</th>
                            <th style="width: 84px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyKeluar">
                        @forelse($suratKeluar as $s)
                            <tr class="keluar-item"
                                data-name="{{ Str::lower(trim($s->no_surat . ' ' . $s->dari . ' ' . $s->kepada . ' ' . $s->perihal)) }}">
                                <td class="fw-semibold">{{ $s->no_surat }}</td>
                                <td class="text-nowrap">{{ $s->tanggal_surat }}</td>
                                <td class="truncate">{{ $s->dari }}</td>
                                <td class="truncate">{{ $s->kepada }}</td>
                                <td class="truncate">{{ $s->perihal }}</td>
                                <td class="text-nowrap">
                                    <a href="{{ route('admin.arsip.show', $s) }}" class="btn btn-icon btn-outline-primary"
                                        title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Belum ada surat keluar</td>
                            </tr>
                        @endforelse
                        <tr id="notFoundKeluar" style="display:none;">
                            <td colspan="6" class="text-center text-muted">Tidak ada surat keluar yang cocok.</td>
                        </tr>
                    </tbody>
                </table>

                @if ($suratKeluar->hasPages())
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <small class="text-muted">
                            Menampilkan {{ $suratKeluar->firstItem() }}–{{ $suratKeluar->lastItem() }} dari
                            {{ $suratKeluar->total() }} data
                        </small>
                        <div>{{ $suratKeluar->appends(request()->query())->links('pagination::bootstrap-5') }}</div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        const searchBox = document.getElementById('searchBox');
        const masukItems = Array.from(document.querySelectorAll('.masuk-item'));
        const keluarItems = Array.from(document.querySelectorAll('.keluar-item'));
        const notFoundMasuk = document.getElementById('notFoundMasuk');
        const notFoundKeluar = document.getElementById('notFoundKeluar');

        function applySearch() {
            const q = (searchBox.value || '').trim().toLowerCase();
            let m = 0,
                k = 0;
            masukItems.forEach(el => {
                const ok = !q || (el.dataset.name || '').includes(q);
                el.style.display = ok ? '' : 'none';
                if (ok) m++;
            });
            keluarItems.forEach(el => {
                const ok = !q || (el.dataset.name || '').includes(q);
                el.style.display = ok ? '' : 'none';
                if (ok) k++;
            });
            if (notFoundMasuk) notFoundMasuk.style.display = m === 0 ? '' : 'none';
            if (notFoundKeluar) notFoundKeluar.style.display = k === 0 ? '' : 'none';
        }
        if (searchBox) searchBox.addEventListener('input', applySearch);
    </script>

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
                background: linear-gradient(90deg, #4e73df 0%, #2f4fd6 100%);
                color: #fff;
                border-radius: 12px;
                padding: .85rem 1.25rem;
                box-shadow: 0 4px 12px rgba(78, 115, 223, .15)
            }

            .header-btn {
                border: 0;
                border-radius: 10px;
                font-weight: 600
            }

            .btn-masuk {
                background: #fff;
                color: #2f4fd6;
                border: 1px solid #dce1f7
            }

            .btn-masuk:hover {
                background: #eef2ff;
                color: #2236b8;
                border-color: #c9d2ff
            }

            /* tabel modern seperti contoh */
            .table-modern thead tr th {
                background: #4169e1;
                color: #fff;
                border-color: #3659c8 !important;
                font-weight: 700;
                vertical-align: middle
            }

            .table-modern thead.sticky-top {
                top: 0;
                z-index: 2
            }

            .table-modern td,
            .table-modern th {
                padding: 1rem 1rem;
                font-size: 1.02rem
            }

            .table-modern tbody tr {
                border-bottom: 1px solid #edf2f9
            }

            .table-modern tbody tr:nth-child(odd) {
                background: #fbfdff
            }

            .truncate {
                max-width: 260px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis
            }

            /* tombol ikon di kolom Aksi */
            .btn-icon {
                width: 38px;
                height: 38px;
                padding: 0;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                border-radius: 10px
            }

            .btn-outline-primary {
                color: #3d5af1;
                border-color: #d9e3ff;
                background: #fff
            }

            .btn-outline-primary:hover {
                background: #e9f0ff;
                color: #2243e6;
                border-color: #c7d6ff
            }
        </style>
    @endpush
@endsection
