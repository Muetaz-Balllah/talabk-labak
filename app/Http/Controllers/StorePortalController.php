<?php

namespace App\Http\Controllers;

/**
 * صفحة المتاجر (مثل صفحة السائقين): تسجيل دخول وإنشاء حساب لأصحاب المتاجر فقط.
 */
class StorePortalController extends Controller
{
    public function showLogin()
    {
        return view('store-portal.login');
    }

    public function showRegister()
    {
        return view('store-portal.register');
    }
}
