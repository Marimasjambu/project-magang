<!-- filepath: d:\KULIAH\Magang\kursus\web-kursus\resources\views\atasan\monitoring\index.blade.php -->
@extends('layouts.app')

@section('content')
    <div class="container-fluid px-4"
        style="background: linear-gradient(135deg, #f5f7fa 0%, #e8eef5 100%); min-height: 100vh; padding-top: 2rem; padding-bottom: 2rem;">
        <!-- Header Section -->
        <div class="mb-4">
            <div class="d-sm-flex align-items-center justify-content-between">
                <div>
                    <h1 class="h2 mb-2 text-dark fw-bold" style="letter-spacing: -0.5px;">
                        <i class="fas fa-desktop me-3" style="color: #5d67d3; font-size: 1.8rem;"></i>Monitoring Data Kursus
                    </h1>
                    <p class="text-muted mb-0" style="font-size: 0.95rem;">Monitor data siswa dan instruktur</p>
                </div>
            </div>
        </div>

        <!-- Main Content Card with Tabs -->
        <div class="card shadow-sm"
            style="border-radius: 15px; border: none; overflow: hidden; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);">
            <!-- Tab Navigation -->
            <div class="card-header bg-white p-0"
                style="border-radius: 15px 15px 0 0; background: linear-gradient(90deg, #ffffff 0%, #f8f9fa 100%); border-bottom: 2px solid #e9ecef;">
                <ul class="nav nav-tabs card-header-tabs px-4 pt-0" id="monitoringTabs" role="tablist"
                    style="border-bottom: none;">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active px-4 py-3" id="siswa-tab" data-bs-toggle="tab" href="#siswa-content"
                            role="tab">
                            <i class="fas fa-users me-2"></i>Siswa
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link px-4 py-3" id="instruktur-tab" data-bs-toggle="tab" href="#instruktur-content"
                            role="tab">
                            <i class="fas fa-chalkboard-teacher me-2"></i>Instruktur
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Tab Content -->
            <div class="card-body p-4">
                <div class="tab-content" id="monitoringTabsContent">
                    @include('atasan.monitoring.siswa')
                    @include('atasan.monitoring.instruktur')
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.querySelectorAll('#monitoringTabs .nav-link').forEach(tab => {
            tab.addEventListener('shown.bs.tab', function(e) {
                console.log('Viewing tab:', e.target.textContent);
            });
        });
    </script>

    <style>
        #monitoringTabs .nav-link {
            color: #6c757d !important;
            border-bottom: 3px solid transparent !important;
            transition: all 0.3s ease;
            font-weight: 600;
            font-size: 0.95rem;
        }

        #monitoringTabs .nav-link:hover {
            color: #5d67d3 !important;
            border-bottom-color: #5d67d3 !important;
        }

        #monitoringTabs .nav-link.active {
            color: #5d67d3 !important;
            border-bottom-color: #5d67d3 !important;
            background-color: transparent !important;
        }

        .tab-pane {
            animation: fadeInUp 0.4s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Custom Pagination Style */
        .pagination {
            margin-bottom: 0;
        }

        .pagination .page-link {
            color: #5d67d3;
            border-color: #dee2e6;
        }

        .pagination .page-item.active .page-link {
            background-color: #5d67d3;
            border-color: #5d67d3;
        }

        .pagination .page-link:hover {
            background-color: #f0f2ff;
            color: #5d67d3;
        }
    </style>
@endsection
