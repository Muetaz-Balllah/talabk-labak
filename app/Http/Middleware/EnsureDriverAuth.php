<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * التحقق من أن المستخدم الحالي سائق مسجّل دخوله.
 * يُستخدم لحماية لوحة السائق.
 */
class EnsureDriverAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! session()->has('driver_id')) {
            return redirect()->route('driver.login')->with('error', 'يجب تسجيل الدخول للوصول إلى هذه الصفحة.');
        }

        return $next($request);
    }
}
