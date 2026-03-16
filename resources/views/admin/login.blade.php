@extends('admin.layouts.guest')

@section('title', 'تسجيل دخول المسؤول')

@section('content')
<form action="{{ url('admin/login') }}" method="POST" class="space-y-4">
    @csrf
    <div>
        <label class="block text-gray-700 text-sm font-medium mb-1">البريد الإلكتروني</label>
        <input type="email" name="email" value="{{ old('email') }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#93C47D] focus:border-[#93C47D]" placeholder="admin@example.com" autofocus>
    </div>
    <div>
        <label class="block text-gray-700 text-sm font-medium mb-1">كلمة المرور</label>
        <input type="password" name="password" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-[#93C47D] focus:border-[#93C47D]" placeholder="••••••••">
    </div>
    <div class="flex items-center">
        <input type="checkbox" name="remember" id="remember" class="rounded border-gray-300">
        <label for="remember" class="mr-2 text-sm text-gray-600">تذكرني</label>
    </div>
    <button type="submit" class="w-full bg-[#2d5016] text-white py-2.5 rounded-lg font-medium hover:bg-[#234012] transition">دخول لوحة الإدارة</button>
</form>
<p class="text-center mt-4 text-slate-500 text-sm">
    <a href="{{ route('home') }}" class="text-[#2d5016] font-medium">الموقع الرئيسي</a>
</p>
@endsection
