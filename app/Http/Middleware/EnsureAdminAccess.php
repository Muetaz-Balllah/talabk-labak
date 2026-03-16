<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * يسمح بالوصول لمسؤولي النظام فقط — يعتمد على guard admin وجدول admins.
 * لا يتعارض مع تسجيل الدخول في الموقع الرئيسي (guard web).
 */
class EnsureAdminAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::guard('admin')->check()) {
            return redirect()->route('admin.login');
        }

        return $next($request);
    }
}
