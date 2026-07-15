<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function form()
    {
        $items = cart_items();
        if (empty($items)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }
        $total = cart_total();
        $user = Auth::user();

        return view('store.checkout', compact('items', 'total', 'user'));
    }

    public function store(Request $request)
    {
        $items = cart_items();
        if (empty($items)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        $data = $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'address' => 'required|string',
            'payment_method' => 'required|in:transfer,cod',
            'notes' => 'nullable|string',
        ]);

        $total = cart_total();

        $order = Order::create([
            'user_id' => Auth::id(),
            'order_number' => 'SK-' . strtoupper(Str::random(8)),
            'customer_name' => $data['customer_name'],
            'phone' => $data['phone'],
            'address' => $data['address'],
            'total' => $total,
            'payment_method' => $data['payment_method'],
            'notes' => $data['notes'],
            'status' => 'pending',
        ]);

        foreach ($items as $item) {
            $product = $item['product'];
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'price' => $product->price,
                'qty' => $item['qty'],
                'subtotal' => $item['subtotal'],
            ]);

            $product->decrement('stock', $item['qty']);
        }

        session()->forget('cart');

        return redirect()->route('orders.show', $order->id)->with('success', 'Pesanan berhasil dibuat!');
    }
}
