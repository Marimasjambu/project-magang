@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h4 mb-0 text-primary d-flex align-items-center">
                <i class="fas fa-boxes me-2"></i> Edit Barang
            </h1>
        </div>

        <div class="card shadow-sm mb-4 border-0">
            <div class="card-header py-3 bg-white border-0">
                <h6 class="m-0 fw-bold text-primary">Form Edit Barang</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.inventaris.update', $barang->id_barang) }}" method="POST"
                    enctype="multipart/form-data" id="editForm">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-8">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="nama_barang" class="form-label">Nama Barang <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nama_barang') is-invalid @enderror"
                                        id="nama_barang" name="nama_barang" placeholder="Contoh: Laptop, AC, Sapu"
                                        value="{{ old('nama_barang', $barang->nama_barang) }}" required>
                                    @error('nama_barang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="kategori_barang" class="form-label">Kategori <span class="text-danger">*</span></label>
                                    <select class="form-select @error('kategori_barang') is-invalid @enderror"
                                        id="kategori_barang" name="kategori_barang" required>
                                        <option value="">Pilih Kategori</option>
                                        <option value="ATK" {{ old('kategori_barang', $barang->kategori_barang) == 'ATK' ? 'selected' : '' }}>ATK</option>
                                        <option value="elektronik" {{ old('kategori_barang', $barang->kategori_barang) == 'elektronik' ? 'selected' : '' }}>Elektronik</option>
                                        <option value="konsumsi" {{ old('kategori_barang', $barang->kategori_barang) == 'konsumsi' ? 'selected' : '' }}>Konsumsi</option>
                                        <option value="kebersihan" {{ old('kategori_barang', $barang->kategori_barang) == 'kebersihan' ? 'selected' : '' }}>Kebersihan</option>
                                        <option value="lainnya" {{ old('kategori_barang', $barang->kategori_barang) == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                                    </select>
                                    @error('kategori_barang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="tanggal_beli" class="form-label">Tanggal Beli <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('tanggal_beli') is-invalid @enderror"
                                        id="tanggal_beli" name="tanggal_beli"
                                        value="{{ old('tanggal_beli', $barang->tanggal_beli) }}" required>
                                    @error('tanggal_beli') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="jumlah" class="form-label">Jumlah <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-hashtag"></i></span>
                                        <input type="number" class="form-control @error('jumlah') is-invalid @enderror"
                                            id="jumlah" name="jumlah" value="{{ old('jumlah', $barang->jumlah) }}" min="0" required>
                                    </div>
                                    @error('jumlah') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="status_kepemilikan" class="form-label">Status Kepemilikan <span class="text-danger">*</span></label>
                                    <select class="form-select @error('status_kepemilikan') is-invalid @enderror"
                                        id="status_kepemilikan" name="status_kepemilikan" required>
                                        <option value="">Pilih Status</option>
                                        <option value="pinjam"  {{ old('status_kepemilikan', $barang->status_kepemilikan) == 'pinjam' ? 'selected' : '' }}>Pinjam</option>
                                        <option value="sewa"    {{ old('status_kepemilikan', $barang->status_kepemilikan) == 'sewa' ? 'selected' : '' }}>Sewa</option>
                                        <option value="pribadi" {{ old('status_kepemilikan', $barang->status_kepemilikan) == 'pribadi' ? 'selected' : '' }}>Pribadi</option>
                                    </select>
                                    @error('status_kepemilikan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="kondisi" class="form-label">Kondisi <span class="text-danger">*</span></label>
                                    <select class="form-select @error('kondisi') is-invalid @enderror" id="kondisi" name="kondisi" required>
                                        <option value="">Pilih Kondisi</option>
                                        <option value="rusak" {{ old('kondisi', $barang->kondisi) == 'rusak' ? 'selected' : '' }}>Rusak</option>
                                        <option value="layak" {{ old('kondisi', $barang->kondisi) == 'layak' ? 'selected' : '' }}>Layak</option>
                                    </select>
                                    @error('kondisi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-12">
                                    <label for="spesifikasi" class="form-label">Spesifikasi</label>
                                    <textarea class="form-control @error('spesifikasi') is-invalid @enderror" id="spesifikasi" name="spesifikasi"
                                        rows="3" placeholder="Tuliskan detail spesifikasi...">{{ old('spesifikasi', $barang->spesifikasi) }}</textarea>
                                    @error('spesifikasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-12">
                                    <label for="keterangan" class="form-label">Keterangan</label>
                                    <textarea class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" name="keterangan"
                                        rows="3" placeholder="Catatan tambahan...">{{ old('keterangan', $barang->keterangan) }}</textarea>
                                    @error('keterangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 d-flex flex-column align-items-stretch">
                            <label for="foto" class="form-label">Foto Barang</label>
                            <input type="file" class="form-control @error('foto') is-invalid @enderror"
                                id="foto" name="foto" accept="image/*">
                            @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <small class="form-text text-muted">Format: JPEG, PNG, JPG, GIF. Maksimal 2MB.</small>

                            @if ($barang->foto)
                                <div class="mt-3">
                                    <label class="form-label">Foto Saat Ini</label>
                                    <div class="border rounded-3 p-2 d-inline-block bg-light">
                                        <img src="{{ asset('uploads/inventaris/' . $barang->foto) }}"
                                            class="img-thumbnail rounded-3" width="220" alt="Foto Barang">
                                    </div>
                                </div>
                            @endif

                            <div class="mt-4 d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i> Update
                                </button>
                                <a href="{{ route('admin.inventaris.show', $barang->id_barang) }}" class="btn btn-secondary">
                                    <i class="fas fa-times me-1"></i> Batal
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol sudah dipindah ke bawah foto -->
                </form>
            </div>
        </div>
    </div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.all.min.js"></script>
<script>
$(document).ready(function() {
    $('#editForm').on('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        formData.append('_method', 'PUT');

        $.ajax({
            url: this.action,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false
        }).done(() => {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Barang berhasil diupdate!',
                showConfirmButton: true,
                confirmButtonText: 'OK',
                confirmButtonColor: '#6c63ff'
            }).then(() => {
                window.location.href = '{{ route("admin.inventaris.show", $barang->id_barang) }}';
            });
        }).fail(xhr => {
            let msg = 'Terjadi kesalahan saat mengupdate data';
            if (xhr.status === 422 && xhr.responseJSON?.errors) {
                msg = Object.values(xhr.responseJSON.errors).flat().join('\n');
            } else if (xhr.status === 419) {
                msg = 'Sesi telah berakhir. Silakan refresh halaman.';
            } else if (xhr.responseJSON?.message) {
                msg = xhr.responseJSON.message;
            }
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: msg,
                showConfirmButton: true,
                confirmButtonText: 'OK',
                confirmButtonColor: '#6c63ff'
            });
        });
    });
});
</script>

@push('styles')
<style>
    .card-body .form-label { font-weight: 600; }
    .input-group-text { background: #f4f6fb; }
</style>
@endpush
@endsection
