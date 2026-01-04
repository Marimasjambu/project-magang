@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Kelola Admin</h1>
            <a href="{{ route('atasan.tambahadmin.create') }}"
                class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Admin Baru
            </a>
        </div>

        <!-- Admin List Table -->
        <div class="card shadow-sm" style="border-radius: 15px;">
            <div class="card-header bg-white d-flex justify-content-between align-items-center"
                style="border-radius: 15px 15px 0 0;">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-users-cog me-2"></i>Daftar Admin
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center">#</th>
                                <th>Nama Lengkap</th>
                                <th>Email</th>
                                <th>No. HP</th>
                                <th>Tanggal Dibuat</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $index => $user)
                                <tr>
                                    <td class="text-center font-weight-bold">{{ $users->firstItem() + $index }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <h6 clasros="font-weight-bold mb-0">{{ $user->name }}</h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <i class="fas fa-envelope text-muted me-2"></i>{{ $user->email }}
                                    </td>
                                    <td>
                                        <i class="fas fa-phone text-muted me-2"></i>
                                        @if ($user->admin && $user->admin->no_hp)
                                            {{ $user->admin->no_hp }}
                                        @else
                                            <span class="text-muted">Belum diisi</span>
                                        @endif
                                    </td>
                                    <td>
                                        <i class="fas fa-calendar text-muted me-2"></i>
                                        {{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}
                                        <br>
                                        <small
                                            class="text-muted">{{ $user->created_at ? $user->created_at->diffForHumans() : '-' }}</small>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('atasan.tambahadmin.show', $user) }}"
                                                class="btn btn-sm btn-info" title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">Belum ada admin</h5>
                                        <p class="text-muted">Tambahkan admin pertama untuk memulai</p>
                                        <a href="{{ route('atasan.tambahadmin.create') }}" class="btn btn-primary">
                                            <i class="fas fa-plus me-2"></i>Tambah Admin Pertama
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if ($users->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    {{-- Simple SweetAlert2 popup - same as working implementation --}}
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '{{ session('success') }}',
                confirmButtonColor: '#3085d6'
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: '{{ session('error') }}',
                confirmButtonColor: '#d33'
            });
        </script>
    @endif

    @if (session('success') && str_contains(session('success'), 'email verifikasi'))
        <script>
            Swal.fire({
                icon: 'info',
                title: 'Email Verifikasi Terkirim!',
                html: '<strong>Email verifikasi telah dikirim ke admin baru.</strong><br><small>{{ session('success') }}</small>',
                confirmButtonColor: '#17a2b8',
                confirmButtonText: 'Mengerti'
            });
        </script>
    @endif
@endsection
