<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', setting('company_name', 'Suka Kayu Wood Crafts'))</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
    @stack('head')
</head>
<body>
    <!-- Top bar -->
    <div class="topbar py-1">
        <div class="container d-flex justify-content-between flex-wrap">
            <div><i class="bi bi-truck"></i> Gratis Ongkir untuk pembelian di atas Rp500.000</div>
            <div class="d-flex gap-3">
                <a href="{{ route('orders.track.form') }}"><i class="bi bi-geo-alt"></i> Lacak Pesanan</a>
                <a href="#"><i class="bi bi-question-circle"></i> Bantuan</a>
                <a href="https://wa.me/{{ whatsapp_number() }}"><i class="bi bi-whatsapp"></i> WhatsApp</a>
            </div>
        </div>
    </div>

    <!-- Main nav -->
    <nav class="main-nav sticky-top" x-data="{ open: false }">
        <div class="container d-flex align-items-center justify-content-between py-2">
            <a href="{{ route('home') }}" class="d-flex align-items-center text-decoration-none">
                <img src="{{ asset('logo.png') }}" alt="Suka Kayu Wood Crafts" height="44" class="me-2">
                <span>
                    <span class="logo-text d-block fs-5">SUKA KAYU</span>
                    <span class="logo-sub d-block">Wood Crafts</span>
                </span>
            </a>

            <ul class="nav d-none d-lg-flex">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Produk</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Kategori</a>
                    <ul class="dropdown-menu">
                        @foreach(\App\Models\Category::all() as $c)
                            <li><a class="dropdown-item" href="{{ route('products.category', $c->slug) }}">{{ $c->icon }} {{ $c->name }}</a></li>
                        @endforeach
                    </ul>
                </li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#tentang">Tentang Kami</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#kontak">Kontak</a></li>
            </ul>

            <div class="nav-icons d-flex align-items-center gap-3">
                <a href="{{ route('products.index', ['cari' => 1]) }}" title="Cari Produk" class="d-flex align-items-center text-decoration-none"><i class="bi bi-search"></i></a>
                @auth
                    <a href="{{ route('orders.index') }}" title="Pesanan Saya" class="d-flex align-items-center gap-1 text-decoration-none"><i class="bi bi-box-seam"></i><span class="d-none d-md-inline nav-ico-label">Pesanan</span></a>
                    <a href="{{ route('profile') }}" title="Profil" class="d-flex align-items-center gap-1 text-decoration-none"><i class="bi bi-person"></i><span class="d-none d-md-inline nav-ico-label">Profil</span></a>
                @else
                    <a href="{{ route('login') }}" title="Login" class="d-flex align-items-center gap-1 text-decoration-none"><i class="bi bi-person"></i><span class="d-none d-md-inline nav-ico-label">Login</span></a>
                @endauth
                <a href="{{ route('cart.index') }}" title="Keranjang" class="position-relative d-flex align-items-center gap-1 text-decoration-none">
                    <i class="bi bi-bag"></i><span class="d-none d-md-inline nav-ico-label">Keranjang</span>
                    @if(cart_count() > 0)
                        <span class="cart-badge">{{ cart_count() }}</span>
                    @endif
                </a>
                <button class="btn d-lg-none p-0 border-0" @click="open = !open" style="color:var(--wood)"><i class="bi bi-list fs-3"></i></button>
            </div>
        </div>
        <div class="container d-lg-none" x-show="open" x-cloak>
            <ul class="nav flex-column pb-2">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Produk</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('products.category', 'meja-kayu') }}">Kategori</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#tentang">Tentang Kami</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#kontak">Kontak</a></li>
            </ul>
        </div>
    </nav>

    @yield('content')

    <!-- Footer -->
    <footer class="footer pt-4 pb-3 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h5 class="font-serif">{{ setting('company_name', 'Suka Kayu Wood Crafts') }}</h5>
                    <p class="small">{{ setting('company_tagline', 'Kerajinan kayu berkualitas dengan sentuhan seni dan ketelatenan. Handmade with passion.') }}</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h6>Tautan</h6>
                    <ul class="list-unstyled small">
                        <li><a href="{{ route('products.index') }}">Produk</a></li>
                        <li><a href="{{ route('products.category', 'custom-order') }}">Custom Order</a></li>
                        <li><a href="{{ route('orders.track.form') }}">Lacak Pesanan</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-3" id="kontak">
                    <h6>Kontak</h6>
                    <ul class="list-unstyled small">
                        <li><i class="bi bi-whatsapp"></i> <a href="https://wa.me/{{ whatsapp_number() }}">{{ whatsapp_display() }}</a></li>
                        <li><i class="bi bi-envelope"></i> {{ setting('email', 'hello@sukakayu.com') }}</li>
                        <li><i class="bi bi-geo-alt"></i> {{ setting('address', 'Jl. Kayu Jati No. 1, Jepara') }}</li>
                    </ul>
                </div>
            </div>
            <hr style="border-color:rgba(255,255,255,0.15)">
            <div class="d-flex justify-content-between flex-wrap small">
                <span>© {{ date('Y') }} {{ setting('company_name', 'Suka Kayu Wood Crafts') }} &middot; Pemilik: Edi Budijanto</span>
                <span>
                    <a href="#">Kebijakan Privasi</a> ·
                    <a href="#">Syarat Ketentuan</a> ·
                    <a href="#">FAQ</a>
                </span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js" defer></script>
    @stack('scripts')
</body>
</html>
