<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Store;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function index(Request $request)
    {
        $query = Store::with('user')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($qry) use ($q) {
                $qry->where('name', 'like', '%' . $q . '%')
                    ->orWhere('description', 'like', '%' . $q . '%')
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', '%' . $q . '%')->orWhere('email', 'like', '%' . $q . '%'));
            });
        }

        $stores = $query->withCount('products')->paginate(15)->withQueryString();

        return view('admin.stores.index', compact('stores'));
    }

    public function show(Request $request, Store $store)
    {
        $store->load('user');
        $store->loadCount('products');

        $productsQuery = $store->products()->with('category')->latest();
        if ($request->filled('q')) {
            $productsQuery->where('name', 'like', '%' . $request->q . '%')
                ->orWhere('description', 'like', '%' . $request->q . '%');
        }
        $productsPaginator = $productsQuery->paginate(10, ['*'], 'products_page')->withQueryString();

        $storeOrders = Order::whereHas('items', fn ($q) => $q->where('store_id', $store->id))
            ->with(['items' => fn ($q) => $q->where('store_id', $store->id)->with('product')])
            ->with('user', 'driver')
            ->latest()
            ->paginate(10, ['*'], 'orders_page');

        return view('admin.stores.show', compact('store', 'productsPaginator', 'storeOrders'));
    }

    public function approve(Store $store)
    {
        $store->update(['status' => 'approved']);

        return back()->with('success', 'تم اعتماد المتجر.');
    }

    public function reject(Store $store)
    {
        $store->update(['status' => 'rejected']);

        return back()->with('success', 'تم رفض المتجر.');
    }

    public function suspend(Store $store)
    {
        if ($store->status !== 'approved') {
            return back()->with('error', 'المتجر غير معتمد أصلاً.');
        }
        $store->update(['status' => 'suspended']);

        return back()->with('success', 'تم إيقاف المتجر. لن يظهر للعملاء.');
    }

    public function reactivate(Store $store)
    {
        $store->update(['status' => 'approved']);

        return back()->with('success', 'تم تفعيل المتجر.');
    }

    public function destroy(Store $store)
    {
        $store->user?->update(['store_id' => null]);
        $store->delete();

        return redirect()->route('admin.stores.index')->with('success', 'تم حذف المتجر.');
    }
}
