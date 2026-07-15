@extends('layouts.app')

@section('title', 'Checkout - Suka Kayu')

@section('content')
<section class="py-4">
    <div class="container">
        <h3 class="section-title mb-4">Checkout</h3>
        <form action="{{ route('checkout') }}" method="POST">
            @csrf
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="section-title">Data Pengiriman</h5>
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name', $user->name) }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">No. WhatsApp</label>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Alamat Lengkap</label>
                                <textarea name="address" class="form-control" rows="3" required>{{ old('address', $user->address) }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Metode Pembayaran</label>
                                <select name="payment_method" class="form-select">
                                    <option value="transfer">Transfer Bank</option>
                                    <option value="cod">COD (Bayar di Tempat)</option>
                                </select>
                            </div>
                            <div class="mb-1">
                                <label class="form-label">Catatan (opsional)</label>
                                <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="section-title">Pesanan Anda</h5>
                            <hr>
                            @foreach($items as $item)
                                <div class="d-flex justify-content-between small mb-2">
                                    <span>{{ $item['product']->name }} x{{ $item['qty'] }}</span>
                                    <span>{{ format_rupiah($item['subtotal']) }}</span>
                                </div>
                            @endforeach
                            <hr>
                            <div class="d-flex justify-content-between fw-bold">
                                <span>Total</span>
                                <span style="color:var(--wood)">{{ format_rupiah($total) }}</span>
                            </div>
                            <button class="btn btn-wood w-100 mt-3">Buat Pesanan</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection
