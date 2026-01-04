@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-gradient-primary text-white py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-chalkboard-teacher me-2"></i>Daftar Instruktur
                    </h4>
                    <a href="{{ route('admin.instruktur.create') }}" class="btn btn-light shadow-sm">
                        <i class="fas fa-plus me-2"></i>Tambah Instruktur
                    </a>
                </div>
            </div>

            <div class="card-body">
                {{-- Filter & Search --}}
                <div class="row mb-4">
                    <div class="col-md-4 mb-3 mb-md-0">
                        <label class="form-label text-muted small fw-bold">
                            <i class="fas fa-filter me-1"></i>Filter Keahlian
                        </label>
                        <select id="filterKeahlian" class="form-select shadow-sm">
                            <option value="">-- Semua Keahlian --</option>
                            <option value="pengenalan komputer">Pengenalan Komputer</option>
                            <option value="desain grafis">Desain Grafis</option>
                            <option value="tkj">TKJ (Teknik Komputer dan Jaringan)</option>
                            <option value="pemrograman (desktop)">Pemrograman (Desktop)</option>
                            <option value="microsoft office">Microsoft Office</option>
                            <option value="video editing">Video Editing</option>
                            <option value="desain arsitektur">Desain Arsitektur</option>
                            <option value="pemrograman (website)">Pemrograman (Website)</option>
                            <option value="aplikasi perkantoran">Aplikasi Perkantoran</option>
                            <option value="aplikasi akuntansi">Aplikasi Akuntansi</option>
                            <option value="aplikasi statistik">Aplikasi Statistik</option>
                            <option value="pemrograman (mobile)">Pemrograman (Mobile)</option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3 mb-md-0">
                        <label class="form-label text-muted small fw-bold">
                            <i class="fas fa-filter me-1"></i>Filter Status
                        </label>
                        <select id="filterStatus" class="form-select shadow-sm">
                            <option value="">-- Semua Status --</option>
                            <option value="aktif">Aktif</option>
                            <option value="cuti">Cuti</option>
                            <option value="berhenti">Berhenti</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label text-muted small fw-bold">
                            <i class="fas fa-search me-1"></i>Pencarian
                        </label>
                        <div class="input-group shadow-sm">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" id="searchBox" class="form-control border-start-0 ps-0"
                                placeholder="Cari nama atau No HP...">
                        </div>
                    </div>
                </div>

                {{-- Table --}}
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle">
                        <thead class="table-primary text-center">
                            <tr>
                                <th style="min-width: 180px;">Nama Instruktur</th>
                                <th style="min-width: 200px;">Keahlian</th>
                                <th style="min-width: 120px;">No HP</th>
                                <th style="min-width: 100px;">Status</th>
                                <th style="min-width: 100px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            @forelse($instrukturs as $instruktur)
                                <tr class="instruktur-item"
                                    data-name="{{ Str::lower($instruktur->nama) }}"
                                    data-nohp="{{ Str::lower($instruktur->no_hp) }}"
                                    data-status="{{ Str::lower($instruktur->status) }}"
                                    data-keahlian="{{ Str::lower($instruktur->kursus->pluck('nama_kursus')->implode(' ')) }}"
                                    data-search="{{ Str::lower($instruktur->nama . ' ' . $instruktur->no_hp . ' ' . $instruktur->kursus->pluck('nama_kursus')->implode(' ')) }}">
                                    <td>
                                        <span class="fw-bold">{{ $instruktur->nama }}</span>
                                    </td>
                                    <td>
                                        @php $names = $instruktur->kursus->pluck('nama_kursus'); @endphp
                                        @if ($names->isEmpty())
                                            <span class="text-muted">-</span>
                                        @else
                                            <div class="d-flex flex-wrap gap-1">
                                                @foreach ($names as $nm)
                                                    <span class="badge bg-success">{{ $nm }}</span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </td>
                                    <td>{{ $instruktur->no_hp }}</td>
                                    <td class="text-center">
                                        @if ($instruktur->status === 'aktif')
                                            <span class="badge bg-success">Aktif</span>
                                        @elseif ($instruktur->status === 'cuti')
                                            <span class="badge bg-warning">Cuti</span>
                                        @else
                                            <span class="badge bg-danger">Berhenti</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('admin.instruktur.show', $instruktur) }}"
                                            class="btn btn-sm btn-outline-info" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr id="emptyRow">
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                        Belum ada data instruktur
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
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .bg-gradient-primary {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        }

        .table {
            font-size: 0.875rem;
            border: 2px solid #dee2e6 !important;
        }

        .table thead th {
            background: #4e73df;
            color: white;
            font-weight: 600;
            border: 2px solid #dee2e6 !important;
            padding: 0.75rem 0.5rem;
            vertical-align: middle;
        }

        .table tbody tr {
            transition: all 0.3s ease;
            border: 2px solid #dee2e6 !important;
        }

        .table tbody tr:hover {
            background: #f8f9fc;
            transform: scale(1.01);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .table td {
            padding: 0.75rem 0.5rem;
            vertical-align: middle;
            border: 2px solid #dee2e6 !important;
        }

        .badge {
            font-weight: 600;
            padding: 0.5em 0.75em;
            font-size: 0.75rem;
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

        /* Gap utility for badges */
        .gap-1 {
            gap: 0.25rem;
        }
    </style>
@endpush

@push('scripts')
    {{-- Script Filter & Search Real-time --}}
    <script>
        const searchBox = document.getElementById('searchBox');
        const filterKeahlian = document.getElementById('filterKeahlian');
        const filterStatus = document.getElementById('filterStatus');
        const items = Array.from(document.querySelectorAll('.instruktur-item'));
        const notFound = document.getElementById('notFound');
        const emptyRow = document.getElementById('emptyRow');

        function applyFilters() {
            const searchQuery = searchBox.value.trim().toLowerCase();
            const selectedKeahlian = filterKeahlian.value.toLowerCase();
            const selectedStatus = filterStatus.value.toLowerCase();

            let visible = 0;

            items.forEach(el => {
                const searchData = el.dataset.search || '';
                const keahlian = el.dataset.keahlian || '';
                const status = el.dataset.status || '';

                const matchSearch = !searchQuery || searchData.includes(searchQuery);
                const matchKeahlian = !selectedKeahlian || keahlian.includes(selectedKeahlian);
                const matchStatus = !selectedStatus || status === selectedStatus;

                const show = matchSearch && matchKeahlian && matchStatus;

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
        filterKeahlian.addEventListener('change', applyFilters);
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