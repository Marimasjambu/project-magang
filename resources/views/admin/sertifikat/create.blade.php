@extends('layouts.app')

@section('content')
    <div class="container bg-light border p-4 shadow rounded-3">
        <h1 class="h4 mb-3 text-center">Tambah Sertifikat</h1>

        <form action="{{ route('admin.sertifikat.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="search_siswa" class="form-label">Cari Nama Siswa</label>
                <input type="text" id="search_siswa" class="form-control" placeholder="Ketik nama siswa...">
                <input type="hidden" name="detail_siswa_id" id="detail_siswa_id" required>
                <div id="search_results" class="list-group mt-1 rounded-2 border"
                    style="max-height: 220px; overflow-y: auto;"></div>
                <small class="text-muted">Nama siswa yang sudah ditambahkan tidak akan muncul di daftar pencarian.</small>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nis" class="form-label">NIS</label>
                    <input type="text" name="nis" id="nis" class="form-control" readonly>
                </div>
                <div class="col-md-6">
                    <label for="nama" class="form-label">Nama</label>
                    <input type="text" name="nama" id="nama" class="form-control" readonly>
                </div>
                <div class="col-md-6">
                    <label for="kursus" class="form-label">Kursus</label>
                    <input type="text" name="kursus" id="kursus" class="form-control" readonly>
                </div>
                <div class="col-md-6">
                    <label for="paket" class="form-label">Jenis Paket</label>
                    <input type="text" name="paket" id="paket" class="form-control" readonly>
                </div>
                <div class="col-md-6">
                    <label for="no_hp" class="form-label">No Hp</label>
                    <input type="text" name="no_hp" id="no_hp" class="form-control" readonly>
                </div>
                <div class="col-md-6">
                    <label for="no_sertif" class="form-label">No Sertifikat</label>
                    <input type="text" name="no_sertif" id="no_sertif" class="form-control">
                </div>

                <div class="col-md-6">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="diproses">Diproses</option>
                        <option value="selesai">Selesai</option>
                        <option value="dihubungi">Dihubungi</option>
                        <option value="sudah diambil">Sudah Diambil</option>
                    </select>
                </div>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Simpan
                </button>
                <a href="{{ route('admin.sertifikat.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </form>
    </div>

    <script>
        const siswas = @json($siswas);
        const usedDetailSiswaIds = @json($usedDetailSiswaIds);

        const searchInput = document.getElementById('search_siswa');
        const resultsContainer = document.getElementById('search_results');
        const detailSiswaIdInput = document.getElementById('detail_siswa_id');
        const nisInput = document.getElementById('nis');
        const namaInput = document.getElementById('nama');
        const kursusInput = document.getElementById('kursus');
        const paketInput = document.getElementById('paket');
        const noHpInput = document.getElementById('no_hp');

        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase();
            resultsContainer.innerHTML = '';

            if (query.length === 0) {
                clearFields();
                return;
            }

            const filtered = siswas.filter(siswa => {
                if (!siswa.pendaftaran || usedDetailSiswaIds.includes(siswa.id_siswa)) return false;
                const nama = siswa.pendaftaran.nama.toLowerCase();
                const nis = siswa.nis.toLowerCase();
                return nama.includes(query) || nis.includes(query);
            });

            filtered.forEach(siswa => {
                const item = document.createElement('button');
                item.type = 'button';
                item.className =
                    'list-group-item list-group-item-action d-flex flex-column align-items-start';
                const namaPendaftaran = siswa.pendaftaran.nama;
                const nis = siswa.nis;
                const kursusNama = siswa.pendaftaran.kursus ? siswa.pendaftaran.kursus.nama_kursus :
                    'Unknown';
                const paketNama = siswa.pendaftaran.paket ? siswa.pendaftaran.paket.jenis_paket : 'Unknown';

                item.innerHTML = `
                    <span class="fw-semibold">${namaPendaftaran}</span>
                    <small class="text-muted">NIS: ${nis} • Kursus: ${kursusNama} • Paket: ${paketNama}</small>
                `;
                item.addEventListener('click', () => {
                    detailSiswaIdInput.value = siswa.id_siswa;
                    nisInput.value = nis;
                    namaInput.value = namaPendaftaran;
                    kursusInput.value = kursusNama !== 'Unknown' ? kursusNama : '';
                    paketInput.value = paketNama !== 'Unknown' ? paketNama : '';
                    noHpInput.value = siswa.pendaftaran.no_hp || '';
                    resultsContainer.innerHTML = '';
                    searchInput.value = namaPendaftaran;
                });
                resultsContainer.appendChild(item);
            });
        });

        function clearFields() {
            detailSiswaIdInput.value = '';
            nisInput.value = '';
            namaInput.value = '';
            kursusInput.value = '';
            paketInput.value = '';
            noHpInput.value = '';
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection
