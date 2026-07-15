@extends('admin.layout')

@section('title', 'Laporan Penjualan')

@section('content')
<h3 class="section-title mb-4">Laporan Penjualan</h3>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-auto">
                <label class="form-label">Dari</label>
                <input type="date" name="from" class="form-control form-control-sm" value="{{ $from }}">
            </div>
            <div class="col-auto">
                <label class="form-label">Sampai</label>
                <input type="date" name="to" class="form-control form-control-sm" value="{{ $to }}">
            </div>
            <div class="col-auto">
                <button class="btn btn-wood btn-sm">Filter</button>
                <a href="{{ route('admin.reports') }}" class="btn btn-outline-wood btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total Pendapatan</div>
                <div class="fs-4 fw-bold" style="color:var(--wood)">{{ format_rupiah($totalRevenue) }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Jumlah Pesanan</div>
                <div class="fs-4 fw-bold" style="color:var(--wood)">{{ $orders->count() }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total Item Terjual</div>
                <div class="fs-4 fw-bold" style="color:var(--wood)">{{ $totalQty }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="section-title">Daftar Pesanan</h5>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr><th>No. Pesanan</th><th>Tanggal</th><th>Total</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($orders as $order)
                                <tr>
                                    <td>{{ $order->order_number }}</td>
                                    <td>{{ $order->created_at->format('d M Y') }}</td>
                                    <td>{{ format_rupiah($order->total) }}</td>
                                    <td><x-status-badge :status="$order->status" /></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted">Tidak ada data.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="section-title">Produk Terlaris</h5>
                <table class="table align-middle">
                    <thead><tr><th>Produk</th><th>Qty</th><th>Subtotal</th></tr></thead>
                    <tbody>
                        @forelse($bestSellers as $b)
                            <tr>
                                <td>{{ $b->product_name }}</td>
                                <td>{{ $b->qty }}</td>
                                <td>{{ format_rupiah($b->subtotal) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted">Tidak ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
