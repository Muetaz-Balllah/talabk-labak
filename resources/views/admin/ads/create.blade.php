@extends('admin.layouts.app')

@section('title', 'إضافة إعلان')

@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">إضافة إعلان جديد</h1>

@if($errors->any())
<div class="mb-4 p-3 bg-red-50 text-red-700 rounded-lg">
    <ul class="list-disc list-inside">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
</div>
@endif

<form action="{{ route('admin.ads.store') }}" method="POST" enctype="multipart/form-data" class="max-w-xl space-y-4">
    @csrf
    <div>
        <label class="block text-gray-700 mb-1">عنوان الإعلان <span class="text-red-500">*</span></label>
        <input type="text" name="title" value="{{ old('title') }}" required class="w-full border rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="block text-gray-700 mb-1">صورة الإعلان</label>
        <input type="file" name="image" accept="image/*" class="w-full border rounded-lg px-3 py-2">
        <p class="text-sm text-gray-500 mt-1">اختياري — jpeg, png, gif, webp — حد أقصى 2 ميجا</p>
    </div>
    <div>
        <label class="block text-gray-700 mb-1">الوصف</label>
        <textarea name="description" rows="3" class="w-full border rounded-lg px-3 py-2">{{ old('description') }}</textarea>
    </div>
    <div>
        <label class="block text-gray-700 mb-1">اسم المتجر</label>
        <input type="text" name="store_name" value="{{ old('store_name') }}" class="w-full border rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="block text-gray-700 mb-1">رابط (اختياري)</label>
        <input type="url" name="link" value="{{ old('link') }}" placeholder="https://..." class="w-full border rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="block text-gray-700 mb-1">ترتيب العرض (رقم — الأصغر يظهر أولاً)</label>
        <input type="number" name="order" value="{{ old('order', 0) }}" min="0" class="w-full border rounded-lg px-3 py-2">
    </div>
    <div class="flex gap-2">
        <button type="submit" class="bg-[#93C47D] text-white px-6 py-2 rounded-lg hover:opacity-90">إضافة الإعلان</button>
        <a href="{{ route('admin.ads.index') }}" class="text-gray-600 px-4 py-2">إلغاء</a>
    </div>
</form>
@endsection
