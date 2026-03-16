<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * تسجيل دخول وإنشاء حساب السائقين.
 * منفصل عن مصادقة المستخدمين (User) — للوضوح.
 */
class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (session()->has('driver_id')) {
            return redirect()->route('driver.dashboard');
        }
        return view('driver.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required',
        ]);

        Auth::guard('web')->logout();
        $request->session()->forget('driver_id');

        $driver = Driver::where('username', $request->username)->first();

        if (! $driver || ! Hash::check($request->password, $driver->password)) {
            return back()->withErrors(['username' => 'اسم المستخدم أو كلمة المرور غير صحيحة.'])->withInput();
        }

        if ($driver->status === 'suspended') {
            return back()->withErrors(['username' => 'تم إيقاف حسابك من الإدارة. راجع الإدارة للمزيد.'])->withInput();
        }

        if (! $driver->isApproved()) {
            return back()->withErrors(['username' => 'اسم المستخدم أو كلمة المرور غير صحيحة.'])->withInput();
        }

        session()->put('driver_id', $driver->id);
        $request->session()->regenerate();
        return redirect()->intended(route('driver.dashboard'))->with('success', 'مرحباً ' . $driver->name);
    }

    public function showRegisterForm()
    {
        if (session()->has('driver_id')) {
            return redirect()->route('driver.dashboard');
        }
        return view('driver.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:64|unique:drivers,username',
            'password' => 'required|string|min:6|confirmed',
        ]);

        Driver::create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => $request->password,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('driver.login')
            ->with('success', 'تم إرسال طلبك بنجاح.');
    }

    public function logout(Request $request)
    {
        session()->forget('driver_id');
        return redirect()->route('driver.login')->with('success', 'تم تسجيل الخروج.');
    }
}
