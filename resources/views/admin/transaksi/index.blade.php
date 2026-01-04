@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="page-title d-flex justify-content-between align-items-center mb-3">
            <h3 class="mb-0 d-flex align-items-center">
                <i class="fas fa-money-check-alt me-2"></i> Transaksi Keuangan
            </h3>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.transaksi.create', 'pemasukan') }}" class="btn btn-light header-btn btn-pemasukan">+
                    Pemasukan</a>
                <a href="{{ route('admin.transaksi.create', 'pengeluaran') }}" class="btn btn-danger header-btn">+
                    Pengeluaran</a>
            </div>
        </div>

        {{-- pencarian kiri, filter kanan --}}
        <div class="row align-items-center g-2 mb-3">
            <div class="col-md-6">
                <input type="text" id="searchBox" class="form-control" placeholder="Ketik untuk cari transaksi...">
            </div>
            <div class="col-md-6 d-flex justify-content-end">
                @include('atasan.laporan.partials.filter', [
                    'action' => route('admin.transaksi.index'),
                    'bulan' => request('bulan'),
                    'tahun' => request('tahun'),
                    'month' => request('month'),
                ])
            </div>
        </div>

        <!-- Pemasukan -->
        <div class="card shadow-sm mb-4 border-0">
            <div class="card-header bg-white border-0"><strong>Data Pemasukan</strong></div>
            <div class="card-body table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-head-blue sticky-top">
                        <tr>
                            <th style="width: 140px;">Tanggal</th>
                            <th>Deskripsi</th>
                            <th style="width: 160px;">Nominal</th>
                            <th style="width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tablePemasukan">
                        @forelse($pemasukan as $item)
                            <tr class="trx-item pemasukan-item"
                                data-name="{{ Str::lower(trim($item->tanggal . ' ' . $item->deskripsi . ' ' . $item->nominal)) }}">
                                <td>{{ $item->tanggal }}</td>
                                <td class="truncate" title="{{ $item->deskripsi }}">{{ $item->deskripsi }}</td>
                                <td>Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                                <td class="text-nowrap">
                                    <a href="{{ route('admin.transaksi.edit', $item->id) }}"
                                        class="btn btn-sm btn-outline-info" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.transaksi.destroy', $item->id) }}" method="POST"
                                        class="d-inline-block">
                                        @csrf @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-outline-danger delete-btn"
                                            title="Hapus" data-item-name="{{ $item->deskripsi }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">Belum ada pemasukan</td>
                            </tr>
                        @endforelse
                        <tr id="notFoundPemasukan" style="display:none;">
                            <td colspan="4" class="text-center text-muted">Tidak ada pemasukan yang cocok.</td>
                        </tr>
                    </tbody>
                </table>
                @if ($pemasukan->hasPages())
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <small class="text-muted">
                            Menampilkan {{ $pemasukan->firstItem() }}–{{ $pemasukan->lastItem() }} dari
                            {{ $pemasukan->total() }} data
                        </small>
                        <div>
                            {{ $pemasukan->appends(request()->query())->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Pengeluaran -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0"><strong>Data Pengeluaran</strong></div>
            <div class="card-body table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-head-blue sticky-top">
                        <tr>
                            <th style="width: 140px;">Tanggal</th>
                            <th style="width: 180px;">Kategori</th>
                            <th>Deskripsi</th>
                            <th style="width: 160px;">Nominal</th>
                            <th style="width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tablePengeluaran">
                        @forelse($pengeluaran as $item)
                            <tr class="trx-item pengeluaran-item"
                                data-name="{{ Str::lower(trim($item->tanggal . ' ' . $item->kategori . ' ' . $item->deskripsi . ' ' . $item->nominal)) }}">
                                <td>{{ $item->tanggal }}</td>
                                <td>{{ ucfirst($item->kategori) }}</td>
                                <td class="truncate" title="{{ $item->deskripsi }}">{{ $item->deskripsi }}</td>
                                <td>Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                                <td class="text-nowrap">
                                    <a href="{{ route('admin.transaksi.edit', $item->id) }}"
                                        class="btn btn-sm btn-outline-info" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.transaksi.destroy', $item->id) }}" method="POST"
                                        class="d-inline-block">
                                        @csrf @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-outline-danger delete-btn"
                                            title="Hapus" data-item-name="{{ $item->deskripsi }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada pengeluaran</td>
                            </tr>
                        @endforelse
                        <tr id="notFoundPengeluaran" style="display:none;">
                            <td colspan="5" class="text-center text-muted">Tidak ada pengeluaran yang cocok.</td>
                        </tr>
                    </tbody>
                </table>
                @if ($pengeluaran->hasPages())
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <small class="text-muted">
                            Menampilkan {{ $pengeluaran->firstItem() }}–{{ $pengeluaran->lastItem() }} dari
                            {{ $pengeluaran->total() }} data
                        </small>
                        <div>
                            {{ $pengeluaran->appends(request()->query())->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        // pencarian baris tabel (client-side)
        const searchBox = document.getElementById('searchBox');
        const pemasukanItems = Array.from(document.querySelectorAll('.pemasukan-item'));
        const pengeluaranItems = Array.from(document.querySelectorAll('.pengeluaran-item'));
        const notFoundPemasukan = document.getElementById('notFoundPemasukan');
        const notFoundPengeluaran = document.getElementById('notFoundPengeluaran');

        function applySearch() {
            const q = (searchBox.value || '').trim().toLowerCase();
            let visIn = 0,
                visOut = 0;
            pemasukanItems.forEach(el => {
                const ok = !q || (el.dataset.name || '').includes(q);
                el.style.display = ok ? '' : 'none';
                if (ok) visIn++;
            });
            pengeluaranItems.forEach(el => {
                const ok = !q || (el.dataset.name || '').includes(q);
                el.style.display = ok ? '' : 'none';
                if (ok) visOut++;
            });
            if (notFoundPemasukan) notFoundPemasukan.style.display = visIn === 0 ? '' : 'none';
            if (notFoundPengeluaran) notFoundPengeluaran.style.display = visOut === 0 ? '' : 'none';
        }
        if (searchBox) searchBox.addEventListener('input', applySearch);

        // konfirmasi hapus dengan SweetAlert2 (pastikan SweetAlert2 dimuat di layout)
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const form = this.closest('form');
                const name = this.dataset.itemName || 'transaksi';
                Swal.fire({
                    icon: 'warning',
                    title: `Hapus "${name}"?`,
                    text: 'Tindakan ini tidak dapat dibatalkan.',
                    showCancelButton: true,
                    confirmButtonText: 'Hapus',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d'
                }).then(res => {
                    if (res.isConfirmed && form) form.submit();
                });
            });
        });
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
                box-shadow: 0 4px 12px rgba(78, 115, 223, .15);
            }

            .header-btn {
                border: 0;
                border-radius: 10px;
                font-weight: 600;
            }

            /* warna tombol pemasukan kontras */
            .btn-pemasukan {
                background-color: #ffffff;
                color: #2f4fd6;
                border: 1px solid #dce1f7;
            }

            .btn-pemasukan:hover {
                background-color: #eef2ff;
                color: #2236b8;
                border-color: #c9d2ff;
            }

            .table-head-blue th {
                background-color: #4e73df;
                color: #fff;
                border-color: #3e5ec9 !important;
                font-weight: 600;
            }

            .sticky-top {
                position: sticky;
                top: 0;
                z-index: 2;
            }

            .truncate {
                max-width: 360px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
        </style>
    @endpush
@endsection
