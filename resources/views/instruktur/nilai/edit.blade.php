@extends('layouts.app')

@section('content')
    <div class="container bg-light border p-4 shadow">
        <h1 class="h4 mb-3 text-center">Edit Nilai Siswa</h1>

        <form action="{{ route('instruktur.nilai.update', $siswa->id_siswa) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nis" class="form-label">NIS</label>
                <input type="text" name="nis" id="nis" class="form-control" value="{{ $siswa->nis }}" readonly>
            </div>

            <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" name="nama" id="nama" class="form-control"
                    value="{{ $siswa->user->name ?? 'Unknown' }}" readonly>
            </div>

            <div class="mb-3">
                <label for="kursus" class="form-label">Kursus</label>
                <input type="text" name="kursus" id="kursus" class="form-control"
                    value="{{ $siswa->pendaftaran->kursus->nama_kursus ?? 'Unknown' }}" readonly>
            </div>

            <div class="mb-3">
                <label for="paket" class="form-label">Jenis Paket</label>
                <input type="text" name="paket" id="paket" class="form-control"
                    value="{{ $siswa->pendaftaran->paket->jenis_paket ?? 'Unknown' }}" readonly>
            </div>

            <div class="mb-3">
                <label for="nilai_sikap" class="form-label">Nilai Sikap dan Kedisiplinan (10%)</label>
                <input type="number" name="nilai_sikap" id="nilai_sikap" class="form-control" min="0" max="100"
                    value="{{ $siswa->nilai_sikap }}" required>
            </div>

            <div class="mb-3">
                <label for="nilai_tugas" class="form-label">Nilai Tugas (20%)</label>
                <input type="number" name="nilai_tugas" id="nilai_tugas" class="form-control" min="0" max="100"
                    value="{{ $siswa->nilai_tugas }}" required>
            </div>

            <div class="mb-3">
                <label for="nilai_teori" class="form-label">Nilai Teori (20%)</label>
                <input type="number" name="nilai_teori" id="nilai_teori" class="form-control" min="0" max="100"
                    value="{{ $siswa->nilai_teori }}" required>
            </div>

            <div class="mb-3">
                <label for="nilai_praktik" class="form-label">Nilai Ujian Praktek (50%)</label>
                <input type="number" name="nilai_praktik" id="nilai_praktik" class="form-control" min="0"
                    max="100" value="{{ $siswa->nilai_praktik }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('instruktur.nilai.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>

    @push('scripts')
        <script>
            const elSikap = document.getElementById('nilai_sikap');
            const elTugas = document.getElementById('nilai_tugas');
            const elTeori = document.getElementById('nilai_teori');
            const elPraktik = document.getElementById('nilai_praktik');

            // preview nilai akhir
            const preview = document.createElement('div');
            preview.className = 'mt-3';
            preview.innerHTML = `
        <small class="text-muted">Nilai akhir dihitung otomatis: 10% Sikap + 20% Tugas + 20% Teori + 50% Praktik.</small>
        <div class="fs-5 fw-bold mt-1">Nilai Akhir: <span id="nilaiAkhirPreview">-</span></div>
    `;
            document.querySelector('form').appendChild(preview);

            function toNum(v) {
                const n = parseFloat(v);
                return isNaN(n) ? null : Math.max(0, Math.min(100, n));
            }

            function calc() {
                const s = toNum(elSikap.value),
                    t = toNum(elTugas.value),
                    te = toNum(elTeori.value),
                    p = toNum(elPraktik.value);
                const out = document.getElementById('nilaiAkhirPreview');
                if (s === null || t === null || te === null || p === null) {
                    out.textContent = '-';
                    return;
                }
                const total = (s * 0.10) + (t * 0.20) + (te * 0.20) + (p * 0.50);
                out.textContent = total.toFixed(2);
            }
            [elSikap, elTugas, elTeori, elPraktik].forEach(i => i.addEventListener('input', calc));
            calc();
        </script>
    @endpush
@endsection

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
