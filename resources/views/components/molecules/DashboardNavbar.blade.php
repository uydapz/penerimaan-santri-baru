<nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
    id="layout-navbar">
    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
        <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
            <i class="fa fa-list bx-sm"></i>
        </a>
    </div>
    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
        <a class="nav-item nav-link px-0 me-xl-4" href="/dashboard/home">
            <i class="fa fa-menu fa-sm"></i>
        </a>
    </div>

    <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
        <ul class="navbar-nav flex-row align-items-center ms-auto">
            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <div class="avatar">
                        <img src="{{ asset('admassets/img/avatars/1.jpg') }}" alt
                            class="w-px-40 h-auto rounded-circle" />
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    @if (auth()->user()->role == 0)
                        <li>
                            <a class="dropdown-item" href="/dashboard/home">
                                <div class="d-flex">
                                    <div class="flex-shrink-0 me-3">
                                        <div
                                            class="avatar {{ auth()->user()->fams->pay->bukti_tf == null ? 'avatar-online' : '' }}">
                                            <img src="{{ asset('admassets/img/avatars/1.jpg') }}" alt
                                                class="w-px-40 h-auto rounded-circle" />
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <span class="fw-semibold d-block">{{ auth()->user()->name }}</span>
                                        <small class="text-muted">{{ auth()->user()->fams->regist_number }}</small>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li>
                            <div class="dropdown-divider"></div>
                        </li>
                        <li>
                            <a class="dropdown-item {{ $title == 'Profile ' . auth()->user()->name ? 'active' : '' }}"
                                href="/dashboard/profile">
                                <i class="fa fa-user me-2"></i>
                                <span class="align-middle">Profilku</span>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item {{ $title == 'Pembayaran' ? 'active' : '' }}"
                                href="/dashboard/payment">
                                <span class="d-flex align-items-center align-middle">
                                    <i class="flex-shrink-0 fa fa-credit-card me-2"></i>
                                    <span class="flex-grow-1 align-middle">Pembayaran</span>
                                    @if (auth()->user()->fams->pay->bukti_tf == null)
                                        <span
                                            class="flex-shrink-0 badge badge-center rounded-pill bg-danger w-px-20 h-px-20">1</span>
                                    @endif
                                </span>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item {{ $title == 'Notifikasi' ? 'active' : '' }}"
                                href="/dashboard/notifikasi">
                                <span class="d-flex align-items-center align-middle">
                                    <i class="flex-shrink-0 fa fa-bell me-2"></i>
                                    <span class="flex-grow-1 align-middle">Notifikasi</span>
                                    @if (auth()->user()->notifications->isNotEmpty())
                                        <span
                                            class="flex-shrink-0 badge badge-center rounded-pill bg-danger w-px-20 h-px-20">
                                            {{ auth()->user()->notifications()->count() }}
                                        </span>
                                    @endif
                                </span>
                            </a>
                        </li>
                        <li>
                            <div class="dropdown-divider"></div>
                        </li>
                    @else
                        <li>
                            <a class="dropdown-item" href="/dashboard/home">
                                <div class="d-flex">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar">
                                            <img src="{{ asset('admassets/img/avatars/1.jpg') }}" alt
                                                class="w-px-40 h-auto rounded-circle " />
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <span class="fw-semibold d-block">{{ auth()->user()->name }}</span>
                                        <small class="text-muted">Admin ganteng 🤨🙏</small>
                                    </div>
                                </div>
                            </a>
                        </li>
                    @endif
                    <li>
                        <a class="dropdown-item" href="/logout">
                            <i class="fa fa-power-off me-2"></i>
                            <span class="align-middle">Log Out</span>
                        </a>
                    </li>
                </ul>
            </li>
            <!--/ User -->
        </ul>
    </div>
</nav>
