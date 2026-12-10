@php
    $currentUser = auth()->user();
    $initials = $currentUser
        ? strtoupper(mb_substr($currentUser->name, 0, 2))
        : 'GU';
    $isAdmin = $currentUser?->role === 'admin';
@endphp

<aside class="offcanvas-lg offcanvas-start app-sidebar" tabindex="-1" id="appSidebar" aria-labelledby="sidebarTitle">
    <div class="offcanvas-header d-lg-none">
        <span class="text-white fw-semibold" id="sidebarTitle">Menu navigasi</span>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#appSidebar" aria-label="Tutup menu"></button>
    </div>
    <div class="sidebar-inner">
        <a class="brand" href="{{ route('dashboard') }}">
            <span class="brand-mark"><i class="bi bi-boxes"></i></span>
            <span class="brand-title">InventarisKu<span class="brand-subtitle">SISTEM MANAJEMEN</span></span>
        </a>

        <div class="sidebar-label">Menu utama</div>
        <nav class="sidebar-nav" aria-label="Navigasi utama">
            <a class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="bi bi-grid-1x2"></i><span>Dashboard</span>
            </a>
            <a class="sidebar-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                <i class="bi bi-box-seam"></i><span>Data Barang</span>
            </a>
            @if ($isAdmin)
                <a class="sidebar-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
                    <i class="bi bi-tags"></i><span>Kategori</span>
                </a>
                <a class="sidebar-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}" href="{{ route('suppliers.index') }}">
                    <i class="bi bi-truck"></i><span>Supplier</span>
                </a>
            @endif
            <a class="sidebar-link {{ request()->routeIs('stock-transactions.*') ? 'active' : '' }}" href="{{ route('stock-transactions.index') }}">
                <i class="bi bi-arrow-left-right"></i><span>Transaksi Stok</span>
            </a>
        </nav>

        <div class="sidebar-bottom">
            <div class="sidebar-profile">
                <span class="avatar">{{ $initials }}</span>
                <div>
                    <div class="profile-name">{{ $currentUser?->name ?? 'Pengguna' }}</div>
                    <div class="profile-role">{{ ucfirst($currentUser?->role ?? 'petugas') }}</div>
                </div>
            </div>
        </div>
    </div>
</aside>
