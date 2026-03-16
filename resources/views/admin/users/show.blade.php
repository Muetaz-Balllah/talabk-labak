@extends('admin.layouts.app')

@section('title', $user->name)

@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-4">{{ $user->name }}</h1>

<div class="bg-white rounded-xl shadow p-6 mb-6">
    <p><span class="text-gray-600">البريد الإلكتروني:</span> <span class="font-medium">{{ $user->email }}</span></p>
    <p><span class="text-gray-600">الدور:</span>
        @if($user->role === 'super_admin') مسؤول كامل
        @elseif($user->role === 'admin') مسؤول موظف
        @elseif($user->role === 'store_owner') صاحب متجر
        @else عميل
        @endif
    </p>
    <p><span class="text-gray-600">الحالة:</span>
        @if($user->is_active) <span class="text-green-600">نشط</span>
        @else <span class="text-red-600">موقوف</span>
        @endif
    </p>
    <p><span class="text-gray-600">المتجر:</span> {{ $user->store?->name ?? '—' }}</p>
    <p><span class="text-gray-600">تاريخ التسجيل:</span> {{ $user->created_at?->format('Y-m-d H:i') }}</p>
    <p><span class="text-gray-600">آخر تحديث:</span> {{ $user->updated_at?->format('Y-m-d H:i') }}</p>
</div>

<div class="flex flex-wrap gap-2 mb-4">
    @if($user->is_active && !($user->isSuperAdmin() && $user->id === auth()->id()))
        <form action="{{ route('admin.users.suspend', $user) }}" method="POST" class="inline" onsubmit="return confirm('إيقاف هذا المستخدم؟ لن يتمكن من تسجيل الدخول.');">@csrf<button type="submit" class="bg-amber-600 text-white px-4 py-2 rounded-lg hover:opacity-90">إيقاف المستخدم</button></form>
    @endif
    @if(!$user->is_active)
        <form action="{{ route('admin.users.activate', $user) }}" method="POST" class="inline">@csrf<button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:opacity-90">تفعيل المستخدم</button></form>
    @endif
    <a href="{{ route('admin.users.edit', $user) }}" class="bg-[#93C47D] text-white px-4 py-2 rounded-lg hover:opacity-90">تعديل</a>
    <a href="{{ route('admin.users.index') }}" class="text-[#6FA8DC] px-4 py-2">← العودة للمستخدمين</a>
</div>
@endsection
