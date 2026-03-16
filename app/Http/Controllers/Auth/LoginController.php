<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            $request->session()->regenerate();

            if (auth()->user()->isSuperAdmin()) {
                return redirect()->intended(route('admin.dashboard'));
            }
            if (auth()->user()->isStoreOwner()) {
                return redirect()->intended(route('store.dashboard'));
            }
            if (auth()->user()->isCustomer()) {
                return redirect()->intended(route('customer.dashboard'));
            }

            return redirect()->intended(route('home'));
        }

        return back()->withErrors(['email' => 'بيانات الدخول غير صحيحة.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        return redirect()->route('home');
    }
}
