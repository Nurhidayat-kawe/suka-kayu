@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
<h3 class="section-title mb-4">Dashboard</h3>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Total Produk</div>
                <div class="fs-3 fw-bold" style="color:var(--wood)">{{ $totalProducts }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Kategori</div>
                <div class="fs-3 fw-bold" style="color:var(--wood)">{{ $totalCategories }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Total Pesanan</div>
                <div class="fs-3 fw-bold" style="color:var(--wood)">{{ $totalOrders }}</div>
                <small class="text-warning">{{ $pendingOrders }} menunggu</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Pendapatan</div>
                <div class="fs-5 fw-bold" style="color:var(--wood)">{{ format_rupiah($revenue) }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h5 class="section-title">Pesanan Terbaru</h5>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>No. Pesanan</th><th>Pelanggan</th><th>Total</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($recentOrders as $order)
                        <tr>
                            <td><a href="{{ route('admin.orders.show', $order) }}">{{ $order->order_number }}</a></td>
                            <td>{{ $order->customer_name }}</td>
                            <td>{{ format_rupiah($order->total) }}</td>
                            <td><x-status-badge :status="$order->status" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">Belum ada pesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
