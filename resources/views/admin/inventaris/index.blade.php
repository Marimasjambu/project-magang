@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="page-title d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4 mb-0 d-flex align-items-center text-white">
            <i class="fas fa-boxes me-2"></i> Data Inventaris
        </h1>
        <a href="{{ route('admin.inventaris.create') }}" class="btn btn-light shadow-sm header-btn">
            <i class="fas fa-plus me-1"></i> Tambah Barang
        </a>
    </div>

    <div class="card shadow mb-4 border-0">
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row mb-3">
                <div class="col-md-6">
                    <input type="text" id="searchBox" class="form-control" placeholder="Ketik untuk cari barang...">
                </div>
                <div class="col-md-3">
                    <select id="conditionFilter" class="form-select">
                        <option value="">Semua Kondisi</option>
                        <option value="layak">Layak</option>
                        <option value="rusak">Rusak</option>
                    </select>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle" id="dataTable">
                    <thead class="table-head-blue">
                        <tr>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                            <th>Status Kepemilikan</th>
                            <th>Kondisi</th>
                            <th>Tanggal Beli</th>
                            <th style="width: 110px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($barangs as $barang)
                        <tr class="inventaris-item"
                            data-name="{{ Str::lower(trim($barang->nama_barang . ' ' . $barang->kategori_barang . ' ' . $barang->jumlah . ' ' . $barang->status_kepemilikan . ' ' . $barang->kondisi . ' ' . $barang->tanggal_beli)) }}"
                            data-condition="{{ Str::lower($barang->kondisi) }}">
                            <td class="fw-semibold">{{ $barang->nama_barang }}</td>
                            <td>{{ $barang->kategori_barang }}</td>
                            <td>{{ $barang->jumlah }}</td>
                            <td>{{ $barang->status_kepemilikan }}</td>
                            <td>
                                <span class="badge {{ Str::lower($barang->kondisi) === 'layak' ? 'bg-success' : 'bg-danger' }}">
                                    {{ ucfirst($barang->kondisi) }}
                                </span>
                            </td>
                            <td class="text-nowrap">{{ $barang->tanggal_beli }}</td>
                            <td class="text-nowrap">
                                <a href="{{ route('admin.inventaris.show', $barang->id_barang) }}" class="btn btn-sm btn-outline-info" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <form action="{{ route('admin.inventaris.destroy', $barang->id_barang) }}" method="POST" class="d-inline-block">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger delete-btn" data-item-name="{{ $barang->nama_barang }}" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                        <tr id="notFoundInventaris" style="display:none;">
                            <td colspan="7" class="text-center text-muted">Tidak ada barang yang cocok.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted small">
                    Menampilkan {{ $barangs->count() }} dari {{ $barangs->total() }} data
                </div>
                <div>
                    {{ $barangs->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.all.min.js"></script>
<script src="{{ asset('js/notifications.js') }}"></script>

<script>
$(document).ready(function() {
    // tampilkan popup sukses dari session (pastikan ada tombol OK)
    @if(session('success'))
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: @json(session('success')),
        showConfirmButton: true,
        confirmButtonText: 'OK',
        confirmButtonColor: '#6c63ff'
    });
    @endif

    // Konfirmasi hapus dengan SweetAlert2 (tanpa string template JS yang salah)
    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const form = this.closest('form');
            const name = this.dataset.itemName || 'item';
            Swal.fire({
                icon: 'warning',
                title: `Hapus "${name}"?`,
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d'
            }).then(res => {
                if (res.isConfirmed) form.submit();
            });
        });
    });
});

const searchBox = document.getElementById('searchBox');
const conditionFilter = document.getElementById('conditionFilter');
const inventarisItems = Array.from(document.querySelectorAll('.inventaris-item'));
const notFoundInventaris = document.getElementById('notFoundInventaris');

function filterInventaris() {
    const q = searchBox.value.trim().toLowerCase();
    const cond = conditionFilter.value.trim().toLowerCase();
    let visible = 0;

    inventarisItems.forEach(el => {
        const name = el.dataset.name || '';
        const itemCond = el.dataset.condition || '';
        const show = (!q || name.includes(q)) && (!cond || itemCond === cond);
        el.style.display = show ? '' : 'none';
        if (show) visible++;
    });

    notFoundInventaris.style.display = visible === 0 ? '' : 'none';
}

searchBox.addEventListener('input', filterInventaris);
conditionFilter.addEventListener('change', filterInventaris);

// konfirmasi hapus dengan SweetAlert2
document.querySelectorAll('.delete-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        const form = this.closest('form');
        const name = this.dataset.itemName || 'item';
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
            if (res.isConfirmed) form.submit();
        });
    });
});
</script>

@push('styles')
<style>
    .page-title {
        background: linear-gradient(90deg, #4e73df 0%, #2f4fd6 100%);
        color: #fff; border-radius: 16px; padding: .85rem 1.25rem;
        box-shadow: 0 4px 12px rgba(78,115,223,.15);
    }
    .header-btn { border: 0; border-radius: 12px; font-weight: 600; }
    .table-head-blue th { background-color: #4169e1; color: #fff; border-color: #3659c8 !important; font-weight: 700; }
    .table tbody tr:hover { background-color: #f8f9fc; }
</style>
@endpush
@endsection
