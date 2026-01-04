@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0 py-3">
                <h4 class="mb-0 text-primary fw-bold">
                    <i class="fas fa-calendar-alt me-2"></i>Jadwal Saya
                </h4>
            </div>
            <div class="card-body p-2 p-md-4">
                <div id="calendar"></div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="eventDetailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="eventDetailTitle"></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="eventDetailBody"></div>
                <div class="modal-footer border-0">
                    <a href="#" id="editEventBtn" class="btn btn-primary">
                        <i class="fas fa-edit me-1"></i>Edit Jadwal
                    </a>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: @json(session('success')),
                confirmButtonColor: '#3085d6'
            });
        </script>
    @endif
    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: @json(session('error')),
                confirmButtonColor: '#d33'
            });
        </script>
    @endif
@endpush

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css" rel="stylesheet">
    <link href="{{ asset('css/calendar-styles.css') }}" rel="stylesheet">
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/locales/id.global.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const el = document.getElementById('calendar');
            const cal = new FullCalendar.Calendar(el, {
                initialView: 'dayGridMonth',
                height: 'auto',
                contentHeight: 'auto',
                aspectRatio: 1.8,
                handleWindowResize: true,
                windowResizeDelay: 200,
                locale: 'id',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,dayGridWeek'
                },
                buttonText: {
                    today: 'Hari Ini',
                    month: 'Bulan',
                    week: 'Minggu'
                },
                events: '{{ route('instruktur.jadwal.events') }}',
                eventTimeFormat: {
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false
                },
                dayMaxEvents: true,
                moreLinkClick: 'popover',
                eventDidMount: function(info) {
                    let tooltipContent = '<div class="text-start">' +
                        '<strong>' + info.event.title + '</strong>';

                    if (info.event.start) {
                        tooltipContent += '<br><small><i class="far fa-clock me-1"></i>' +
                            info.event.start.toLocaleTimeString('id-ID', {
                                hour: '2-digit',
                                minute: '2-digit'
                            }) + '</small>';
                    }

                    tooltipContent += '<br><small class="text-muted">Klik untuk edit</small>';
                    tooltipContent += '</div>';

                    let tooltip = new bootstrap.Tooltip(info.el, {
                        title: tooltipContent,
                        placement: 'top',
                        trigger: 'hover',
                        container: 'body',
                        html: true
                    });
                },
                eventClick: function(info) {
                    info.jsEvent.preventDefault();

                    const modal = new bootstrap.Modal(document.getElementById('eventDetailModal'));
                    document.getElementById('eventDetailTitle').textContent = info.event.extendedProps
                        .siswa || info.event.title;

                    let bodyHtml = '<div class="mb-3">' +
                        '<i class="far fa-calendar text-primary me-2"></i>' +
                        '<strong>Tanggal:</strong> ' +
                        info.event.start.toLocaleDateString('id-ID', {
                            weekday: 'long',
                            year: 'numeric',
                            month: 'long',
                            day: 'numeric'
                        }) +
                        '</div>';

                    if (info.event.start) {
                        bodyHtml += '<div class="mb-3">' +
                            '<i class="far fa-clock text-primary me-2"></i>' +
                            '<strong>Waktu:</strong> ' +
                            info.event.start.toLocaleTimeString('id-ID', {
                                hour: '2-digit',
                                minute: '2-digit'
                            });

                        if (info.event.end) {
                            bodyHtml += ' - ' + info.event.end.toLocaleTimeString('id-ID', {
                                hour: '2-digit',
                                minute: '2-digit'
                            });
                        }

                        bodyHtml += '</div>';
                    }

                    if (info.event.extendedProps.siswa) {
                        bodyHtml += '<div class="mb-3">' +
                            '<i class="fas fa-user-graduate text-primary me-2"></i>' +
                            '<strong>Siswa:</strong> ' +
                            info.event.extendedProps.siswa +
                            '</div>';
                    }

                    if (info.event.extendedProps.status) {
                        let statusBadge = '';
                        if (info.event.extendedProps.status === 'selesai') {
                            statusBadge = '<span class="badge bg-success">Selesai</span>';
                        } else if (info.event.extendedProps.status === 'batal') {
                            statusBadge = '<span class="badge bg-danger">Batal</span>';
                        } else {
                            statusBadge = '<span class="badge bg-primary">Terjadwal</span>';
                        }

                        bodyHtml += '<div class="mb-3">' +
                            '<i class="fas fa-info-circle text-primary me-2"></i>' +
                            '<strong>Status:</strong> ' + statusBadge +
                            '</div>';
                    }

                    document.getElementById('eventDetailBody').innerHTML = bodyHtml;

                    const editBtn = document.getElementById('editEventBtn');
                    editBtn.href = '/instruktur/jadwal/' + info.event.id + '/edit';

                    modal.show();
                }
            });
            cal.render();
        });
    </script>
@endpush
