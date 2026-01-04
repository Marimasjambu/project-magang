@extends('layouts.app')
@push('styles')
    <style>
        #emailWarning {
            font-size: 0.875rem;
            padding: 0.5rem 0.75rem;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Profile Instruktur</h1>
            <a href="{{ route('instruktur.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 fw-bold text-primary">Informasi Profile</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 text-center">

                                @php
                                    $rawFoto = auth()->user()->profile_photo;
                                    $hasPhoto = $rawFoto && !empty($rawFoto);
                                    $fotoUrl = $hasPhoto ? asset('uploads/instruktur/' . $rawFoto) : asset('assets/images/undraw_profile_2.svg');
                                @endphp

                                <img id="profileImage" class="img-fluid rounded-circle mb-3" src="{{ $fotoUrl }}"
                                    alt="Profile Picture" style="width:150px;height:150px;object-fit:cover;"
                                    onerror="this.onerror=null;this.src='{{ asset('assets/images/undraw_profile_2.svg') }}'">

                                <h5 class="text-primary">{{ auth()->user()->name }}</h5>
                                <p class="text-muted">Instruktur</p>

                                @if ($hasPhoto)
                                    <button type="button" id="deletePhotoBtn" class="btn btn-sm btn-danger mt-2"
                                        data-url="{{ route('instruktur.profile.update') }}">
                                        <i class="fas fa-trash"></i> Hapus Foto
                                    </button>
                                @endif
                            </div>

                            <div class="col-md-8">
                                <div class="row">
                                    <div class="col-sm-6"><strong>Nama Lengkap:</strong><br>{{ auth()->user()->name }}</div>
                                    <div class="col-sm-6"><strong>Email:</strong><br>{{ auth()->user()->email }}</div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-sm-6"><strong>Password:</strong><br><span
                                            class="text-muted">********</span></div>
                                    <div class="col-sm-6"><strong>Role:</strong><br>Instruktur</div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-sm-6"><strong>Status:</strong><br><span
                                            class="badge bg-success">Aktif</span></div>
                                </div>
                                <hr>
                                <div class="text-end">
                                    <div class="d-inline-flex gap-2">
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
            </div>
        </div>

        <div class="modal fade" id="editProfileModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <form id="editProfileForm" enctype="multipart/form-data" method="POST"
                    action="{{ route('instruktur.profile.update') }}" class="modal-content">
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
                                <strong>Peringatan:</strong> Jika Anda mengubah email, Anda akan logout otomatis dan harus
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
                            <small class="text-muted">JPG, PNG, GIF. Maks 2MB. Kosongkan jika tidak ingin mengubah.</small>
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
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const originalEmail = "{{ auth()->user()->email }}";
            const emailInput = document.getElementById('emailInput');
            const emailWarning = document.getElementById('emailWarning');
            const DEFAULT_AVATAR = '{{ asset('assets/images/undraw_profile_2.svg') }}';

            emailInput.addEventListener('input', function() {
                const newEmail = this.value.trim();
                console.log('Email changed:', newEmail, 'Original:', originalEmail);

                if (newEmail !== originalEmail && newEmail !== '') {
                    emailWarning.classList.remove('d-none');
                    console.log('Warning shown');
                } else {
                    emailWarning.classList.add('d-none');
                    console.log('Warning hidden');
                }
            });

            document.querySelectorAll('.toggle-password').forEach(button => {
                button.addEventListener('click', function() {
                    const targetSel = this.dataset.target;
                    if (!targetSel) return;

                    const input = document.querySelector(targetSel);
                    const icon = this.querySelector('i');

                    if (!input) return;

                    if (input.type === 'password') {
                        input.type = 'text';
                        if (icon) {
                            icon.classList.remove('fa-eye');
                            icon.classList.add('fa-eye-slash');
                        }
                    } else {
                        input.type = 'password';
                        if (icon) {
                            icon.classList.remove('fa-eye-slash');
                            icon.classList.add('fa-eye');
                        }
                    }
                });
            });

            const deletePhotoBtn = document.getElementById('deletePhotoBtn');
            if (deletePhotoBtn) {
                deletePhotoBtn.addEventListener('click', function() {
                    const url = this.dataset.url || '{{ route('instruktur.profile.update') }}';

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
                            })
                            .then(response => response.json())
                            .then(data => {
                                this.disabled = false;
                                if (data.success) {
                                    const profileImg = document.getElementById('profileImage');
                                    if (profileImg) profileImg.src = data.profile_photo || DEFAULT_AVATAR;
                                    // Update foto profil di navbar
                                    const navProfileImg = document.querySelector('.img-profile');
                                    if (navProfileImg) navProfileImg.src = data.profile_photo || DEFAULT_AVATAR;

                                    const btn = document.getElementById('deletePhotoBtn');
                                    if (btn) btn.remove();

                                    // sembunyikan preview lama di modal jika ada
                                    const thumb = document.querySelector('.img-thumbnail');
                                    if (thumb) thumb.parentElement.classList.add('d-none');

                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil!',
                                        text: data.message ||
                                            'Foto profil berhasil dihapus.'
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Gagal!',
                                        text: data.message || 'Gagal menghapus foto.'
                                    });
                                }
                            })
                            .catch(() => {
                                this.disabled = false;
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal!',
                                    text: 'Terjadi kesalahan saat menghapus foto.'
                                });
                            });
                    });
                });
            }

            const editForm = document.getElementById('editProfileForm');
            if (editForm) {
                editForm.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const newEmail = emailInput.value.trim();
                    const emailChanged = newEmail !== originalEmail;

                    if (emailChanged) {
                        Swal.fire({
                            title: 'Konfirmasi Perubahan Email',
                            html: `<p>Anda akan mengubah email dari:</p>
                               <p><strong>${originalEmail}</strong></p>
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
                            if (result.isConfirmed) {
                                submitFormData(this);
                            }
                        });
                    } else {
                        submitFormData(this);
                    }
                });
            }

            function submitFormData(form) {
                const submitBtn = form.querySelector('button[type="submit"]');
                const formData = new FormData(form);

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

                fetch(form.action || '{{ route('instruktur.profile.update') }}', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        submitBtn.disabled = false;
                        Swal.close();

                        if (data.success) {
                            const modal = bootstrap.Modal.getInstance(document.getElementById('editProfileModal'));
                            if (modal) modal.hide();

                            // Update foto profil jika ada perubahan
                            if (data.profile_photo) {
                                const profileImg = document.getElementById('profileImage');
                                if (profileImg) profileImg.src = data.profile_photo;
                                const navProfileImg = document.querySelector('.img-profile');
                                if (navProfileImg) navProfileImg.src = data.profile_photo;
                            }

                            if (data.email_changed) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Email Berhasil Diubah!',
                                    html: `<p>${data.message || 'Email berhasil diperbarui.'}</p>
                                   <p class="text-warning"><strong>Link verifikasi telah dikirim ke email baru Anda.</strong></p>
                                   <p>Anda akan logout otomatis. Silakan cek email dan verifikasi sebelum login kembali.</p>`,
                                    confirmButtonText: 'OK, Logout'
                                }).then(() => {
                                    window.location.href = data.redirect || '/login';
                                });
                            } else {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil!',
                                    text: data.message || 'Profil berhasil diperbarui.',
                                    confirmButtonText: 'OK',
                                    showConfirmButton: true
                                }).then(() => location.reload());
                            }
                        } else {
                            let errorMsg = data.message || 'Gagal menyimpan perubahan.';
                            if (data.errors) {
                                errorMsg = Object.values(data.errors).flat().join('<br>');
                            }
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                html: errorMsg
                            });
                        }
                    })
                    .catch(() => {
                        submitBtn.disabled = false;
                        Swal.close();
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: 'Terjadi kesalahan saat menyimpan perubahan.'
                        });
                    });
            }

            const editProfileModal = document.getElementById('editProfileModal');
            if (editProfileModal) {
                editProfileModal.addEventListener('hidden.bs.modal', function() {
                    const form = document.getElementById('editProfileForm');
                    if (form) {
                        form.reset();
                        emailInput.value = originalEmail;
                        emailWarning.classList.add('d-none');

                        const passwordInputs = form.querySelectorAll(
                            'input[type="password"], input[type="text"][name="password"], input[type="text"][name="password_confirmation"]'
                        );
                        passwordInputs.forEach(input => {
                            input.type = 'password';
                            input.value = '';
                        });

                        const passwordIcons = form.querySelectorAll('.toggle-password i');
                        passwordIcons.forEach(icon => {
                            icon.classList.remove('fa-eye-slash');
                            icon.classList.add('fa-eye');
                        });
                    }
                });
            }
        });
    </script>
@endpush
