@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h4 mb-0 text-primary d-flex align-items-center">
                <i class="fas fa-boxes me-2"></i> Tambah Barang
            </h1>
        </div>

        <div class="card shadow-sm mb-4 border-0">
            <div class="card-header py-3 bg-white border-0">
                <h6 class="m-0 fw-bold text-primary">Form Tambah Barang</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.inventaris.store') }}" method="POST" enctype="multipart/form-data"
                    id="createForm">
                    @csrf

                    <div class="row g-4">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="nama_barang">Nama Barang <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nama_barang') is-invalid @enderror"
                                    id="nama_barang" name="nama_barang" value="{{ old('nama_barang') }}" required>
                                @error('nama_barang')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="kategori_barang">Kategori <span class="text-danger">*</span></label>
                                <select class="form-control @error('kategori_barang') is-invalid @enderror"
                                    id="kategori_barang" name="kategori_barang" required>
                                    <option value="">Pilih Kategori</option>
                                    <option value="ATK" {{ old('kategori_barang') == 'ATK' ? 'selected' : '' }}>ATK
                                    </option>
                                    <option value="elektronik"
                                        {{ old('kategori_barang') == 'elektronik' ? 'selected' : '' }}>Elektronik</option>
                                    <option value="konsumsi" {{ old('kategori_barang') == 'konsumsi' ? 'selected' : '' }}>
                                        Konsumsi</option>
                                    <option value="kebersihan"
                                        {{ old('kategori_barang') == 'kebersihan' ? 'selected' : '' }}>Kebersihan</option>
                                    <option value="lainnya" {{ old('kategori_barang') == 'lainnya' ? 'selected' : '' }}>
                                        Lainnya</option>
                                </select>
                                @error('kategori_barang')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="jumlah">Jumlah <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control @error('jumlah') is-invalid @enderror"
                                            id="jumlah" name="jumlah" value="{{ old('jumlah') }}" min="0"
                                            required>
                                        @error('jumlah')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="tanggal_beli">Tanggal Beli <span class="text-danger">*</span></label>
                                        <input type="date"
                                            class="form-control @error('tanggal_beli') is-invalid @enderror"
                                            id="tanggal_beli" name="tanggal_beli" value="{{ old('tanggal_beli') }}"
                                            required>
                                        @error('tanggal_beli')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="status_kepemilikan">Status Kepemilikan <span
                                        class="text-danger">*</span></label>
                                <select class="form-control @error('status_kepemilikan') is-invalid @enderror"
                                    id="status_kepemilikan" name="status_kepemilikan" required>
                                    <option value="">Pilih Status</option>
                                    <option value="pinjam" {{ old('status_kepemilikan') == 'pinjam' ? 'selected' : '' }}>
                                        Pinjam</option>
                                    <option value="sewa" {{ old('status_kepemilikan') == 'sewa' ? 'selected' : '' }}>Sewa
                                    </option>
                                    <option value="pribadi" {{ old('status_kepemilikan') == 'pribadi' ? 'selected' : '' }}>
                                        Pribadi</option>
                                </select>
                                @error('status_kepemilikan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="kondisi">Kondisi <span class="text-danger">*</span></label>
                                <select class="form-control @error('kondisi') is-invalid @enderror" id="kondisi"
                                    name="kondisi" required>
                                    <option value="">Pilih Kondisi</option>
                                    <option value="rusak" {{ old('kondisi') == 'rusak' ? 'selected' : '' }}>Rusak</option>
                                    <option value="layak" {{ old('kondisi') == 'layak' ? 'selected' : '' }}>Layak</option>
                                </select>
                                @error('kondisi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>


                            <div class="form-group">
                                <label for="nominal">Harga Pembelian/Nominal <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('nominal') is-invalid @enderror" id="nominal" name="nominal" value="{{ old('nominal') }}" min="0" step="0.01" required>
                                @error('nominal')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="spesifikasi">Spesifikasi</label>
                                <textarea class="form-control @error('spesifikasi') is-invalid @enderror" id="spesifikasi" name="spesifikasi"
                                    rows="3">{{ old('spesifikasi') }}</textarea>
                                @error('spesifikasi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="keterangan">Keterangan</label>
                                <textarea class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" name="keterangan"
                                    rows="3">{{ old('keterangan') }}</textarea>
                                @error('keterangan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="foto">Foto Barang</label>
                                <div class="border rounded-3 p-2">
                                    <input type="file" class="form-control @error('foto') is-invalid @enderror"
                                        id="foto" name="foto" accept="image/*">
                                    @error('foto')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Format: JPEG, PNG, JPG, GIF. Maksimal 2MB.</small>
                                </div>
                            </div>

                            <div class="form-group mt-4 d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Simpan
                                </button>
                                <a href="{{ route('admin.inventaris.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Batal
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.all.min.js"></script>
    <script>
        $(document).ready(function() {
            console.log('Create form JavaScript loaded successfully');

            // Handle form submission
            $('#createForm').on('submit', function(e) {
                e.preventDefault();

                console.log('Form submission started');

                // Get CSRF token
                var csrfToken = $('meta[name="csrf-token"]').attr('content');
                console.log('CSRF Token:', csrfToken);

                // Create FormData
                var formData = new FormData(this);
                formData.append('_token', csrfToken);

                // Send AJAX request
                $.ajax({
                    url: $(this).attr('action'),
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        console.log('AJAX Success:', response);

                        // Show success notification
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'Barang berhasil ditambahkan!',
                            timer: 1500,
                            showConfirmButton: true

                        }).then(() => {
                            window.location.href =
                                '{{ route('admin.inventaris.index') }}';
                        });

                        // Redirect to index page after showing success message
                        setTimeout(function() {
                            window.location.href =
                                '{{ route('admin.inventaris.index') }}';
                        }, 1500);
                    },
                    error: function(xhr, status, error) {
                        console.log('AJAX Error:', xhr, status, error);

                        // Handle different error types
                        var errorMessage = 'Terjadi kesalahan saat menyimpan data';

                        if (xhr.status === 422) {
                            // Validation errors
                            var errors = xhr.responseJSON.errors;
                            if (errors) {
                                errorMessage = Object.values(errors).flat().join('\n');
                            }
                        } else if (xhr.status === 419) {
                            // CSRF token mismatch
                            errorMessage =
                                'Sesi telah berakhir. Silakan refresh halaman dan coba lagi.';
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }

                        // Show error notification
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: errorMessage,
                            confirmButtonText: 'OK'
                        });
                    }
                });
            });

            console.log('Create form JavaScript setup completed');
        });
    </script>
@endsection
