<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard {{ ucfirst(auth()->user()->role ?? 'User') }} - BTC Kursus</title>

    <link rel="shortcut icon" href="{{ asset('favicon.png') }}" type="image/x-icon">

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="{{ asset('assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

    <!-- SB Admin 2 Theme -->
    <link href="{{ asset('assets/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <!-- Sidebar Styles -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.1/css/boxicons.min.css">
    <link href="{{ asset('css/sidebar-modern.css') }}" rel="stylesheet">
    <link href="{{ asset('css/sidebar_instruktur.css') }}" rel="stylesheet">

    @stack('styles')

    <style>
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1029;
            transition: opacity 0.3s ease;
        }

        @media (max-width: 768px) {
            .sidebar-overlay.show {
                display: block;
            }
        }

        .img-profile {
            width: 36px;
            height: 36px;
            object-fit: cover;
            border: 2px solid #e3e6f0;
        }

        .dropdown-item.disabled {
            color: #6c757d;
            cursor: not-allowed;
            opacity: 0.6;
            pointer-events: none;
        }

        .dropdown-item.disabled:hover {
            background-color: transparent;
            color: #6c757d;
        }

        #sidebarToggleTop {
            background-color: transparent;
            border: none;
            color: #4a6fa5;
            font-size: 1.2rem;
            transition: all 0.3s;
        }

        #sidebarToggleTop:hover {
            color: #3d5a8a;
            transform: scale(1.1);
        }

        @media (min-width: 769px) {
            #sidebarToggleTop {
                display: none !important;
            }
        }

        /* Date/time input styling */
        #dateTimeInput {
            cursor: default;
            max-width: 320px;
        }
    </style>
</head>

<body>
    <div id="wrapper">
        <!-- Sidebar Overlay (mobile) -->
        <div class="sidebar-overlay"></div>

        <!-- Dynamic Sidebar based on Role -->
        @if (auth()->check())
            @php
                $sidebarMap = [
                    'admin' => 'components.sidebar-admin',
                    'atasan' => 'components.sidebar-atasan',
                    'instruktur' => 'components.sidebar-instruktur',
                ];
                $sidebar = $sidebarMap[auth()->user()->role] ?? null;
            @endphp
            @if ($sidebar)
                @include($sidebar)
            @endif
        @endif

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Top Navbar -->
            <nav class="navbar navbar-expand navbar-light bg-white shadow-sm">
                <!-- Mobile Menu Toggle -->
                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle me-3"
                    aria-label="Toggle Sidebar">
                    <i class="fa fa-bars"></i>
                </button>

                <!-- Date/Time Display -->
                <div class="input-group">
                    <input type="text" class="form-control bg-light border-0 small" id="dateTimeInput"
                        aria-label="Tanggal dan Waktu" readonly>
                </div>

                <!-- User Dropdown -->
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="me-2 d-none d-lg-inline text-gray-600 small">
                                {{ auth()->user()->name ?? 'User' }}
                            </span>
                            @php
                                $user = auth()->user();
                                if ($user->role === 'instruktur') {
                                    $photoPath = $user->profile_photo
                                        ? 'uploads/instruktur/' . $user->profile_photo
                                        : 'assets/images/undraw_profile_2.svg';
                                    $photoUrl = asset($photoPath);
                                    if ($user->profile_photo && !file_exists(public_path('uploads/instruktur/' . $user->profile_photo))) {
                                        $photoUrl = asset('assets/images/undraw_profile_2.svg');
                                    }
                                } else {
                                    $photoPath = $user->profile_photo
                                        ? 'uploads/profile_photos/' . $user->profile_photo
                                        : 'assets/images/undraw_profile_2.svg';
                                    $photoUrl = asset($photoPath);
                                    if ($user->profile_photo && !file_exists(public_path('uploads/profile_photos/' . $user->profile_photo))) {
                                        $photoUrl = asset('assets/images/undraw_profile_2.svg');
                                    }
                                }
                            @endphp
                            <img class="img-profile rounded-circle" src="{{ $photoUrl }}" alt="Profile"
                                onerror="this.onerror=null;this.src='{{ asset('assets/images/undraw_profile_2.svg') }}';">
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userDropdown">
                            @php
                                $currentRoute = Route::currentRouteName();
                                $profileRoutes = [
                                    'admin' => 'admin.profile',
                                    'atasan' => 'atasan.profile',
                                    'instruktur' => 'instruktur.profile',
                                ];
                                $userRole = auth()->user()->role;
                                $profileRoute = $profileRoutes[$userRole] ?? null;
                                $isProfilePage = $currentRoute === $profileRoute;
                            @endphp

                            @if ($profileRoute)
                                <li>
                                    @if ($isProfilePage)
                                        <span class="dropdown-item disabled">
                                            <i class="fas fa-user fa-sm fa-fw me-2 text-gray-400"></i>
                                            Profile {{ ucfirst($userRole) }}
                                        </span>
                                    @else
                                        <a class="dropdown-item" href="{{ route($profileRoute) }}">
                                            <i class="fas fa-user fa-sm fa-fw me-2 text-gray-400"></i>
                                            Profile {{ ucfirst($userRole) }}
                                        </a>
                                    @endif
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                            @endif
                            <li>
                                <a class="dropdown-item" href="#" data-bs-toggle="modal"
                                    data-bs-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw me-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </nav>

            <!-- Main Content -->
            <main class="flex-grow-1 container-fluid px-4 py-3">
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="bg-white py-3 mt-auto border-top">
                <div class="container-fluid text-center">
                    <small class="text-muted">&copy; {{ date('Y') }} <strong>Web Kursus</strong>
                        Build Tech Course</small>
                </div>
            </footer>
        </div>
    </div>

    <!-- Logout Modal -->
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="logoutModalLabel">Konfirmasi Logout</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    Apakah Anda yakin ingin keluar dari sistem?
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Batal</button>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-sign-out-alt me-1"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- JS Assets -->
    <script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/sb-admin-2.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Date/Time Update Script -->
    <script>
        function getCurrentDateTime() {
            const today = new Date();
            const dayNames = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];
            const date = String(today.getDate()).padStart(2, '0');
            const month = String(today.getMonth() + 1).padStart(2, '0');
            const year = today.getFullYear();
            const hour = String(today.getHours()).padStart(2, '0');
            const minutes = String(today.getMinutes()).padStart(2, '0');
            const dayName = dayNames[today.getDay()];

            return `${dayName}, ${date}/${month}/${year}, ${hour}:${minutes}`;
        }

        const dateInput = document.getElementById('dateTimeInput');
        if (dateInput) {
            dateInput.value = getCurrentDateTime();
            setInterval(() => {
                dateInput.value = getCurrentDateTime();
            }, 60000); // update setiap menit
        }
    </script>

    <!-- Sidebar Toggle Script -->
    <script>
        $(document).ready(function() {
            $('#sidebarToggleTop').on('click', function() {
                $('.sidebar').toggleClass('show');
                $('.sidebar-overlay').toggleClass('show');
            });

            $('.sidebar-overlay').on('click', function() {
                $('.sidebar').removeClass('show');
                $(this).removeClass('show');
            });
        });
    </script>

    <!-- SweetAlert Flash Messages (CRUD/Profile only) -->
    <script>
        @php
            $allowPopup = in_array(session('flash_type'), ['crud', 'profile']);
        @endphp

        @if ($allowPopup && session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: @json(session('success')),
                showConfirmButton: true,
                confirmButtonText: 'OK',
                confirmButtonColor: '#6c63ff'
            });
        @endif

        @if ($allowPopup && session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: @json(session('error')),
                showConfirmButton: true,
                confirmButtonText: 'OK',
                confirmButtonColor: '#6c63ff'
            });
        @endif

        @if ($allowPopup && $errors->any())
            Swal.fire({
                icon: 'warning',
                title: 'Validasi Gagal',
                html: `{!! implode('<br>', $errors->all()) !!}`,
                showConfirmButton: true,
                confirmButtonText: 'OK',
                confirmButtonColor: '#6c63ff'
            });
        @endif
    </script>

    @stack('scripts')
    @yield('scripts')
</body>

</html>
