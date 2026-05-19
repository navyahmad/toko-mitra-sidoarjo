<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // Riwayat pesanan
    public function index()
    {
        $orders = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }

    // Detail invoice
    public function show(int $id)
    {
        $order = Order::with('items.product', 'driver')
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('orders.show', compact('order'));
    }

    // Lacak pesanan
    public function track(Request $request)
    {
        $order = null;

        if ($request->filled('order_code')) {
            $order = Order::with(['items.product', 'trackings' => function($q) {
                $q->latest();
            }, 'driver'])
            ->where('order_code', $request->order_code)
            ->where('user_id', Auth::id())
            ->first();
        }

        return view('orders.track', compact('order'));
    }

    // Sukses pembayaran
    public function success(int $id)
    {
        $order = Order::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('orders.success', compact('order'));
    }
}
