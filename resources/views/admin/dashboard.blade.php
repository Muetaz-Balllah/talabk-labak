@extends('admin.layouts.app')

@section('title', 'لوحة التحكم')

@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">لوحة مسؤول النظام</h1>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-xl shadow p-4">
        <p class="text-gray-500 text-sm">متاجر بانتظار الموافقة</p>
        <p class="text-2xl font-bold text-amber-600">{{ $pendingStores }}</p>
        <a href="{{ route('admin.stores.index') }}?status=pending" class="text-sm text-[#93C47D]">عرض</a>
    </div>
    <div class="bg-white rounded-xl shadow p-4">
        <p class="text-gray-500 text-sm">إجمالي المتاجر</p>
        <p class="text-2xl font-bold text-[#6FA8DC]">{{ $storesCount }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-4">
        <p class="text-gray-500 text-sm">المستخدمون</p>
        <p class="text-2xl font-bold text-gray-800">{{ $usersCount }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-4">
        <p class="text-gray-500 text-sm">الطلبات</p>
        <p class="text-2xl font-bold text-[#93C47D]">{{ $ordersCount }}</p>
        <a href="{{ route('admin.orders.index') }}" class="text-sm text-[#93C47D]">عرض الطلبات</a>
    </div>
</div>

<div class="flex flex-wrap gap-2 mb-6">
    <a href="{{ route('admin.stores.index') }}" class="bg-[#6FA8DC] text-white px-4 py-2 rounded-lg hover:opacity-90">المتاجر</a>
    <a href="{{ route('admin.drivers.index') }}" class="bg-[#93C47D] text-white px-4 py-2 rounded-lg hover:opacity-90">السائقون</a>
    <a href="{{ route('admin.orders.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:opacity-90">الطلبات</a>
</div>

@if($pendingStores > 0)
    <a href="{{ route('admin.stores.index') }}?status=pending" class="bg-amber-500 text-white px-4 py-2 rounded-lg hover:opacity-90">مراجعة طلبات المتاجر</a>
@endif
@endsection
