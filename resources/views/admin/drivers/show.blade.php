@extends('admin.layouts.app')

@section('title', $driver->name)

@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-4">{{ $driver->name }}</h1>

@if(session('success'))<div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg">{{ session('success') }}</div>@endif
@if(session('error'))<div class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg">{{ session('error') }}</div>@endif

<div class="bg-white rounded-xl shadow p-6 mb-6">
    <p><span class="text-gray-600">اسم المستخدم:</span> <span class="font-medium">{{ $driver->username }}</span></p>
    <p><span class="text-gray-600">الحالة:</span>
        @if($driver->status === 'pending') <span class="text-amber-600">قيد المراجعة</span>
        @elseif($driver->status === 'approved') <span class="text-green-600">معتمد</span>
        @elseif($driver->status === 'suspended') <span class="text-orange-600">موقوف</span>
        @else <span class="text-red-600">مرفوض</span>
        @endif
    </p>
    <p><span class="text-gray-600">متاح / غير متاح:</span>
        @if($driver->is_available) <span class="text-green-600">متاح</span>
        @else <span class="text-red-600">غير متاح</span>
        @endif
    </p>
    <p><span class="text-gray-600">الرصيد الحالي:</span> <strong class="text-lg">{{ number_format($driver->balance, 2) }} د.ل</strong></p>
    <p><span class="text-gray-600">إجمالي التوصيلات:</span> {{ $driver->total_deliveries }}</p>
    <p><span class="text-gray-600">تاريخ التسجيل:</span> {{ $driver->created_at?->format('Y-m-d H:i') }}</p>
    <p><span class="text-gray-600">آخر تحديث:</span> {{ $driver->updated_at?->format('Y-m-d H:i') }}</p>
</div>

<div class="bg-white rounded-xl shadow p-6 mb-6">
    <h2 class="text-lg font-bold text-gray-800 mb-4">إدارة الرصيد</h2>
    <div class="flex flex-wrap gap-6">
        <form action="{{ route('admin.drivers.add-balance', $driver) }}" method="POST" class="flex flex-wrap items-end gap-2">
            @csrf
            <div>
                <label class="block text-gray-600 text-sm mb-1">إضافة مبلغ (د.ل)</label>
                <input type="number" name="amount" step="0.01" min="0.01" required class="border rounded-lg px-3 py-2 w-32" placeholder="0.00">
            </div>
            <div>
                <label class="block text-gray-600 text-sm mb-1">ملاحظة (اختياري)</label>
                <input type="text" name="note" class="border rounded-lg px-3 py-2 w-48" placeholder="سبب الإضافة">
            </div>
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:opacity-90">إضافة للرصيد</button>
        </form>
        <form action="{{ route('admin.drivers.deduct-balance', $driver) }}" method="POST" class="flex flex-wrap items-end gap-2">
            @csrf
            <div>
                <label class="block text-gray-600 text-sm mb-1">خصم مبلغ (د.ل)</label>
                <input type="number" name="amount" step="0.01" min="0.01" required class="border rounded-lg px-3 py-2 w-32" placeholder="0.00">
            </div>
            <div>
                <label class="block text-gray-600 text-sm mb-1">ملاحظة (اختياري)</label>
                <input type="text" name="note" class="border rounded-lg px-3 py-2 w-48" placeholder="سبب الخصم">
            </div>
            <button type="submit" class="bg-amber-600 text-white px-4 py-2 rounded-lg hover:opacity-90">خصم من الرصيد</button>
        </form>
    </div>
</div>

<div class="flex flex-wrap gap-2 mb-6">
    @if($driver->status === 'pending')
        <form action="{{ route('admin.drivers.approve', $driver) }}" method="POST" class="inline">@csrf<button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg">اعتماد</button></form>
        <form action="{{ route('admin.drivers.reject', $driver) }}" method="POST" class="inline" onsubmit="return confirm('رفض السائق؟')">@csrf<button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg">رفض</button></form>
    @endif
    @if($driver->status === 'approved')
        <form action="{{ route('admin.drivers.suspend', $driver) }}" method="POST" class="inline" onsubmit="return confirm('إيقاف السائق؟ لن يتمكن من الدخول حتى إعادة التفعيل.')">@csrf<button type="submit" class="bg-orange-600 text-white px-4 py-2 rounded-lg">إيقاف السائق</button></form>
    @endif
    @if($driver->status === 'suspended')
        <form action="{{ route('admin.drivers.reactivate', $driver) }}" method="POST" class="inline">@csrf<button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg">إعادة تفعيل</button></form>
    @endif
    <form action="{{ route('admin.drivers.destroy', $driver) }}" method="POST" class="inline" onsubmit="return confirm('حذف السائق نهائياً؟ سيُزال من الطلبات المسندة إليه.')">@csrf @method('DELETE')<button type="submit" class="bg-red-700 text-white px-4 py-2 rounded-lg">حذف السائق</button></form>
</div>

<h2 class="text-xl font-bold text-gray-800 mt-8 mb-3">سجل الطلبات (آخر {{ $driver->orders->count() }})</h2>

<div class="admin-list-desktop bg-white rounded-xl shadow overflow-hidden admin-table-wrap">
    <table class="w-full">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="text-right py-3 px-4">رمز الطلب</th>
                <th class="text-right py-3 px-4">التاريخ</th>
                <th class="text-right py-3 px-4">المبلغ</th>
                <th class="text-right py-3 px-4">الحالة</th>
            </tr>
        </thead>
        <tbody>
            @forelse($driver->orders as $order)
                <tr class="border-b">
                    <td class="py-3 px-4">{{ $order->order_code ?? $order->id }}</td>
                    <td class="py-3 px-4">{{ $order->created_at?->format('Y-m-d H:i') }}</td>
                    <td class="py-3 px-4">{{ number_format($order->total) }} د.ل</td>
                    <td class="py-3 px-4">{{ $order->status }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="py-6 px-4 text-center text-gray-500">لا توجد طلبات</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="admin-list-mobile">
    @forelse($driver->orders as $order)
        <div class="admin-mobile-card">
            <p class="admin-mobile-card-title">طلب {{ $order->order_code ?? $order->id }}</p>
            <div class="admin-mobile-card-row">
                <span class="admin-mobile-card-label">التاريخ:</span>
                <span class="admin-mobile-card-value">{{ $order->created_at?->format('Y-m-d H:i') }}</span>
            </div>
            <div class="admin-mobile-card-row">
                <span class="admin-mobile-card-label">المبلغ:</span>
                <span class="admin-mobile-card-value">{{ number_format($order->total) }} د.ل</span>
            </div>
            <div class="admin-mobile-card-row">
                <span class="admin-mobile-card-label">الحالة:</span>
                <span class="admin-mobile-card-value">{{ $order->status }}</span>
            </div>
        </div>
    @empty
        <p class="text-gray-500 text-center py-6">لا توجد طلبات</p>
    @endforelse
</div>

<a href="{{ route('admin.drivers.index') }}" class="inline-block mt-4 text-[#6FA8DC]">← العودة للسائقين</a>
@endsection
