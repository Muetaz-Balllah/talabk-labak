@extends('admin.layouts.app')

@section('title', 'الفئات والأيقونات')

@section('content')
<div class="flex justify-between items-center mb-6 flex-wrap gap-2">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">الفئات</h1>
        <p class="text-gray-600">رفع أيقونة لكل فئة — أو إضافة فئة جديدة</p>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="bg-[#93C47D] text-white px-4 py-2 rounded-lg hover:opacity-90">إضافة فئة</a>
</div>

@if(session('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">{{ session('error') }}</div>
@endif

<div class="space-y-6">
    @foreach($categories as $cat)
        <div class="bg-white rounded-xl shadow p-4 flex flex-wrap items-center gap-4">
            <div class="w-16 h-16 rounded-lg overflow-hidden bg-gray-100 flex items-center justify-center">
                @if($cat->icon && \Illuminate\Support\Facades\Storage::disk('public')->exists($cat->icon))
                    <img src="{{ asset('storage/' . $cat->icon) }}" alt="" class="w-full h-full object-contain">
                @else
                    <span class="text-2xl text-gray-400">{{ $cat->name[0] ?? '?' }}</span>
                @endif
            </div>
            <div>
                <p class="font-semibold text-gray-800">{{ $cat->name }}</p>
                <p class="text-sm text-gray-500">{{ $cat->slug }} @if($cat->parent) — تبع {{ $cat->parent->name }} @endif</p>
            </div>
            <form action="{{ route('admin.categories.update-icon', $cat) }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-2 flex-wrap">
                @csrf
                <input type="file" name="icon" accept="image/*" required class="border rounded px-2 py-1 text-sm">
                <button type="submit" class="bg-[#6FA8DC] text-white px-4 py-2 rounded-lg text-sm">رفع الأيقونة</button>
            </form>
            <div class="flex items-center gap-2 mr-auto">
                <a href="{{ route('admin.categories.edit', $cat) }}" class="bg-amber-500 text-white px-4 py-2 rounded-lg text-sm hover:opacity-90">تعديل</a>
                <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" class="inline" onsubmit="return confirm('هل أنت متأكد من حذف هذه الفئة؟');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm hover:opacity-90">حذف</button>
                </form>
            </div>
        </div>
    @endforeach
</div>
@endsection
