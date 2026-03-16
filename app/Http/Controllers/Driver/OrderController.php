<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Models\Order;

/**
 * تحديث حالة الطلب من واجهة السائق (فقط الطلبات المسندة له).
 */
class OrderController extends Controller
{
    /** الحالات المسموح للسائق بتعيينها */
    private const ALLOWED_STATUSES = [
        'confirmed' => 'جاهز للتوصيل',
        'shipped'   => 'في الطريق',
        'delivered' => 'تم التسليم',
    ];

    public static function statusLabel(string $status): string
    {
        return self::ALLOWED_STATUSES[$status] ?? $status;
    }

    /** الحالات التالية الممكنة للسائق حسب الحالة الحالية [value => label] */
    public static function nextStatusOptions(string $currentStatus): array
    {
        $transitions = [
            'confirmed' => ['shipped' => 'في الطريق'],
            'shipped'   => ['delivered' => 'تم التسليم'],
        ];
        return $transitions[$currentStatus] ?? [];
    }

    public function updateStatus(\Illuminate\Http\Request $request, Order $order)
    {
        $driverId = session('driver_id');
        if (! $driverId || $order->driver_id != $driverId) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:shipped,delivered',
        ]);

        $newStatus = $request->status;
        $allowed = ['confirmed' => ['shipped'], 'shipped' => ['delivered']];
        if (! isset($allowed[$order->status]) || ! in_array($newStatus, $allowed[$order->status], true)) {
            return back()->with('error', 'لا يمكن تغيير الحالة من «' . self::statusLabel($order->status) . '» إلى «' . self::statusLabel($newStatus) . '».');
        }

        $order->update(['status' => $newStatus]);

        if ($newStatus === 'delivered') {
            $order->driver->increment('total_deliveries');
        }

        return back()->with('success', 'تم تحديث حالة الطلب إلى «' . self::statusLabel($newStatus) . '».');
    }
}
