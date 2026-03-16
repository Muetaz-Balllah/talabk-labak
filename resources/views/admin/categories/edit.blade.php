@extends('admin.layouts.app')

@section('title', 'تعديل الفئة')

@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">تعديل الفئة: {{ $category->name }}</h1>

@if(session('success'))<div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg">{{ session('success') }}</div>@endif
@if(session('error'))<div class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg">{{ session('error') }}</div>@endif
@if($errors->any())<div class="mb-4 p-3 bg-red-50 text-red-700 rounded-lg"><ul class="list-disc list-inside">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif

<form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data" class="max-w-xl space-y-4">
    @csrf
    @method('PUT')
    <div>
        <label class="block text-gray-700 mb-1">اسم الفئة</label>
        <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="w-full border rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="block text-gray-700 mb-1">القسم (اختياري)</label>
        <select name="section" class="w-full border rounded-lg px-3 py-2">
            <option value="">— بدون —</option>
            <option value="general" {{ old('section', $category->section) == 'general' ? 'selected' : '' }}>تسوق عام</option>
            <option value="food" {{ old('section', $category->section) == 'food' ? 'selected' : '' }}>مطاعم وكافيهات</option>
        </select>
    </div>
    <div>
        <label class="block text-gray-700 mb-1">ترتيب العرض (رقم)</label>
        <input type="number" name="order" value="{{ old('order', $category->order) }}" min="0" class="w-full border rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="block text-gray-700 mb-1">صورة/أيقونة الفئة (اختياري — اتركه فارغاً للإبقاء على الحالي)</label>
        @if($category->icon && \Illuminate\Support\Facades\Storage::disk('public')->exists($category->icon))
            <p class="text-sm text-gray-500 mb-1">الأيقونة الحالية:</p>
            <img src="{{ asset('storage/' . $category->icon) }}" alt="" class="w-16 h-16 object-contain rounded border mb-2">
        @endif
        <input type="file" name="icon" accept="image/*" class="w-full border rounded-lg px-3 py-2">
    </div>
    <div class="flex items-center gap-2 flex-wrap">
        <button type="submit" class="bg-[#93C47D] text-white px-6 py-2 rounded-lg hover:opacity-90">حفظ التعديلات</button>
        <a href="{{ route('admin.categories.index') }}" class="text-gray-600">إلغاء</a>
    </div>
</form>
@endsection
