@extends('admin.layouts.app')

@section('title', 'الإعلانات')

@section('content')
<div class="flex justify-between items-center mb-6 flex-wrap gap-2">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">الإعلانات</h1>
        <p class="text-gray-600">إدارة إعلانات الصفحة الرئيسية — إضافة أو حذف أو تعديل</p>
    </div>
    <a href="{{ route('admin.ads.create') }}" class="bg-[#93C47D] text-white px-4 py-2 rounded-lg hover:opacity-90">إضافة إعلان</a>
</div>

@if(session('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
@endif

@if($ads->isEmpty())
    <div class="bg-white rounded-xl shadow p-8 text-center text-gray-500">
        <p>لا توجد إعلانات. <a href="{{ route('admin.ads.create') }}" class="text-[#93C47D] font-medium">إضافة أول إعلان</a></p>
    </div>
@else
    <div class="space-y-4">
        @foreach($ads as $ad)
            <div class="bg-white rounded-xl shadow p-4 flex flex-wrap items-center gap-4">
                <div class="w-24 h-16 rounded-lg overflow-hidden bg-gray-100 flex items-center justify-center flex-shrink-0">
                    @if($ad->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($ad->image))
                        <img src="{{ asset('storage/' . $ad->image) }}" alt="" class="w-full h-full object-cover">
                    @else
                        <span class="text-gray-400 text-sm">بدون صورة</span>
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-gray-800">{{ $ad->title }}</p>
                    @if($ad->store_name)<p class="text-sm text-gray-500">{{ $ad->store_name }}</p>@endif
                    @if($ad->description)<p class="text-sm text-gray-600 truncate max-w-md">{{ Str::limit($ad->description, 80) }}</p>@endif
                    <p class="text-xs text-gray-400">ترتيب: {{ $ad->order }}</p>
                </div>
                <div class="flex items-center gap-2 flex-wrap">
                    <a href="{{ route('admin.ads.edit', $ad) }}" class="bg-[#6FA8DC] text-white px-4 py-2 rounded-lg text-sm hover:opacity-90">تعديل</a>
                    <form action="{{ route('admin.ads.destroy', $ad) }}" method="POST" class="inline" onsubmit="return confirm('حذف هذا الإعلان؟');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm hover:opacity-90">حذف</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
