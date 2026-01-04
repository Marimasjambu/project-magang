@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-gradient-primary text-white py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-users me-2"></i>Daftar Siswa
                    </h4>
                    <a href="{{ route('admin.siswa.create') }}" class="btn btn-light shadow-sm">
                        <i class="fas fa-plus me-2"></i>Tambah Siswa
                    </a>
                </div>
            </div>

            <div class="card-body">
                {{-- Stats Cards --}}
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm bg-gradient-success text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="text-white-50 mb-1">Total Siswa</h6>
                                        <h3 class="mb-0">{{ $totalSiswa }}</h3>
                                    </div>
                                    <i class="fas fa-users fa-2x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm bg-gradient-info text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="text-white-50 mb-1">Siswa Aktif</h6>
                                        <h3 class="mb-0">{{ $siswaAktif }}</h3>
                                    </div>
                                    <i class="fas fa-user-check fa-2x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm bg-gradient-warning text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="text-white-50 mb-1">Lulus</h6>
                                        <h3 class="mb-0">{{ $siswaLulus }}</h3>
                                    </div>
                                    <i class="fas fa-graduation-cap fa-2x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm bg-gradient-secondary text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="text-white-50 mb-1">Alumni</h6>
                                        <h3 class="mb-0">{{ $siswaAlumni }}</h3>
                                    </div>
                                    <i class="fas fa-award fa-2x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Filter & Search (Real-time seperti pendaftaran) --}}
                <div class="row mb-4">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="form-label text-muted small fw-bold">
                            <i class="fas fa-filter me-1"></i>Filter Status
                        </label>
                        <select id="filterStatus" class="form-select shadow-sm">
                            <option value="">-- Semua Status --</option>
                            <option value="aktif">Aktif</option>
                            <option value="lulus">Lulus</option>
                            <option value="alumni">Alumni</option>
                            <option value="berhenti">Berhenti</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-bold">
                            <i class="fas fa-search me-1"></i>Pencarian
                        </label>
                        <div class="input-group shadow-sm">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" id="searchBox" class="form-control border-start-0 ps-0"
                                placeholder="Cari nama, NIS, atau No HP...">
                        </div>
                    </div>
                </div>

                {{-- Table --}}
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle">
                        <thead class="table-primary text-center">
                            <tr>
                                <th style="min-width: 120px;">NIS</th>
                                <th style="min-width: 180px;">Nama</th>
                                <th style="min-width: 120px;">Tgl Lahir</th>
                                <th style="min-width: 150px;">Instruktur</th>
                                <th style="min-width: 120px;">No HP</th>
                                <th style="min-width: 100px;">Status</th>
                                <th style="min-width: 120px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            @forelse($siswa as $index => $s)
                                <tr class="siswa-item" data-status="{{ Str::lower($s->status) }}"
                                    data-name="{{ Str::lower($s->pendaftaran->nama ?? '') }}"
                                    data-nis="{{ Str::lower($s->nis) }}"
                                    data-nohp="{{ Str::lower($s->pendaftaran->no_hp ?? '') }}"
                                    data-search="{{ Str::lower(($s->pendaftaran->nama ?? '') . ' ' . $s->nis . ' ' . ($s->pendaftaran->no_hp ?? '')) }}">
                                    <td class="text-center">
                                        <span class="fw-semibold">{{ $s->nis }}</span>
                                    </td>
                                    <td>{{ $s->pendaftaran->nama ?? '-' }}</td>
                                    <td class="text-center">
                                        {{ optional($s->pendaftaran->tanggal_lahir)->format('d M Y') ?? '-' }}
                                    </td>
                                    <td>{{ $s->instruktur->nama ?? 'Belum ditentukan' }}</td>
                                    <td>{{ $s->pendaftaran->no_hp ?? '-' }}</td>
                                    <td class="text-center">
                                        @if ($s->status == 'aktif')
                                            <span class="badge bg-success">Aktif</span>
                                        @elseif($s->status == 'lulus')
                                            <span class="badge bg-primary">Lulus</span>
                                        @elseif($s->status == 'alumni')
                                            <span class="badge bg-secondary">Alumni</span>
                                        @elseif($s->status == 'berhenti')
                                            <span class="badge bg-danger">Berhenti</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('admin.siswa.show', $s->id_siswa) }}"
                                                class="btn btn-outline-info" title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.siswa.edit', $s->id_siswa) }}"
                                                class="btn btn-outline-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr id="emptyRow">
                                    <td colspan="7" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                        Belum ada data siswa
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    {{-- Not Found Message --}}
                    <div id="notFound" class="alert alert-warning text-center shadow-sm" style="display:none;">
                        <i class="fas fa-search me-2"></i>Tidak ada data yang cocok dengan filter atau pencarian.
                    </div>
                </div>

                {{-- PAGINATION - KEMBALIKAN INI --}}
                @if ($siswa->hasPages())
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <div class="text-muted">
                            Menampilkan <strong>{{ $siswa->firstItem() }}</strong> sampai
                            <strong>{{ $siswa->lastItem() }}</strong> dari
                            <strong>{{ $siswa->total() }}</strong> data
                        </div>
                        <div>
                            {{ $siswa->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                @else
                    <div class="mt-3 text-center text-muted">
                        Menampilkan {{ $siswa->count() }} dari {{ $siswa->total() }} data
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .bg-gradient-primary {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        }

        .bg-gradient-success {
            background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
        }

        .bg-gradient-info {
            background: linear-gradient(135deg, #36b9cc 0%, #258391 100%);
        }

        .bg-gradient-warning {
            background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%);
        }

        .bg-gradient-secondary {
            background: linear-gradient(135deg, #858796 0%, #60616f 100%);
        }

        .table {
            font-size: 0.875rem;
        }

        .table thead th {
            background: #4e73df;
            color: white;
            font-weight: 600;
            border: none;
            padding: 0.75rem 0.5rem;
            vertical-align: middle;
        }

        .table tbody tr {
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background: #f8f9fc;
            transform: scale(1.01);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .table td {
            padding: 0.75rem 0.5rem;
            vertical-align: middle;
        }

        .badge {
            font-weight: 600;
            padding: 0.5em 0.75em;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }

        .form-select {
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .form-select:hover {
            border-color: #4e73df;
        }

        .form-label {
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .input-group-text {
            border-right: none;
        }

        .card {
            border-radius: 12px;
        }

        .opacity-50 {
            opacity: 0.5;
        }

        .btn-group-sm .btn {
            padding: 0.4rem 0.8rem;
        }

        /* Pagination Custom */
        .pagination {
            margin-bottom: 0;
        }

        .page-link {
            color: #4e73df;
            border: 1px solid #dee2e6;
            padding: 0.5rem 0.75rem;
            transition: all 0.3s ease;
        }

        .page-link:hover {
            background-color: #4e73df;
            color: white;
            border-color: #4e73df;
        }

        .page-item.active .page-link {
            background-color: #4e73df;
            border-color: #4e73df;
        }

        .page-item.disabled .page-link {
            color: #6c757d;
            background-color: #fff;
        }
    </style>
@endpush

@push('scripts')
    {{-- Script Filter & Search Real-time (seperti pendaftaran) --}}
    <script>
        const searchBox = document.getElementById('searchBox');
        const filterStatus = document.getElementById('filterStatus');
        const items = Array.from(document.querySelectorAll('.siswa-item'));
        const notFound = document.getElementById('notFound');
        const emptyRow = document.getElementById('emptyRow');

        function applyFilters() {
            const searchQuery = searchBox.value.trim().toLowerCase();
            const selectedStatus = filterStatus.value;

            let visible = 0;

            items.forEach(el => {
                const status = el.dataset.status || '';
                const searchData = el.dataset.search || '';

                const matchStatus = !selectedStatus || status === selectedStatus;
                const matchSearch = !searchQuery || searchData.includes(searchQuery);

                const show = matchStatus && matchSearch;

                el.style.display = show ? '' : 'none';
                if (show) visible++;
            });

            // Show/hide not found message
            if (items.length > 0) {
                notFound.style.display = visible === 0 ? '' : 'none';
                if (emptyRow) emptyRow.style.display = 'none';
            }
        }

        searchBox.addEventListener('input', applyFilters);
        filterStatus.addEventListener('change', applyFilters);
    </script>

    @if (session('success'))
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                confirmButtonColor: '#1cc88a',
                timer: 3000,
                timerProgressBar: true
            });
        </script>
    @endif
@endpush