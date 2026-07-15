@extends('admin.layout')

@section('title', 'Detail Pesanan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h3 class="section-title mb-0">Pesanan {{ $order->order_number }}</h3>
    <div class="d-flex gap-2">
        <a href="{{ route('orders.invoice', $order) }}" target="_blank" class="btn btn-sm btn-outline-wood"><i class="bi bi-download"></i> Invoice</a>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-wood"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="section-title">Item Pesanan</h5>
                <table class="table align-middle">
                    <thead><tr><th>Produk</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr></thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>{{ $item->product_name }}</td>
                                <td>{{ format_rupiah($item->price) }}</td>
                                <td>{{ $item->qty }}</td>
                                <td>{{ format_rupiah($item->subtotal) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr><th colspan="3" class="text-end">Total</th><th style="color:var(--wood)">{{ format_rupiah($order->total) }}</th></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="section-title">Update Status</h5>
                <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Status Saat Ini</label>
                        <div><x-status-badge :status="$order->status" /></div>
                    </div>
                    <div class="mb-3">
                        <select name="status" class="form-select">
                            @foreach(\App\Models\Order::statusLabels() as $key => $label)
                                <option value="{{ $key }}" {{ $order->status == $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn btn-wood w-100">Perbarui Status</button>
                </form>
                <hr>
                <p class="mb-1"><strong>Penerima:</strong> {{ $order->customer_name }}</p>
                <p class="mb-1"><strong>WhatsApp:</strong> {{ $order->phone }}</p>
                <p class="mb-1"><strong>Alamat:</strong><br>{{ $order->address }}</p>
                <p class="mb-1"><strong>Pembayaran:</strong> {{ $order->payment_method == 'cod' ? 'COD' : 'Transfer Bank' }}</p>
                @if($order->payment_from)
                    <hr>
                    <p class="mb-1"><strong>Konfirmasi Bayar:</strong></p>
                    <p class="mb-1">Dari: {{ $order->payment_from }}</p>
                    <p class="mb-1">Atas Nama: {{ $order->sender_name }}</p>
                    <p class="mb-1">No. Rek/HP: {{ $order->sender_account }}</p>
                    @if($order->proof)
                        <a href="{{ asset('proofs/' . $order->proof) }}" target="_blank">
                            <img src="{{ asset('proofs/' . $order->proof) }}" class="img-fluid rounded border mt-1" style="max-width:220px" alt="Bukti Transfer">
                        </a>
                    @endif
                @endif
                @if($order->notes)<p class="mb-0"><strong>Catatan:</strong> {{ $order->notes }}</p>@endif
            </div>
        </div>
    </div>
</div>
@endsection
