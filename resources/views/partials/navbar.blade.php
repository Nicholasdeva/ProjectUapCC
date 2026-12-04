<header class="topbar">
    <div class="d-flex align-items-center gap-3">
        <button class="btn btn-link d-lg-none p-0 mobile-menu-button" type="button" data-bs-toggle="offcanvas" data-bs-target="#appSidebar" aria-controls="appSidebar" aria-label="Buka menu">
            <i class="bi bi-list"></i>
        </button>
        <div class="breadcrumb-label">Halaman <span class="mx-1">/</span> <strong>@yield('breadcrumb', 'Dashboard')</strong></div>
    </div>

    <div class="topbar-right">
        <button class="topbar-icon" type="button" aria-label="Notifikasi">
            <i class="bi bi-bell"></i><span class="notification-dot"></span>
        </button>
        <div class="topbar-user">
            <span class="avatar">AD</span>
            <div class="profile-info">
                <div class="profile-name text-dark">Administrator</div>
                <div class="profile-role">Admin</div>
            </div>
        </div>
    </div>
</header>
