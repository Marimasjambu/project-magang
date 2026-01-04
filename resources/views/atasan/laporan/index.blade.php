@extends('layouts.app')

<link rel="stylesheet" href="{{ asset('css/laporan.css') }}">

@section('content')
    <div class="container-fluid px-4" style="background: linear-gradient(135deg, #f5f7fa 0%, #e8eef5 100%); min-height: 100vh; padding-top: 2rem; padding-bottom: 2rem;">
        <!-- Header Section -->
        <div class="mb-4">
            <div class="d-sm-flex align-items-center justify-content-between">
                <div>
                    <h1 class="h2 mb-2 text-dark fw-bold" style="letter-spacing: -0.5px;">
                        <i class="fas fa-chart-line me-3" style="color: #5d67d3; font-size: 1.8rem;"></i>Laporan Monitoring
                    </h1>
                </div>
            </div>
        </div>

        <!-- Filter Card -->
        <div class="card shadow-sm mb-4" style="border-radius: 15px; border: none; border-left: 5px solid #5d67d3; background: white; overflow: hidden;">
            <div class="card-body p-4">
                <div class="row align-items-center g-3">
                    <div class="col-lg-6 col-md-12">
                        <h6 class="mb-3 fw-bold text-dark" style="font-size: 0.95rem;">
                            <i class="fas fa-filter me-2" style="color: #5d67d3;"></i>Filter Data
                        </h6>
                        @include('atasan.laporan.partials.filter')
                    </div>
                    <div class="col-lg-6 col-md-12">
                        <div class="d-flex gap-2 justify-content-md-end justify-content-start">
                            <button class="btn" id="downloadPdfBtn" style="border-radius: 12px; background: linear-gradient(135deg, #5d67d3 0%, #4a5bc9 100%); color: white; border: none; font-weight: 600; padding: 0.6rem 1.5rem; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(93, 103, 211, 0.2);" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 6px 20px rgba(93, 103, 211, 0.4)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(93, 103, 211, 0.2)';">
                                <i class="fas fa-download me-2"></i>Download PDF
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Card with Tabs -->
        <div class="card shadow-sm" style="border-radius: 15px; border: none; overflow: hidden; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);">
            <!-- Tab Navigation -->
            <div class="card-header bg-white p-0" style="border-radius: 15px 15px 0 0; background: linear-gradient(90deg, #ffffff 0%, #f8f9fa 100%); border-bottom: 2px solid #e9ecef;">
                <ul class="nav nav-tabs card-header-tabs px-4 pt-0" id="reportTabs" role="tablist" style="border-bottom: none;">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active px-0 py-3" id="inventaris-tab" data-bs-toggle="tab" href="#inventaris-content" role="tab" style="font-size: 0.95rem; font-weight: 600; color: #6c757d; border: none; border-bottom: 3px solid transparent; transition: all 0.3s ease; position: relative; margin-right: 2rem;">
                            <i class="fas fa-boxes me-2" style="color: #5d67d3; font-size: 1rem;"></i>Inventaris
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link px-0 py-3" id="transaksi-tab" data-bs-toggle="tab" href="#transaksi-content" role="tab" style="font-size: 0.95rem; font-weight: 600; color: #6c757d; border: none; border-bottom: 3px solid transparent; transition: all 0.3s ease; position: relative; margin-right: 2rem;">
                            <i class="fas fa-exchange-alt me-2" style="color: #5d67d3; font-size: 1rem;"></i>Transaksi
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link px-0 py-3" id="surat-tab" data-bs-toggle="tab" href="#surat-content" role="tab" style="font-size: 0.95rem; font-weight: 600; color: #6c757d; border: none; border-bottom: 3px solid transparent; transition: all 0.3s ease; position: relative;">
                            <i class="fas fa-envelope me-2" style="color: #5d67d3; font-size: 1rem;"></i>Surat
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Tab Content -->
            <div class="card-body p-4">
                <div class="tab-content" id="reportTabsContent">
                    @include('atasan.laporan.inventaris')
                    @include('atasan.laporan.transaksi')
                    @include('atasan.laporan.surat')
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="{{ asset('js/laporan.js') }}"></script>
    <style>
        /* Modern Tab Styling */
        #reportTabs .nav-link {
            color: #6c757d !important;
            border-bottom: 3px solid transparent !important;
            transition: all 0.3s ease;
        }

        #reportTabs .nav-link:hover {
            color: #5d67d3 !important;
            border-bottom-color: #5d67d3 !important;
        }

        #reportTabs .nav-link.active {
            color: #5d67d3 !important;
            border-bottom-color: #5d67d3 !important;
            background-color: transparent !important;
        }

        /* Tab Content Animation */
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

        /* Smooth scroll */
        html {
            scroll-behavior: smooth;
        }
    </style>
@endsection