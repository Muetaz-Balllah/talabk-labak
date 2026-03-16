@extends('layouts.app')

@section('title', 'تعديل المنتج - لوحة المتجر')

@section('content')
    <section class="page-section">
        <div class="container">
            @include('layouts.partials.dashboard-nav', ['type' => 'store'])

            <div class="section-header">
                <h1 class="section-title">تعديل: {{ $product->name }}</h1>
                <p class="section-subtitle">تحديث بيانات المنتج والمخزون</p>
            </div>

            <div class="progress-card" style="max-width: 560px;">
                <form action="{{ route('store.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label class="form-label">صورة المنتج</label>
                        @if($product->image)
                            <div style="margin-bottom:0.5rem;"><img src="{{ asset('storage/' . $product->image) }}" alt="" style="max-width:120px;max-height:120px;object-fit:cover;border-radius:8px;"></div>
                        @endif
                        <input type="file" name="image" accept="image/*" class="form-control">
                        <p style="font-size:0.85rem;color:var(--text-secondary);margin-top:0.25rem;">اختياري — ترك الحقل يحافظ على الصورة الحالية</p>
                    </div>
                    <div class="form-group">
                        <label class="form-label">اسم المنتج</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="form-control">
                        @error('name') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">الوصف</label>
                        <textarea name="description" rows="3" class="form-control">{{ old('description', $product->description) }}</textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">السعر (د.ل)</label>
                        <input type="number" name="price" value="{{ old('price', $product->price) }}" min="0" step="0.01" required class="form-control">
                        @error('price') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">الفئة</label>
                        <select name="category_id" class="form-control">
                            <option value="">—</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" @if(old('category_id', $product->category_id) == $cat->id) selected @endif>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">الكمية في المخزون</label>
                        <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0" class="form-control">
                    </div>
                    <div class="form-group">
                        <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                            <input type="checkbox" name="is_active" value="1" @if(old('is_active', $product->is_active)) checked @endif>
                            <span>المنتج نشط (يظهر للعملاء عند اعتماده)</span>
                        </label>
                    </div>
                    <button type="submit" class="submit-btn"><i class="fas fa-save"></i> حفظ التعديلات</button>
                </form>
            </div>
        </div>
    </section>
@endsection
