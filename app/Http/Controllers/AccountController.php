<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Rules\LibyanPhone;
use Illuminate\Http\Request;

/**
 * صفحة "حسابي" — بيانات العميل المسجّل وتحديثها وسجل الطلبات.
 */
class AccountController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $orders = Order::where('user_id', $user->id)->latest()->paginate(10);

        return view('account.index', [
            'user' => $user,
            'orders' => $orders,
        ]);
    }

    public function updateProfile(Request $request)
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
