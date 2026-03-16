@extends('admin.layouts.app')

@section('title', 'إنشاء مستخدم')

@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">إنشاء حساب مستخدم</h1>

<form action="{{ route('admin.users.store') }}" method="POST" class="max-w-xl space-y-4">
    @csrf
    <div>
        <label class="block text-gray-700 mb-1">الاسم</label>
        <input type="text" name="name" value="{{ old('name') }}" required class="w-full border rounded-lg px-3 py-2">
        @error('name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-gray-700 mb-1">البريد الإلكتروني</label>
        <input type="email" name="email" value="{{ old('email') }}" required class="w-full border rounded-lg px-3 py-2">
        @error('email') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-gray-700 mb-1">كلمة المرور</label>
        <input type="password" name="password" required class="w-full border rounded-lg px-3 py-2">
        @error('password') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="block text-gray-700 mb-1">تأكيد كلمة المرور</label>
        <input type="password" name="password_confirmation" required class="w-full border rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="block text-gray-700 mb-1">الدور</label>
        <select name="role" class="w-full border rounded-lg px-3 py-2">
            <option value="customer" {{ old('role') == 'customer' ? 'selected' : '' }}>عميل</option>
            <option value="store_owner" {{ old('role') == 'store_owner' ? 'selected' : '' }}>صاحب متجر</option>
            @if(auth()->guard('admin')->user()->isSuperAdmin())
                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>مسؤول موظف</option>
                <option value="super_admin" {{ old('role') == 'super_admin' ? 'selected' : '' }}>مسؤول كامل</option>
            @endif
        </select>
    </div>
    <button type="submit" class="bg-[#93C47D] text-white px-6 py-2 rounded-lg hover:opacity-90">إنشاء</button>
    <a href="{{ route('admin.users.index') }}" class="mr-2 text-gray-600">إلغاء</a>
</form>
@endsection
