<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\Order;
use Illuminate\Http\Request;

/**
 * إدارة الطلبات: عرض الطلبات وتعيين السائق.
 */
class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('items.product', 'driver', 'user')->latest();

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($qry) use ($search) {
                $qry->where('order_code', 'like', '%' . $search . '%')
                    ->orWhere('guest_name', 'like', '%' . $search . '%')
                    ->orWhere('guest_phone', 'like', '%' . $search . '%')
                    ->orWhere('delivery_address', 'like', '%' . $search . '%')
                    ->orWhereHas('user', function ($u) use ($search) {
                        $u->where('name', 'like', '%' . $search . '%')->orWhere('email', 'like', '%' . $search . '%');
                    });
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->paginate(20)->withQueryString();
        $drivers = Driver::where('status', 'approved')->where('is_available', true)->orderBy('name')->get();

        return view('admin.orders.index', compact('orders', 'drivers'));
    }

    public function assignDriver(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'driver_id' => 'required|exists:drivers,id',
        ]);

        $order = Order::findOrFail($request->order_id);
        $driver = Driver::findOrFail($request->driver_id);

        if ($driver->status !== 'approved') {
            return back()->with('error', 'يجب اختيار سائق معتمد.');
        }

        $order->update([
            'driver_id' => $driver->id,
            'status' => 'confirmed',
        ]);

        return back()->with('success', 'تم تعيين السائق.');
    }
}
