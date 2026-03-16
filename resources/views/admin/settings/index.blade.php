@extends('admin.layouts.app')

@section('title', 'الإعدادات')

@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">الإعدادات العامة</h1>

<form action="{{ route('admin.settings.update') }}" method="POST" class="max-w-xl space-y-4 mb-10">
    @csrf
    @method('PUT')
    <div>
        <label class="block text-gray-700 mb-1">المبلغ المستهدف (د.ل)</label>
        <input type="number" name="target_amount" value="{{ old('target_amount', $settings['target_amount']) }}" min="0" step="0.01" class="w-full border rounded-lg px-3 py-2" placeholder="مثال: 2000">
    </div>
    <div>
        <label class="block text-gray-700 mb-1">المبلغ الحالي — ما تم وصله (د.ل)</label>
        <input type="number" name="current_amount" value="{{ old('current_amount', $settings['current_amount']) }}" min="0" step="0.01" class="w-full border rounded-lg px-3 py-2" placeholder="مثال: 100">
        <p class="text-sm text-gray-500 mt-1">مثال: 100 من 2000 — تتحكم في الرقمين أعلاه وأسفل</p>
    </div>
    <div class="p-3 bg-gray-50 rounded-lg">
        <span class="font-medium text-gray-700">العرض للمستخدم:</span>
        <span class="text-[#2d5016]">{{ number_format((float)($settings['current_amount'] ?? 0)) }} من {{ number_format((float)($settings['target_amount'] ?? 0)) }}</span>
    </div>
    <div>
        <label class="inline-flex items-center">
            <input type="checkbox" name="delivery_enabled" value="1" @if($settings['delivery_enabled'] ?? '1') checked @endif class="rounded">
            <span class="mr-2">تفعيل التوصيل</span>
        </label>
    </div>
    <button type="submit" class="bg-[#93C47D] text-white px-6 py-2 rounded-lg hover:opacity-90">حفظ الإعدادات</button>
</form>

<h2 class="text-xl font-semibold text-gray-800 mb-4">مدن التوصيل وأسعارها</h2>

<form action="{{ route('admin.delivery-cities.store') }}" method="POST" class="flex gap-2 mb-6 flex-wrap">
    @csrf
    <input type="text" name="name" placeholder="اسم المدينة" required class="border rounded-lg px-3 py-2">
    <input type="number" name="price1" placeholder="سعر 1" min="0" step="0.01" class="border rounded-lg px-3 py-2 w-24">
    <input type="number" name="price2" placeholder="سعر 2" min="0" step="0.01" class="border rounded-lg px-3 py-2 w-24">
    <input type="number" name="price3" placeholder="سعر 3" min="0" step="0.01" class="border rounded-lg px-3 py-2 w-24">
    <button type="submit" class="bg-[#6FA8DC] text-white px-4 py-2 rounded-lg">إضافة</button>
</form>

<div class="admin-list-desktop bg-white rounded-xl shadow overflow-hidden admin-table-wrap">
    <table class="w-full">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="text-right py-3 px-4">المدينة</th>
                <th class="text-right py-3 px-4">سعر 1</th>
                <th class="text-right py-3 px-4">سعر 2</th>
                <th class="text-right py-3 px-4">سعر 3</th>
                <th class="text-right py-3 px-4">إجراء</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cities as $city)
                <tr class="border-b">
                    <td class="py-3 px-4">{{ $city->name }}</td>
                    <td class="py-3 px-4">{{ $city->price1 }}</td>
                    <td class="py-3 px-4">{{ $city->price2 }}</td>
                    <td class="py-3 px-4">{{ $city->price3 }}</td>
                    <td class="py-3 px-4">
                        <form action="{{ route('admin.delivery-cities.destroy', $city) }}" method="POST" class="inline" onsubmit="return confirm('حذف المدينة؟')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600">حذف</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="admin-list-mobile">
    @foreach($cities as $city)
        <div class="admin-mobile-card">
            <p class="admin-mobile-card-title">{{ $city->name }}</p>
            <div class="admin-mobile-card-row">
                <span class="admin-mobile-card-label">سعر 1:</span>
                <span class="admin-mobile-card-value">{{ $city->price1 }} د.ل</span>
            </div>
            <div class="admin-mobile-card-row">
                <span class="admin-mobile-card-label">سعر 2:</span>
                <span class="admin-mobile-card-value">{{ $city->price2 }} د.ل</span>
            </div>
            <div class="admin-mobile-card-row">
                <span class="admin-mobile-card-label">سعر 3:</span>
                <span class="admin-mobile-card-value">{{ $city->price3 }} د.ل</span>
            </div>
            <div class="admin-mobile-card-actions">
                <form action="{{ route('admin.delivery-cities.destroy', $city) }}" method="POST" class="inline" onsubmit="return confirm('حذف المدينة؟')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 text-sm">حذف</button>
                </form>
            </div>
        </div>
    @endforeach
</div>
@endsection
