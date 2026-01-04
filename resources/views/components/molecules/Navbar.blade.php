<header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

        <a href="/dashboard/home" class="logo d-flex align-items-center me-auto">
            <h4 class="sitename m-2">Asy-Syadzili 1</h4>
        </a>

        <nav id="navmenu" class="navmenu">
            <ul>
                <li><a href="/" class="{{ $title == 'Beranda' ? 'active' : '' }}">Beranda</a></li>
                <li><a href="/prosedur" class="{{ $title == 'Prosedur Pendaftaran' ? 'active' : '' }}">Prosedur
                        Pendaftaran</a></li>
                <li><a href="/tatib" class="{{ $title == 'Tata Tertib' ? 'active' : '' }}">Tata Tertib</a></li>
                <li class="dropdown"><a href="#"><span>Lainnya</span> <i
                            class="bi bi-chevron-down toggle-dropdown"></i></a>
                    <ul>
                        <li><a href="/program-khusus">Program Khusus</a></li>
                        <li><a href="/sistem-pendidikan">Sistem Pendidikan</a></li>
                        <li><a href="/tenaga-pengajar">Tenaga Pengajar</a></li>
                        <li><a href="/kitab-kajian">Kitab-Kitab Kajian</a></li>
                        <li><a href="/aktivitas">Aktivitas Santri</a></li>
                        <li><a href="/login"><button class="badge bg-success p-2" style="border: 0px;">Login</button></a></li>
                    </ul>
                </li>
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

        <a class="btn-getstarted" href="/daftar" {{ auth()->check() ? 'style=display:none;' : '' }}>Daftar Sekarang</a>
        @auth
        <a class="btn-getstarted" href="/dashboard/home">Kembali Ke Dashboard</a>
        @endauth

    </div>
</header>
