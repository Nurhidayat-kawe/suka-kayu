@extends('layouts.app')

@section('title', 'Produk - Suka Kayu')

@section('content')
<section class="py-4">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 mb-4">
                <div class="sidebar-cat p-3">
                    <h6 class="section-title text-uppercase mb-3">Kategori Produk</h6>
                    <a href="{{ route('products.index') }}" class="{{ !request('category') ? 'active' : '' }}">Semua Produk</a>
                    @foreach($categories as $c)
                        <a href="{{ route('products.index', ['category' => $c->slug]) }}" class="{{ (request('category') == $c->slug) ? 'active' : '' }}">{{ $c->icon }} {{ $c->name }}</a>
                    @endforeach
                </div>
            </div>

            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <h3 class="section-title mb-0">
                        {{ isset($category) ? $category->name : 'Semua Produk' }}
                    </h3>
                    <form method="GET" class="d-flex gap-2">
                        @if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
                        <input type="text" name="search" id="searchInput" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari produk...">
                        <button class="btn btn-wood btn-sm"><i class="bi bi-search"></i></button>
                    </form>
                </div>

                @if($products->count())
                    <div class="row g-3">
                        @foreach($products as $product)
                            @include('components.product-card', ['product' => $product])
                        @endforeach
                    </div>
                    <div class="mt-4">{{ $products->links('pagination::bootstrap-5') }}</div>
                @else
                    <div class="alert alert-light text-center">Belum ada produk.</div>
                @endif
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    @if(request('cari'))
        document.addEventListener('DOMContentLoaded', function () {
            var el = document.getElementById('searchInput');
            if (el) { el.focus(); el.scrollIntoView({ block: 'center' }); }
        });
    @endif
</script>
@endpush
@endsection
