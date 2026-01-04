@extends('layouts.app')

@section('content')
    <div class="container bg-light border p-4 shadow">
        <h1 class="h4 mb-3 text-center">Tambah Siswa</h1>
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

        <form action="{{ route('admin.siswa.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="search_pendaftaran" class="form-label">
                    <i class="fas fa-search"></i> Cari Nama Pendaftar <span class="text-danger">*</span>
                </label>
                <input type="text" id="search_pendaftaran" class="form-control @error('pendaftaran_id') is-invalid @enderror" placeholder="Ketik nama pendaftar...">
                <input type="hidden" name="pendaftaran_id" id="pendaftaran_id" required>
                <div id="search_results" class="list-group mt-1" style="max-height: 200px; overflow-y: auto;"></div>
                @error('pendaftaran_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted">Nama pendaftar yang sudah ditambahkan tidak akan muncul di daftar pencarian.</small>
            </div>

            <div class="mb-3">
                <label for="nama_siswa" class="form-label">
                    <i class="fas fa-user"></i> Nama
                </label>
                <input type="text" id="nama_siswa" class="form-control" readonly
                    placeholder="Otomatis terisi setelah memilih pendaftaran">
            </div>

            <div class="mb-3">
                <label for="email_siswa" class="form-label">
                    <i class="fas fa-envelope"></i> Email
                </label>
                <input type="text" id="email_siswa" class="form-control" readonly
                    placeholder="Otomatis terisi setelah memilih pendaftaran">
            </div>

            <div class="mb-3">
                <label for="no_hp_siswa" class="form-label">
                    <i class="fas fa-phone"></i> No HP
                </label>
                <input type="text" id="no_hp_siswa" class="form-control" readonly
                    placeholder="Otomatis terisi setelah memilih pendaftaran">
            </div>

            <div class="mb-3">
                <label for="nama_ortu" class="form-label">
                    <i class="fas fa-users"></i> Nama Orang Tua
                </label>
                <input type="text" name="nama_ortu" class="form-control @error('nama_ortu') is-invalid @enderror"
                    value="{{ old('nama_ortu') }}" placeholder="Masukkan nama orang tua">
                @error('nama_ortu')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="ijasah" class="form-label">
                    <i class="fas fa-graduation-cap"></i> Ijasah
                </label>
                <select name="ijasah" class="form-control @error('ijasah') is-invalid @enderror">
                    <option value="">-- Pilih Ijasah --</option>
                    <option value="SMA" {{ old('ijasah') == 'SMA' ? 'selected' : '' }}>SMA
                    </option>
                    <option value="SMK" {{ old('ijasah') == 'SMK' ? 'selected' : '' }}>SMK
                    </option>
                    <option value="MA" {{ old('ijasah') == 'MA' ? 'selected' : '' }}>MA
                    </option>
                    <option value="D3" {{ old('ijasah') == 'D3' ? 'selected' : '' }}>D3
                    </option>
                    <option value="S1" {{ old('ijasah') == 'S1' ? 'selected' : '' }}>S1
                    </option>
                    <option value="S2" {{ old('ijasah') == 'S2' ? 'selected' : '' }}>S2
                    </option>
                    <option value="S3" {{ old('ijasah') == 'S3' ? 'selected' : '' }}>S3
                    </option>
                    <option value="D4" {{ old('ijasah') == 'D4' ? 'selected' : '' }}>D4
                    </option>
                </select>
                @error('ijasah')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="instruktur_id" class="form-label">
                    <i class="fas fa-chalkboard-teacher"></i> Instruktur
                </label>
                <select name="instruktur_id" class="form-control @error('instruktur_id') is-invalid @enderror">
                    <option value="">-- Belum ditentukan --</option>
                    @foreach ($instrukturs as $i)
                        <option value="{{ $i->id }}" {{ old('instruktur_id') == $i->id ? 'selected' : '' }}>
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

            <div class="mb-3">
                <label for="status" class="form-label">
                    <i class="fas fa-info-circle"></i> Status <span class="text-danger">*</span>
                </label>
                <select name="status" class="form-control @error('status') is-invalid @enderror" required>
                    <option value="">-- Pilih Status --</option>
                    <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif
                    </option>
                    <option value="lulus" {{ old('status') == 'lulus' ? 'selected' : '' }}>Lulus
                    </option>
                    <option value="alumni" {{ old('status') == 'alumni' ? 'selected' : '' }}>
                        Alumni</option>
                    <option value="berhenti" {{ old('status') == 'berhenti' ? 'selected' : '' }}>
                        Berhenti</option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.siswa.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>

    <script>
        const pendaftarans = @json($pendaftaran);
        const usedPendaftaranIds = @json($usedPendaftaranIds);

        const searchInput = document.getElementById('search_pendaftaran');
        const resultsContainer = document.getElementById('search_results');
        const pendaftaranIdInput = document.getElementById('pendaftaran_id');
        const namaSiswaInput = document.getElementById('nama_siswa');
        const emailSiswaInput = document.getElementById('email_siswa');
        const noHpSiswaInput = document.getElementById('no_hp_siswa');

        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase();
            resultsContainer.innerHTML = '';

            if (query.length === 0) {
                clearFields();
                return;
            }

            const filtered = pendaftarans.filter(pendaftaran => {
                const nama = pendaftaran.nama.toLowerCase();
                const noHp = pendaftaran.no_hp.toLowerCase();
                return (nama.includes(query) || noHp.includes(query)) && !usedPendaftaranIds.includes(pendaftaran.id);
            });

            filtered.forEach(pendaftaran => {
                const item = document.createElement('button');
                item.type = 'button';
                item.className = 'list-group-item list-group-item-action';
                item.textContent = `${pendaftaran.nama} - ${pendaftaran.no_hp}`;
                item.addEventListener('click', () => {
                    pendaftaranIdInput.value = pendaftaran.id;
                    namaSiswaInput.value = pendaftaran.nama;
                    emailSiswaInput.value = pendaftaran.email;
                    noHpSiswaInput.value = pendaftaran.no_hp;
                    resultsContainer.innerHTML = '';
                    searchInput.value = pendaftaran.nama;
                });
                resultsContainer.appendChild(item);
            });
        });

        function clearFields() {
            pendaftaranIdInput.value = '';
            namaSiswaInput.value = '';
            emailSiswaInput.value = '';
            noHpSiswaInput.value = '';
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection
