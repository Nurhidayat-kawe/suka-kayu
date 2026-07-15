@extends('layouts.app')

@section('title', $product->name . ' - Suka Kayu')

@section('content')
<section class="py-4">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Produk</a></li>
                <li class="breadcrumb-item active">{{ $product->name }}</li>
            </ol>
        </nav>

        <div class="row g-4">
            <div class="col-md-6">
                <img src="{{ $product->imageUrl() }}" class="img-fluid rounded border" alt="{{ $product->name }}" style="background:var(--cream-2)">
            </div>
            <div class="col-md-6">
                <span class="badge text-bg-light border">{{ $product->category->name }}</span>
                <h2 class="section-title mt-2">{{ $product->name }}</h2>
                <div class="rating fs-5 mb-2">
                    @for($i=1;$i<=5;$i++)
                        @if($i <= round($product->rating)) ★ @else ☆ @endif
                    @endfor
                </div>
                <h3 class="price" style="color:var(--wood)">{{ format_rupiah($product->price) }}</h3>
                <p class="text-muted">Stok tersedia: <strong>{{ $product->stock }}</strong></p>
                <p>{{ $product->description }}</p>

                @if($product->stock > 0)
                    <form action="{{ route('cart.add', $product) }}" method="POST" class="d-flex gap-2 align-items-center">
                        @csrf
                        <input type="number" name="qty" value="1" min="1" max="{{ $product->stock }}" class="form-control" style="width:80px">
                        <button class="btn btn-wood"><i class="bi bi-cart-plus"></i> Tambah ke Keranjang</button>
                    </form>
                @else
                    <div class="alert alert-warning">Stok habis.</div>
                @endif
            </div>
        </div>

        @if($related->count())
            <h3 class="section-title mt-5 mb-3">Produk Terkait</h3>
            <div class="row g-3">
                @foreach($related as $product)
                    @include('components.product-card', ['product' => $product])
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
