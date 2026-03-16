<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Symfony\Component\HttpFoundation\Response;

/**
 * لطلبات لوحة الإدارة (/admin) نستخدم اسم كوكي جلسة منفصل حتى لا تتأثر جلسة
 * المسؤول عند تسجيل الدخول/الخروج في الموقع الرئيسي، والعكس.
 */
class UseAdminSessionCookie
{
    public function handle(Request $request, Closure $next): Response
    {
        if (str_starts_with($request->path(), 'admin')) {
            Config::set('session.cookie', env('SESSION_COOKIE_ADMIN', 'marketplace_admin_session'));
        }

        return $next($request);
    }
}
