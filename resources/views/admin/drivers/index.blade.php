@extends('admin.layouts.app')

@section('title', 'السائقون')

@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">السائقون</h1>

<form method="GET" action="{{ route('admin.drivers.index') }}" class="mb-4 flex gap-2 items-end flex-wrap">
    <div class="min-w-[200px]">
        <label class="block text-gray-600 text-sm mb-1">بحث (الاسم، اسم المستخدم)</label>
        <input type="text" name="q" value="{{ request('q') }}" placeholder="بحث..." class="w-full border rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="block text-gray-600 text-sm mb-1">الحالة</label>
        <select name="status" class="border rounded-lg px-3 py-2">
            <option value="">— الكل —</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>قيد المراجعة</option>
            <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>معتمد</option>
            <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>موقوف</option>
            <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>مرفوض</option>
        </select>
    </div>
    <button type="submit" class="bg-[#93C47D] text-white px-4 py-2 rounded-lg">بحث</button>
    <a href="{{ route('admin.drivers.index') }}" class="text-gray-500 px-2 py-2">مسح</a>
</form>

@if(session('success'))
    <p class="text-green-600 mb-4">{{ session('success') }}</p>
@endif

<div class="admin-list-desktop bg-white rounded-xl shadow overflow-hidden admin-table-wrap">
    <table class="w-full">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="text-right py-3 px-4">الاسم</th>
                <th class="text-right py-3 px-4">اسم المستخدم</th>
                <th class="text-right py-3 px-4">الحالة</th>
                <th class="text-right py-3 px-4">متاح / غير متاح</th>
                <th class="text-right py-3 px-4">الرصيد</th>
                <th class="text-right py-3 px-4">إجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($drivers as $driver)
                <tr class="border-b">
                    <td class="py-3 px-4">{{ $driver->name }}</td>
                    <td class="py-3 px-4">{{ $driver->username }}</td>
                    <td class="py-3 px-4">
                        @if($driver->status === 'pending')
                            <span class="text-amber-600">قيد المراجعة</span>
                        @elseif($driver->status === 'approved')
                            <span class="text-green-600">معتمد</span>
                        @elseif($driver->status === 'suspended')
                            <span class="text-orange-600">موقوف</span>
                        @else
                            <span class="text-red-600">مرفوض</span>
                        @endif
                    </td>
                    <td class="py-3 px-4">
                        @if($driver->is_available)
                            <span class="text-green-600">متاح</span>
                        @else
                            <span class="text-red-600">غير متاح</span>
                        @endif
                    </td>
                    <td class="py-3 px-4">{{ number_format($driver->balance) }} د.ل</td>
                    <td class="py-3 px-4">
                        <a href="{{ route('admin.drivers.show', $driver) }}" class="text-[#6FA8DC] mr-2">عرض</a>
                        @if($driver->status === 'pending')
                            <form action="{{ route('admin.drivers.approve', $driver) }}" method="POST" class="inline">@csrf<button type="submit" class="text-green-600 mr-2">اعتماد</button></form>
                            <form action="{{ route('admin.drivers.reject', $driver) }}" method="POST" class="inline" onsubmit="return confirm('رفض السائق؟')">@csrf<button type="submit" class="text-red-600 mr-2">رفض</button></form>
                        @endif
                        @if($driver->status === 'approved')
                            <form action="{{ route('admin.drivers.suspend', $driver) }}" method="POST" class="inline" onsubmit="return confirm('إيقاف السائق؟ لن يتمكن من الدخول حتى إعادة التفعيل.')">@csrf<button type="submit" class="text-orange-600 mr-2">إيقاف</button></form>
                        @endif
                        @if($driver->status === 'suspended')
                            <form action="{{ route('admin.drivers.reactivate', $driver) }}" method="POST" class="inline">@csrf<button type="submit" class="text-green-600 mr-2">إعادة تفعيل</button></form>
                        @endif
                        <form action="{{ route('admin.drivers.destroy', $driver) }}" method="POST" class="inline" onsubmit="return confirm('حذف السائق نهائياً؟ سيُزال من الطلبات المسندة إليه.')">@csrf @method('DELETE')<button type="submit" class="text-red-600">حذف</button></form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="admin-list-mobile">
    @foreach($drivers as $driver)
        <div class="admin-mobile-card">
            <p class="admin-mobile-card-title">{{ $driver->name }}</p>
            <div class="admin-mobile-card-row">
                <span class="admin-mobile-card-label">اسم المستخدم:</span>
                <span class="admin-mobile-card-value">{{ $driver->username }}</span>
            </div>
            <div class="admin-mobile-card-row">
                <span class="admin-mobile-card-label">الحالة:</span>
                <span class="admin-mobile-card-value">
                    @if($driver->status === 'pending')
                        <span class="text-amber-600">قيد المراجعة</span>
                    @elseif($driver->status === 'approved')
                        <span class="text-green-600">معتمد</span>
                    @elseif($driver->status === 'suspended')
                        <span class="text-orange-600">موقوف</span>
                    @else
                        <span class="text-red-600">مرفوض</span>
                    @endif
                </span>
            </div>
            <div class="admin-mobile-card-row">
                <span class="admin-mobile-card-label">متاح / غير متاح:</span>
                <span class="admin-mobile-card-value">
                    @if($driver->is_available)
                        <span class="text-green-600">متاح</span>
                    @else
                        <span class="text-red-600">غير متاح</span>
                    @endif
                </span>
            </div>
            <div class="admin-mobile-card-row">
                <span class="admin-mobile-card-label">الرصيد:</span>
                <span class="admin-mobile-card-value">{{ number_format($driver->balance) }} د.ل</span>
            </div>
            <div class="admin-mobile-card-actions">
                <a href="{{ route('admin.drivers.show', $driver) }}" class="btn-link">عرض</a>
                @if($driver->status === 'pending')
                    <form action="{{ route('admin.drivers.approve', $driver) }}" method="POST" class="inline">@csrf<button type="submit" class="text-green-600 text-sm">اعتماد</button></form>
                    <form action="{{ route('admin.drivers.reject', $driver) }}" method="POST" class="inline" onsubmit="return confirm('رفض السائق؟')">@csrf<button type="submit" class="text-red-600 text-sm">رفض</button></form>
                @endif
                @if($driver->status === 'approved')
                    <form action="{{ route('admin.drivers.suspend', $driver) }}" method="POST" class="inline" onsubmit="return confirm('إيقاف السائق؟')">@csrf<button type="submit" class="text-orange-600 text-sm">إيقاف</button></form>
                @endif
                @if($driver->status === 'suspended')
                    <form action="{{ route('admin.drivers.reactivate', $driver) }}" method="POST" class="inline">@csrf<button type="submit" class="text-green-600 text-sm">إعادة تفعيل</button></form>
                @endif
                <form action="{{ route('admin.drivers.destroy', $driver) }}" method="POST" class="inline" onsubmit="return confirm('حذف السائق نهائياً؟')">@csrf @method('DELETE')<button type="submit" class="text-red-600 text-sm">حذف</button></form>
            </div>
        </div>
    @endforeach
</div>

{{ $drivers->links() }}
@endsection
