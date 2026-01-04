@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Profile Atasan</h1>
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
                            <div class="col-md-4 text-center">
                                <img id="profileImage" class="img-fluid rounded-circle mb-3"
                                    src="{{ auth()->user()->profile_photo ? asset('uploads/profile_photos/' . auth()->user()->profile_photo) : asset('assets/images/undraw_profile_2.svg') }}"
                                    alt="Profile Picture" style="width:150px;height:150px;object-fit:cover;">
                                <h5 class="text-primary">{{ auth()->user()->name }}</h5>
                                <p class="text-muted">Atasan</p>
                                @if (auth()->user()->profile_photo)
                                    <button type="button" id="deletePhotoBtn" class="btn btn-sm btn-danger mt-2"
                                        data-url="{{ route('atasan.profile.update') }}">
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
                                    <div class="col-sm-6"><strong>Password:</strong><br><span class="text-muted">********</span></div>
                                    <div class="col-sm-6"><strong>Role:</strong><br>Atasan</div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-sm-6"><strong>Status:</strong><br><span class="badge bg-success">Aktif</span></div>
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
@push('styles')
<style>
    .profile-card{border-radius:16px}
    .img-fluid.rounded-circle{object-fit:cover;width:150px;height:150px;}
    .text-primary{font-weight:600;}
    .badge.bg-success{font-size:1em;}
    .btn-danger{margin-top:8px;}
</style>
@endpush

        <!-- Edit Modal -->
        <div class="modal fade" id="editProfileModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <form id="editProfileForm" method="POST" action="{{ route('atasan.profile.update') }}"
                    enctype="multipart/form-data" class="modal-content">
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
                            <label class="form-label">Ubah Email (opsional)</label>
                            <input type="email" class="form-control" name="email" value="{{ auth()->user()->email }}"
                                required>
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
                            <small class="text-muted">Kosongkan jika tidak ingin mengubah password</small>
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
                            <input type="file" class="form-control" name="profile_photo" accept="image/*">
                            <small class="text-muted">JPG, PNG, GIF. Maks 2MB</small>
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


@section('scripts')
    <script>
        $(document).ready(function() {
            // Toggle password visibility (data-target)
            $(document).on('click', 'button.toggle-password', function() {
                const target = $(this).data('target');
                if (!target) return;
                const $input = $(target);
                const $icon = $(this).find('i');
                if ($input.attr('type') === 'password') {
                    $input.attr('type', 'text');
                    $icon.removeClass('fa-eye').addClass('fa-eye-slash');
                } else {
                    $input.attr('type', 'password');
                    $icon.removeClass('fa-eye-slash').addClass('fa-eye');
                }
            });

            // Delete photo
            $(document).on('click', '#deletePhotoBtn', function(e) {
                e.preventDefault();
                const $btn = $(this);
                const url = $btn.data('url') || '{{ route("atasan.profile.update") }}';

                Swal.fire({
                    title: 'Hapus foto profil?',
                    text: 'Foto akan dihapus permanen dari server.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Hapus',
                    cancelButtonText: 'Batal'
                }).then(result => {
                    if (!result.isConfirmed) return;
                    $btn.prop('disabled', true);
                    $.ajax({
                        url: url,
                        type: 'POST',
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content'),
                            delete_photo: 'true'
                        },
                        success: function(res) {
                            $btn.prop('disabled', false);
                            if (res && res.success) {
                                if ($('#profileImage').length) {
                                    $('#profileImage').attr('src', res.profile_photo || @json(asset('assets/images/undraw_profile_2.svg')));
                                }
                                $btn.remove();
                                Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message || 'Foto profil berhasil dihapus.' }).then(() => location.reload());
                            } else {
                                Swal.fire({ icon: 'error', title: 'Gagal', text: (res && res.message) || 'Gagal menghapus foto.' });
                            }
                        },
                        error: function(xhr) {
                            $btn.prop('disabled', false);
                            Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal menghubungi server.' });
                        }
                    });
                });
            });

            // Submit edit form via AJAX
            // --- Email warning & reset logic ---
            const emailInput = $("#editProfileForm input[name='email']");
            const originalEmail = emailInput.val();
            let emailWarning = $('#emailWarning');
            if (emailWarning.length === 0) {
                emailInput.after('<div id="emailWarning" class="alert alert-warning mt-2 d-none"><i class="fas fa-exclamation-triangle me-1"></i><strong>Peringatan:</strong> Jika Anda mengubah email, Anda akan logout otomatis dan harus melakukan verifikasi email ulang sebelum dapat login kembali.</div>');
                emailWarning = $('#emailWarning');
            }
            emailInput.on('input', function() {
                const changed = $(this).val().trim() !== originalEmail.trim();
                emailWarning.toggleClass('d-none', !changed);
            });

            // Reset modal fields on close
            $('#editProfileModal').on('hidden.bs.modal', function() {
                const form = document.getElementById('editProfileForm');
                if (form) {
                    form.reset();
                    emailInput.val(originalEmail);
                    emailWarning.addClass('d-none');
                    $(form).find('input[type="password"]').val('').attr('type', 'password');
                    $(form).find('.toggle-password i').removeClass('fa-eye-slash').addClass('fa-eye');
                }
            });

            // --- Submit logic with email confirmation ---
            $('#editProfileForm').on('submit', function(e) {
                e.preventDefault();
                const form = this;
                const $btn = $(form).find('button[type="submit"]');
                const fd = new FormData(form);

                // client-side quick password check (min 8)
                const newPassword = fd.get('password');
                if (newPassword && newPassword.length > 0 && newPassword.length < 8) {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: 'Password minimal 8 karakter.' });
                    return;
                }

                const newEmail = emailInput.val().trim();
                const emailChanged = newEmail !== originalEmail.trim();

                const doSubmit = () => {
                    $btn.prop('disabled', true);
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

                    $.ajax({
                        url: $(form).attr('action') || '{{ route("atasan.profile.update") }}',
                        type: 'POST',
                        data: fd,
                        processData: false,
                        contentType: false,
                        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                        success: function(res) {
                            $btn.prop('disabled', false);
                            Swal.close();
                            $('#editProfileModal').modal('hide');
                            if (res && res.success) {
                                if (res.logout && res.redirect) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Email Berhasil Diubah!',
                                        html: `<p>${res.message || 'Email berhasil diperbarui.'}</p><p class="text-warning"><strong>Link verifikasi telah dikirim ke email baru Anda.</strong></p><p>Anda akan logout otomatis. Silakan cek email dan verifikasi sebelum login kembali.</p>`,
                                        confirmButtonText: 'OK, Logout'
                                    }).then(() => {
                                        window.location.href = res.redirect;
                                    });
                                } else {
                                    Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message || 'Profil berhasil diperbarui.', showConfirmButton: true })
                                        .then(() => location.reload());
                                }
                            } else {
                                const msg = (res && (res.message || (res.errors && Object.values(res.errors).flat().join('<br>')))) || 'Gagal menyimpan perubahan.';
                                Swal.fire({ icon: 'error', title: 'Gagal', html: msg });
                            }
                        },
                        error: function(xhr) {
                            $btn.prop('disabled', false);
                            Swal.close();
                            let message = 'Terjadi kesalahan saat menyimpan perubahan.';
                            if (xhr.responseJSON && xhr.responseJSON.errors) {
                                message = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                            } else if (xhr.responseJSON && xhr.responseJSON.message) {
                                message = xhr.responseJSON.message;
                            }
                            Swal.fire({ icon: 'error', title: 'Gagal', html: message });
                        }
                    });
                };

                // Konfirmasi jika email diubah
                if (emailChanged) {
                    Swal.fire({
                        title: 'Konfirmasi Perubahan Email',
                        html: `<p>Anda akan mengubah email dari:</p><p><strong>${originalEmail}</strong></p><p>menjadi:</p><p><strong>${newEmail}</strong></p><br><div class="alert alert-warning"><i class="fas fa-exclamation-triangle"></i> Setelah email diubah, Anda akan logout otomatis dan harus verifikasi email baru sebelum dapat login kembali.</div>`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Ya, Ubah Email',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) doSubmit();
                    });
                } else {
                    doSubmit();
                }
            });

        });
    </script>
@endsection
