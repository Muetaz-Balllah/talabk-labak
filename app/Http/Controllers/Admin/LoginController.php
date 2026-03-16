<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * تسجيل دخول لوحة الإدارة فقط — يستخدم جدول admins و guard منفصل.
 * لا يتعارض مع تسجيل الدخول في الموقع الرئيسي (جدول users): يمكن أن يكون
 * المستخدم مسجلاً كزبون في تاب وآخر كمسؤول نظام في تاب آخر.
 */
class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (! Auth::guard('admin')->attempt(
            ['email' => $request->email, 'password' => $request->password],
            $request->boolean('remember')
        )) {
            return back()->withErrors(['email' => 'البريد أو كلمة المرور غير صحيحة.'])->withInput();
        }

        $admin = Auth::guard('admin')->user();
        if (! $admin->is_active) {
            Auth::guard('admin')->logout();

            return back()->withErrors(['email' => 'الحساب غير مفعّل.'])->withInput();
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'))->with('success', 'مرحباً، ' . $admin->name);
    }

    /** تسجيل خروج مسؤول النظام فقط — لا يمسّ تسجيل الدخول في الموقع الرئيسي (نفس الجلسة) */
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        return redirect()->route('admin.login');
    }
}
