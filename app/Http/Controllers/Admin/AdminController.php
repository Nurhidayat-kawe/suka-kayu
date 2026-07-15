<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $revenue = Order::whereNotIn('status', ['cancelled'])->sum('total');
        $recentOrders = Order::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalProducts', 'totalCategories', 'totalOrders',
            'pendingOrders', 'revenue', 'recentOrders'
        ));
    }

    public function reports(Request $request)
    {
        $from = $request->input('from');
        $to = $request->input('to');

        $query = Order::whereNotIn('status', ['cancelled']);
        if ($from) $query->whereDate('created_at', '>=', $from);
        if ($to) $query->whereDate('created_at', '<=', $to);

        $orders = $query->latest()->get();
        $totalRevenue = $orders->sum('total');
        $totalQty = OrderItem::whereIn('order_id', $orders->pluck('id'))->sum('qty');

        $bestSellers = OrderItem::selectRaw('product_name, SUM(qty) as qty, SUM(subtotal) as subtotal')
            ->whereIn('order_id', $orders->pluck('id'))
            ->groupBy('product_name')
            ->orderByDesc('qty')
            ->take(10)
            ->get();

        return view('admin.reports', compact('orders', 'totalRevenue', 'totalQty', 'bestSellers', 'from', 'to'));
    }
}
