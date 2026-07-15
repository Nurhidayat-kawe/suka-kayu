<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $order->order_number }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Inter', 'Segoe UI', Arial, sans-serif; color: #2b2b2b; margin: 0; padding: 24px; background: #f5f5f5; }
        .sheet { max-width: 800px; margin: 0 auto; background: #fff; padding: 32px; }
        .top { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid var(--wood, #5B321E); padding-bottom: 16px; }
        .brand { font-size: 22px; font-weight: 700; color: #5B321E; font-family: 'Playfair Display', Georgia, serif; }
        .brand-sub { font-size: 12px; color: #777; }
        .inv-title { text-align: right; }
        .inv-title h2 { margin: 0; color: #5B321E; letter-spacing: 2px; }
        .inv-title .num { font-size: 13px; color: #555; }
        .meta { display: flex; justify-content: space-between; gap: 24px; margin: 20px 0; font-size: 13px; }
        .meta h4 { margin: 0 0 4px; font-size: 12px; text-transform: uppercase; color: #999; letter-spacing: 1px; }
        .meta div { flex: 1; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; font-size: 13px; }
        th { background: #5B321E; color: #fff; text-align: left; padding: 8px 10px; }
        th.r, td.r { text-align: right; }
        td { padding: 8px 10px; border-bottom: 1px solid #eee; }
        .total-row td { font-weight: 700; font-size: 15px; border-top: 2px solid #5B321E; }
        .status { display: inline-block; padding: 3px 10px; border-radius: 12px; font-size: 12px; background: #eee; }
        .foot { margin-top: 28px; font-size: 12px; color: #888; text-align: center; border-top: 1px solid #eee; padding-top: 12px; }
    </style>
</head>
<body>
    <div class="sheet">
        <div class="top">
            <div>
                <div class="brand">{{ setting('company_name', 'Suka Kayu Wood Crafts') }}</div>
                <div class="brand-sub">{{ setting('company_tagline', 'Lembaga Pendidikan dan Produksi Kerajinan Kayu') }}</div>
                <div class="brand-sub">Alamat: {{ setting('address', '-') }}</div>
                <div class="brand-sub">Email: {{ setting('email', '-') }} &middot; WA: {{ whatsapp_display() }}</div>
            </div>
            <div class="inv-title">
                <h2>INVOICE</h2>
                <div class="num">No: <strong>{{ $order->order_number }}</strong></div>
                <div class="num">Tanggal: {{ $order->created_at->format('d M Y') }}</div>
                <div class="num">Status: <span class="status">{{ $order->statusLabel() }}</span></div>
            </div>
        </div>

        <div class="meta">
            <div>
                <h4>Kepada</h4>
                <div><strong>{{ $order->customer_name }}</strong></div>
                <div>{{ $order->phone }}</div>
                <div>{{ $order->address }}</div>
            </div>
            <div>
                <h4>Metode Pembayaran</h4>
                <div>{{ $order->payment_method == 'cod' ? 'COD' : 'Transfer Bank' }}</div>
                @if($order->payment_from)
                    <div>{{ $order->payment_from }}</div>
                    <div>a.n. {{ $order->sender_name }}</div>
                    <div>{{ $order->sender_account }}</div>
                @endif
                @if($order->notes)<div>Catatan: {{ $order->notes }}</div>@endif
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th class="r">Harga</th>
                    <th class="r">Qty</th>
                    <th class="r">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td class="r">{{ format_rupiah($item->price) }}</td>
                        <td class="r">{{ $item->qty }}</td>
                        <td class="r">{{ format_rupiah($item->subtotal) }}</td>
                    </tr>
                @endforeach
                <tr class="total-row">
                    <td colspan="3" class="r">Total</td>
                    <td class="r">{{ format_rupiah($order->total) }}</td>
                </tr>
            </tbody>
        </table>

        <div class="foot">
            Terima kasih telah berbelanja di {{ setting('company_name', 'Suka Kayu Wood Crafts') }}.<br>
            Invoice ini dibuat otomatis oleh sistem.
        </div>
    </div>
</body>
</html>
