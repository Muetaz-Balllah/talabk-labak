<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

/**
 * إنشاء حسابات من لوحة الإدارة (للمسؤول الكامل فقط).
 * — مسؤول نظام (super_admin / admin) → يُنشأ في جدول admins.
 * — زبون / صاحب متجر → يُنشأ في جدول users.
 */
class RegisterController extends Controller
{
    public function showRegisterForm()
    {
        return view('admin.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                $request->role === 'super_admin' || $request->role === 'admin'
                    ? 'unique:admins,email'
                    : 'unique:users,email',
            ],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => 'required|in:super_admin,admin,store_owner,customer',
            'store_name' => 'required_if:role,store_owner|nullable|string|max:255',
        ]);

        if (in_array($request->role, ['super_admin', 'admin'], true)) {
            Admin::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
            ]);
            return redirect()->route('admin.register')->with('success', 'تم إنشاء حساب مسؤول النظام بنجاح.');
        }

        $storeId = null;
        if ($request->role === 'store_owner') {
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
            $storeId = $store->id;
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'store_id' => $storeId,
        ]);

        return redirect()->route('admin.register')->with('success', 'تم إنشاء الحساب بنجاح.');
    }
}
