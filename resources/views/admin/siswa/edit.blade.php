@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h3 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-edit"></i> Edit Data Siswa
                        </h3>
                    </div>
                    <div class="card-body">
                        @if (session('success'))
                            <script>
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil',
                                    text: '{{ session('success') }}',
                                    confirmButtonColor: '#3085d6'
                                });
                            </script>
                        @endif
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>Terjadi kesalahan:</strong>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif

                        <form action="{{ route('admin.siswa.update', $siswa->id_siswa) }}" method="POST">
                            @csrf @method('PUT')

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="nis" class="form-label">
                                            <i class="fas fa-id-card"></i> NIS
                                        </label>
                                        <input type="text" id="nis" class="form-control"
                                            value="{{ $siswa->nis }}" readonly>
                                        <small class="text-muted">NIS tidak dapat diubah</small>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="nama" class="form-label">
                                            <i class="fas fa-user"></i> Nama
                                        </label>
                                        <input type="text" id="nama" class="form-control"
                                            value="{{ $siswa->pendaftaran->nama ?? '-' }}" readonly>
                                        <small class="text-muted">Nama tidak dapat diubah</small>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="email" class="form-label">
                                            <i class="fas fa-envelope"></i> Email
                                        </label>
                                        <input type="text" id="email" class="form-control"
                                            value="{{ $siswa->pendaftaran->email ?? '-' }}" readonly>
                                        <small class="text-muted">Email tidak dapat diubah</small>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="no_hp" class="form-label">
                                            <i class="fas fa-phone"></i> No HP
                                        </label>
                                        <input type="text" id="no_hp" class="form-control"
                                            value="{{ $siswa->pendaftaran->no_hp ?? '-' }}" readonly>
                                        <small class="text-muted">No HP tidak dapat diubah</small>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="nama_ortu" class="form-label">
                                            <i class="fas fa-users"></i> Nama Orang Tua
                                        </label>
                                        <input type="text" name="nama_ortu" id="nama_ortu"
                                            class="form-control @error('nama_ortu') is-invalid @enderror"
                                            value="{{ old('nama_ortu', $siswa->nama_ortu) }}"
                                            placeholder="Masukkan nama orang tua (opsional)">
                                        @error('nama_ortu')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="ijasah" class="form-label">
                                            <i class="fas fa-graduation-cap"></i> Ijasah
                                        </label>
                                        <select name="ijasah" id="ijasah"
                                            class="form-control @error('ijasah') is-invalid @enderror">
                                            <option value="">-- Pilih Ijasah --</option>
                                            <option value="SMA"
                                                {{ old('ijasah', $siswa->ijasah) == 'SMA' ? 'selected' : '' }}>SMA</option>
                                            <option value="SMK"
                                                {{ old('ijasah', $siswa->ijasah) == 'SMK' ? 'selected' : '' }}>SMK</option>
                                            <option value="MA"
                                                {{ old('ijasah', $siswa->ijasah) == 'MA' ? 'selected' : '' }}>MA</option>
                                            <option value="D3"
                                                {{ old('ijasah', $siswa->ijasah) == 'D3' ? 'selected' : '' }}>D3</option>
                                            <option value="S1"
                                                {{ old('ijasah', $siswa->ijasah) == 'S1' ? 'selected' : '' }}>S1</option>
                                            <option value="S2"
                                                {{ old('ijasah', $siswa->ijasah) == 'S2' ? 'selected' : '' }}>S2</option>
                                            <option value="S3"
                                                {{ old('ijasah', $siswa->ijasah) == 'S3' ? 'selected' : '' }}>S3</option>
                                            <option value="D4"
                                                {{ old('ijasah', $siswa->ijasah) == 'D4' ? 'selected' : '' }}>D4</option>
                                        </select>
                                        @error('ijasah')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        @if ($siswa->ijasah)
                                            <small class="text-muted">Ijazah saat ini:
                                                <strong>{{ $siswa->ijasah }}</strong></small>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="instruktur_id" class="form-label">
                                            <i class="fas fa-chalkboard-teacher"></i> Instruktur
                                        </label>
                                        <select name="instruktur_id" id="instruktur_id"
                                            class="form-control @error('instruktur_id') is-invalid @enderror">
                                            <option value="">-- Belum ditentukan --</option>
                                            @foreach ($instrukturs as $i)
                                                <option value="{{ $i->id }}"
                                                    {{ old('instruktur_id', $siswa->instruktur_id) == $i->id ? 'selected' : '' }}>
                                                    {{ $i->nama }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('instruktur_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="text-muted">Boleh dikosongkan. Admin dapat menetapkan instruktur
                                            nanti.</small>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="status" class="form-label">
                                            <i class="fas fa-info-circle"></i> Status <span class="text-danger">*</span>
                                        </label>
                                        <select name="status" id="status"
                                            class="form-control @error('status') is-invalid @enderror" required>
                                            <option value="">-- Pilih Status --</option>
                                            @foreach (['aktif', 'lulus', 'alumni', 'berhenti'] as $status)
                                                <option value="{{ $status }}"
                                                    {{ old('status', $siswa->status) == $status ? 'selected' : '' }}>
                                                    {{ ucfirst($status) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group d-flex justify-content-between">
                                <a href="{{ route('admin.siswa.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Kembali
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Update
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection
