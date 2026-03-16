<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Store;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $pendingStores = Store::where('status', 'pending')->count();
        $storesCount = Store::count();
        $usersCount = User::count();
        $ordersCount = Order::count();

        return view('admin.dashboard', compact('pendingStores', 'storesCount', 'usersCount', 'ordersCount'));
    }
}
