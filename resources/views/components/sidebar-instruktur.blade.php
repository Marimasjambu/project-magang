<!-- filepath: d:\KULIAH\Magang\kursus\web-kursus\resources\views\components\sidebar-instruktur.blade.php -->
<aside id="sidebar" class="sidebar">
    <div class="sidebar-layout">
        <div class="sidebar-header">
            <div class="pro-sidebar-logo">
                <img src="{{ asset('images/Logo BTC Putih.png') }}" alt="Logo BTC">
            </div>
        </div>

        <div class="sidebar-content">
            <nav class="menu">
                <ul>
                    <li class="menu-item {{ request()->routeIs('instruktur.index') ? 'active' : '' }}">
                        <a href="{{ route('instruktur.index') }}">
                            <span class="menu-icon">
                                <i class="fas fa-tachometer-alt"></i>
                            </span>
                            <span class="menu-title">Dashboard</span>
                        </a>
                    </li>

                    <li class="menu-item {{ request()->routeIs('instruktur.jadwal*') ? 'active' : '' }}">
                        <a href="{{ route('instruktur.jadwal.index') }}">
                            <span class="menu-icon">
                                <i class="fas fa-calendar-alt"></i>
                            </span>
                            <span class="menu-title">Jadwal</span>
                        </a>
                    </li>

                    <li class="menu-item {{ request()->routeIs('instruktur.nilai*') ? 'active' : '' }}">
                        <a href="{{ route('instruktur.nilai.index') }}">
                            <span class="menu-icon">
                                <i class="fas fa-graduation-cap"></i>
                            </span>
                            <span class="menu-title">Nilai</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</aside>

<div id="overlay" class="overlay"></div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const sidebarToggle = document.getElementById('sidebarToggleTop');

        // Mobile toggle
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', function(e) {
                e.preventDefault();
                sidebar.classList.toggle('show');
                overlay.classList.toggle('show');
            });
        }

        // Close on overlay click
        if (overlay) {
            overlay.addEventListener('click', function() {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
            });
        }

        // Close sidebar when clicking menu item on mobile
        const menuLinks = document.querySelectorAll('.sidebar .menu-item a');
        menuLinks.forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 768) {
                    sidebar.classList.remove('show');
                    overlay.classList.remove('show');
                }
            });
        });
    });
</script>
