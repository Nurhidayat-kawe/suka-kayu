<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Auth::user()->orders()->latest()->paginate(10);

        return view('store.orders', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        return view('store.order-show', compact('order'));
    }

    public function trackForm()
    {
        return view('store.track');
    }

    public function track(Request $request)
    {
        $request->validate(['order_number' => 'required|string']);
        $order = Order::where('order_number', $request->order_number)->first();

        if (!$order) {
            return back()->with('error', 'Nomor pesanan tidak ditemukan.')->withInput();
        }

        return view('store.track', compact('order'));
    }

    public function confirmPayment(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->status !== 'pending') {
            return redirect()->route('orders.show', $order)->with('error', 'Status pesanan tidak dapat dikonfirmasi.');
        }

        $data = $request->validate([
            'payment_from' => 'required|string|max:60',
            'sender_name' => 'required|string|max:120',
            'sender_account' => 'required|string|max:60',
            'proof' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ]);

        $proofName = null;
        if ($request->hasFile('proof')) {
            $dir = public_path('proofs');
            if (!File::exists($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $proofName = 'proof-' . $order->id . '-' . time() . '.' . $request->file('proof')->getClientOriginalExtension();
            $request->file('proof')->move($dir, $proofName);
        }

        $order->update([
            'payment_from' => $data['payment_from'],
            'sender_name' => $data['sender_name'],
            'sender_account' => $data['sender_account'],
            'proof' => $proofName,
            'status' => 'paid',
        ]);

        return redirect()->route('orders.show', $order)->with('success', 'Konfirmasi pembayaran berhasil dikirim. Pesanan menunggu verifikasi admin.');
    }

    public function invoice(Order $order)
    {
        if (!auth()->user()->isAdmin() && $order->user_id !== Auth::id()) {
            abort(403);
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('store.invoice', compact('order'));
        return $pdf->download('invoice-' . $order->order_number . '.pdf');
    }
}
