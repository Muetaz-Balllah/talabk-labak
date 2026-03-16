@extends('admin.layouts.app')

@section('title', $store->name)

@section('content')
@php
    $storeStatusLabels = ['pending' => 'قيد المراجعة', 'approved' => 'معتمد', 'suspended' => 'موقوف', 'rejected' => 'مرفوض'];
    $orderStatusLabels = ['pending' => 'قيد الانتظار', 'confirmed' => 'تم التعيين', 'shipped' => 'في الطريق', 'delivered' => 'تم التسليم', 'cancelled' => 'ملغي'];
@endphp

<div class="flex flex-wrap items-start gap-4 mb-6">
    @if($store->logo && \Illuminate\Support\Facades\Storage::disk('public')->exists($store->logo))
        <img src="{{ asset('storage/' . $store->logo) }}" alt="{{ $store->name }}" class="w-24 h-24 rounded-xl object-cover border shadow">
    @else
        <div class="w-24 h-24 rounded-xl bg-gray-200 flex items-center justify-center text-3xl text-gray-400 shadow">{{ $store->name[0] ?? '?' }}</div>
    @endif
    <div class="flex-1">
        <h1 class="text-2xl font-bold text-gray-800">{{ $store->name }}</h1>
        <p class="text-gray-500 text-sm mt-1">تاريخ الإنشاء: {{ $store->created_at?->format('Y-m-d H:i') }} — آخر تحديث: {{ $store->updated_at?->format('Y-m-d H:i') }}</p>
        <span class="inline-block mt-2 px-3 py-1 rounded-full text-sm font-medium
            @if($store->status === 'approved') bg-green-100 text-green-800
            @elseif($store->status === 'suspended') bg-gray-100 text-gray-700
            @elseif($store->status === 'pending') bg-amber-100 text-amber-800
            @else bg-red-100 text-red-800
            @endif">{{ $storeStatusLabels[$store->status] ?? $store->status }}</span>
    </div>
</div>

@if(session('success'))<div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg">{{ session('success') }}</div>@endif
@if(session('error'))<div class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg">{{ session('error') }}</div>@endif

{{-- معلومات المتجر --}}
<div class="bg-white rounded-xl shadow p-6 mb-6">
    <h2 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">معلومات المتجر</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <p><span class="text-gray-600">النوع:</span> {{ $store->type ?? '—' }}</p>
        <p><span class="text-gray-600">صاحب المتجر:</span> {{ $store->user?->name }} — {{ $store->user?->email }}</p>
        <p><span class="text-gray-600">عدد المنتجات:</span> {{ $store->products_count }}</p>
        @if($store->description)<p class="md:col-span-2"><span class="text-gray-600">الوصف:</span> {{ $store->description }}</p>@endif
    </div>
</div>

{{-- إجراءات المتجر --}}
<div class="flex flex-wrap gap-2 mb-6">
    @if($store->status === 'pending')
        <form action="{{ route('admin.stores.approve', $store) }}" method="POST" class="inline">@csrf<button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:opacity-90">اعتماد المتجر</button></form>
        <form action="{{ route('admin.stores.reject', $store) }}" method="POST" class="inline" onsubmit="return confirm('رفض المتجر؟')">@csrf<button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:opacity-90">رفض</button></form>
    @endif
    @if($store->status === 'approved')
        <form action="{{ route('admin.stores.suspend', $store) }}" method="POST" class="inline" onsubmit="return confirm('إيقاف المتجر؟ لن يظهر للعملاء.')">@csrf<button type="submit" class="bg-amber-600 text-white px-4 py-2 rounded-lg hover:opacity-90">إيقاف المتجر</button></form>
    @endif
    @if($store->status === 'suspended')
        <form action="{{ route('admin.stores.reactivate', $store) }}" method="POST" class="inline">@csrf<button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:opacity-90">تفعيل المتجر</button></form>
    @endif
    <form action="{{ route('admin.stores.destroy', $store) }}" method="POST" class="inline" onsubmit="return confirm('حذف المتجر وجميع منتجاته نهائياً؟')">@csrf @method('DELETE')<button type="submit" class="bg-red-700 text-white px-4 py-2 rounded-lg hover:opacity-90">حذف المتجر</button></form>
    <a href="{{ route('admin.stores.index') }}" class="text-[#6FA8DC] px-4 py-2 font-medium">← العودة للمتاجر</a>
</div>

{{-- المنتجات --}}
<div class="bg-white rounded-xl shadow overflow-hidden mb-6">
    <h2 class="text-lg font-bold text-gray-800 p-4 border-b">منتجات المتجر</h2>
    <form method="GET" action="{{ route('admin.stores.show', $store) }}" class="p-4 flex gap-2 flex-wrap">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="بحث في اسم أو وصف المنتج..." class="border rounded-lg px-3 py-2 flex-1 min-w-[200px]">
        <button type="submit" class="bg-[#93C47D] text-white px-4 py-2 rounded-lg">بحث</button>
        @if(request('q'))<a href="{{ route('admin.stores.show', $store) }}" class="text-gray-500 py-2">مسح</a>@endif
    </form>
    <div class="admin-list-desktop overflow-x-auto admin-table-wrap p-0">
        <table class="w-full">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="text-right py-3 px-4">الصورة</th>
                    <th class="text-right py-3 px-4">المنتج</th>
                    <th class="text-right py-3 px-4">السعر</th>
                    <th class="text-right py-3 px-4">الاعتماد / الظهور</th>
                    <th class="text-right py-3 px-4">إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($productsPaginator as $product)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3 px-4">
                            @if($product->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($product->image))
                                <img src="{{ asset('storage/' . $product->image) }}" alt="" class="w-12 h-12 rounded object-cover">
                            @else
                                <span class="w-12 h-12 rounded bg-gray-100 inline-flex items-center justify-center text-gray-400 text-xs">—</span>
                            @endif
                        </td>
                        <td class="py-3 px-4">{{ $product->name }} <span class="text-gray-400 text-sm">({{ $product->created_at?->format('Y-m-d') }})</span></td>
                        <td class="py-3 px-4">{{ number_format($product->price) }} د.ل</td>
                        <td class="py-3 px-4">
                            @if($product->is_approved)
                                <span class="text-green-600">معتمد</span>
                                <form action="{{ route('admin.products.reject', $product) }}" method="POST" class="inline mr-2" onsubmit="return confirm('إلغاء اعتماد المنتج؟')">@csrf<button type="submit" class="text-amber-600 text-sm">إلغاء الاعتماد</button></form>
                            @else
                                <span class="text-amber-600">بانتظار الاعتماد</span>
                                <form action="{{ route('admin.products.approve', $product) }}" method="POST" class="inline mr-2">@csrf<button type="submit" class="text-green-600 text-sm">اعتماد</button></form>
                            @endif
                            —
                            @if($product->is_active)
                                <span class="text-green-600">يُعرض</span>
                                <form action="{{ route('admin.products.deactivate', $product) }}" method="POST" class="inline mr-2" onsubmit="return confirm('إيقاف عرض المنتج؟')">@csrf<button type="submit" class="text-amber-600 text-sm">إيقاف</button></form>
                            @else
                                <span class="text-gray-500">موقوف</span>
                                <form action="{{ route('admin.products.activate', $product) }}" method="POST" class="inline mr-2">@csrf<button type="submit" class="text-green-600 text-sm">تفعيل</button></form>
                            @endif
                        </td>
                        <td class="py-3 px-4">
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('حذف المنتج؟')">@csrf @method('DELETE')<button type="submit" class="text-red-600 text-sm">حذف</button></form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-8 px-4 text-center text-gray-500">لا توجد منتجات</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="admin-list-mobile p-4">
        @forelse($productsPaginator as $product)
            <div class="admin-mobile-card">
                <div class="flex gap-3 mb-2">
                    @if($product->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($product->image))
                        <img src="{{ asset('storage/' . $product->image) }}" alt="" class="w-14 h-14 rounded-lg object-cover flex-shrink-0">
                    @else
                        <span class="w-14 h-14 rounded-lg bg-gray-100 inline-flex items-center justify-center text-gray-400 text-lg flex-shrink-0">—</span>
                    @endif
                    <div class="min-w-0 flex-1">
                        <p class="admin-mobile-card-title mb-0">{{ $product->name }}</p>
                        <p class="text-gray-500 text-sm mt-0">{{ $product->created_at?->format('Y-m-d') }} — {{ number_format($product->price) }} د.ل</p>
                    </div>
                </div>
                <div class="admin-mobile-card-row">
                    <span class="admin-mobile-card-label">الاعتماد / الظهور:</span>
                    <span class="admin-mobile-card-value">
                        @if($product->is_approved)<span class="text-green-600">معتمد</span>@else<span class="text-amber-600">بانتظار الاعتماد</span>@endif
                        —
                        @if($product->is_active)<span class="text-green-600">يُعرض</span>@else<span class="text-gray-500">موقوف</span>@endif
                    </span>
                </div>
                <div class="admin-mobile-card-actions">
                    @if($product->is_approved)
                        <form action="{{ route('admin.products.reject', $product) }}" method="POST" class="inline" onsubmit="return confirm('إلغاء اعتماد المنتج؟')">@csrf<button type="submit" class="text-amber-600 text-sm">إلغاء الاعتماد</button></form>
                    @else
                        <form action="{{ route('admin.products.approve', $product) }}" method="POST" class="inline">@csrf<button type="submit" class="text-green-600 text-sm">اعتماد</button></form>
                    @endif
                    @if($product->is_active)
                        <form action="{{ route('admin.products.deactivate', $product) }}" method="POST" class="inline" onsubmit="return confirm('إيقاف عرض المنتج؟')">@csrf<button type="submit" class="text-amber-600 text-sm">إيقاف</button></form>
                    @else
                        <form action="{{ route('admin.products.activate', $product) }}" method="POST" class="inline">@csrf<button type="submit" class="text-green-600 text-sm">تفعيل</button></form>
                    @endif
                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('حذف المنتج؟')">@csrf @method('DELETE')<button type="submit" class="text-red-600 text-sm">حذف</button></form>
                </div>
            </div>
        @empty
            <p class="text-gray-500 text-center py-6">لا توجد منتجات</p>
        @endforelse
    </div>
    <div class="p-4 border-t">{{ $productsPaginator->withQueryString()->links() }}</div>
</div>

{{-- طلبات المتجر --}}
<div class="bg-white rounded-xl shadow overflow-hidden">
    <h2 class="text-lg font-bold text-gray-800 p-4 border-b">طلبات المتجر</h2>
    <p class="text-gray-500 text-sm px-4 pb-2">الطلبات التي تحتوي على منتجات من هذا المتجر</p>
    <div class="admin-list-desktop overflow-x-auto admin-table-wrap p-0">
        <table class="w-full">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="text-right py-3 px-4">رمز الطلب</th>
                    <th class="text-right py-3 px-4">التاريخ</th>
                    <th class="text-right py-3 px-4">العميل</th>
                    <th class="text-right py-3 px-4">منتجات المتجر</th>
                    <th class="text-right py-3 px-4">المبلغ (الطلب)</th>
                    <th class="text-right py-3 px-4">الحالة</th>
                    <th class="text-right py-3 px-4">السائق</th>
                </tr>
            </thead>
            <tbody>
                @forelse($storeOrders as $order)
                    @php $storeItems = $order->items; @endphp
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3 px-4"><a href="{{ route('admin.orders.index') }}?q={{ $order->order_code }}" class="text-[#6FA8DC] font-medium">{{ $order->order_code ?? $order->id }}</a></td>
                        <td class="py-3 px-4">{{ $order->created_at?->format('Y-m-d H:i') }}</td>
                        <td class="py-3 px-4">{{ $order->customerName() }}</td>
                        <td class="py-3 px-4">
                            @foreach($storeItems->take(3) as $item)
                                <span class="text-sm">{{ $item->product?->name }} (×{{ $item->quantity }})</span>@if(!$loop->last)<br>@endif
                            @endforeach
                            @if($storeItems->count() > 3)<span class="text-gray-500 text-sm">+{{ $storeItems->count() - 3 }}</span>@endif
                        </td>
                        <td class="py-3 px-4">{{ number_format($order->total) }} د.ل</td>
                        <td class="py-3 px-4"><span class="px-2 py-0.5 rounded text-sm {{ $order->status === 'delivered' ? 'bg-green-100 text-green-800' : ($order->status === 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-700') }}">{{ $orderStatusLabels[$order->status] ?? $order->status }}</span></td>
                        <td class="py-3 px-4">{{ $order->driver?->name ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-8 px-4 text-center text-gray-500">لا توجد طلبات</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="admin-list-mobile p-4">
        @forelse($storeOrders as $order)
            @php $storeItems = $order->items; @endphp
            <div class="admin-mobile-card">
                <p class="admin-mobile-card-title">
                    <a href="{{ route('admin.orders.index') }}?q={{ $order->order_code }}" class="text-[#6FA8DC]">{{ $order->order_code ?? $order->id }}</a>
                </p>
                <div class="admin-mobile-card-row">
                    <span class="admin-mobile-card-label">التاريخ:</span>
                    <span class="admin-mobile-card-value">{{ $order->created_at?->format('Y-m-d H:i') }}</span>
                </div>
                <div class="admin-mobile-card-row">
                    <span class="admin-mobile-card-label">العميل:</span>
                    <span class="admin-mobile-card-value">{{ $order->customerName() }}</span>
                </div>
                <div class="admin-mobile-card-row">
                    <span class="admin-mobile-card-label">منتجات المتجر:</span>
                    <span class="admin-mobile-card-value">
                        @foreach($storeItems->take(3) as $item)
                            {{ $item->product?->name }} (×{{ $item->quantity }})@if(!$loop->last)، @endif
                        @endforeach
                        @if($storeItems->count() > 3) +{{ $storeItems->count() - 3 }}@endif
                    </span>
                </div>
                <div class="admin-mobile-card-row">
                    <span class="admin-mobile-card-label">المبلغ:</span>
                    <span class="admin-mobile-card-value">{{ number_format($order->total) }} د.ل</span>
                </div>
                <div class="admin-mobile-card-row">
                    <span class="admin-mobile-card-label">الحالة:</span>
                    <span class="admin-mobile-card-value"><span class="px-2 py-0.5 rounded text-sm {{ $order->status === 'delivered' ? 'bg-green-100 text-green-800' : ($order->status === 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-700') }}">{{ $orderStatusLabels[$order->status] ?? $order->status }}</span></span>
                </div>
                <div class="admin-mobile-card-row">
                    <span class="admin-mobile-card-label">السائق:</span>
                    <span class="admin-mobile-card-value">{{ $order->driver?->name ?? '—' }}</span>
                </div>
            </div>
        @empty
            <p class="text-gray-500 text-center py-6">لا توجد طلبات</p>
        @endforelse
    </div>
    <div class="p-4 border-t">{{ $storeOrders->withQueryString()->links() }}</div>
</div>
@endsection
