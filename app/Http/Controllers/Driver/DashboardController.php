<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\Order;

/**
 * لوحة تحكم السائق: الطلبات المكلّف بها والإحصائيات.
 */
class DashboardController extends Controller
{
    public function index()
    {
        $driver = Driver::find(session('driver_id'));
        if (! $driver) {
            return redirect()->route('driver.login');
        }

        $orders = Order::where('driver_id', $driver->id)
            ->with('items.product')
            ->latest()
            ->paginate(15);

        return view('driver.dashboard', [
            'driver' => $driver,
            'orders' => $orders,
        ]);
    }

    /**
     * السائق يغيّر حالته: متاح / غير متاح (لنفسه فقط).
     */
    public function toggleAvailability()
    {
        $driver = Driver::find(session('driver_id'));
        if (! $driver) {
            return redirect()->route('driver.login');
        }

        $driver->update(['is_available' => ! $driver->is_available]);
        $label = $driver->is_available ? 'متاح' : 'غير متاح';

        return back()->with('success', 'تم تحديث حالتك إلى: ' . $label . '.');
    }

    /** عدد الطلبات المسندة للسائق (للتحديثات/الإشعارات). */
    public function ordersCount()
    {
        $driver = Driver::find(session('driver_id'));
        if (! $driver) {
            return response()->json(['count' => 0]);
        }
        $count = Order::where('driver_id', $driver->id)->count();

        return response()->json(['count' => $count]);
    }
}
