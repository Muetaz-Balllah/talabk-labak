@extends('admin.layouts.app')

@section('title', 'الطلبات')

@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">الطلبات</h1>

<form method="GET" action="{{ route('admin.orders.index') }}" class="bg-white rounded-xl shadow p-4 mb-6 flex flex-wrap gap-3 items-end">
    <div class="flex-1 min-w-[180px]">
        <label class="block text-gray-600 text-sm mb-1">بحث (رمز الطلب، العميل، الهاتف، العنوان)</label>
        <input type="text" name="q" value="{{ request('q') }}" placeholder="بحث..." class="w-full border rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="block text-gray-600 text-sm mb-1">الحالة</label>
        <select name="status" class="border rounded-lg px-3 py-2">
            <option value="">— الكل —</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>قيد الانتظار</option>
            <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>مؤكد</option>
            <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>تم التوصيل</option>
            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>ملغي</option>
        </select>
    </div>
    <div>
        <label class="block text-gray-600 text-sm mb-1">من تاريخ</label>
        <input type="date" name="date_from" value="{{ request('date_from') }}" class="border rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="block text-gray-600 text-sm mb-1">إلى تاريخ</label>
        <input type="date" name="date_to" value="{{ request('date_to') }}" class="border rounded-lg px-3 py-2">
    </div>
    <button type="submit" class="bg-[#93C47D] text-white px-4 py-2 rounded-lg hover:opacity-90">بحث</button>
    <a href="{{ route('admin.orders.index') }}" class="text-gray-500 px-4 py-2">مسح</a>
</form>

@if(session('success'))
    <p class="text-green-600 mb-4">{{ session('success') }}</p>
@endif
@if(session('error'))
    <p class="text-red-600 mb-4">{{ session('error') }}</p>
@endif

<div class="admin-list-desktop bg-white rounded-xl shadow overflow-hidden admin-table-wrap">
    <table class="w-full">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="text-right py-3 px-4">رمز الطلب</th>
                <th class="text-right py-3 px-4">العميل</th>
                <th class="text-right py-3 px-4">المبلغ</th>
                <th class="text-right py-3 px-4">الحالة</th>
                <th class="text-right py-3 px-4">موقع التوصيل</th>
                <th class="text-right py-3 px-4">السائق</th>
                <th class="text-right py-3 px-4">إجراء</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                <tr class="border-b">
                    <td class="py-3 px-4">{{ $order->order_code ?? $order->id }}</td>
                    <td class="py-3 px-4">{{ $order->customerName() }}</td>
                    <td class="py-3 px-4">{{ number_format($order->total) }} د.ل</td>
                    <td class="py-3 px-4">{{ $order->status }}</td>
                    <td class="py-3 px-4">
                        @if($order->location_map_url)
                            <a href="{{ $order->location_map_url }}" target="_blank" rel="noopener noreferrer" class="text-[#6FA8DC] hover:underline inline-flex items-center gap-1">
                                <span>فتح الموقع على الخريطة</span>
                            </a>
                        @else
                            <span class="text-gray-400">—</span>
                        @endif
                    </td>
                    <td class="py-3 px-4">{{ $order->driver?->name ?? '—' }}</td>
                    <td class="py-3 px-4">
                        @if(!$order->driver_id && $drivers->isNotEmpty())
                            <form action="{{ route('admin.orders.assign-driver') }}" method="POST" class="inline flex items-center gap-2">
                                @csrf
                                <input type="hidden" name="order_id" value="{{ $order->id }}">
                                <select name="driver_id" class="border rounded px-2 py-1 text-sm" required>
                                    <option value="">اختر سائقاً</option>
                                    @foreach($drivers as $d)
                                        <option value="{{ $d->id }}">{{ $d->name }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="text-[#6FA8DC] text-sm">تعيين</button>
                            </form>
                        @else
                            —
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="admin-list-mobile">
    @foreach($orders as $order)
        <div class="admin-mobile-card">
            <p class="admin-mobile-card-title">طلب {{ $order->order_code ?? $order->id }}</p>
            <div class="admin-mobile-card-row"><span class="admin-mobile-card-label">العميل:</span><span class="admin-mobile-card-value">{{ $order->customerName() }}</span></div>
            <div class="admin-mobile-card-row"><span class="admin-mobile-card-label">المبلغ:</span><span class="admin-mobile-card-value">{{ number_format($order->total) }} د.ل</span></div>
            <div class="admin-mobile-card-row"><span class="admin-mobile-card-label">الحالة:</span><span class="admin-mobile-card-value">{{ $order->status }}</span></div>
            <div class="admin-mobile-card-row"><span class="admin-mobile-card-label">السائق:</span><span class="admin-mobile-card-value">{{ $order->driver?->name ?? '—' }}</span></div>
            @if($order->location_map_url)
            <div class="admin-mobile-card-row"><span class="admin-mobile-card-label">الموقع:</span><span class="admin-mobile-card-value"><a href="{{ $order->location_map_url }}" target="_blank" rel="noopener noreferrer" class="text-[#6FA8DC]">فتح الخريطة</a></span></div>
            @endif
            @if(!$order->driver_id && $drivers->isNotEmpty())
            <div class="admin-mobile-card-actions">
                <form action="{{ route('admin.orders.assign-driver') }}" method="POST" class="flex flex-wrap gap-2 items-center">
                    @csrf
                    <input type="hidden" name="order_id" value="{{ $order->id }}">
                    <select name="driver_id" class="border rounded px-2 py-1.5 text-sm flex-1 min-w-[120px]" required>
                        <option value="">اختر سائقاً</option>
                        @foreach($drivers as $d)
                            <option value="{{ $d->id }}">{{ $d->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="bg-[#6FA8DC] text-white px-3 py-1.5 rounded text-sm">تعيين</button>
                </form>
            </div>
            @endif
        </div>
    @endforeach
</div>

{{ $orders->links() }}
@endsection
