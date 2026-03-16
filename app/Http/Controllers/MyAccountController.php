<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Store;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Str;

/**
 * صفحة "حسابي" الموحدة: تسجيل الدخول وإنشاء الحساب (زبون / متجر / سائق).
 * حسب البريد أو اسم المستخدم وكلمة السر يُوجّه إلى لوحة المناسب.
 */
class MyAccountController extends Controller
{
    public function show()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->isAdminOrSuper()) {
                return redirect()->route('admin.dashboard');
            }
            if ($user->isStoreOwner()) {
                if ($user->store?->isApproved()) {
                    return redirect()->route('store.dashboard');
                }
                return redirect()->route('my.pending');
            }
            if ($user->isCustomer()) {
                return redirect()->route('customer.dashboard');
            }
            return redirect()->route('home');
        }
        if (session()->has('driver_id')) {
            return redirect()->route('driver.dashboard');
        }

        return view('my-account.index');
    }

    /** صفحة انتظار الموافقة — لصاحب متجر أو سائق لم يُفعّل حسابه بعد */
    public function pending(Request $request)
    {
        $user = $request->user();
        if (! $user->isStoreOwner() || $user->store?->isApproved()) {
            return redirect()->route('home');
        }
        return view('my-account.pending', ['type' => 'store']);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email_or_username' => 'required|string',
            'password' => 'required',
        ]);

        // تسجيل خروج المستخدم (guard web) فقط — لا نمسح الجلسة كاملاً حتى لا يتأثر تسجيل دخول المسؤول
        Auth::guard('web')->logout();
        $request->session()->forget('driver_id');

        $input = $request->email_or_username;

        // محاولة الدخول كمستخدم (بريد إلكتروني)
        if (filter_var($input, FILTER_VALIDATE_EMAIL)) {
            if (Auth::attempt(['email' => $input, 'password' => $request->password], $request->boolean('remember'))) {
                $user = Auth::user();
                if (! $user->is_active) {
                    Auth::guard('web')->logout();
                    return back()->withErrors(['email_or_username' => 'بيانات الدخول غير صحيحة.'])->withInput();
                }
                if ($user->isAdminOrSuper()) {
                    Auth::guard('web')->logout();
                    return back()->withErrors(['email_or_username' => 'تسجيل دخول المسؤول يكون من لوحة الإدارة فقط: /admin/login'])->withInput();
                }
                $request->session()->regenerate();
                if ($user->isStoreOwner()) {
                    if ($user->store?->isApproved()) {
                        return redirect()->intended(route('store.dashboard'))->with('success', 'مرحباً، ' . $user->name);
                    }
                    return redirect()->route('my.pending');
                }
                if ($user->isCustomer()) {
                    return redirect()->intended(route('customer.dashboard'))->with('success', 'مرحباً، ' . $user->name);
                }
                return redirect()->intended(route('home'));
            }
        }

        // محاولة الدخول كسائق (اسم مستخدم)
        $driver = Driver::where('username', $input)->first();
        if ($driver && Hash::check($request->password, $driver->password)) {
            if (! $driver->isApproved()) {
                return back()->withErrors(['email_or_username' => 'بيانات الدخول غير صحيحة.'])->withInput();
            }
            session()->put('driver_id', $driver->id);
            $request->session()->regenerate();

            return redirect()->intended(route('driver.dashboard'))->with('success', 'مرحباً، ' . $driver->name);
        }

        return back()->withErrors(['email_or_username' => 'بيانات الدخول غير صحيحة.'])->withInput();
    }

    public function register(Request $request)
    {
        $type = $request->input('account_type', 'customer');

        if ($type === 'driver') {
            $request->validate([
                'name' => 'required|string|max:255',
                'username' => 'required|string|max:64|unique:drivers,username',
                'password' => ['required', 'confirmed', Password::defaults()],
                'account_type' => 'required|in:driver',
            ]);
            Driver::create([
                'name' => $request->name,
                'username' => $request->username,
                'password' => $request->password,
                'status' => 'pending',
            ]);

            return redirect()->route('my')->with('success', 'تم إرسال طلبك. بمجرد موافقة المسؤول النظام سيتم إنشاء حسابك وإشعارك.');
        }

        if ($type === 'store_owner') {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => ['required', 'confirmed', Password::defaults()],
                'store_name' => 'required|string|max:255',
                'account_type' => 'required|in:store_owner',
            ]);
            $slug = Str::slug($request->store_name);
            $base = $slug;
            $i = 0;
            while (Store::where('slug', $slug)->exists()) {
                $slug = $base . '-' . (++$i);
            }
            $store = Store::create([
                'name' => $request->store_name,
                'slug' => $slug,
                'type' => 'store',
                'status' => 'pending',
            ]);
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'store_owner',
                'store_id' => $store->id,
            ]);
            event(new Registered($user));
            Auth::login($user);

            return redirect()->route('my')->with('success', 'تم إنشاء طلبك. بمجرد موافقة المسؤول النظام سيتم تفعيل حساب متجرك.');
        }

        // زبون عادي
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', 'confirmed', Password::defaults()],
            'account_type' => 'required|in:customer',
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

        return redirect()->route('customer.dashboard')->with('success', 'تم إنشاء حسابك. مرحباً، ' . $user->name);
    }

    public function logout(Request $request)
    {
        if (session()->has('driver_id')) {
            session()->forget('driver_id');
            $request->session()->regenerate();
            return redirect()->route('my')->with('success', 'تم تسجيل الخروج.');
        }
        Auth::guard('web')->logout();

        return redirect()->route('my')->with('success', 'تم تسجيل الخروج.');
    }
}
