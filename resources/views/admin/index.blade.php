@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
        </div>

        <div class="row">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Jumlah Kursus
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    {{ $jumlahKursus ?? 0 }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-graduation-cap fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Jumlah Instruktur
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    {{ $totalInstruktur ?? 0 }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-chalkboard-teacher fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                    Jumlah Admin
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    {{ $totalAdmin ?? 0 }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-user-shield fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                    Jumlah Inventaris
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    {{ $totalInventaris ?? 0 }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-boxes fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12 mb-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-gradient-primary text-white py-3">
                        <h6 class="m-0 font-weight-bold">
                            <i class="fas fa-chart-line me-2"></i>Tren Pendaftar Kursus Per Bulan
                        </h6>
                    </div>
                    <div class="card-body" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);">
                        <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                            <canvas id="pendaftaranGrafik" height="100"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grafik Keuangan bulanan: Pemasukan vs Pengeluaran -->
            <div class="col-lg-12 mb-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-gradient-primary text-white py-3">
                        <h6 class="m-0 font-weight-bold">
                            <i class="fas fa-money-check-alt me-2"></i>Tren Keuangan Bulanan (Pemasukan vs Pengeluaran)
                        </h6>
                    </div>
                    <div class="card-body" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);">
                        <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                            <canvas id="keuanganGrafik" height="100"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctxPendaftaran = document.getElementById('pendaftaranGrafik').getContext('2d');

        const labelsPendaftaran = @json($labels ?? []);
        const dataPendaftaran = @json($data ?? []);

        // Gradient untuk area di bawah line
        const gradient = ctxPendaftaran.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(78, 115, 223, 0.4)');
        gradient.addColorStop(0.5, 'rgba(78, 115, 223, 0.2)');
        gradient.addColorStop(1, 'rgba(78, 115, 223, 0.0)');

        new Chart(ctxPendaftaran, {
            type: 'line',
            data: {
                labels: labelsPendaftaran,
                datasets: [{
                    label: 'Jumlah Pendaftar',
                    data: dataPendaftaran,
                    backgroundColor: gradient,
                    borderColor: 'rgba(78, 115, 223, 1)',
                    borderWidth: 3,
                    pointBackgroundColor: 'rgba(78, 115, 223, 1)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 3,
                    pointRadius: 6,
                    pointHoverRadius: 8,
                    pointHoverBackgroundColor: 'rgba(78, 115, 223, 1)',
                    pointHoverBorderColor: '#fff',
                    pointHoverBorderWidth: 3,
                    fill: true,
                    tension: 0.4 // Smooth curve
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    title: {
                        display: true,
                        text: 'Grafik Tren Pendaftaran Kursus',
                        font: {
                            size: 18,
                            weight: 'bold',
                            family: "'Nunito', sans-serif"
                        },
                        color: '#5a5c69',
                        padding: {
                            top: 10,
                            bottom: 20
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.85)',
                        titleFont: {
                            size: 14,
                            weight: 'bold'
                        },
                        bodyFont: {
                            size: 13
                        },
                        padding: 12,
                        cornerRadius: 8,
                        displayColors: true,
                        callbacks: {
                            label: function(context) {
                                return ' ' + context.parsed.y + ' Pendaftar';
                            }
                        }
                    },
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            color: '#5a5c69',
                            font: {
                                size: 13,
                                family: "'Nunito', sans-serif"
                            },
                            usePointStyle: true,
                            padding: 15
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            font: {
                                size: 12,
                                family: "'Nunito', sans-serif"
                            },
                            color: '#858796',
                            callback: function(value) {
                                return value + ' orang';
                            }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)',
                            drawBorder: false
                        }
                    },
                    x: {
                        ticks: {
                            font: {
                                size: 12,
                                weight: '600',
                                family: "'Nunito', sans-serif"
                            },
                            color: '#5a5c69'
                        },
                        grid: {
                            display: false,
                            drawBorder: false
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                animation: {
                    duration: 1500,
                    easing: 'easeInOutQuart'
                }
            }
        });

        // Data keuangan bulanan dari controller:
        // $keuLabels: array label (mis. ['Jan','Feb',...]) atau ['2025-01',...]
        // $keuIn: array angka pemasukan per label
        // $keuOut: array angka pengeluaran per label
        const ctxKeuangan = document.getElementById('keuanganGrafik').getContext('2d');
        const rawKeuLabels = @json($keuLabels ?? []);
        const rawKeuIn = @json($keuIn ?? []);
        const rawKeuOut = @json($keuOut ?? []);

        // Normalisasi agar Chart.js menerima data yang benar
        const keuLabels = Array.isArray(rawKeuLabels) ? rawKeuLabels.map(String) : Object.values(rawKeuLabels).map(String);
        const keuIn = (Array.isArray(rawKeuIn) ? rawKeuIn : Object.values(rawKeuIn)).map(v => Number(v) || 0);
        const keuOut = (Array.isArray(rawKeuOut) ? rawKeuOut : Object.values(rawKeuOut)).map(v => Number(v) || 0);

        // Gradient untuk tiap garis
        const gradIn = ctxKeuangan.createLinearGradient(0, 0, 0, 300);
        gradIn.addColorStop(0, 'rgba(54, 162, 235, 0.35)');
        gradIn.addColorStop(1, 'rgba(54, 162, 235, 0.0)');
        const gradOut = ctxKeuangan.createLinearGradient(0, 0, 0, 300);
        gradOut.addColorStop(0, 'rgba(255, 99, 132, 0.35)');
        gradOut.addColorStop(1, 'rgba(255, 99, 132, 0.0)');

        new Chart(ctxKeuangan, {
            type: 'line',
            data: {
                labels: keuLabels,
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: keuIn,
                        backgroundColor: gradIn,
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 3,
                        pointBackgroundColor: 'rgba(54, 162, 235, 1)',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        fill: true,
                        tension: 0.35
                    },
                    {
                        label: 'Pengeluaran',
                        data: keuOut,
                        backgroundColor: gradOut,
                        borderColor: 'rgba(255, 99, 132, 1)',
                        borderWidth: 3,
                        pointBackgroundColor: 'rgba(255, 99, 132, 1)',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        fill: true,
                        tension: 0.35
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    title: {
                        display: true,
                        text: 'Grafik Keuangan Bulanan',
                        font: { size: 18, weight: 'bold', family: "'Nunito', sans-serif" },
                        color: '#5a5c69',
                        padding: { top: 10, bottom: 20 }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.85)',
                        bodyFont: { size: 13 },
                        titleFont: { size: 14, weight: 'bold' },
                        padding: 12,
                        cornerRadius: 8,
                        callbacks: {
                            label: (ctx) => ` ${ctx.dataset.label}: Rp ${Number(ctx.parsed.y).toLocaleString('id-ID')}`
                        }
                    },
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            color: '#5a5c69',
                            font: { size: 13, family: "'Nunito', sans-serif" },
                            usePointStyle: true,
                            padding: 15
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            font: { size: 12, family: "'Nunito', sans-serif" },
                            color: '#858796',
                            callback: (v) => 'Rp ' + Number(v).toLocaleString('id-ID')
                        },
                        grid: { color: 'rgba(0, 0, 0, 0.05)', drawBorder: false }
                    },
                    x: {
                        ticks: { font: { size: 12, weight: '600', family: "'Nunito', sans-serif" }, color: '#5a5c69' },
                        grid: { display: false, drawBorder: false }
                    }
                },
                interaction: { intersect: false, mode: 'index' },
                animation: { duration: 1200, easing: 'easeInOutQuart' }
            }
        });
    </script>
@endpush

@push('styles')
    <style>
        .bg-gradient-primary {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        }

        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15) !important;
        }
    </style>
@endpush