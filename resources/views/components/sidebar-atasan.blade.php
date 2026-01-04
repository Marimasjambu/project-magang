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
                    <!-- Dashboard -->
                    <li class="menu-item {{ Route::currentRouteName() == 'atasan' ? 'active' : '' }}">
                        <a href="{{ route('atasan') }}">
                            <span class="menu-icon">
                                <i class="bx bx-home-alt"></i>
                            </span>
                            <span class="menu-title">Dashboard</span>
                        </a>
                    </li>

                    <!-- Monitoring -->
                    <li class="menu-item {{ request()->routeIs('atasan.monitoring*') ? 'active' : '' }}">
                        <a href="{{ route('atasan.monitoring') }}">
                            <span class="menu-icon">
                                <i class="bx bx-desktop"></i>
                            </span>
                            <span class="menu-title">Monitoring</span>
                        </a>
                    </li>

                    <!-- Laporan -->
                    <li class="menu-item {{ request()->routeIs('atasan.laporan*') ? 'active' : '' }}">
                        <a href="{{ route('atasan.laporan.index') }}">
                            <span class="menu-icon">
                                <i class="bx bx-bar-chart-alt-2"></i>
                            </span>
                            <span class="menu-title">Laporan</span>
                        </a>
                    </li>

                    <!-- Kelola Admin -->
                    <li class="menu-item {{ request()->routeIs('atasan.tambahadmin*') ? 'active' : '' }}">
                        <a href="{{ route('atasan.tambahadmin.index') }}">
                            <span class="menu-icon">
                                <i class="bx bx-user-pin"></i>
                            </span>
                            <span class="menu-title">Kelola Admin</span>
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