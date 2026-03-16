<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => 'required|in:customer,store_owner',
            'store_name' => 'required_if:role,store_owner|nullable|string|max:255',
        ]);

        $user = new User;
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role = $request->role;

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
                'status' => 'pending',
            ]);
            $user->store_id = $store->id;
        }

        $user->save();
        event(new Registered($user));

        auth()->login($user);

        if ($user->isStoreOwner()) {
            return redirect()->route('store.dashboard')->with('info', 'تم إنشاء طلب متجرك. في انتظار موافقة الإدارة.');
        }

        return redirect()->intended(route('home'));
    }
}
