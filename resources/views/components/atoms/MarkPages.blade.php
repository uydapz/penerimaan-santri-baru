<ul class="nav nav-pills flex-column flex-md-row mb-3">
    <li class="nav-item">
        <a class="nav-link {{ $title == 'Profile ' . auth()->user()->name ? 'active' : '' }}" href="/dashboard/profile"><i class="fa fa-user me-1"></i> Akun</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $title == 'Notifikasi' ? 'active' : '' }}" href="/dashboard/notifikasi"><i class="fa fa-bell me-1"></i>
            Notifications</a>
    </li>
</ul>