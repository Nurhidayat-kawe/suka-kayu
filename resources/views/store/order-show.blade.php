@extends('layouts.app')

@section('title', 'Detail Pesanan - Suka Kayu')

@section('content')
<section class="py-4">
    <div class="container">
        <a href="{{ route('orders.index') }}" class="text-decoration-none small"><i class="bi bi-arrow-left"></i> Kembali ke pesanan</a>
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-2 mb-3">
            <h3 class="section-title mb-0">Pesanan {{ $order->order_number }}</h3>
            <div class="d-flex align-items-center gap-2">
                <x-status-badge :status="$order->status" />
                <a href="{{ route('orders.invoice', $order) }}" target="_blank" class="btn btn-outline-wood btn-sm"><i class="bi bi-download"></i> Download Invoice</a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="section-title">Item Pesanan</h5>
                        <table class="table align-middle">
                            <thead>
                                <tr><th>Produk</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr>
                            </thead>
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
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="section-title">Informasi</h5>
                        <hr>
                        <p class="mb-1"><strong>Penerima:</strong> {{ $order->customer_name }}</p>
                        <p class="mb-1"><strong>WhatsApp:</strong> {{ $order->phone }}</p>
                        <p class="mb-1"><strong>Alamat:</strong><br>{{ $order->address }}</p>
                        <p class="mb-1"><strong>Pembayaran:</strong> {{ $order->payment_method == 'cod' ? 'COD' : 'Transfer Bank' }}</p>
                        @if($order->notes)<p class="mb-1"><strong>Catatan:</strong> {{ $order->notes }}</p>@endif
                        <hr>
                        <div class="d-flex justify-content-between fw-bold">
                            <span>Total</span>
                            <span style="color:var(--wood)">{{ format_rupiah($order->total) }}</span>
                        </div>

                        @if($order->status == 'pending')
                            <div class="alert alert-warning py-2 small mb-2">Menunggu pembayaran. Setelah transfer, konfirmasikan di bawah ini.</div>
                            <form method="POST" action="{{ route('orders.pay', $order) }}" enctype="multipart/form-data" class="mt-2">
                                @csrf
                                <div class="mb-2">
                                    <label class="form-label small mb-1">Transfer dari</label>
                                    <select name="payment_from" class="form-select form-select-sm" required>
                                        <option value="">-- Pilih --</option>
                                        <option>Bank BCA</option>
                                        <option>Bank Mandiri</option>
                                        <option>Bank BNI</option>
                                        <option>Bank BRI</option>
                                        <option>Bank Jateng</option>
                                        <option>GoPay</option>
                                        <option>OVO</option>
                                        <option>DANA</option>
                                        <option>ShopeePay</option>
                                    </select>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small mb-1">Atas Nama</label>
                                    <input type="text" name="sender_name" class="form-control form-control-sm" placeholder="Nama pengirim" required>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small mb-1">No. Rekening / HP</label>
                                    <input type="text" name="sender_account" class="form-control form-control-sm" placeholder="Nomor rekening / HP e-wallet" required>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small mb-1">Bukti Transfer (foto)</label>
                                    <input type="file" name="proof" class="form-control form-control-sm" accept="image/*">
                                    <div class="form-text">Atau kirim bukti lewat WhatsApp di bawah ini.</div>
                                </div>
                                <button class="btn btn-wood w-100"><i class="bi bi-credit-card"></i> Konfirmasi & Kirim</button>
                            </form>
                            <a href="https://wa.me/{{ whatsapp_number() }}?text={{ rawurlencode('Halo, saya ' . $order->customer_name . ' konfirmasi pembayaran pesanan ' . $order->order_number . '. Bukti transfer saya kirimkan di sini.') }}"
                               target="_blank" class="btn btn-outline-wood w-100 mt-2">
                               <i class="bi bi-whatsapp"></i> Kirim Bukti via WhatsApp
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
