@extends('layouts.app')

@section('content')
    <div class="container bg-light border p-4 shadow">
        <h1 class="h5 mb-3">Daftar Nilai Siswa</h1>

        @php
            // daftar paket unik untuk filter
            $pakets = $siswa
                ->map(fn($i) => optional(optional($i->pendaftaran)->paket)->jenis_paket)
                ->filter()
                ->unique()
                ->values();
        @endphp

        <div class="row g-2 align-items-center mb-3">
            <div class="col-auto">
                <input type="text" id="searchInput" class="form-control" placeholder="Cari nama / NIS...">
            </div>
            <div class="col-auto">
                <select id="paketFilter" class="form-select">
                    <option value="">Semua Paket</option>
                    @foreach ($pakets as $p)
                        <option value="{{ strtolower($p) }}">{{ $p }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <select id="statusFilter" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="dinilai">Sudah Dinilai</option>
                    <option value="belum">Belum Dinilai</option>
                </select>
            </div>
            <div class="col-auto">
                <button id="resetFilter" class="btn btn-outline-secondary">Reset</button>
            </div>
        </div>

        @if ($siswa->isEmpty())
            <p class="text-muted">Tidak ada data siswa.</p>
        @else
            <table class="table table-hover align-middle">
                <thead class="table-head-blue sticky-top">
                    <tr>
                        <th style="width:110px">NIS</th>
                        <th>Nama</th>
                        <th>Jenis Paket</th>
                        <th class="text-center">Sikap</th>
                        <th class="text-center">Tugas</th>
                        <th class="text-center">Teori</th>
                        <th class="text-center">Praktik</th>
                        <th class="text-center">Nilai Akhir</th>
                        <th style="width:90px" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($siswa as $item)
                        @php
                            $nilai_akhir = null;
                            if (
                                !is_null($item->nilai_sikap) &&
                                !is_null($item->nilai_tugas) &&
                                !is_null($item->nilai_teori) &&
                                !is_null($item->nilai_praktik)
                            ) {
                                $nilai_akhir =
                                    $item->nilai_sikap * 0.1 +
                                    $item->nilai_tugas * 0.2 +
                                    $item->nilai_teori * 0.2 +
                                    $item->nilai_praktik * 0.5;
                            }
                            $namaSiswa = $item->pendaftaran->nama ?? ($item->user->name ?? 'Nama tidak tersedia');
                            $paketNama = optional(optional($item->pendaftaran)->paket)->jenis_paket ?? '';
                        @endphp
                        <tr data-nama="{{ strtolower($namaSiswa) }}" data-nis="{{ strtolower($item->nis ?? '') }}"
                            data-paket="{{ strtolower($paketNama) }}"
                            data-status="{{ $nilai_akhir !== null ? 'dinilai' : 'belum' }}">
                            <td>{{ $item->nis ?? '-' }}</td>
                            <td>{{ $namaSiswa }}</td>
                            <td>{{ $paketNama ?: '-' }}</td>
                            <td class="text-center">{{ $item->nilai_sikap ?? '-' }}</td>
                            <td class="text-center">{{ $item->nilai_tugas ?? '-' }}</td>
                            <td class="text-center">{{ $item->nilai_teori ?? '-' }}</td>
                            <td class="text-center">{{ $item->nilai_praktik ?? '-' }}</td>
                            <td class="text-center">
                                @if (!is_null($nilai_akhir))
                                    <span class="fw-bold">{{ number_format($nilai_akhir, 2) }}</span>
                                @else
                                    <span class="badge bg-secondary">Belum dinilai</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('instruktur.nilai.edit', $item->id_siswa) }}"
                                    class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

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
            /* Header tabel biru */
            .table-head-blue th {
                background-color: #4e73df;
                color: #fff;
                border-color: #3e5ec9 !important;
                font-weight: 600;
            }

            thead.sticky-top {
                top: 64px;
                z-index: 2;
            }

            /* Isi baris tetap putih + hover ringan */
            .table tbody tr {
                background-color: #fff;
            }

            .table tbody tr:hover {
                background-color: #f8f9fc;
            }

            /* Tebalkan garis pembatas tabel */
            .table {
                border-collapse: separate !important;
                border-spacing: 0;
            }

            .table thead th {
                border-bottom: 3px solid #3e5ec9 !important;
            }

            .table tbody td {
                border-bottom: 2px solid #e6e9f2;
            }

            .table thead th+th,
            .table tbody td+td {
                border-left: 2px solid #e6e9f2;
            }

            .table thead th:first-child,
            .table tbody td:first-child {
                border-left: 2px solid #e6e9f2;
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            const searchInput = document.getElementById('searchInput');
            const paketFilter = document.getElementById('paketFilter');
            const statusFilter = document.getElementById('statusFilter');
            const resetBtn = document.getElementById('resetFilter');
            const rows = Array.from(document.querySelectorAll('table tbody tr'));

            function applyFilter() {
                const q = (searchInput.value || '').toLowerCase().trim();
                const p = (paketFilter.value || '').toLowerCase();
                const s = (statusFilter.value || '').toLowerCase();

                rows.forEach(tr => {
                    const nama = tr.dataset.nama || '';
                    const nis = tr.dataset.nis || '';
                    const paket = tr.dataset.paket || '';
                    const status = tr.dataset.status || '';

                    const matchText = !q || nama.includes(q) || nis.includes(q);
                    const matchPaket = !p || paket === p;
                    const matchStatus = !s || status === s;

                    tr.style.display = (matchText && matchPaket && matchStatus) ? '' : 'none';
                });
            }

            searchInput.addEventListener('input', applyFilter);
            paketFilter.addEventListener('change', applyFilter);
            statusFilter.addEventListener('change', applyFilter);
            resetBtn.addEventListener('click', () => {
                searchInput.value = '';
                paketFilter.value = '';
                statusFilter.value = '';
                applyFilter();
            });

            applyFilter();
        </script>
    @endpush
@endsection
