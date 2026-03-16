@extends('admin.layouts.app')

@section('title', 'تعديل المستخدم')

@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">تعديل: {{ $user->name }}</h1>

<form action="{{ route('admin.users.update', $user) }}" method="POST" class="max-w-xl space-y-4">
    @csrf
    @method('PUT')
    <div>
        <label class="block text-gray-700 mb-1">الاسم</label>
        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full border rounded-lg px-3 py-2">
        @error('name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-gray-700 mb-1">البريد الإلكتروني</label>
        <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full border rounded-lg px-3 py-2">
        @error('email') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-gray-700 mb-1">كلمة المرور (اتركها فارغة لعدم التغيير)</label>
        <input type="password" name="password" class="w-full border rounded-lg px-3 py-2">
        @error('password') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-gray-700 mb-1">تأكيد كلمة المرور</label>
        <input type="password" name="password_confirmation" class="w-full border rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="block text-gray-700 mb-1">الدور</label>
        <select name="role" class="w-full border rounded-lg px-3 py-2">
            <option value="customer" @if(old('role', $user->role) == 'customer') selected @endif>عميل</option>
            <option value="store_owner" @if(old('role', $user->role) == 'store_owner') selected @endif>صاحب متجر</option>
            @if(auth()->guard('admin')->user()->isSuperAdmin())
                <option value="admin" @if(old('role', $user->role) == 'admin') selected @endif>مسؤول موظف</option>
                <option value="super_admin" @if(old('role', $user->role) == 'super_admin') selected @endif>مسؤول كامل</option>
            @endif
        </select>
    </div>
    <button type="submit" class="bg-[#93C47D] text-white px-6 py-2 rounded-lg hover:opacity-90">حفظ</button>
</form>
@endsection
