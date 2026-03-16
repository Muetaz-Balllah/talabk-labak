<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->only(['index', 'show']);
    }

    public function index()
    {
        $orders = auth()->user()->orders()->with('items.product')->latest()->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }
        $order->load('items.product.store');

        return view('orders.show', compact('order'));
    }

    /** صفحة تتبع الطلب (للضيف والمستخدم — بدون تسجيل دخول). */
    public function track()
    {
        return view('orders.track');
    }

    /** نتيجة تتبع الطلب برمز الطلب. */
    public function trackResult(Request $request)
    {
        $request->validate(['order_code' => 'required|string|max:32']);

        $order = Order::where('order_code', $request->order_code)->first();

        if (! $order) {
            return redirect()
                ->route('order.track')
                ->with('error', 'لم يتم العثور على طلب بهذا الرمز.');
        }

        $order->load('items.product.store', 'driver');

        return view('orders.track-result', compact('order'));
    }
}
