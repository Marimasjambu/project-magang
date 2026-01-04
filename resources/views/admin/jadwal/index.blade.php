@extends('layouts.app')

@section('content')
    <div class="page-wrapper py-4">
        <div class="page-hero mb-4">
            <div class="page-hero__icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <div>
                <h1 class="page-hero__title mb-1">Pilih Kalender</h1>
                
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <a href="{{ route('admin.jadwal.siswa') }}" class="calendar-tile text-decoration-none h-100">
                    <div class="calendar-tile__icon bg-soft-primary text-primary">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <h5 class="calendar-tile__title">Jadwal Siswa</h5>
                    <p class="calendar-tile__desc">Kalender berdasarkan data pendaftaran siswa.</p>
                    <span class="calendar-tile__cta">
                        Lihat <i class="fas fa-arrow-right ms-1"></i>
                    </span>
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ route('admin.jadwal.instruktur') }}" class="calendar-tile text-decoration-none h-100">
                    <div class="calendar-tile__icon bg-soft-success text-success">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <h5 class="calendar-tile__title">Jadwal Instruktur</h5>
                    <p class="calendar-tile__desc">Kelola jadwal instruktur dan tambah pertemuan.</p>
                    <span class="calendar-tile__cta">
                        Lihat <i class="fas fa-arrow-right ms-1"></i>
                    </span>
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ route('admin.jadwal.fasilitas') }}" class="calendar-tile text-decoration-none h-100">
                    <div class="calendar-tile__icon bg-soft-warning text-warning">
                        <i class="fas fa-building"></i>
                    </div>
                    <h5 class="calendar-tile__title">Jadwal Fasilitas</h5>
                    <p class="calendar-tile__desc">Kalender pemakaian ruangan dan peralatan.</p>
                    <span class="calendar-tile__cta">
                        Lihat <i class="fas fa-arrow-right ms-1"></i>
                    </span>
                </a>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .page-wrapper {
            min-height: calc(100vh - 200px);
        }

        .page-hero {
            display: flex;
            gap: 1.25rem;
            align-items: center;
            background: linear-gradient(120deg, #5676ff 0%, #3a56c9 100%);
            border-radius: 18px;
            padding: 1.75rem 2rem;
            color: #fff;
            box-shadow: 0 12px 32px rgba(45, 73, 255, 0.18);
        }

        .page-hero__icon {
            width: 58px;
            height: 58px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.15);
            display: grid;
            place-items: center;
            font-size: 1.8rem;
        }

        .page-hero__title {
            font-weight: 800;
            font-size: 2rem;
            letter-spacing: .3px;
        }

        .page-hero__subtitle {
            font-size: 0.95rem;
            color: rgba(255, 255, 255, 0.85);
        }

        .calendar-tile {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            background-color: #fff;
            border-radius: 18px;
            padding: 1.75rem;
            box-shadow: 0 12px 30px rgba(17, 24, 39, 0.08);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
            border: 1px solid rgba(226, 232, 240, 0.6);
            color: inherit;
        }

        .calendar-tile__icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            display: grid;
            place-items: center;
            font-size: 1.6rem;
        }

        .calendar-tile__title {
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 0;
        }

        .calendar-tile__desc {
            color: #4b5563;
            margin-bottom: 0;
            min-height: 48px;
        }

        .calendar-tile__cta {
            margin-top: auto;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            background: rgba(86, 118, 255, 0.12);
            color: #3a56c9;
            font-weight: 600;
            padding: 0.4rem 0.85rem;
            border-radius: 999px;
            transition: background 0.18s ease, transform 0.18s ease;
        }

        .calendar-tile:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 38px rgba(17, 24, 39, 0.12);
        }

        .calendar-tile:hover .calendar-tile__cta {
            background: rgba(86, 118, 255, 0.2);
            transform: translateX(4px);
        }

        .bg-soft-primary {
            background: rgba(86, 118, 255, 0.12);
        }

        .bg-soft-success {
            background: rgba(52, 211, 153, 0.16);
        }

        .bg-soft-warning {
            background: rgba(252, 211, 77, 0.16);
        }

        @media (max-width: 991px) {
            .page-hero {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
    <script src="{{ asset('js/jadwal-fasilitas.js') }}"></script>
@endpush
