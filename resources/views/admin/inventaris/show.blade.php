@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h4 mb-0 text-primary d-flex align-items-center">
            <i class="fas fa-boxes me-2"></i> Detail Barang
        </h1>
    </div>

    <div class="card shadow-sm mb-4 border-0">
        <div class="card-header bg-white border-0">
            <h6 class="m-0 fw-bold text-primary">Informasi Barang</h6>
        </div>
        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-8">
                    <table class="table align-middle">
                        <tbody>
                            <tr>
                                <th width="220">Nama Barang</th>
                                <td>{{ $barang->nama_barang }}</td>
                            </tr>
                            <tr>
                                <th>Kategori</th>
                                <td>{{ $barang->kategori_barang }}</td>
                            </tr>
                            <tr>
                                <th>Jumlah</th>
                                <td>{{ $barang->jumlah }}</td>
                            </tr>
                            <tr>
                                <th>Status Kepemilikan</th>
                                <td>{{ ucfirst($barang->status_kepemilikan) }}</td>
                            </tr>
                            <tr>
                                <th>Kondisi</th>
                                <td>
                                    <span class="badge {{ $barang->kondisi === 'layak' ? 'bg-success' : 'bg-danger' }}">
                                        {{ ucfirst($barang->kondisi) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Tanggal Beli</th>
                                <td>{{ $barang->tanggal_beli }}</td>
                            </tr>
                            @if($barang->spesifikasi)
                            <tr>
                                <th>Spesifikasi</th>
                                <td>{{ $barang->spesifikasi }}</td>
                            </tr>
                            @endif
                            @if($barang->keterangan)
                            <tr>
                                <th>Keterangan</th>
                                <td>{{ $barang->keterangan }}</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <div class="col-md-4">
                    @if($barang->foto)
                        <div class="border rounded-3 p-2 text-center">
                            <img src="{{ asset('uploads/inventaris/' . $barang->foto) }}" class="img-fluid rounded-3" alt="Foto Barang">
                        </div>
                        <div class="mt-2">
                            <button type="button" class="btn btn-outline-danger btn-sm delete-photo-btn" data-id="{{ $barang->id_barang }}">
                                <i class="fas fa-trash"></i> Hapus Foto Barang
                            </button>
                            <div class="form-text text-danger small mt-1">Hanya menghapus foto, data barang tetap ada.</div>
                        </div>
                    @else
                        <div class="text-center p-4 border rounded-3">
                            <i class="fas fa-image fa-3x text-muted"></i>
                            <p class="text-muted mb-0">Tidak ada foto</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="mt-3 d-flex flex-wrap gap-2">
                <a href="{{ route('admin.inventaris.edit', $barang->id_barang) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <a href="{{ route('admin.inventaris.index') }}" class="btn btn-secondary ms-auto">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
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
    setupDeleteButtons('.delete-btn', '', '');

    // Hapus barang dengan konfirmasi nama barang
    $('.delete-btn').click(function(e) {
        e.preventDefault();
        const form = $(this).closest('form');
        const name = $(this).data('item-name') || 'barang';
        Swal.fire({
            icon: 'warning',
            title: `Hapus Barang "${name}"?`,
            html: `<div class='mb-2'>Barang <b>"${name}"</b> akan dihapus permanen dari inventaris.</div><div class='text-danger small'>Tindakan ini tidak dapat dibatalkan.</div>`,
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d'
        }).then(res => {
            if (res.isConfirmed) form.submit();
        });
    });

    // Hapus foto barang
    $('.delete-photo-btn').click(function() {
        const id = $(this).data('id');
        Swal.fire({
            title: 'Hapus Foto?',
            text: 'Foto barang akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/admin/inventaris/${id}`,
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        _method: 'PUT',
                        delete_photo: 1
                    },
                    success: function(res) {
                        Swal.fire('Berhasil', res.message, 'success');
                        setTimeout(() => location.reload(), 1200);
                    },
                    error: function(xhr) {
                        Swal.fire('Gagal', 'Foto gagal dihapus.', 'error');
                    }
                });
            }
        });
    });
});
</script>
@endsection
