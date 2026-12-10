@php
    $currentUser = auth()->user();
    $initials = $currentUser
        ? strtoupper(mb_substr($currentUser->name, 0, 2))
        : 'GU';
@endphp

<header class="topbar">
    <div class="d-flex align-items-center gap-3">
        <button class="btn btn-link d-lg-none p-0 mobile-menu-button" type="button" data-bs-toggle="offcanvas" data-bs-target="#appSidebar" aria-controls="appSidebar" aria-label="Buka menu">
            <i class="bi bi-list"></i>
        </button>
        <div class="breadcrumb-label">Halaman <span class="mx-1">/</span> <strong>@yield('breadcrumb', 'Dashboard')</strong></div>
    </div>

    <div class="topbar-right">
        <div class="topbar-user">
            <span class="avatar">{{ $initials }}</span>
            <div class="profile-info">
                <div class="profile-name text-dark">{{ $currentUser?->name ?? 'Pengguna' }}</div>
                <div class="profile-role">{{ ucfirst($currentUser?->role ?? 'petugas') }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" title="Keluar">
                <i class="bi bi-box-arrow-right"></i>
                <span class="d-none d-sm-inline">Keluar</span>
            </button>
        </form>
    </div>
</header>
