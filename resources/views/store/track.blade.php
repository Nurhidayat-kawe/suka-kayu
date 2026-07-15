@extends('layouts.app')

@section('title', 'Lacak Pesanan - Suka Kayu')

@section('content')
<section class="py-5">
    <div class="container" style="max-width:680px">
        <h3 class="section-title mb-4 text-center">Lacak Pesanan</h3>

        <form method="POST" class="mb-4">
            @csrf
            <div class="input-group">
                <input type="text" name="order_number" value="{{ old('order_number', request('order_number')) }}" class="form-control" placeholder="Masukkan nomor pesanan (SK-XXXX)" required>
                <button class="btn btn-wood">Lacak</button>
            </div>
        </form>

        @if(isset($order))
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">{{ $order->order_number }}</h5>
                        <x-status-badge :status="$order->status" />
                    </div>
                    <p class="mb-1"><strong>Penerima:</strong> {{ $order->customer_name }}</p>
                    <p class="mb-1"><strong>Total:</strong> {{ format_rupiah($order->total) }}</p>
                    <p class="mb-3"><strong>Tanggal:</strong> {{ $order->created_at->format('d M Y H:i') }}</p>

                    <ol class="list-unstyled d-flex flex-wrap gap-2 small">
                        @foreach(['pending','paid','processing','shipped','completed'] as $step)
                            @php $active = array_search($order->status, ['pending','paid','processing','shipped','completed','cancelled']) >= array_search($step, ['pending','paid','processing','shipped','completed']); @endphp
                            <li class="px-2 py-1 rounded {{ $active ? 'text-white' : 'text-muted' }}" style="background:{{ $active ? 'var(--wood)' : 'var(--beige)' }}">
                                {{ \App\Models\Order::statusLabels()[$step] }}
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
