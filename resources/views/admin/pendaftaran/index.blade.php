@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-graduation-cap text-primary me-2"></i>Daftar Kursus & Paket
            </h1>
            <a href="{{ route('admin.pendaftaran.pendaftarIndex') }}" class="btn btn-info shadow-sm">
                <i class="fas fa-list-alt me-2"></i>Detail Pendaftaran
            </a>
        </div>

        <!-- Filter & Search -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3 mb-md-0">
                <label class="form-label text-muted small fw-bold">
                    <i class="fas fa-filter me-1"></i>Filter Kursus
                </label>
                <select id="filterKursus" class="form-select shadow-sm">
                    <option value="">-- Semua Kursus --</option>
                    @foreach ($paketKursus->unique('nama_kursus')->sortBy('nama_kursus') as $kursus)
                        <option value="{{ Str::lower($kursus->nama_kursus) }}">{{ $kursus->nama_kursus }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mb-3 mb-md-0">
                <label class="form-label text-muted small fw-bold">
                    <i class="fas fa-layer-group me-1"></i>Filter Jenis Paket
                </label>
                <select id="filterPaket" class="form-select shadow-sm">
                    <option value="">-- Semua Paket --</option>
                    @foreach ($paketKursus->unique('jenis_paket')->sortBy('jenis_paket') as $paket)
                        <option value="{{ Str::lower($paket->jenis_paket) }}">{{ $paket->jenis_paket }}</option>
                    @endforeach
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
                        placeholder="Cari kursus...">
                </div>
            </div>
        </div>

        <!-- Tampilan Grid -->
        <div class="row" id="gridView">
            @forelse($paketKursus as $paket)
                <div class="col-xl-4 col-lg-6 col-md-6 mb-4 paket-item" data-kursus="{{ Str::lower($paket->nama_kursus) }}"
                    data-paket="{{ Str::lower($paket->jenis_paket) }}"
                    data-name="{{ Str::lower($paket->nama_kursus . ' ' . $paket->jenis_paket . ' ' . $paket->jenis_sistem_belajar . ' ' . ($paket->level ?? '')) }}">
                    <div class="card course-card shadow-sm border-0 h-100">
                        <!-- Header tanpa hamburger -->
                        <div class="card-header bg-gradient-primary text-white">
                            <div class="header-content">
                                <h5 class="course-title mb-2 fw-bold">
                                    {{ $paket->nama_kursus }}
                                </h5>
                                <span class="badge bg-white text-primary px-3 py-2">
                                    {{ $paket->jenis_paket }}
                                </span>
                            </div>
                        </div>

                        <div class="card-body pb-2">
                            <div class="course-details mb-3">
                                <div class="detail-item">
                                    <i class="fas fa-laptop-code text-info"></i>
                                    <div class="detail-content">
                                        <span class="detail-label">Sistem Belajar:</span>
                                        <span class="detail-value">{{ $paket->jenis_sistem_belajar }}</span>
                                    </div>
                                </div>

                                <div class="detail-item">
                                    <i class="fas fa-calendar-check text-warning"></i>
                                    <div class="detail-content">
                                        <span class="detail-label">Pertemuan:</span>
                                        <span class="detail-value">{{ $paket->jml_pertemuan }}x</span>
                                    </div>
                                </div>

                                @if ($paket->level)
                                    <div class="detail-item">
                                        <i class="fas fa-layer-group text-success"></i>
                                        <div class="detail-content">
                                            <span class="detail-label">Level:</span>
                                            <span class="detail-value">
                                                <span class="badge bg-success">{{ $paket->level }}</span>
                                            </span>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="price-section rounded p-3 mb-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Harga:</span>
                                    <h4 class="mb-0 text-primary fw-bold">
                                        Rp {{ number_format($paket->harga, 0, ',', '.') }}
                                    </h4>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer bg-white border-0 pt-0">
                            <a href="{{ route('admin.pendaftaran.formulir', ['kursus_id' => $paket->kursus_id, 'paket_kursus_id' => $paket->id_pkt]) }}"
                                class="btn btn-primary w-100 shadow-sm btn-hover">
                                <i class="fas fa-user-plus me-2"></i>Tambah Siswa
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center shadow-sm">
                        <i class="fas fa-info-circle me-2"></i>Belum ada data paket kursus
                    </div>
                </div>
            @endforelse

            <div id="notFoundGrid" class="col-12" style="display:none;">
                <div class="alert alert-warning text-center shadow-sm">
                    <i class="fas fa-search me-2"></i>Tidak ada data yang cocok dengan filter atau pencarian.
                </div>
            </div>
        </div>
    </div>

    {{-- Script filter & pencarian --}}
    <script>
        const searchBox = document.getElementById('searchBox');
        const filterKursus = document.getElementById('filterKursus');
        const filterPaket = document.getElementById('filterPaket');
        const items = Array.from(document.querySelectorAll('.paket-item'));
        const notFoundGrid = document.getElementById('notFoundGrid');

        function applyFilters() {
            const searchQuery = searchBox.value.trim().toLowerCase();
            const selectedKursus = filterKursus.value;
            const selectedPaket = filterPaket.value;

            let visible = 0;

            items.forEach(el => {
                const kursus = el.dataset.kursus || '';
                const paket = el.dataset.paket || '';
                const name = el.dataset.name || '';

                const matchKursus = !selectedKursus || kursus === selectedKursus;
                const matchPaket = !selectedPaket || paket === selectedPaket;
                const matchSearch = !searchQuery || name.includes(searchQuery);

                const show = matchKursus && matchPaket && matchSearch;

                el.style.display = show ? '' : 'none';
                if (show) visible++;
            });

            notFoundGrid.style.display = visible === 0 ? '' : 'none';
        }

        searchBox.addEventListener('input', applyFilters);
        filterKursus.addEventListener('change', applyFilters);
        filterPaket.addEventListener('change', applyFilters);
    </script>
@endsection

@push('styles')
    <style>
        .bg-gradient-primary {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        }

        .course-card {
            transition: all 0.3s ease;
            border-radius: 12px;
            overflow: hidden;
        }

        .course-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 28px rgba(78, 115, 223, 0.3) !important;
        }

        .course-card .card-header {
            border: none;
            padding: 1.5rem;
            border-radius: 12px 12px 0 0 !important;
        }

        .header-content {
            width: 100%;
        }

        .course-title {
            font-size: 1.15rem;
            line-height: 1.4;
            word-wrap: break-word;
            overflow-wrap: break-word;
            margin-bottom: 0.75rem !important;
            min-height: 2.8rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .card-header .badge {
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
            letter-spacing: 0.5px;
        }

        .course-card .card-body {
            padding: 1.25rem;
        }

        .course-card .card-footer {
            padding: 0 1.25rem 1.25rem;
        }

        .detail-item {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            padding: 0.75rem;
            margin-bottom: 0.5rem;
            background: #f8f9fc;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .detail-item:hover {
            background: #e9ecef;
            transform: translateX(3px);
        }

        .detail-item:last-child {
            margin-bottom: 0;
        }

        .detail-item i {
            font-size: 1.1rem;
            width: 24px;
            flex-shrink: 0;
            margin-top: 0.15rem;
        }

        .detail-content {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .detail-label {
            font-size: 0.75rem;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }

        .detail-value {
            font-size: 0.95rem;
            color: #2d3748;
            font-weight: 600;
        }

        .price-section {
            background: linear-gradient(135deg, #f0f4ff 0%, #e6edff 100%);
            border: 2px dashed #4e73df;
        }

        .price-section h4 {
            font-size: 1.4rem;
            letter-spacing: -0.5px;
        }

        .price-section .text-muted {
            font-size: 0.85rem;
            font-weight: 600;
        }

        .btn-hover {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            font-weight: 600;
            padding: 0.75rem;
        }

        .btn-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(78, 115, 223, 0.4) !important;
        }

        .btn-hover::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn-hover:hover::before {
            width: 300px;
            height: 300px;
        }

        .input-group-text {
            border-right: none;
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

        @media (max-width: 768px) {
            .course-title {
                font-size: 1rem;
                min-height: 2.5rem;
            }

            .price-section h4 {
                font-size: 1.2rem;
            }

            .detail-item {
                padding: 0.6rem;
            }

            .detail-item i {
                font-size: 1rem;
            }

            .card-header .badge {
                font-size: 0.7rem;
            }
        }
    </style>
@endpush
