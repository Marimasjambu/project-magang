@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Detail Admin</h1>
            <a href="{{ route('atasan.tambahadmin.index') }}"
                class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali ke Daftar
            </a>
        </div>

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('atasan') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('atasan.tambahadmin.index') }}">Kelola Admin</a></li>
                <li class="breadcrumb-item active" aria-current="page">Detail Admin</li>
            </ol>
        </nav>

        <div class="row">
            <!-- Profile Card -->
            <div class="col-xl-4 col-lg-5 mb-4">
                <div class="card shadow-sm" style="border-radius: 15px;">
                    <div class="card-body text-center">
                        <!-- Profile Picture -->
                        <div class="mx-auto mb-3" style="width: 80px; height: 80px;">
                            @php
                                $rawFoto = $user->profile_photo;
                                $hasPhoto = $rawFoto && is_file(public_path('uploads/profile_photos/' . $rawFoto));
                                $fotoUrl = $hasPhoto ? asset('uploads/profile_photos/' . $rawFoto) : asset('assets/images/undraw_profile_2.svg');
                            @endphp
                            <img src="{{ $fotoUrl }}" alt="Foto Admin" class="rounded-circle img-fluid border" style="width: 80px; height: 80px; object-fit: cover;"
                                 onerror="this.onerror=null;this.src='{{ asset('assets/images/undraw_profile_2.svg') }}'">
                        </div>

                        <!-- User Info -->
                        <h4 class="font-weight-bold text-primary">{{ $user->name }}</h4>
                        <p class="text-muted mb-2">
                            <span class="badge bg-primary">Admin</span>
                        </p>

                        <!-- Contact Info (removed, info moved to table below) -->
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card shadow-sm" style="border-radius: 15px;">
                    <div class="card-header bg-white" style="border-radius: 15px 15px 0 0;">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-cogs me-2"></i>Aksi Cepat
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <div class="row g-2">
                                <div class="col-12 col-md-6">
                                    <a href="{{ route('atasan.tambahadmin.edit', $user) }}" class="btn btn-warning w-100">
                                        <i class="fas fa-edit me-2"></i>Edit Admin
                                    </a>
                                </div>
                                @if ($user->role !== 'atasan')
                                <div class="col-12 col-md-6">
                                    <form action="{{ route('atasan.tambahadmin.destroy', $user) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus admin {{ $user->name }}? Tindakan ini tidak dapat dibatalkan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger w-100">
                                            <i class="fas fa-trash me-2"></i>Hapus Admin
                                        </button>
                                    </form>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detail Information -->
            <div class="col-xl-8 col-lg-7">
                <div class="card shadow-sm" style="border-radius: 15px;">
                    <div class="card-header bg-white" style="border-radius: 15px 15px 0 0;">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-info-circle me-2"></i>Informasi Detail
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="font-weight-bold text-muted">Informasi Akun</h6>
                                <table class="table table-borderless">
                                    <tr>
                                        <td class="text-muted">Email:</td>
                                        <td class="font-weight-bold">{{ $user->email }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">No. HP:</td>
                                        <td class="font-weight-bold">
                                            @if ($user->admin && $user->admin->no_hp)
                                                {{ $user->admin->no_hp }}
                                            @else
                                                <span class="text-muted">Belum diisi</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Role:</td>
                                        <td class="font-weight-bold">{{ ucfirst($user->role) }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Status Email:</td>
                                        <td>
                                            @if ($user->email_verified_at)
                                                <span class="text-success">
                                                    <i class="fas fa-check-circle me-1"></i>Terverifikasi
                                                </span>
                                            @else
                                                <span class="text-warning">
                                                    <i class="fas fa-exclamation-triangle me-1"></i>Belum Verifikasi
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            <div class="col-md-6">
                                <h6 class="font-weight-bold text-muted">Informasi Waktu</h6>
                                <table class="table table-borderless">
                                    <tr>
                                        <td class="text-muted">Dibuat:</td>
                                        <td class="font-weight-bold">
                                            {{ $user->created_at ? $user->created_at->format('d M Y H:i') : '-' }}
                                            <br>
                                            <small
                                                class="text-muted">{{ $user->created_at ? $user->created_at->diffForHumans() : '-' }}</small>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Diupdate:</td>
                                        <td class="font-weight-bold">
                                            {{ $user->updated_at ? $user->updated_at->format('d M Y H:i') : '-' }}
                                            <br>
                                            <small
                                                class="text-muted">{{ $user->updated_at ? $user->updated_at->diffForHumans() : '-' }}</small>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <!-- Additional Information -->
                        @if ($user->detailSiswa)
                            <div class="mt-4">
                                <h6 class="font-weight-bold text-muted">Informasi Tambahan</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <table class="table table-borderless">
                                            <tr>
                                                <td class="text-muted">No. HP:</td>
                                                <td class="font-weight-bold">{{ $user->detailSiswa->no_hp ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted">Alamat:</td>
                                                <td class="font-weight-bold">{{ $user->detailSiswa->alamat ?? '-' }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        <table class="table table-borderless">
                                            <tr>
                                                <td class="text-muted">Tempat Lahir:</td>
                                                <td class="font-weight-bold">{{ $user->detailSiswa->tempat_lahir ?? '-' }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted">Tanggal Lahir:</td>
                                                <td class="font-weight-bold">
                                                    @if ($user->detailSiswa->tanggal_lahir)
                                                        {{ \Carbon\Carbon::parse($user->detailSiswa->tanggal_lahir)->format('d M Y') }}
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    @if ($user->role !== 'atasan')
        <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title text-danger" id="deleteModalLabel">
                            <i class="fas fa-exclamation-triangle me-2"></i>Hapus Admin
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Apakah Anda yakin ingin menghapus admin <strong>{{ $user->name }}</strong>?</p>
                        <div class="alert alert-warning">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Peringatan:</strong> Tindakan ini tidak dapat dibatalkan.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <form action="{{ route('atasan.tambahadmin.destroy', $user) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash me-2"></i>Ya, Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Reset Password Modal -->
    <div class="modal fade" id="resetPasswordModal" tabindex="-1" aria-labelledby="resetPasswordModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="resetPasswordModalLabel">
                        <i class="fas fa-key me-2"></i>Reset Password
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('atasan.tambahadmin.reset-password', $user) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <p>Reset password untuk admin <strong>{{ $user->name }}</strong>?</p>
                        <div class="mb-3">
                            <label for="new_password" class="form-label">Password Baru</label>
                            <input type="password" class="form-control" id="new_password" name="password" required
                                minlength="8">
                            <small class="form-text text-muted">Minimal 8 karakter</small>
                        </div>
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Konfirmasi Password</label>
                            <input type="password" class="form-control" id="confirm_password"
                                name="password_confirmation" required minlength="8">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Reset Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Show popup notifications for success/error messages
        @if (session('success'))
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

        @if (session('error'))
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

        // Password confirmation validation
        document.getElementById('confirm_password').addEventListener('input', function() {
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = this.value;

            if (newPassword !== confirmPassword) {
                this.setCustomValidity('Password tidak cocok');
            } else {
                this.setCustomValidity('');
            }
        });
    </script>
@endsection
