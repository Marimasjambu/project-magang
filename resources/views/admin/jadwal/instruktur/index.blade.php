@extends('layouts.app')

@section('content')
    <div class="container-fluid py-3">
        <div class="page-header mb-3">
            <div class="breadcrumb-box">
                <a href="{{ route('admin.jadwal.index') }}">Jadwal</a>
                <span>/</span>
                <span>Instruktur</span>
            </div>

            <div class="title-box">
                <i class="fas fa-calendar-day me-2"></i>Kalender Instruktur
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex justify-content-end">
                    <a href="{{ route('admin.jadwal.instruktur.jadwal.create') }}" class="btn btn-success">
                        <i class="fas fa-plus me-1"></i>Tambah Jadwal
                    </a>
                </div>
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
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css" rel="stylesheet">
    <link href="{{ asset('css/calendar-styles.css') }}" rel="stylesheet">
    <style>
        .page-header{
            position:relative;
            width:100%;
            display:flex;
            align-items:center;
            min-height:64px;
            padding:.35rem 0;
        }
        .breadcrumb-box,
        .title-box{
            background:linear-gradient(115deg,#5f7dff,#3d56d6);
            color:#fff;
            border-radius:999px;
            padding:.5rem 1.4rem;
            box-shadow:0 8px 18px rgba(63,85,214,.18);
            display:flex;
            align-items:center;
            gap:.45rem;
            white-space:nowrap;
        }
        .breadcrumb-box a{
            color:#fff;
            font-weight:600;
            text-decoration:none;
        }
        .breadcrumb-box a:hover{text-decoration:underline;}
        .title-box{
            position:absolute;
            left:50%;
            top:50%;
            transform:translate(-50%,-50%);
            font-size:1.7rem;
            font-weight:800;
            letter-spacing:.25px;
        }
        @media(max-width:576px){
            .page-header{
                flex-direction:column;
                align-items:center;
                gap:.75rem;
                min-height:auto;
            }
            .title-box{
                position:static;
                transform:none;
                font-size:1.45rem;
            }
        }
    </style>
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
                events: '{{ route('admin.jadwal.instruktur.events') }}',
                eventTimeFormat: {
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false
                },
                dayMaxEvents: true,
                moreLinkClick: 'popover',
                eventDidMount: function(info) {
                    const instrukturName = info.event.extendedProps.instruktur || info.event.title;

                    let tooltipContent = '<div class="text-start">' +
                        '<strong>' + instrukturName + '</strong>';

                    if (info.event.extendedProps.siswa) {
                        tooltipContent += '<br><small><i class="fas fa-user-graduate me-1"></i>' +
                            info.event.extendedProps.siswa + '</small>';
                    }

                    if (info.event.start) {
                        tooltipContent += '<br><small><i class="far fa-clock me-1"></i>' +
                            info.event.start.toLocaleTimeString('id-ID', {
                                hour: '2-digit',
                                minute: '2-digit'
                            }) + '</small>';
                    }

                    tooltipContent += '<br><small class="text-muted">Klik untuk detail</small>';
                    tooltipContent += '</div>';

                    new bootstrap.Tooltip(info.el, {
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
                    document.getElementById('eventDetailTitle').textContent = info.event.extendedProps.instruktur || info.event.title;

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

                    if (info.event.extendedProps.instruktur) {
                        bodyHtml += '<div class="mb-3">' +
                            '<i class="fas fa-user text-primary me-2"></i>' +
                            '<strong>Instruktur:</strong> ' +
                            info.event.extendedProps.instruktur +
                            '</div>';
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
                    modal.show();
                }
            });

            cal.render();
        });
    </script>
@endpush
