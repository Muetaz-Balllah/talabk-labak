<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index()
    {
        $store = auth()->user()->store;
        $ordersCount = OrderItem::where('store_id', $store->id)->distinct('order_id')->count('order_id');
        $productsCount = $store->products()->count();

        return view('store.dashboard', compact('store', 'ordersCount', 'productsCount'));
    }

    public function updateProfile(Request $request)
    {
        $store = auth()->user()->store;
        $request->validate([
            'description' => 'nullable|string|max:1000',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);
        $data = [];
        if ($request->has('description')) {
            $data['description'] = $request->description;
        }
        if ($request->hasFile('logo')) {
            if ($store->logo) {
                Storage::disk('public')->delete($store->logo);
            }
            $data['logo'] = $request->file('logo')->store('stores', 'public');
        }
        if (!empty($data)) {
            $store->update($data);
        }
        return back()->with('success', 'تم تحديث بيانات المتجر.');
    }
}
