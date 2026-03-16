<?php

namespace App\Http\Controllers;

use App\Models\Store;

/**
 * عرض متجر واحد للجميع (منتجاته، أسعاره، الكميات المتاحة).
 */
class StoreController extends Controller
{
    public function show(Store $store)
    {
        if ($store->status !== 'approved') {
            abort(404);
        }

        $store->load(['products' => function ($q) {
            $q->where('is_active', true)->where('is_approved', true)->with('store')->orderBy('name');
        }]);

        return view('stores.show', compact('store'));
    }
}
