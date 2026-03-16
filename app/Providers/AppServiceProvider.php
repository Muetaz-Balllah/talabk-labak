<?php

namespace App\Providers;

use App\Models\CartItem;
use App\Policies\CartItemPolicy;
use App\Services\GuestCartService;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // توجيه غير المسجلين: لوحة الإدارة → صفحة دخول الإدارة؛ الباقي → حسابي
        Authenticate::redirectUsing(function ($request) {
            if ($request->is('admin') || $request->is('admin/*')) {
                return route('admin.login');
            }
            return route('my');
        });

        Gate::policy(CartItem::class, CartItemPolicy::class);

        View::composer('layouts.app', function ($view): void {
            if (auth()->check()) {
                $view->with('cartCount', auth()->user()->cartItems()->count());
            } else {
                $view->with('cartCount', app(GuestCartService::class)->count());
            }
        });
    }
}
