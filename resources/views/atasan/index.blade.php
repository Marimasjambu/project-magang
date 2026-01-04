@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard Atasan</h1>
    </div>

    <!-- Summary Cards -->
    <div class="row justify-content-center mb-4">
        <!-- Card: Jumlah Admin -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow-sm h-100" style="border-radius: 15px; border-left-width: 5px;">
                <div class="card-body text-center">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-2">Jumlah Admin</div>
                    <h1 class="display-4 font-weight-bold text-primary">{{ $jumlahAdmin ?? 0 }}</h1>
                    <i class="fas fa-user-shield fa-2x text-primary opacity-25"></i>
                </div>
            </div>
        </div>

        <!-- Card: Jumlah Inventaris -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow-sm h-100" style="border-radius: 15px; border-left-width: 5px;">
                <div class="card-body text-center">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-2">Jumlah Inventaris</div>
                    <h1 class="display-4 font-weight-bold text-success">{{ $jumlahInventaris ?? 0 }}</h1>
                    <i class="fas fa-boxes fa-2x text-success opacity-25"></i>
                </div>
            </div>
        </div>

        <!-- Card: Jumlah Transaksi -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow-sm h-100" style="border-radius: 15px; border-left-width: 5px;">
                <div class="card-body text-center">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-2">Jumlah Transaksi</div>
                    <h1 class="display-4 font-weight-bold text-info">{{ $jumlahTransaksi ?? 0 }}</h1>
                    <i class="fas fa-exchange-alt fa-2x text-info opacity-25"></i>
                </div>
            </div>
        </div>

        <!-- Card: Jumlah Arsip Surat -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow-sm h-100" style="border-radius: 15px; border-left-width: 5px;">
                <div class="card-body text-center">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-2">Jumlah Arsip Surat</div>
                    <h1 class="display-4 font-weight-bold text-warning">{{ $jumlahArsipSurat ?? 0 }}</h1>
                    <i class="fas fa-file-alt fa-2x text-warning opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row mb-4">
        <!-- Transaction Trend Chart -->
        <div class="col-xl-12 col-lg-12 mb-4">
            <div class="card shadow-sm" style="border-radius: 15px;">
                <div class="card-header bg-white" style="border-radius: 15px 15px 0 0;">
                    <h6 class="m-0 font-weight-bold text-success">
                        <i class="fas fa-chart-line me-2"></i>Tren Transaksi (6 Bulan Terakhir)
                    </h6>
                </div>
                <div class="card-body">
                    <canvas id="transactionChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Section -->
    <div class="row">
        <!-- Inventory Status Chart -->
        <div class="col-xl-6 col-lg-6 mb-4">
            <div class="card shadow-sm" style="border-radius: 15px;">
                <div class="card-header bg-white" style="border-radius: 15px 15px 0 0;">
                    <h6 class="m-0 font-weight-bold text-info">
                        <i class="fas fa-chart-pie me-2"></i>Status Inventaris
                    </h6>
                </div>
                <div class="card-body">
                    <canvas id="inventoryChart" height="250"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Admin Activities -->
        <div class="col-xl-6 col-lg-6 mb-4">
            <div class="card shadow-sm" style="border-radius: 15px;">
                <div class="card-header bg-white" style="border-radius: 15px 15px 0 0;">
                    <h6 class="m-0 font-weight-bold text-warning">
                        <i class="fas fa-history me-2"></i>Aktivitas Admin Terbaru
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-borderless">
                            <thead>
                                <tr>
                                    <th class="text-muted small">Nama</th>
                                    <th class="text-muted small">Email</th>
                                    <th class="text-muted small">Tanggal Dibuat</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentActivities ?? [] as $activity)
                                <tr>
                                    <td class="font-weight-bold">{{ $activity['name'] ?? 'N/A' }}</td>
                                    <td class="text-muted">{{ $activity['email'] ?? 'N/A' }}</td>
                                    <td class="text-muted small">{{ isset($activity['created_at']) ? date('d M Y', strtotime($activity['created_at'])) : 'N/A' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">
                                        <i class="fas fa-info-circle me-2"></i>Tidak ada aktivitas admin terbaru
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Default data if no data available
    const defaultLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
    const defaultValues = [0, 0, 0, 0, 0, 0];

    // Transaction Line Chart
    const transactionCtx = document.getElementById('transactionChart');
    if (transactionCtx) {
        const transactionLabels = @json($transactionLabels ?? []);
        const pemasukanValues = @json($pemasukanValues ?? []);
        const pengeluaranValues = @json($pengeluaranValues ?? []);

        new Chart(transactionCtx.getContext('2d'), {
            type: 'line',
            data: {
                labels: transactionLabels.length > 0 ? transactionLabels : defaultLabels,
                datasets: [{
                    label: 'Pemasukan',
                    data: pemasukanValues.length > 0 ? pemasukanValues : defaultValues,
                    borderColor: 'rgba(25, 135, 84, 1)',
                    backgroundColor: 'rgba(25, 135, 84, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: 'rgba(25, 135, 84, 1)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8,
                }, {
                    label: 'Pengeluaran',
                    data: pengeluaranValues.length > 0 ? pengeluaranValues : defaultValues,
                    borderColor: 'rgba(220, 53, 69, 1)',
                    backgroundColor: 'rgba(220, 53, 69, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: 'rgba(220, 53, 69, 1)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    // Inventory Pie Chart
    const inventoryCtx = document.getElementById('inventoryChart');
    if (inventoryCtx) {
        const inventoryLabels = @json($inventoryLabels ?? []);
        const inventoryValues = @json($inventoryValues ?? []);

        new Chart(inventoryCtx.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: inventoryLabels.length > 0 ? inventoryLabels : ['Tidak ada data'],
                datasets: [{
                    data: inventoryValues.length > 0 ? inventoryValues : [1],
                    backgroundColor: inventoryValues.length > 0 ? [
                        'rgba(13, 110, 253, 0.8)',
                        'rgba(25, 135, 84, 0.8)',
                        'rgba(255, 193, 7, 0.8)',
                        'rgba(220, 53, 69, 0.8)',
                        'rgba(108, 117, 125, 0.8)'
                    ] : ['rgba(108, 117, 125, 0.3)'],
                    borderColor: inventoryValues.length > 0 ? [
                        'rgba(13, 110, 253, 1)',
                        'rgba(25, 135, 84, 1)',
                        'rgba(255, 193, 7, 1)',
                        'rgba(220, 53, 69, 1)',
                        'rgba(108, 117, 125, 1)'
                    ] : ['rgba(108, 117, 125, 0.5)'],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                cutout: '60%'
            }
        });
    }
});
</script>
@endsection
