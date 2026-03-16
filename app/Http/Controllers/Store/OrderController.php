<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /** عدد الطلبات التي تحتوي على منتجات من متجر المستخدم (للتحديثات/الإشعارات). */
    public function ordersCount()
    {
        $store = auth()->user()->store;
        $count = Order::whereHas('items', fn ($q) => $q->where('store_id', $store->id))->count();

        return response()->json(['count' => $count]);
    }

    public function index()
    {
        $store = auth()->user()->store;
        $orderIds = OrderItem::where('store_id', $store->id)->pluck('order_id')->unique();
        $orders = Order::whereIn('id', $orderIds)->with('user')->latest()->paginate(15);

        return view('store.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $store = auth()->user()->store;
        $items = $order->items()->where('store_id', $store->id)->with('product')->get();
        if ($items->isEmpty()) {
            abort(404);
        }

        return view('store.orders.show', compact('order', 'items'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $store = auth()->user()->store;
        if (! $order->items()->where('store_id', $store->id)->exists()) {
            abort(403);
        }
        $request->validate(['status' => 'required|in:pending,confirmed,shipped,delivered,cancelled']);

        $order->update(['status' => $request->status]);

        return back()->with('success', 'تم تحديث حالة الطلب.');
    }
}
