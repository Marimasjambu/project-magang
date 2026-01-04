@extends('layouts.appsiswa')

@php
    $studentName = optional(optional($detailSiswa)->pendaftaran)->nama ?? (auth()->user()->name ?? 'Siswa');
    $programName = optional(optional($detailSiswa)->pendaftaran)->paket->jenis_paket ?? 'Belum ditentukan';
    $instrukturName =
        optional(optional($detailSiswa)->instruktur)->user->name ??
        (optional($detailSiswa)->instruktur->nama ?? 'Belum ditentukan');
    $instrukturPhone =
        optional(optional($detailSiswa)->instruktur)->no_hp ??
        (optional(optional($detailSiswa)->instruktur)->telepon ?? null);
    $statusKelas = ucfirst($detailSiswa->status ?? 'menunggu');
    $supportNumber = config('app.support_whatsapp', '628123456789');
@endphp

@section('content')
    <div class="row g-4 align-items-stretch mb-4">
        <div class="col-12">
            <div class="summary-card shadow-sm">
                <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">
                    <div>
                        <span class="badge-pill bg-success-subtle text-success mb-2">Selamat datang</span>
                        <div class="d-flex align-items-center flex-wrap gap-3">
                            <h2 class="student-name mb-0">{{ $studentName }}</h2>
                            <span class="label-muted ms-3">NIS</span>
                            <span class="fw-semibold ms-2">{{ $detailSiswa->nis ?? '-' }}</span>
                        </div>
                    </div>
                    <div>
                        <span class="status-chip bg-warning-subtle text-warning">
                            <i class="ri-award-fill"></i> Sertifikat: {{ $statusSertifikat }}
                        </span>
                    </div>
                </div>
                <hr class="my-2" style="border-top: 1.5px solid #f3f4f6;">
                <div class="row g-3 mb-2">
                    <div class="col-md-6 col-12">
                        <span class="label-muted">Instruktur</span>
                        <p class="value-text mb-1">{{ $instrukturName }}</p>
                        @php
                            $waNumber = $instrukturPhone;
                            // Jika nomor mulai dengan 08, ubah jadi 628
                            if (preg_match('/^08/', $waNumber)) {
                                $waNumber = '62' . substr($waNumber, 1);
                            }
                            // Hapus karakter non-angka
                            $waNumber = preg_replace('/\D/', '', $waNumber);
                        @endphp

                        <a href="https://wa.me/{{ $waNumber }}" target="_blank"
                            class="btn btn-outline-success btn-sm rounded-pill">
                            <i class="fab fa-whatsapp me-2"></i>Hubungi Instruktur
                        </a>
                    </div>
                    <div class="col-md-6 col-12">
                        <span class="label-muted">Program</span>
                        <p class="value-text mb-1">{{ $programName }}</p>
                    </div>
                </div>
                <div class="row g-3 mt-1">
                    <div class="col-md-6 col-12">
                        <span class="label-muted">Status Pembayaran</span>
                        @php
                            $statusBayar = optional(optional($detailSiswa)->pendaftaran)->status_pembayaran;
                        @endphp
                        @if ($statusBayar)
                            <span
                                class="badge {{ $statusBayar == 'lunas' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' }} ms-2">
                                {{ ucfirst($statusBayar) }}
                            </span>
                        @else
                            <span class="ms-2">-</span>
                        @endif
                    </div>
                    <div class="col-md-6 col-12">
                        <span class="label-muted">Jumlah Cicilan</span>
                        @php
                            $jumlahCicilan = optional(optional($detailSiswa)->pendaftaran)->jumlah_cicilan;
                        @endphp
                        <span class="fw-semibold ms-2">{{ $jumlahCicilan ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <a href="{{ route('siswa.jadwal') }}" class="feature-box feature-jadwal text-decoration-none">
                <div class="d-flex flex-column align-items-center justify-content-center py-4">
                    <i class="ri-calendar-2-line feature-icon mb-2"></i>
                    <span class="fw-bold fs-5 text-dark">Jadwal Kelas</span>
                </div>
            </a>
        </div>
        <div class="col-md-6">
            <a href="{{ route('siswa.nilai') }}" class="feature-box feature-nilai text-decoration-none">
                <div class="d-flex flex-column align-items-center justify-content-center py-4">
                    <i class="ri-file-list-3-line feature-icon mb-2"></i>
                    <span class="fw-bold fs-5 text-dark">Nilai</span>
                </div>
            </a>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        body {
            background: linear-gradient(120deg, #f3f4f6 0%, #e0e7ff 100%);
        }

        .summary-card {
            background: #fff;
            border-radius: 28px;
            padding: 1.7rem 2rem 1.2rem 2rem;
            box-shadow: 0 18px 32px rgba(15, 23, 42, .08);
            margin-bottom: 0.7rem;
        }

        .student-name {
            font-size: 2rem;
            font-weight: 800;
            color: #27336f;
        }

        .status-chip {
            background: #fef9c3;
            border-radius: 999px;
            padding: .55rem 1.2rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            font-size: 1rem;
        }

        .bg-info-subtle {
            background: #e0f2fe !important;
            color: #0ea5e9 !important;
        }

        .bg-success-subtle {
            background: #dcfce7 !important;
            color: #22c55e !important;
        }

        .bg-warning-subtle {
            background: #fef9c3 !important;
            color: #eab308 !important;
        }

        .feature-box {
            background: #f8fafc;
            border-radius: 18px;
            box-shadow: 0 4px 16px rgba(61, 86, 214, .08);
            transition: box-shadow .2s, background .2s;
            display: block;
            height: 100%;
            border: 2px solid #e0e7ff;
        }

        .feature-box:hover {
            box-shadow: 0 8px 24px rgba(61, 86, 214, .13);
            background: #e0f2fe;
            border-color: #bae6fd;
        }

        .feature-jadwal .feature-icon {
            color: #0ea5e9;
        }

        .feature-nilai .feature-icon {
            color: #eab308;
        }

        .feature-icon {
            font-size: 2.7rem;
            margin-bottom: .5rem;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 1.2rem;
        }

        .label-muted {
            text-transform: uppercase;
            font-size: .8rem;
            letter-spacing: 1px;
            color: #9ca3af;
        }

        .value-text {
            font-weight: 700;
            color: #374151;
            margin-bottom: 0;
        }

        .summary-table {
            border: 0;
            border-radius: 32px;
            background: #fff;
            box-shadow: 0 25px 45px rgba(15, 23, 42, .08);
            padding: 2.2rem;
        }

        .summary-table table td {
            padding: 1rem .7rem;
            font-size: 1rem;
            vertical-align: middle;
        }

        .summary-table .badge {
            font-size: .95rem;
            font-weight: 600;
            padding: .45em 1.1em;
            border-radius: 999px;
        }

        @media(max-width:768px) {

            .summary-card {
                border-radius: 18px;
                padding: 1.1rem 1rem .8rem 1rem;
            }

            .student-name {
                font-size: 1.3rem;
            }
        }

        @media (max-width: 600px) {
            .summary-card {
                border-radius: 14px;
                padding: 0.8rem 0.7rem 0.6rem 0.7rem;
            }

            .student-name {
                font-size: 1.1rem;
            }

            .status-chip {
                font-size: 0.95rem;
                padding: .4rem 1rem;
                margin-top: 0.6rem;
                display: block;
                text-align: left;
            }

            .d-flex.align-items-center.flex-wrap.gap-3 {
                flex-direction: column !important;
                gap: 0.2rem !important;
                align-items: flex-start !important;
            }

            .row.g-3.mb-2,
    .row.g-3.mt-1 {
        flex-direction: column !important;
        gap: 0.5rem !important;
    }

    .col-md-6.col-12 {
        width: 100% !important;
        max-width: 100% !important;
    }

    .feature-box {
        margin-bottom: 1rem;
        font-size: 0.95rem;
    }

    .feature-icon {
        font-size: 2rem;
        margin-bottom: .3rem;
    }

    .btn {
        font-size: 0.95rem;
        padding: .4rem 1rem;
    }
}

@media (max-width: 400px) {
    .summary-card {
        padding: 0.5rem 0.3rem 0.3rem 0.3rem;
    }

    .student-name {
        font-size: 0.95rem;
    }
}

        .row.g-3.mb-4 {
            margin-bottom: 0.7rem !important; /* diperkecil dari 1.5rem atau 2rem */
        }
    </style>
@endpush
