<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin @yield('title', 'Suka Kayu')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark px-3" style="background:var(--wood-dark)">
        <a href="{{ route('admin.dashboard') }}" class="navbar-brand d-flex align-items-center">
            <img src="{{ asset('logo.png') }}" alt="Suka Kayu" height="36" class="me-2" style="filter:brightness(0) invert(1)">
            <span class="font-serif text-light">Suka Kayu <small class="fw-normal">Admin</small></span>
        </a>
        <div class="d-flex align-items-center gap-3 text-light">
            <a href="{{ route('home') }}" class="text-light" title="Lihat Toko"><i class="bi bi-box-arrow-up-right"></i> Toko</a>
            <span class="small"><i class="bi bi-person-circle"></i> {{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-sm btn-outline-light">Keluar</button>
            </form>
        </div>
    </nav>

    <div class="d-flex">
        <aside class="admin-sidebar p-0" style="width:240px">
            <div class="pt-3">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
                <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}"><i class="bi bi-box-seam me-2"></i> Master Barang</a>
                <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"><i class="bi bi-tags me-2"></i> Kategori</a>
                <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"><i class="bi bi-receipt me-2"></i> Pemesanan</a>
                <a href="{{ route('admin.reports') }}" class="{{ request()->routeIs('admin.reports') ? 'active' : '' }}"><i class="bi bi-graph-up me-2"></i> Laporan Penjualan</a>
                <a href="{{ route('admin.settings') }}" class="{{ request()->routeIs('admin.settings') ? 'active' : '' }}"><i class="bi bi-gear me-2"></i> Pengaturan</a>
                <a href="{{ route('admin.banner') }}" class="{{ request()->routeIs('admin.banner') ? 'active' : '' }}"><i class="bi bi-images me-2"></i> Header Banner</a>
            </div>
        </aside>

        <main class="flex-grow-1 p-4" style="background:var(--cream); min-width:0">
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
