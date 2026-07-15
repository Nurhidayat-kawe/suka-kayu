@extends('layouts.app')

@section('content')
<!-- Hero / Header Banner Carousel -->
@if($banners->count())
<section id="heroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel" data-bs-touch="true" data-bs-interval="5000">
    <div class="carousel-indicators">
        @foreach($banners as $i => $b)
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $i }}" class="{{ $i == 0 ? 'active' : '' }}" @if($i == 0) aria-current="true" @endif aria-label="Slide {{ $i + 1 }}"></button>
        @endforeach
    </div>
    <div class="carousel-inner">
        @foreach($banners as $i => $b)
            <div class="carousel-item @if($i == 0) active @endif">
                <img src="{{ asset('banners/' . $b->image) }}" class="d-block w-100" alt="{{ $b->title ?? 'Banner' }}">
                @if($b->title || $b->subtitle)
                    <div class="carousel-caption d-none d-md-block">
                        @if($b->title)<h2 class="font-serif fw-bold mb-1">{{ $b->title }}</h2>@endif
                        @if($b->subtitle)<p class="lead mb-0">{{ $b->subtitle }}</p>@endif
                    </div>
                @endif
            </div>
        @endforeach
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Sebelumnya</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Berikutnya</span>
    </button>
</section>
@else
<section class="hero">
    <div class="container">
        <div class="col-lg-7">
            <p class="font-serif fs-1 fw-bold mb-1">SUKA KAYU</p>
            <p class="font-serif fs-4 mb-3">Wood Crafts</p>
            <h1 class="display-5 fw-bold mb-3">Kerajinan Kayu Berkualitas dengan Sentuhan Seni dan Ketelatenan</h1>
            <a href="{{ route('products.index') }}" class="btn btn-wood btn-lg">
                <i class="bi bi-bag"></i> Belanja Sekarang
            </a>
        </div>
    </div>
</section>
@endif

<!-- USP -->
<section class="usp py-4 border-bottom">
    <div class="container">
        <div class="row g-3">
            <div class="col"><div class="d-flex align-items-center gap-2"><div class="icon"><i class="bi bi-tree"></i></div><div class="usp-title">Kayu Berkualitas</div></div></div>
            <div class="col"><div class="d-flex align-items-center gap-2"><div class="icon"><i class="bi bi-shield-check"></i></div><div class="usp-title">Handmade</div></div></div>
            <div class="col"><div class="d-flex align-items-center gap-2"><div class="icon"><i class="bi bi-truck"></i></div><div class="usp-title">Pengiriman Aman</div></div></div>
            <div class="col"><div class="d-flex align-items-center gap-2"><div class="icon"><i class="bi bi-patch-check"></i></div><div class="usp-title">Original</div></div></div>
            <div class="col"><div class="d-flex align-items-center gap-2"><div class="icon"><i class="bi bi-headset"></i></div><div class="usp-title">Customer Service</div></div></div>
        </div>
    </div>
</section>

<!-- Product section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Sidebar kategori -->
            <div class="col-lg-3 mb-4">
                <div class="sidebar-cat p-3">
                    <h6 class="section-title text-uppercase mb-3">Kategori Produk</h6>
                    @foreach($categories as $c)
                        <a href="{{ route('products.category', $c->slug) }}">{{ $c->icon }} {{ $c->name }}</a>
                    @endforeach
                    <a href="{{ route('products.index') }}" class="btn btn-wood btn-sm mt-2 w-100"><i class="bi bi-grid"></i> Lihat Semua Kategori</a>
                </div>
            </div>

            <!-- Produk terbaru -->
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="section-title mb-0">Produk Terbaru</h3>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-wood btn-sm">Lihat Semua</a>
                </div>
                <div class="row g-3">
                    @foreach($products as $product)
                        @include('components.product-card', ['product' => $product])
                    @endforeach
                </div>

                @if($featured->count())
                    <h3 class="section-title mt-5 mb-3">Pilihan Terbaik</h3>
                    <div class="row g-3">
                        @foreach($featured as $product)
                            @include('components.product-card', ['product' => $product])
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Tentang / Testimoni -->
<section id="tentang" class="py-5" style="background:var(--cream-2)">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <i class="bi bi-house-heart fs-1" style="color:var(--wood)"></i>
                <h4 class="section-title mt-2">Tentang Kami</h4>
                <p>{{ setting('company_name', 'Suka Kayu Wood Crafts') }} — {{ setting('company_tagline', 'Lembaga Pendidikan dan Produksi Kerajinan Kayu') }}. Didirikan oleh <strong>Edi Budijanto</strong>, setiap produk dibuat dengan ketelatenan dan cinta terhadap kayu alami.</p>
            </div>
            <div class="col-md-4">
                <i class="bi bi-chat-quote fs-1" style="color:var(--wood)"></i>
                <h4 class="section-title mt-2">Testimoni</h4>
                <blockquote class="fst-italic">"Produk sangat bagus dan rapi. Pengiriman aman, kayunya terasa premium!"</blockquote>
                <div class="rating">★★★★★</div>
                <small>— Sinta, Jakarta</small>
            </div>
            <div class="col-md-4">
                <i class="bi bi-envelope-heart fs-1" style="color:var(--wood)"></i>
                <h4 class="section-title mt-2">Hubungi Kami</h4>
                <ul class="list-unstyled">
                    <li><i class="bi bi-whatsapp"></i> <a href="https://wa.me/{{ whatsapp_number() }}" class="text-decoration-none">{{ whatsapp_display() }}</a></li>
                    <li><i class="bi bi-envelope"></i> {{ setting('email', 'hello@sukakayu.com') }}</li>
                    <li><i class="bi bi-geo-alt"></i> {{ setting('address', 'Jl. Kayu Jati No. 1, Jepara') }}</li>
                </ul>
            </div>
        </div>
    </div>
</section>
@endsection
