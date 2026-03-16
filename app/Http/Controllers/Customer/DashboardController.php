<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;

/**
 * لوحة الزبون — نظرة عامة وطلباتي.
 */
class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $orders = Order::where('user_id', $user->id)->latest()->limit(5)->get();

        return view('customer.dashboard', [
            'user' => $user,
            'orders' => $orders,
        ]);
    }
}
