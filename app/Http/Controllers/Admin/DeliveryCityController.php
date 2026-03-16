<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryCity;
use Illuminate\Http\Request;

class DeliveryCityController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price1' => 'nullable|numeric|min:0',
            'price2' => 'nullable|numeric|min:0',
            'price3' => 'nullable|numeric|min:0',
        ]);

        DeliveryCity::create($request->only(['name', 'price1', 'price2', 'price3']));

        return back()->with('success', 'تمت إضافة المدينة.');
    }

    public function update(Request $request, DeliveryCity $deliveryCity)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price1' => 'nullable|numeric|min:0',
            'price2' => 'nullable|numeric|min:0',
            'price3' => 'nullable|numeric|min:0',
        ]);

        $deliveryCity->update($request->only(['name', 'price1', 'price2', 'price3']));

        return back()->with('success', 'تم التحديث.');
    }

    public function destroy(DeliveryCity $deliveryCity)
    {
        $deliveryCity->delete();

        return back()->with('success', 'تم الحذف.');
    }
}
