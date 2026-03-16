<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use Illuminate\Http\Request;

/**
 * إدارة السائقين: عرض القائمة والموافقة على الحسابات الجديدة.
 */
class DriverController extends Controller
{
    public function index(Request $request)
    {
        $query = Driver::orderBy('created_at', 'desc');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($qry) use ($q) {
                $qry->where('name', 'like', '%' . $q . '%')
                    ->orWhere('username', 'like', '%' . $q . '%');
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $drivers = $query->paginate(20)->withQueryString();

        return view('admin.drivers.index', compact('drivers'));
    }

    public function show(Driver $driver)
    {
        $driver->loadCount('orders');
        $driver->load(['orders' => fn ($q) => $q->latest()->limit(50)]);

        return view('admin.drivers.show', compact('driver'));
    }

    public function approve(Driver $driver)
    {
        $driver->update(['status' => 'approved']);

        return back()->with('success', 'تمت الموافقة على السائق.');
    }

    public function reject(Driver $driver)
    {
        $driver->update(['status' => 'rejected']);

        return back()->with('success', 'تم رفض السائق.');
    }

    public function suspend(Driver $driver)
    {
        $driver->update(['status' => 'suspended', 'is_available' => false]);

        return back()->with('success', 'تم إيقاف السائق.');
    }

    public function reactivate(Driver $driver)
    {
        $driver->update(['status' => 'approved']);

        return back()->with('success', 'تم إعادة تفعيل السائق.');
    }

    public function destroy(Driver $driver)
    {
        $driver->orders()->update(['driver_id' => null]);
        $driver->delete();

        return redirect()->route('admin.drivers.index')->with('success', 'تم حذف السائق.');
    }

    public function addBalance(Request $request, Driver $driver)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'note' => 'nullable|string|max:255',
        ]);

        $amount = (float) $request->amount;
        $driver->update(['balance' => $driver->balance + $amount]);

        return back()->with('success', 'تمت إضافة ' . number_format($amount, 2) . ' د.ل إلى الرصيد. الرصيد الحالي: ' . number_format($driver->fresh()->balance, 2) . ' د.ل');
    }

    public function deductBalance(Request $request, Driver $driver)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'note' => 'nullable|string|max:255',
        ]);

        $amount = (float) $request->amount;
        $newBalance = $driver->balance - $amount;
        if ($newBalance < 0) {
            return back()->with('error', 'الرصيد الحالي ' . number_format($driver->balance, 2) . ' د.ل — لا يمكن خصم مبلغ أكبر.');
        }

        $driver->update(['balance' => $newBalance]);

        return back()->with('success', 'تم خصم ' . number_format($amount, 2) . ' د.ل. الرصيد الحالي: ' . number_format($driver->fresh()->balance, 2) . ' د.ل');
    }
}
