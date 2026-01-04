@extends('layouts.appsiswa')

@section('content')
    <div class="calendar-wrapper card-soft p-4 p-lg-5">
        <div class="mb-3">
            <a href="{{ route('siswa') }}" class="btn btn-outline-primary rounded-pill px-4">
                <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>
        </div>
        <div class="calendar-header mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-1">Kalender Pertemuan</h3>
                <p class="text-secondary mb-0">Hubungi Instruktur Jika ingin melakukan Perubahan jadwal</p>
            </div>
            <span class="badge rounded-pill bg-primary-subtle text-primary px-3 py-2">
                NIS: {{ $detailSiswa->nis ?? '-' }}
            </span>
        </div>
        <div id="studentCalendar"></div>
    </div>

    <div class="modal fade" id="studentEventModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4">
                <div class="modal-header bg-primary text-white rounded-top-4">
                    <h5 class="modal-title" id="student-event-title"></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-2"><strong>Instruktur:</strong> <span id="student-event-instruktur"></span></p>
                    <p class="mb-2"><strong>Jam:</strong> <span id="student-event-time"></span></p>
                    <p class="mb-0"><strong>Status:</strong> <span id="student-event-status" class="badge rounded-pill"></span></p>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css" rel="stylesheet">
    <style>
        .calendar-wrapper{
            background:#fff;
            border-radius:32px;
            box-shadow:0 25px 45px rgba(15,23,42,.08);
        }
        .calendar-header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:1rem;
            flex-wrap:wrap;
        }
        #studentCalendar .fc-toolbar-title{
            font-size:1.3rem;
            font-weight:700;
            color:#27336f;
        }
        #studentCalendar .fc-button-primary{
            background:linear-gradient(115deg,#5f7dff,#3d56d6);
            border:none;
        }
        #studentCalendar .fc-daygrid-event{
            border-radius:10px;
            padding:2px 6px;
            font-weight:600;
        }

        #studentCalendar .fc-col-header-cell-c,
        #studentCalendar .fc-daygrid-day-number,
        #studentCalendar .fc-daygrid-day-top {
            color: #222 !important;
        }
        #studentCalendar .fc-col-header-cell {
            color: #222 !important;
            font-weight: 700;
        }
        #studentCalendar .fc-daygrid-day-number {
            color: #222 !important;
            font-weight: 600;
        }
    </style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/locales/id.global.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const calendarEl = document.getElementById('studentCalendar');
        if (!calendarEl) return;

        const modalEl = document.getElementById('studentEventModal');
        const modal = new bootstrap.Modal(modalEl);

        const calendar = new FullCalendar.Calendar(calendarEl, {
            locale: 'id',
            initialView: 'dayGridMonth',
            height: 'auto',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth'
            },
            buttonText: {
                today: 'Hari Ini',
                month: 'Bulan'
            },
            events: '{{ route('siswa.jadwal.events') }}',
            eventTimeFormat: { hour: '2-digit', minute: '2-digit', hour12: false },
            dayMaxEvents: true,
            moreLinkClick: 'popover',
            eventDidMount: function(info) {
                // Tooltip mirip admin
                let tooltipContent = '<div class="text-start">' +
                    '<strong>' + info.event.title + '</strong>';

                if (info.event.extendedProps.instruktur) {
                    tooltipContent += '<br><small><i class="fas fa-user me-1"></i>' +
                        info.event.extendedProps.instruktur + '</small>';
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

                document.getElementById('student-event-title').textContent = info.event.title;

                let bodyHtml = '';
                document.getElementById('student-event-instruktur').textContent = info.event.extendedProps.instruktur ?? '-';

                const start = info.event.start;
                const end = info.event.end;
                const timeFormatter = new Intl.DateTimeFormat('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit'
                });

                let timeText = 'Sepanjang hari';
                if (start && info.event.allDay === false) {
                    timeText = timeFormatter.format(start);
                    if (end) {
                        timeText += ' - ' + timeFormatter.format(end);
                    }
                }
                document.getElementById('student-event-time').textContent = timeText;

                const statusEl = document.getElementById('student-event-status');
                statusEl.textContent = info.event.extendedProps.status ?? 'Terjadwal';
                statusEl.className = 'badge rounded-pill ' + (info.event.extendedProps.status === 'Selesai'
                    ? 'bg-success'
                    : 'bg-primary');

                modal.show();
            }
        });

        calendar.render();
    });
</script>
@endpush