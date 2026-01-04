@extends('layouts.app')

@push('styles')
    <style>
        #emailWarning {
            font-size: 0.875rem;
            padding: 0.5rem 0.75rem;
        }

        .profile-card {
            border-radius: 16px
        }

        .avatar-wrap {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            overflow: hidden;
            background: #f5f7fb;
            display: flex;
            align-items: center;
            justify-content: center
        }

        .avatar-img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%
        }

        .info-label {
            font-weight: 600;
            color: #6c757d
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Profile Admin</h1>
            <a href="{{ route('admin') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow mb-4 profile-card">
                    <div class="card-header py-3">
                        <h6 class="m-0 fw-bold text-primary">Informasi Profile</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Avatar + Nama -->
                            <div class="col-md-4 text-center">
                                @php
                                    $rawFoto = auth()->user()->profile_photo;
                                    $hasPhoto = $rawFoto && is_file(public_path('uploads/profile_photos/' . $rawFoto));
                                    $fotoUrl = $hasPhoto
                                        ? asset('uploads/profile_photos/' . $rawFoto)
                                        : asset('assets/images/undraw_profile_2.svg');
                                @endphp

                                <img id="profileImage" class="img-fluid rounded-circle mb-3" src="{{ $fotoUrl }}"
                                    alt="Profile Picture" style="width:150px;height:150px;object-fit:cover;"
                                    onerror="this.onerror=null;this.src='{{ asset('assets/images/undraw_profile_2.svg') }}'">

                                <h5 class="text-primary">{{ auth()->user()->name }}</h5>
                                <p class="text-muted">Admin</p>

                                @if ($hasPhoto)
                                    <button type="button" id="deletePhotoBtn" class="btn btn-sm btn-danger mt-2"
                                        data-url="{{ route('admin.profile.update') }}">
                                        <i class="fas fa-trash"></i> Hapus Foto
                                    </button>
                                @endif
                            </div>

                            <!-- Detail Info -->
                            <div class="col-md-8">
                                <div class="row">
                                    <div class="col-sm-6"><span class="info-label">Nama
                                            Lengkap:</span><br>{{ auth()->user()->name }}</div>
                                    <div class="col-sm-6"><span
                                            class="info-label">Email:</span><br>{{ auth()->user()->email }}</div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-sm-6"><span class="info-label">Password:</span><br><span
                                            class="text-muted">********</span></div>
                                    <div class="col-sm-6"><span class="info-label">Role:</span><br>Admin</div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-sm-6"><span class="info-label">Status:</span><br><span
                                            class="badge bg-success">Aktif</span></div>
                                </div>
                                <hr>
                                <div class="text-end">
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#editProfileModal">
                                        <i class="fas fa-edit"></i> Edit Profile
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Edit -->
            <div class="modal fade" id="editProfileModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form id="editProfileForm" enctype="multipart/form-data" method="POST"
                        action="{{ route('admin.profile.update') }}" class="modal-content">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Profile</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            <div id="editFormErrors" class="alert alert-danger d-none"></div>

                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" name="name" value="{{ auth()->user()->name }}"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" id="emailInput" name="email"
                                    value="{{ auth()->user()->email }}" required>
                                <div id="emailWarning" class="alert alert-warning mt-2 d-none">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    <strong>Peringatan:</strong> Jika Anda mengubah email, Anda akan logout otomatis dan
                                    harus
                                    melakukan verifikasi email ulang sebelum dapat login kembali.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Password Baru (opsional)</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="password" name="password"
                                        autocomplete="new-password">
                                    <button type="button" class="btn btn-outline-secondary toggle-password"
                                        data-target="#password">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <small class="text-muted">Kosongkan jika tidak ingin mengubah password. Minimal 8
                                    karakter.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Konfirmasi Password Baru</label>
                                <div class="input-group">
                                    <input type="password" id="password_confirmation" class="form-control"
                                        name="password_confirmation">
                                    <button type="button" class="btn btn-outline-secondary toggle-password"
                                        data-target="#password_confirmation"><i class="fas fa-eye"></i></button>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Foto Profile</label>
                                @if ($hasPhoto)
                                    <div class="mb-2">
                                        <img src="{{ $fotoUrl }}" alt="Current Photo" class="img-thumbnail"
                                            style="max-height: 100px;">
                                    </div>
                                @endif
                                <input type="file" class="form-control" name="profile_photo" accept="image/*">
                                <small class="text-muted">JPG, PNG, GIF. Maks 2MB. Kosongkan jika tidak ingin
                                    mengubah.</small>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modalEl = document.getElementById('editProfileModal');
            const editForm = document.getElementById('editProfileForm');
            const nameInput = editForm?.querySelector('input[name="name"]');
            const emailInput = document.getElementById('emailInput');
            const pwdInput = document.getElementById('password');
            const pwdConfInput = document.getElementById('password_confirmation');
            const photoInput = editForm?.querySelector('input[name="profile_photo"]');
            const emailWarning = document.getElementById('emailWarning');
            const DEFAULT_AVATAR = '{{ asset('assets/images/undraw_profile_2.svg') }}';

            // simpan nilai awal saat modal dibuka
            let initial = {
                name: nameInput?.value || '',
                email: emailInput?.value || '',
            };

            modalEl?.addEventListener('show.bs.modal', () => {
                initial.name = nameInput?.value || '';
                initial.email = emailInput?.value || '';
                if (pwdInput) pwdInput.value = '';
                if (pwdConfInput) pwdConfInput.value = '';
                if (photoInput) photoInput.value = '';
                if (emailWarning) emailWarning.classList.add('d-none');
            });

            // reset ke nilai awal saat modal ditutup
            modalEl?.addEventListener('hidden.bs.modal', () => {
                if (nameInput) nameInput.value = initial.name;
                if (emailInput) emailInput.value = initial.email;
                if (pwdInput) pwdInput.value = '';
                if (pwdConfInput) pwdConfInput.value = '';
                if (photoInput) photoInput.value = '';
                if (emailWarning) emailWarning.classList.add('d-none');
            });

            // tampilkan peringatan jika email berubah
            emailInput?.addEventListener('input', function() {
                const changed = (this.value || '').trim() !== initial.email.trim();
                if (!emailWarning) return;
                emailWarning.classList.toggle('d-none', !changed);
            });

            // Toggle password visibility
            document.querySelectorAll('.toggle-password').forEach(button => {
                button.addEventListener('click', function() {
                    const targetSel = this.dataset.target;
                    const input = document.querySelector(targetSel);
                    const icon = this.querySelector('i');
                    if (!input) return;
                    if (input.type === 'password') {
                        input.type = 'text';
                        icon.classList.remove('fa-eye');
                        icon.classList.add('fa-eye-slash');
                    } else {
                        input.type = 'password';
                        icon.classList.remove('fa-eye-slash');
                        icon.classList.add('fa-eye');
                    }
                });
            });

            // Hapus foto (AJAX) + konfirmasi
            const deletePhotoBtn = document.getElementById('deletePhotoBtn');
            if (deletePhotoBtn) {
                deletePhotoBtn.addEventListener('click', function() {
                    const url = this.dataset.url || '{{ route('admin.profile.update') }}';
                    Swal.fire({
                        title: 'Apakah Anda yakin?',
                        text: "Foto profil akan dihapus secara permanen!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (!result.isConfirmed) return;
                        this.disabled = true;

                        fetch(url, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector(
                                    'meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({
                                delete_photo: true
                            })
                        }).then(r => r.json()).then(data => {
                            this.disabled = false;
                            if (data.success) {
                                const profileImg = document.getElementById('profileImage');
                                if (profileImg) profileImg.src = data.profile_photo ||
                                    DEFAULT_AVATAR;
                                this.remove();
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil!',
                                    text: data.message ||
                                        'Foto profil berhasil dihapus.',
                                    confirmButtonText: 'OK',
                                    showConfirmButton: true
                                }).then(() => location.reload());
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal!',
                                    text: data.message || 'Gagal menghapus foto.',
                                    confirmButtonText: 'OK',
                                    showConfirmButton: true
                                });
                            }
                        }).catch(() => {
                            this.disabled = false;
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: 'Terjadi kesalahan saat menghapus foto.',
                                confirmButtonText: 'OK',
                                showConfirmButton: true
                            });
                        });
                    });
                });
            }

            // Submit edit via AJAX (HANYA SATU handler)
            if (editForm) {
                editForm.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const changedName = (nameInput?.value || '').trim() !== initial.name.trim();
                    const changedEmail = (emailInput?.value || '').trim() !== initial.email.trim();
                    const changedPwd = !!(pwdInput?.value || '').trim();
                    const changedPhoto = !!(photoInput?.files && photoInput.files.length);

                    // cek apakah ada perubahan
                    if (!(changedName || changedEmail || changedPwd || changedPhoto)) {
                        Swal.fire({
                            icon: 'info',
                            title: 'Tidak ada perubahan',
                            text: 'Silakan ubah data terlebih dahulu.',
                            showConfirmButton: true,
                            confirmButtonText: 'OK'
                        });
                        return;
                    }

                    const newEmail = (emailInput?.value || '').trim();
                    const emailChanged = newEmail !== initial.email.trim();

                    const submitFormData = () => {
                        const submitBtn = this.querySelector('button[type="submit"]');
                        const fd = new FormData(this);
                        submitBtn.disabled = true;

                        // Tampilkan loading animasi
                        let loadingSwal;
                        Swal.fire({
                            title: 'Menyimpan perubahan...',
                            html: '<div class="spinner-border text-primary" role="status"></div><br>Mohon tunggu...',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            showConfirmButton: false,
                            didOpen: () => {
                                loadingSwal = Swal.getPopup();
                            }
                        });

                        fetch(this.action, {
                            method: 'POST',
                            body: fd,
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector(
                                    'meta[name="csrf-token"]').content
                            }
                        }).then(r => r.json()).then(data => {
                            submitBtn.disabled = false;
                            Swal.close();

                            // tutup modal dulu sebelum popup
                            const modal = modalEl ? bootstrap.Modal.getInstance(modalEl) : null;
                            if (modal) modal.hide();

                            if (data.success) {
                                if (data.email_changed) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Email Berhasil Diubah!',
                                        html: `<p>${data.message || 'Email berhasil diperbarui.'}</p>
                                       <p class="text-warning"><strong>Link verifikasi telah dikirim ke email baru Anda.</strong></p>
                                       <p>Anda akan logout otomatis. Silakan cek email dan verifikasi sebelum login kembali.</p>`,
                                        confirmButtonText: 'OK',
                                        showConfirmButton: true
                                    }).then(() => {
                                        window.location.href = data.redirect ||
                                        '/login';
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil!',
                                        text: data.message ||
                                            'Profil berhasil diperbarui.',
                                        confirmButtonText: 'OK',
                                        showConfirmButton: true
                                    }).then(() => location.reload());
                                }
                            } else {
                                let msg = data.message || 'Gagal menyimpan perubahan.';
                                if (data.errors) {
                                    msg = Object.values(data.errors).flat().join('\n');
                                }
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal!',
                                    text: msg,
                                    confirmButtonText: 'OK',
                                    showConfirmButton: true
                                });
                            }
                        }).catch(() => {
                            submitBtn.disabled = false;
                            Swal.close();
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: 'Terjadi kesalahan saat menyimpan perubahan.',
                                confirmButtonText: 'OK',
                                showConfirmButton: true
                            });
                        });
                    };

                    // Konfirmasi jika email diubah
                    if (emailChanged) {
                        Swal.fire({
                            title: 'Konfirmasi Perubahan Email',
                            html: `<p>Anda akan mengubah email dari:</p>
                           <p><strong>${initial.email}</strong></p>
                           <p>menjadi:</p>
                           <p><strong>${newEmail}</strong></p>
                           <br>
                           <div class="alert alert-warning">
                               <i class="fas fa-exclamation-triangle"></i>
                               Setelah email diubah, Anda akan logout otomatis dan harus verifikasi email baru sebelum dapat login kembali.
                           </div>`,
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Ya, Ubah Email',
                            cancelButtonText: 'Batal'
                        }).then((result) => {
                            if (result.isConfirmed) submitFormData();
                        });
                    } else {
                        submitFormData();
                    }
                });
            }
        });
    </script>
@endpush
