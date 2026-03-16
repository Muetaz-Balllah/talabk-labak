<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Rules\LibyanPhone;
use Illuminate\Http\Request;

/**
 * بيانات الزبون وتحديثها (داخل واجهة الزبون).
 */
class ProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $orders = \App\Models\Order::where('user_id', $user->id)->latest()->paginate(10);

        return view('customer.profile', [
            'user' => $user,
            'orders' => $orders,
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => ['nullable', 'string', new LibyanPhone],
            'default_address' => 'nullable|string|max:500',
        ]);
        auth()->user()->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'default_address' => $request->default_address,
        ]);

        return back()->with('success', 'تم تحديث بياناتك.');
    }
}
