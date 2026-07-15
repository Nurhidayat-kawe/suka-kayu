@props(['product'])

<div class="col-6 col-md-4 col-lg-3 col-xl-2">
    <div class="product-card d-flex flex-column">
        <a href="{{ route('products.show', $product->slug) }}">
            <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy">
        </a>
        <div class="p-2 d-flex flex-column flex-grow-1">
            <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none text-dark">
                <div class="small fw-semibold">{{ $product->name }}</div>
            </a>
            <div class="rating mb-1">
                @for($i=1;$i<=5;$i++)
                    @if($i <= round($product->rating)) ★ @else ☆ @endif
                @endfor
            </div>
            <div class="price mb-2">{{ format_rupiah($product->price) }}</div>
            <div class="mt-auto d-flex justify-content-between align-items-center">
                <small class="text-muted">{{ $product->stock }} stok</small>
                <form action="{{ route('cart.add', $product) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="add-cart" title="Tambah ke keranjang"><i class="bi bi-cart-plus"></i></button>
                </form>
            </div>
        </div>
    </div>
</div>
