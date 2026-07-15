@extends('layouts.app')

@section('title', 'Keranjang - Suka Kayu')

@section('content')
<section class="py-4">
    <div class="container">
        <h3 class="section-title mb-4">Keranjang Belanja</h3>

        @if(empty($items))
            <div class="alert alert-light text-center py-5">
                <i class="bi bi-bag fs-1 d-block mb-2" style="color:var(--beige)"></i>
                Keranjang Anda masih kosong.<br>
                <a href="{{ route('products.index') }}" class="btn btn-wood mt-2">Belanja Sekarang</a>
            </div>
        @else
            <div class="row g-4">
                <div class="col-lg-8">
                    <form action="{{ route('cart.update') }}" method="POST">
                        @csrf
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr>
                                        <th>Produk</th>
                                        <th width="120">Jumlah</th>
                                        <th>Subtotal</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($items as $item)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <img src="{{ $item['product']->imageUrl() }}" width="60" height="60" style="object-fit:cover;border-radius:6px">
                                                    <div>
                                                        <div class="fw-semibold">{{ $item['product']->name }}</div>
                                                        <small class="text-muted">{{ format_rupiah($item['product']->price) }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="number" name="qty[{{ $item['product']->id }}]" value="{{ $item['qty'] }}" min="1" max="{{ $item['product']->stock }}" class="form-control form-control-sm">
                                            </td>
                                            <td class="fw-bold" style="color:var(--wood)">{{ format_rupiah($item['subtotal']) }}</td>
                                            <td>
                                                <a href="{{ route('cart.remove', $item['product']) }}" class="text-danger" title="Hapus"><i class="bi bi-trash"></i></a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <button class="btn btn-outline-wood btn-sm"><i class="bi bi-arrow-clockwise"></i> Perbarui Keranjang</button>
                    </form>
                </div>
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="section-title">Ringkasan</h5>
                            <hr>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Total</span>
                                <strong style="color:var(--wood)">{{ format_rupiah($total) }}</strong>
                            </div>
                            <a href="{{ route('checkout') }}" class="btn btn-wood w-100 mt-2">Lanjut Checkout</a>
                            <a href="{{ route('products.index') }}" class="btn btn-link w-100 small">Lanjut belanja</a>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
