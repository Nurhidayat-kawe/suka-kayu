@extends('layouts.app')

@section('title', 'Pesanan Saya - Suka Kayu')

@section('content')
<section class="py-4">
    <div class="container">
        <h3 class="section-title mb-4">Pesanan Saya</h3>

        @if($orders->count())
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>No. Pesanan</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td><strong>{{ $order->order_number }}</strong></td>
                                <td>{{ $order->created_at->format('d M Y') }}</td>
                                <td>{{ format_rupiah($order->total) }}</td>
                                <td><x-status-badge :status="$order->status" /></td>
                                <td><a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-wood">Detail</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $orders->links() }}
        @else
            <div class="alert alert-light text-center py-5">
                Anda belum memiliki pesanan. <a href="{{ route('products.index') }}">Mulai belanja</a>
            </div>
        @endif
    </div>
</section>
@endsection
