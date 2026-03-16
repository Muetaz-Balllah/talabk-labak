@extends('admin.layouts.app')

@section('title', 'المتاجر')

@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">المتاجر</h1>

<form method="GET" action="{{ route('admin.stores.index') }}" class="mb-4 flex gap-2 items-end flex-wrap">
    <div class="min-w-[200px]">
        <label class="block text-gray-600 text-sm mb-1">بحث (اسم المتجر، الوصف، صاحب المتجر، البريد)</label>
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
    <button type="submit" class="bg-[#93C47D] text-white px-4 py-2 rounded-lg hover:opacity-90">بحث</button>
    <a href="{{ route('admin.stores.index') }}" class="text-gray-500 px-2 py-2">مسح</a>
</form>

<div class="admin-list-desktop bg-white rounded-xl shadow overflow-hidden admin-table-wrap">
    <table class="w-full">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="text-right py-3 px-4">المتجر</th>
                <th class="text-right py-3 px-4">صاحب المتجر</th>
                <th class="text-right py-3 px-4">المنتجات</th>
                <th class="text-right py-3 px-4">الحالة</th>
                <th class="text-right py-3 px-4">إجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($stores as $store)
                <tr class="border-b hover:bg-gray-50">
                    <td class="py-3 px-4 font-medium">{{ $store->name }}</td>
                    <td class="py-3 px-4">{{ $store->user?->name ?? '—' }} <span class="text-gray-500 text-sm">({{ $store->user?->email }})</span></td>
                    <td class="py-3 px-4">{{ $store->products_count }}</td>
                    <td class="py-3 px-4">
                        @if($store->status === 'pending')
                            <span class="px-2 py-0.5 rounded text-sm bg-amber-100 text-amber-800">قيد المراجعة</span>
                        @elseif($store->status === 'approved')
                            <span class="px-2 py-0.5 rounded text-sm bg-green-100 text-green-800">معتمد</span>
                        @elseif($store->status === 'suspended')
                            <span class="px-2 py-0.5 rounded text-sm bg-gray-100 text-gray-700">موقوف</span>
                        @else
                            <span class="px-2 py-0.5 rounded text-sm bg-red-100 text-red-800">مرفوض</span>
                        @endif
                    </td>
                    <td class="py-3 px-4">
                        <a href="{{ route('admin.stores.show', $store) }}" class="inline-block bg-[#93C47D] text-white px-3 py-1.5 rounded-lg text-sm hover:opacity-90">عرض التفاصيل والمنتجات والطلبات</a>
                        @if($store->status === 'pending')
                            <form action="{{ route('admin.stores.approve', $store) }}" method="POST" class="inline mr-2">@csrf<button type="submit" class="text-green-600 text-sm">اعتماد</button></form>
                            <form action="{{ route('admin.stores.reject', $store) }}" method="POST" class="inline" onsubmit="return confirm('رفض المتجر؟')">@csrf<button type="submit" class="text-red-600 text-sm">رفض</button></form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="admin-list-mobile">
    @foreach($stores as $store)
        <div class="admin-mobile-card">
            <p class="admin-mobile-card-title">{{ $store->name }}</p>
            <div class="admin-mobile-card-row"><span class="admin-mobile-card-label">صاحب المتجر:</span><span class="admin-mobile-card-value">{{ $store->user?->name ?? '—' }} ({{ $store->user?->email }})</span></div>
            <div class="admin-mobile-card-row"><span class="admin-mobile-card-label">المنتجات:</span><span class="admin-mobile-card-value">{{ $store->products_count }}</span></div>
            <div class="admin-mobile-card-row"><span class="admin-mobile-card-label">الحالة:</span><span class="admin-mobile-card-value">
                @if($store->status === 'pending') <span class="px-2 py-0.5 rounded text-sm bg-amber-100 text-amber-800">قيد المراجعة</span>
                @elseif($store->status === 'approved') <span class="px-2 py-0.5 rounded text-sm bg-green-100 text-green-800">معتمد</span>
                @elseif($store->status === 'suspended') <span class="px-2 py-0.5 rounded text-sm bg-gray-100 text-gray-700">موقوف</span>
                @else <span class="px-2 py-0.5 rounded text-sm bg-red-100 text-red-800">مرفوض</span>
                @endif
            </span></div>
            <div class="admin-mobile-card-actions">
                <a href="{{ route('admin.stores.show', $store) }}" class="inline-block bg-[#93C47D] text-white px-3 py-1.5 rounded-lg text-sm hover:opacity-90">عرض التفاصيل</a>
                @if($store->status === 'pending')
                    <form action="{{ route('admin.stores.approve', $store) }}" method="POST" class="inline">@csrf<button type="submit" class="text-green-600 text-sm">اعتماد</button></form>
                    <form action="{{ route('admin.stores.reject', $store) }}" method="POST" class="inline" onsubmit="return confirm('رفض المتجر؟')">@csrf<button type="submit" class="text-red-600 text-sm">رفض</button></form>
                @endif
            </div>
        </div>
    @endforeach
</div>

<div class="mt-4">{{ $stores->links() }}</div>
@endsection
