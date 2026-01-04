// SweetAlert2 notifications for inventaris system

// Success notification
function showSuccess(message) {
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: message,
        timer: 3000,
        showConfirmButton: false
    });
}

// Error notification
function showError(message) {
    Swal.fire({
        icon: 'error',
        title: 'Error!',
        text: message,
        confirmButtonText: 'OK'
    });
}

// Confirm delete
function confirmDelete(message = 'Apakah Anda yakin ingin menghapus data ini?') {
    return Swal.fire({
        icon: 'warning',
        title: 'Konfirmasi Hapus',
        text: message,
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    });
}

// AJAX form submission for create
function submitCreateForm(formSelector, successMessage) {
    $(formSelector).on('submit', function(e) {
        e.preventDefault();

        var formData = new FormData(this);

        // Add CSRF token to FormData
        var csrfToken = $('meta[name="csrf-token"]').attr('content');
        if (csrfToken) {
            formData.append('_token', csrfToken);
        }

        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response, status, xhr) {
                console.log('AJAX Success:', response, status, xhr);
                // Check if it's a redirect response (Laravel returns 302 for successful form submissions)
                if (xhr.status === 302 || xhr.getResponseHeader('Location')) {
                    showSuccess(successMessage);
                    var redirectUrl = xhr.getResponseHeader('Location');
                    setTimeout(function() {
                        window.location.href = redirectUrl;
                    }, 1500);
                } else if (response.success) {
                    showSuccess(successMessage);
                    setTimeout(function() {
                        window.location.href = response.redirect || window.location.href;
                    }, 1500);
                } else {
                    showError(response.message || 'Terjadi kesalahan saat menyimpan data');
                }
            },
            error: function(xhr, status, error) {
                console.log('AJAX Error:', xhr, status, error);
                console.log('Response Text:', xhr.responseText);
                console.log('Response JSON:', xhr.responseJSON);

                var errors = xhr.responseJSON?.errors;
                if (errors) {
                    var errorMessages = Object.values(errors).flat().join('\n');
                    showError(errorMessages);
                } else {
                    showError('Terjadi kesalahan saat menyimpan data: ' + (xhr.responseJSON?.message || xhr.statusText));
                }
            }
        });
    });
}

// AJAX form submission for update
function submitUpdateForm(formSelector, successMessage) {
    $(formSelector).on('submit', function(e) {
        e.preventDefault();

        var formData = new FormData(this);

        // Add CSRF token to FormData
        var csrfToken = $('meta[name="csrf-token"]').attr('content');
        if (csrfToken) {
            formData.append('_token', csrfToken);
        }

        // Add method spoofing for PUT request
        formData.append('_method', 'PUT');

        console.log('Submitting form with data:', $(this).attr('action'));
        console.log('CSRF Token:', csrfToken);

        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response, status, xhr) {
                console.log('AJAX Success:', response, status, xhr);
                console.log('Status Code:', xhr.status);
                console.log('Location Header:', xhr.getResponseHeader('Location'));

                // Check if it's a redirect response (Laravel returns 302 for successful form submissions)
                if (xhr.status === 302 || xhr.getResponseHeader('Location')) {
                    showSuccess(successMessage);
                    var redirectUrl = xhr.getResponseHeader('Location');
                    console.log('Redirecting to:', redirectUrl);
                    setTimeout(function() {
                        window.location.href = redirectUrl;
                    }, 1500);
                } else if (response.success) {
                    showSuccess(successMessage);
                    setTimeout(function() {
                        window.location.href = response.redirect || window.location.href;
                    }, 1500);
                } else {
                    showError(response.message || 'Terjadi kesalahan saat mengupdate data');
                }
            },
            error: function(xhr, status, error) {
                console.log('AJAX Error:', xhr, status, error);
                console.log('Response Text:', xhr.responseText);
                console.log('Response JSON:', xhr.responseJSON);
                console.log('Status Code:', xhr.status);

                var errors = xhr.responseJSON?.errors;
                if (errors) {
                    var errorMessages = Object.values(errors).flat().join('\n');
                    showError(errorMessages);
                } else {
                    showError('Terjadi kesalahan saat mengupdate data: ' + (xhr.responseJSON?.message || xhr.statusText));
                }
            }
        });
    });
}

// AJAX delete with confirmation
function setupDeleteButtons(buttonSelector, deleteUrl, itemName) {
    $(buttonSelector).on('click', function(e) {
        e.preventDefault();

        var deleteForm = $(this).closest('form');
        var url = deleteForm.attr('action') || deleteUrl;

        confirmDelete('Apakah Anda yakin ingin menghapus barang "' + itemName + '"?').then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url,
                    method: 'POST', // Use POST with _method=DELETE
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        _method: 'DELETE'
                    },
                    success: function(response, status, xhr) {
                        console.log('Delete AJAX Success:', response, status, xhr);
                        // Check if it's a redirect response
                        if (xhr.status === 302 || xhr.getResponseHeader('Location')) {
                            showSuccess('Data berhasil dihapus!');
                            var redirectUrl = xhr.getResponseHeader('Location');
                            setTimeout(function() {
                                window.location.href = redirectUrl;
                            }, 1500);
                        } else if (response.success) {
                            showSuccess('Data berhasil dihapus!');
                            setTimeout(function() {
                                window.location.reload();
                            }, 1500);
                        } else {
                            showError(response.message || 'Terjadi kesalahan saat menghapus data');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log('Delete AJAX Error:', xhr, status, error);
                        showError('Terjadi kesalahan saat menghapus data');
                    }
                });
            }
        });
    });
}
