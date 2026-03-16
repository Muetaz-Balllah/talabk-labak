<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

/**
 * تسجيل دخول وإنشاء حساب الزبون فقط — واجهة منفصلة مثل السائقين.
 */
class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check() && Auth::user()->isCustomer()) {
            return redirect()->route('customer.dashboard');
        }
        return view('customer.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        Auth::guard('web')->logout();
        $request->session()->forget('driver_id');

        if (! Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة.'])->onlyInput('email');
        }

        if (! Auth::user()->isCustomer()) {
            Auth::guard('web')->logout();
            return back()->withErrors(['email' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة.'])->onlyInput('email');
        }

        $request->session()->regenerate();
        return redirect()->intended(route('customer.dashboard'))->with('success', 'مرحباً، ' . Auth::user()->name);
    }

    public function showRegisterForm()
    {
        if (Auth::check() && Auth::user()->isCustomer()) {
            return redirect()->route('customer.dashboard');
        }
        return view('customer.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'customer',
        ]);

        event(new Registered($user));
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('customer.dashboard')->with('success', 'تم إنشاء حسابك بنجاح. مرحباً، ' . $user->name);
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        return redirect()->route('customer.login')->with('success', 'تم تسجيل الخروج.');
    }
}
