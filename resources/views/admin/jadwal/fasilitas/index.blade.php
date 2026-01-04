@extends('layouts.app')

@section('content')
    <div class="container-fluid py-3">
        <div class="page-header mb-3">
            <div class="breadcrumb-box">
                <a href="{{ route('admin.jadwal.index') }}">Jadwal</a>
                <span>/</span>
                <span>Fasilitas</span>
            </div>

            <div class="title-box">
                <i class="fas fa-calendar-check me-2"></i>Kalender Fasilitas
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex justify-content-end">
                    <a href="{{ route('admin.jadwal.fasilitas.jadwal.create') }}" class="btn btn-success">
                        <i class="fas fa-plus me-1"></i>Tambah Booking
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
                <div class="modal-footer border-0" id="eventDetailFooter">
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
        document.addEventListener('DOMContentLoaded', () => {
            const calendarEl = document.getElementById('calendar');

            const calendar = new FullCalendar.Calendar(calendarEl, {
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
                events: '{{ route('admin.jadwal.fasilitas.events') }}',
                eventTimeFormat: { hour: '2-digit', minute: '2-digit', hour12: false },
                dayMaxEvents: true,
                moreLinkClick: 'popover',
                eventDidMount: info => {
                    const fasilitasName = info.event.extendedProps.fasilitas || info.event.title;

                    let tooltipContent = '<div class="text-start">' +
                        '<strong>' + fasilitasName + '</strong>';

                    if (info.event.extendedProps.judul) {
                        tooltipContent += '<br><small><i class="fas fa-tag me-1"></i>' +
                            info.event.extendedProps.judul + '</small>';
                    }

                    if (info.event.start && !info.event.allDay) {
                        tooltipContent += '<br><small><i class="far fa-clock me-1"></i>' +
                            info.event.start.toLocaleTimeString('id-ID', {
                                hour: '2-digit',
                                minute: '2-digit'
                            });

                        if (info.event.end) {
                            tooltipContent += ' - ' + info.event.end.toLocaleTimeString('id-ID', {
                                hour: '2-digit',
                                minute: '2-digit'
                            });
                        }

                        tooltipContent += '</small>';
                    }

                    tooltipContent += '<br><small class="text-muted">Klik untuk detail</small></div>';

                    new bootstrap.Tooltip(info.el, {
                        title: tooltipContent,
                        placement: 'top',
                        trigger: 'hover',
                        container: 'body',
                        html: true
                    });
                },
                eventClick: info => {
                    info.jsEvent.preventDefault();

                    const modal = new bootstrap.Modal(document.getElementById('eventDetailModal'));
                    const fasilitasName = info.event.extendedProps.fasilitas || info.event.title;
                    document.getElementById('eventDetailTitle').textContent = fasilitasName;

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

                    if (info.event.start && !info.event.allDay) {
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

                    if (info.event.extendedProps.judul) {
                        bodyHtml += '<div class="mb-3">' +
                            '<i class="fas fa-tag text-primary me-2"></i>' +
                            '<strong>Keperluan:</strong> ' +
                            info.event.extendedProps.judul +
                            '</div>';
                    }

                    if (info.event.extendedProps.siswa) {
                        bodyHtml += '<div class="mb-3">' +
                            '<i class="fas fa-user-graduate text-primary me-2"></i>' +
                            '<strong>Siswa:</strong> ' +
                            info.event.extendedProps.siswa +
                            '</div>';
                    }

                    if (info.event.extendedProps.instruktur) {
                        bodyHtml += '<div class="mb-3">' +
                            '<i class="fas fa-user text-primary me-2"></i>' +
                            '<strong>Instruktur:</strong> ' +
                            info.event.extendedProps.instruktur +
                            '</div>';
                    }

                    if (info.event.extendedProps.description) {
                        bodyHtml += '<div class="mb-3">' +
                            '<i class="fas fa-info-circle text-primary me-2"></i>' +
                            '<strong>Keterangan:</strong> ' +
                            info.event.extendedProps.description +
                            '</div>';
                    }

                    if (!info.event.extendedProps.siswa && !info.event.extendedProps.instruktur) {
                        bodyHtml += '<div class="alert alert-info mb-0">' +
                            '<i class="fas fa-info-circle me-2"></i>' +
                            'Booking ini belum ditautkan ke siswa maupun instruktur.' +
                            '</div>';
                    }

                    document.getElementById('eventDetailBody').innerHTML = bodyHtml;

                    // Tambahkan tombol Edit dan Hapus
                    const footer = document.getElementById('eventDetailFooter');
                    let actionHtml = '';
                    actionHtml += `<a href='${window.location.origin}/admin/jadwal/fasilitas/${info.event.id}/edit' class='btn btn-primary me-2'><i class='fas fa-edit me-1'></i>Edit</a>`;
                    actionHtml += `<form method='POST' action='${window.location.origin}/admin/jadwal/fasilitas/${info.event.id}' style='display:inline;' onsubmit='return confirm("Yakin ingin menghapus booking ini?");'>`;
                    actionHtml += `  <input type='hidden' name='_token' value='{{ csrf_token() }}'>`;
                    actionHtml += `  <input type='hidden' name='_method' value='DELETE'>`;
                    actionHtml += `  <button type='submit' class='btn btn-danger'><i class='fas fa-trash me-1'></i>Hapus</button>`;
                    actionHtml += `</form>`;
                    actionHtml += `<button type='button' class='btn btn-secondary ms-2' data-bs-dismiss='modal'>Tutup</button>`;
                    footer.innerHTML = actionHtml;

                    modal.show();
                }
            });

            calendar.render();
        });
    </script>
@endpush
