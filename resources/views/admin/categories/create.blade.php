@extends('admin.layouts.app')

@section('title', 'إضافة فئة')

@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">إضافة فئة جديدة</h1>

@if(session('success'))<div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg">{{ session('success') }}</div>@endif
@if($errors->any())<div class="mb-4 p-3 bg-red-50 text-red-700 rounded-lg"><ul class="list-disc list-inside">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif

<form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="max-w-xl space-y-4">
    @csrf
    <div>
        <label class="block text-gray-700 mb-1">اسم الفئة</label>
        <input type="text" name="name" value="{{ old('name') }}" required class="w-full border rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="block text-gray-700 mb-1">القسم (اختياري)</label>
        <select name="section" class="w-full border rounded-lg px-3 py-2">
            <option value="">— بدون —</option>
            <option value="general" {{ old('section') == 'general' ? 'selected' : '' }}>تسوق عام</option>
            <option value="food" {{ old('section') == 'food' ? 'selected' : '' }}>مطاعم وكافيهات</option>
        </select>
    </div>
    <div>
        <label class="block text-gray-700 mb-1">ترتيب العرض (رقم)</label>
        <input type="number" name="order" value="{{ old('order', 0) }}" min="0" class="w-full border rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="block text-gray-700 mb-1">صورة/أيقونة الفئة (اختياري)</label>
        <input type="file" name="icon" accept="image/*" class="w-full border rounded-lg px-3 py-2">
    </div>
    <button type="submit" class="bg-[#93C47D] text-white px-6 py-2 rounded-lg hover:opacity-90">إضافة الفئة</button>
    <a href="{{ route('admin.categories.index') }}" class="mr-2 text-gray-600">إلغاء</a>
</form>
@endsection
