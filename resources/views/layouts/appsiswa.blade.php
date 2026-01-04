<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Siswa - BTC Kursus</title>

    <link rel="shortcut icon" href="{{ asset('favicon.png') }}" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.1/css/boxicons.min.css">

    @stack('styles')

    <style>
        body.student-layout{
            font-family:'Nunito',sans-serif;
            background:linear-gradient(180deg,#edf1ff 0%,#ffffff 100%);
        }
        .student-header{
            background:#fff;
            border-radius:32px;
            margin:18px auto 0;
            max-width:1180px;
            min-height:90px;
            display:flex;
            align-items:center;
            gap:1.5rem;
        }
        .brand-icon{
            width:54px;
            height:54px;
            border-radius:18px;
            background:linear-gradient(135deg,#5f7dff,#3d56d6);
            color:#fff;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:1.6rem;
            box-shadow:0 16px 28px rgba(63,85,214,.22);
        }
        .brand-label{
            font-size:1.15rem;
            font-weight:700;
            color:#1f2a5c;
            letter-spacing:.3px;
        }
        .date-chip{
            background:#f2f5ff;
            border-radius:999px;
            padding:.4rem .95rem;
            font-size:.85rem;
            font-weight:600;
            color:#4a5cb8;
        }
        .content-shell{
            max-width:1180px;
        }
        .footer-soft{
            background:transparent;
            padding:24px 0 32px;
        }
        @media(max-width:992px){
            .student-header{
                flex-direction:column;
                align-items:flex-start;
            }
            .student-header .brand{
                margin-bottom:12px;
            }
        }
    </style>
</head>

<body class="student-layout">
    <div class="layout-wrapper min-vh-100 d-flex flex-column">
        <nav class="student-header shadow-sm px-4">
            <div class="brand d-flex align-items-center gap-3">
                <span class="brand-icon">
                    <i class="ri-graduation-cap-line"></i>
                </span>
                <div>
                    <p class="brand-label mb-1">BTC Kursus — Siswa</p>
                    <div class="date-chip">
                        <i class="far fa-clock me-2"></i>
                        <span id="dateTimeLabel"></span>
                    </div>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST" class="ms-auto">
                @csrf
                <button class="btn btn-outline-danger rounded-pill px-4">
                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                </button>
            </form>
        </nav>

        <main class="flex-grow-1 container-fluid py-4">
            <div class="mx-auto content-shell">
                @yield('content')
            </div>
        </main>

        <footer class="footer-soft">
            <div class="container text-center">
                <small class="text-muted">&copy; {{ date('Y') }} <strong>Web Kursus</strong> Build Tech Course</small>
            </div>
        </footer>
    </div>

    <script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/sb-admin-2.min.js') }}"></script>

    <script>
        function renderClock(){
            const out = document.getElementById('dateTimeLabel');
            if(!out) return;
            const now = new Date();
            const day = ["Minggu","Senin","Selasa","Rabu","Kamis","Jumat","Sabtu"][now.getDay()];
            const date = now.toLocaleDateString('id-ID',{day:'2-digit',month:'2-digit',year:'numeric'});
            const time = now.toLocaleTimeString('id-ID',{hour:'2-digit',minute:'2-digit',second:'2-digit'});
            out.textContent = `${day}, ${date} • ${time}`;
        }

        document.addEventListener('DOMContentLoaded', () => {
            renderClock();
            setInterval(renderClock, 1000);
        });
    </script>

    @stack('scripts')
    @yield('scripts')
</body>

</html>
