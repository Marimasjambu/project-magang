<!-- filepath: d:\KULIAH\Magang\kursus\web-kursus\resources\views\components\sidebar-admin.blade.php -->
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
                    <li class="menu-item {{ Route::currentRouteName() == 'admin' ? 'active' : '' }}">
                        <a href="{{ route('admin') }}">
                            <span class="menu-icon">
                                <i class="fas fa-tachometer-alt"></i>
                            </span>
                            <span class="menu-title">Dashboard</span>
                        </a>
                    </li>

                    <li class="menu-item {{ request()->routeIs('admin.pendaftaran*') ? 'active' : '' }}">
                        <a href="{{ route('admin.pendaftaran') }}">
                            <span class="menu-icon">
                                <i class="fas fa-clipboard-list"></i>
                            </span>
                            <span class="menu-title">Pendaftaran</span>
                        </a>
                    </li>

                    <li class="menu-item {{ request()->routeIs('admin.siswa*') ? 'active' : '' }}">
                        <a href="{{ route('admin.siswa.index') }}">
                            <span class="menu-icon">
                                <i class="fas fa-users"></i>
                            </span>
                            <span class="menu-title">Data Siswa</span>
                        </a>
                    </li>

                    <li class="menu-item {{ request()->routeIs('admin.instruktur*') ? 'active' : '' }}">
                        <a href="{{ route('admin.instruktur.index') }}">
                            <span class="menu-icon">
                                <i class="fas fa-chalkboard-teacher"></i>
                            </span>
                            <span class="menu-title">Instruktur</span>
                        </a>
                    </li>

                    <li class="menu-item {{ request()->routeIs('admin.jadwal*') ? 'active' : '' }}">
                        <a href="{{ route('admin.jadwal.index') }}">
                            <span class="menu-icon">
                                <i class="fas fa-calendar-check"></i>
                            </span>
                            <span class="menu-title">Jadwal</span>
                        </a>
                    </li>

                    <li class="menu-item {{ request()->routeIs('admin.sertifikat*') ? 'active' : '' }}">
                        <a href="{{ route('admin.sertifikat.index') }}">
                            <span class="menu-icon">
                                <i class="fas fa-certificate"></i>
                            </span>
                            <span class="menu-title">Sertifikat</span>
                        </a>
                    </li>

                    <li class="menu-item {{ request()->routeIs('admin.inventaris*') ? 'active' : '' }}">
                        <a href="{{ route('admin.inventaris.index') }}">
                            <span class="menu-icon">
                                <i class="fas fa-boxes"></i>
                            </span>
                            <span class="menu-title">Inventaris</span>
                        </a>
                    </li>

                    <li class="menu-item {{ request()->routeIs('admin.transaksi*') ? 'active' : '' }}">
                        <a href="{{ route('admin.transaksi.index') }}">
                            <span class="menu-icon">
                                <i class="fas fa-money-check-alt me-2"></i>
                            </span>
                            <span class="menu-title">Transaksi</span>
                        </a>
                    </li>

                    <li class="menu-item {{ request()->routeIs('admin.arsip*') ? 'active' : '' }}">
                        <a href="{{ route('admin.arsip.index') }}">
                            <span class="menu-icon">
                                <i class="fas fa-file-archive"></i>
                            </span>
                            <span class="menu-title">Arsip Surat</span>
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