@extends('layouts.app')

@section('title', 'إضافة منتج - لوحة المتجر')

@section('content')
    <section class="page-section">
        <div class="container">
            @include('layouts.partials.dashboard-nav', ['type' => 'store'])

            <div class="section-header">
                <h1 class="section-title">إضافة منتج جديد</h1>
                <p class="section-subtitle">أدخل بيانات المنتج والمخزون — المنتج سيظهر بحالة «في انتظار الموافقة» حتى يوافق مسؤول النظام</p>
            </div>

            <div class="progress-card" style="max-width: 560px;">
                <form action="{{ route('store.products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">صورة المنتج</label>
                        <input type="file" name="image" accept="image/*" class="form-control">
                        <p style="font-size:0.85rem;color:var(--text-secondary);margin-top:0.25rem;">اختياري — jpeg, png, gif, webp — حتى 2 ميجا</p>
                    </div>
                    <div class="form-group">
                        <label class="form-label">اسم المنتج</label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="form-control" placeholder="اسم المنتج">
                        @error('name') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">الوصف</label>
                        <textarea name="description" rows="3" class="form-control" placeholder="وصف اختياري">{{ old('description') }}</textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">السعر (د.ل)</label>
                        <input type="number" name="price" value="{{ old('price') }}" min="0" step="0.01" required class="form-control">
                        @error('price') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">الفئة</label>
                        <select name="category_id" class="form-control">
                            <option value="">—</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" @if(old('category_id') == $cat->id) selected @endif>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">الكمية في المخزون</label>
                        <input type="number" name="stock" value="{{ old('stock', 0) }}" min="0" class="form-control">
                    </div>
                    <button type="submit" class="submit-btn"><i class="fas fa-save"></i> حفظ المنتج</button>
                </form>
            </div>
        </div>
    </section>
@endsection
