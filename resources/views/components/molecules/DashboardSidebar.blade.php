<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="/" class="app-brand-link">
            <span class="app-brand-logo demo">
                <img src="{{ asset('assets/img/icon.webp') }}" alt="Logo" width="35">
            </span>
            <span class="app-brand-text demo menu-text fw-bolder ms-2">PSB PPSQ</span>
        </a>
        <a href="javascript:void(0);" class="layout-menu-toggle menu-link d-block">
            <i class="fa fa-angle-left fa-l align-middle" style="padding: 5px"></i>
        </a>
    </div>


    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <li class="menu-item {{ $title == 'Home' ? 'active' : '' }}">
            <a href="/dashboard/home" class="menu-link">
                <i class="menu-icon fa fa-door-open"></i>
                <div data-i18n="Analytics">Gerbang Utama</div>
            </a>
        </li>
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Menu</span>
        </li>
        @if (auth()->user()->role == 1)
            <li class="menu-item {{ $title == 'Santri Daftar' || $title == 'Santri Tetap' ? 'active' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons fa fa-box-open"></i>
                    <div data-i18n="Arsip Data">Arsip Data</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ $title == 'Santri Daftar' ? 'active' : '' }}">
                        <a href="/dashboard/santri-daftar" class="menu-link">
                            <div data-i18n="Santri Daftar">Santri Daftar</div>
                        </a>
                    </li>
                    <li class="menu-item {{ $title == 'Santri Tetap' ? 'active' : '' }}">
                        <a href="/dashboard/santri-tetap" class="menu-link">
                            <div data-i18n="Santri Tetap">Santri Tetap</div>
                        </a>
                    </li>
                </ul>
            </li>
        @endif
        <li class="menu-item {{ $title == 'Pembayaran' ? 'active' : '' }}">
            <a href="/dashboard/payment" class="menu-link">
                <i class="menu-icon fa fa-cash-register"></i>
                <div data-i18n="Pembayaran">Pembayaran</div>
            </a>
        </li>
        <li
            class="menu-item {{ $title == 'Notifikasi' || $title == 'Profile ' . auth()->user()->name ? 'active' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons fa fa-globe"></i>
                <div data-i18n="Lainnya">Lainnya</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ $title == 'Notifikasi' ? 'active' : '' }}">
                    <a href="/dashboard/notifikasi" class="menu-link">
                        <div data-i18n="Notifikasi">Notifikasi</div>
                    </a>
                </li>
                @if (auth()->user()->role == 0)
                    <li class="menu-item {{ $title == 'Profile ' . auth()->user()->name ? 'active' : '' }}">
                        <a href="/dashboard/profile" class="menu-link">
                            <div data-i18n="Profile">Profile</div>
                        </a>
                    </li>
                @endif

            </ul>
        </li>
    </ul>
</aside>
