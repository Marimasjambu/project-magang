@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Tambah Admin</h3>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="tambahAdminForm" action="{{ route('atasan.tambahadmin.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name') }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email') }}" required>
                @error('email')
                    <div class="invalid-feedback">
                        {{ $message == 'The email has already been taken.' ? 'Email sudah terdaftar' : $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                <div class="input-group">
                    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required minlength="8">
                    <button class="btn btn-outline-secondary toggle-password" type="button" tabindex="-1" data-target="#password"><i class="fa fa-eye"></i></button>
                </div>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted">Password untuk login admin.</small>
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                <div class="input-group">
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required minlength="8">
                    <button class="btn btn-outline-secondary toggle-password" type="button" tabindex="-1" data-target="#password_confirmation"><i class="fa fa-eye"></i></button>
                </div>
                <small class="text-muted">Ulangi password untuk konfirmasi.</small>
            </div>

            <div class="mb-3">
                <label for="no_hp" class="form-label">No. HP</label>
                <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror"
                    value="{{ old('no_hp') }}">
                @error('no_hp')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted">Nomor handphone admin (opsional).</small>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('atasan.tambahadmin.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection

@section('scripts')
    {{-- SweetAlert2 loading animation saat submit form --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // SweetAlert2 loading on submit
            const form = document.getElementById('tambahAdminForm');
            if (form) {
                form.addEventListener('submit', function (e) {
                    Swal.fire({
                        title: 'Mohon tunggu...',
                        html: '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div><br><small>Proses pembuatan akun admin & pengiriman email verifikasi.</small>',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                });
            }

            // Toggle password visibility
            document.querySelectorAll('.toggle-password').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const target = document.querySelector(this.getAttribute('data-target'));
                    if (target) {
                        if (target.type === 'password') {
                            target.type = 'text';
                            this.querySelector('i').classList.remove('fa-eye');
                            this.querySelector('i').classList.add('fa-eye-slash');
                        } else {
                            target.type = 'password';
                            this.querySelector('i').classList.remove('fa-eye-slash');
                            this.querySelector('i').classList.add('fa-eye');
                        }
                    }
                });
            });
        });
    </script>
    {{-- Font Awesome CDN for eye icon (if not already included globally) --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-papm6Q+ua5QwQw5QwQwQwQwQwQwQwQwQwQwQwQwQwQwQwQwQwQwQwQwQwQwQwQwQwQwQwQwQwQw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    {{-- Simple SweetAlert2 popup - same as working implementation --}}
    @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '{{ session('success') }}',
                confirmButtonColor: '#3085d6'
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: '{{ session('error') }}',
                confirmButtonColor: '#d33'
            });
        </script>
    @endif

    @if(session('success') && str_contains(session('success'), 'email verifikasi'))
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
