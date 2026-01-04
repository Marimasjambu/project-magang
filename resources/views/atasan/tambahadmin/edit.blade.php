@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Edit Admin</h1>
        </div>

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('atasan') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('atasan.tambahadmin.index') }}">Kelola Admin</a></li>
                <li class="breadcrumb-item"><a href="{{ route('atasan.tambahadmin.show', $user) }}">Detail Admin</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit Admin</li>
            </ol>
        </nav>

        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-10">
                <div class="card shadow-sm" style="border-radius: 15px;">
                    <div class="card-header bg-white" style="border-radius: 15px 15px 0 0;">
                        <h5 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-user-edit me-2"></i>Form Edit Admin
                        </h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('atasan.tambahadmin.update', $user) }}" method="POST" id="editAdminForm">
                            @csrf
                            @method('PUT')

                            <!-- Nama Lengkap -->
                            <div class="mb-3">
                                <label for="name" class="form-label">
                                    <i class="fas fa-user me-2"></i>Nama Lengkap <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                    id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Masukkan nama lengkap admin</small>
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope me-2"></i>Email <span class="text-danger">*</span>
                                </label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                    id="email" name="email" value="{{ old('email', $user->email) }}" required readonly>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Email akan digunakan untuk login (tidak dapat diubah)</small>
                            </div>

                            <!-- Role (Hidden - Always Admin) -->
                            <input type="hidden" name="role" value="admin">

                            <!-- No. HP -->
                            <div class="mb-3">
                                <label for="no_hp" class="form-label">
                                    <i class="fas fa-phone me-2"></i>No. HP
                                </label>
                                <input type="text" class="form-control @error('no_hp') is-invalid @enderror"
                                    id="no_hp" name="no_hp" value="{{ old('no_hp', $user->admin->no_hp ?? '') }}">
                                @error('no_hp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Nomor handphone admin (opsional)</small>
                            </div>

                            <!-- Informasi User -->
                            <div class="alert alert-info" role="alert">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Informasi User:</strong>
                                <ul class="mb-0 mt-2">
                                    <li><strong>ID User:</strong> {{ $user->id }}</li>
                                    <li><strong>Email Terverifikasi:</strong>
                                        @if ($user->email_verified_at)
                                            <span class="text-success">Ya
                                                ({{ $user->email_verified_at->format('d M Y H:i') }})</span>
                                        @else
                                            <span class="text-warning">Belum</span>
                                        @endif
                                    </li>
                                    <li><strong>Terdaftar Sejak:</strong> {{ $user->created_at ? $user->created_at->format('d M Y H:i') : '-' }}</li>
                                    <li><strong>Terakhir Update:</strong> {{ $user->updated_at ? $user->updated_at->format('d M Y H:i') : '-' }}</li>
                                </ul>
                            </div>

                            <!-- Informasi Admin -->
                            <div class="alert alert-info" role="alert">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Informasi:</strong> Semua akun yang dikelola di sini adalah akun Admin.
                            </div>

                            <!-- Buttons -->
                            <div class="d-flex justify-content-between">
                                <div>
                                    <a href="{{ route('atasan.tambahadmin.show', $user) }}" class="btn btn-secondary me-2">
                                        <i class="fas fa-arrow-left me-2"></i>Kembali
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>Update Admin
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Show popup notifications for success/error messages
        @if(session('success'))
            document.addEventListener('DOMContentLoaded', function() {
                // Create popup element
                const popup = document.createElement('div');
                popup.className = 'alert alert-success alert-dismissible fade show position-fixed';
                popup.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
                popup.innerHTML = `
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                document.body.appendChild(popup);

                // Auto remove after 5 seconds
                setTimeout(() => {
                    if (popup.parentNode) {
                        popup.remove();
                    }
                }, 5000);
            });
        @endif

        @if(session('error'))
            document.addEventListener('DOMContentLoaded', function() {
                // Create popup element
                const popup = document.createElement('div');
                popup.className = 'alert alert-danger alert-dismissible fade show position-fixed';
                popup.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
                popup.innerHTML = `
                    <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                document.body.appendChild(popup);

                // Auto remove after 5 seconds
                setTimeout(() => {
                    if (popup.parentNode) {
                        popup.remove();
                    }
                }, 5000);
            });
        @endif

        // Form validation
        document.getElementById('editAdminForm').addEventListener('submit', function(e) {
            // No role validation needed since role is hidden and always admin
        });
    </script>
@endsection
