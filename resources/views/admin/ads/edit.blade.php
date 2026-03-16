@extends('admin.layouts.app')

@section('title', 'تعديل الإعلان')

@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">تعديل الإعلان</h1>

@if($errors->any())
    <div class="mb-4 p-3 bg-red-50 text-red-700 rounded-lg">
        <ul class="list-disc list-inside">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<form action="{{ route('admin.ads.update', $ad) }}" method="POST" enctype="multipart/form-data" class="max-w-xl space-y-4">
    @csrf
    @method('PUT')
    <div>
        <label class="block text-gray-700 mb-1">عنوان الإعلان <span class="text-red-500">*</span></label>
        <input type="text" name="title" value="{{ old('title', $ad->title) }}" required class="w-full border rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="block text-gray-700 mb-1">صورة الإعلان</label>
        @if($ad->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($ad->image))
            <div class="mb-2">
                <img src="{{ asset('storage/' . $ad->image) }}" alt="" class="w-40 h-24 object-cover rounded-lg border">
                <p class="text-sm text-gray-500">الصورة الحالية — اختر ملفاً جديداً لاستبدالها</p>
            </div>
        @endif
        <input type="file" name="image" accept="image/*" class="w-full border rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="block text-gray-700 mb-1">الوصف</label>
        <textarea name="description" rows="3" class="w-full border rounded-lg px-3 py-2">{{ old('description', $ad->description) }}</textarea>
    </div>
    <div>
        <label class="block text-gray-700 mb-1">اسم المتجر</label>
        <input type="text" name="store_name" value="{{ old('store_name', $ad->store_name) }}" class="w-full border rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="block text-gray-700 mb-1">رابط (اختياري)</label>
        <input type="url" name="link" value="{{ old('link', $ad->link) }}" placeholder="https://..." class="w-full border rounded-lg px-3 py-2">
    </div>
    <div>
        <label class="block text-gray-700 mb-1">ترتيب العرض</label>
        <input type="number" name="order" value="{{ old('order', $ad->order) }}" min="0" class="w-full border rounded-lg px-3 py-2">
    </div>
    <div class="flex gap-2">
        <button type="submit" class="bg-[#93C47D] text-white px-6 py-2 rounded-lg hover:opacity-90">حفظ التعديلات</button>
        <a href="{{ route('admin.ads.index') }}" class="text-gray-600 px-4 py-2">إلغاء</a>
    </div>
</form>
@endsection
