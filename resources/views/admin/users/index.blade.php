@extends('admin.layouts.app')

@section('title', 'المستخدمون')

@section('content')
<div class="flex justify-between items-center mb-6 flex-wrap gap-2">
    <h1 class="text-2xl font-bold text-gray-800">المستخدمون</h1>
    <a href="{{ route('admin.users.create') }}" class="bg-[#93C47D] text-white px-4 py-2 rounded-lg hover:opacity-90">إنشاء حساب</a>
</div>

<form method="GET" action="{{ route('admin.users.index') }}" class="mb-4 flex gap-2 items-end flex-wrap">
    <div class="min-w-[200px]">
        <label class="block text-gray-600 text-sm mb-1">بحث (الاسم، البريد)</label>
        <input type="text" name="q" value="{{ request('q') }}" placeholder="بحث..." class="w-full border rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="block text-gray-600 text-sm mb-1">الدور</label>
        <select name="role" class="border rounded-lg px-3 py-2">
            <option value="">— الكل —</option>
            <option value="customer" {{ request('role') === 'customer' ? 'selected' : '' }}>عميل</option>
            <option value="store_owner" {{ request('role') === 'store_owner' ? 'selected' : '' }}>صاحب متجر</option>
            <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>مسؤول موظف</option>
            <option value="super_admin" {{ request('role') === 'super_admin' ? 'selected' : '' }}>مسؤول كامل</option>
        </select>
    </div>
    <button type="submit" class="bg-[#93C47D] text-white px-4 py-2 rounded-lg">بحث</button>
    <a href="{{ route('admin.users.index') }}" class="text-gray-500 px-2 py-2">مسح</a>
</form>

<div class="admin-list-desktop bg-white rounded-xl shadow overflow-hidden admin-table-wrap">
    <table class="w-full">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="text-right py-3 px-4">الاسم</th>
                <th class="text-right py-3 px-4">البريد</th>
                <th class="text-right py-3 px-4">الدور</th>
                <th class="text-right py-3 px-4">الحالة</th>
                <th class="text-right py-3 px-4">المتجر</th>
                <th class="text-right py-3 px-4">إجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr class="border-b">
                    <td class="py-3 px-4">{{ $user->name }}</td>
                    <td class="py-3 px-4">{{ $user->email }}</td>
                    <td class="py-3 px-4">{{ $user->role }}</td>
                    <td class="py-3 px-4">@if($user->is_active)<span class="text-green-600">نشط</span>@else<span class="text-red-600">موقوف</span>@endif</td>
                    <td class="py-3 px-4">{{ $user->store?->name ?? '—' }}</td>
                    <td class="py-3 px-4">
                        <a href="{{ route('admin.users.show', $user) }}" class="text-[#6FA8DC] mr-2">عرض</a>
                        <a href="{{ route('admin.users.edit', $user) }}" class="text-[#6FA8DC]">تعديل</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="admin-list-mobile">
    @foreach($users as $user)
        <div class="admin-mobile-card">
            <p class="admin-mobile-card-title">{{ $user->name }}</p>
            <div class="admin-mobile-card-row"><span class="admin-mobile-card-label">البريد:</span><span class="admin-mobile-card-value">{{ $user->email }}</span></div>
            <div class="admin-mobile-card-row"><span class="admin-mobile-card-label">الدور:</span><span class="admin-mobile-card-value">{{ $user->role }}</span></div>
            <div class="admin-mobile-card-row"><span class="admin-mobile-card-label">الحالة:</span><span class="admin-mobile-card-value">@if($user->is_active)<span class="text-green-600">نشط</span>@else<span class="text-red-600">موقوف</span>@endif</span></div>
            <div class="admin-mobile-card-row"><span class="admin-mobile-card-label">المتجر:</span><span class="admin-mobile-card-value">{{ $user->store?->name ?? '—' }}</span></div>
            <div class="admin-mobile-card-actions">
                <a href="{{ route('admin.users.show', $user) }}" class="btn-link">عرض</a>
                <a href="{{ route('admin.users.edit', $user) }}" class="btn-link">تعديل</a>
            </div>
        </div>
    @endforeach
</div>

{{ $users->links() }}
@endsection
