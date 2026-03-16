<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * التحقق من أن المستخدم مسجّل دخوله وله دور زبون فقط.
 * يُستخدم لحماية لوحة الزبون.
 */
class EnsureCustomer
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('customer.login')->with('error', 'يجب تسجيل الدخول للوصول إلى هذه الصفحة.');
        }

        if (! Auth::user()->isCustomer()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('customer.login')->with('error', 'غير مصرح بالوصول لهذه الصفحة.');
        }

        return $next($request);
    }
}
