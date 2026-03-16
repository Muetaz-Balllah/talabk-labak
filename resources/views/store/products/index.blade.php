@extends('layouts.app')

@section('title', 'منتجاتي - لوحة المتجر')

@section('content')
    <section class="page-section">
        <div class="container">
            @include('layouts.partials.dashboard-nav', ['type' => 'store'])

            <div class="section-header" style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 1rem;">
                <div>
                    <h1 class="section-title">منتجاتي</h1>
                    <p class="section-subtitle">عرض وتعديل منتجات المتجر — الاعتماد والمنتج المميز يحددهما مسؤول النظام</p>
                </div>
                <a href="{{ route('store.products.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> إضافة منتج</a>
            </div>

            @if(session('success'))
                <div class="progress-card" style="margin-bottom: 1rem; padding: 1rem; background: #d1fae5; color: #065f46; border-radius: 12px;">{{ session('success') }}</div>
            @endif

            <div class="progress-card store-products-card">
                {{-- جدول المنتجات: للشاشة الكبيرة فقط --}}
                <div class="store-products-table-wrap">
                    <div class="table-scroll-wrap delivery-table-wrapper" style="box-shadow: none; border: none;">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>الصورة</th>
                                    <th>الاسم</th>
                                    <th>الفئة</th>
                                    <th>السعر (د.ل)</th>
                                    <th>المخزون</th>
                                    <th>حالة الاعتماد</th>
                                    <th>الظهور</th>
                                    <th>منتج مميز</th>
                                    <th>إجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($products as $product)
                                    <tr>
                                        <td>
                                            @if($product->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($product->image))
                                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width: 48px; height: 48px; object-fit: cover; border-radius: 8px;">
                                            @else
                                                <span style="display: inline-flex; width: 48px; height: 48px; background: var(--background-color); border-radius: 8px; align-items: center; justify-content: center; color: var(--text-secondary); font-size: 0.85rem;">—</span>
                                            @endif
                                        </td>
                                        <td>{{ $product->name }}</td>
                                        <td>{{ $product->category?->name ?? '—' }}</td>
                                        <td>{{ number_format($product->price) }} د.ل</td>
                                        <td>{{ (int) $product->stock }}</td>
                                        <td>
                                            @if($product->is_approved)
                                                <span style="color: #059669; font-weight: 600;">تم الموافقة</span>
                                            @else
                                                <span style="color: #d97706;">في انتظار الموافقة</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($product->is_active)
                                                <span style="color: #059669;">يُعرض</span>
                                            @else
                                                <span style="color: #6b7280;">موقوف من الإدارة</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($product->is_featured)
                                                <span style="color: var(--primary-color); font-weight: 600;">نعم</span>
                                            @else
                                                <span style="color: var(--text-secondary);">لا</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('store.products.edit', $product) }}" class="btn btn-secondary" style="padding: 6px 12px; font-size: 0.9rem;">تعديل</a>
                                            <form action="{{ route('store.products.destroy', $product) }}" method="POST" class="inline" style="display: inline;" onsubmit="return confirm('حذف المنتج؟');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger" style="padding: 6px 12px; font-size: 0.9rem;">حذف</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="9" style="text-align: center; padding: 2rem;">لا توجد منتجات. <a href="{{ route('store.products.create') }}">إضافة منتج</a></td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- بطاقات المنتجات: للشاشة الصغيرة فقط --}}
                <div class="store-products-mobile">
                    @forelse($products as $product)
                        <div class="store-product-mobile-card">
                            <div class="store-product-mobile-top">
                                @if($product->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($product->image))
                                    <div class="store-product-mobile-img">
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                                    </div>
                                @else
                                    <div class="store-product-mobile-img store-product-mobile-img-placeholder">
                                        <i class="fas fa-image"></i>
                                    </div>
                                @endif
                                <div class="store-product-mobile-info">
                                    <p class="store-product-mobile-name">{{ $product->name }}</p>
                                    <p class="store-product-mobile-meta">{{ $product->category?->name ?? '—' }} — {{ number_format($product->price) }} د.ل</p>
                                    <p class="store-product-mobile-meta">المخزون: {{ (int) $product->stock }}</p>
                                    <div class="store-product-mobile-badges">
                                        @if($product->is_approved)
                                            <span class="store-product-badge store-product-badge-ok">تم الموافقة</span>
                                        @else
                                            <span class="store-product-badge store-product-badge-pending">في انتظار الموافقة</span>
                                        @endif
                                        @if($product->is_active)
                                            <span class="store-product-badge store-product-badge-ok">يُعرض</span>
                                        @else
                                            <span class="store-product-badge store-product-badge-off">موقوف</span>
                                        @endif
                                        @if($product->is_featured)
                                            <span class="store-product-badge store-product-badge-featured">مميز</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="store-product-mobile-actions">
                                <a href="{{ route('store.products.edit', $product) }}" class="btn btn-secondary store-product-mobile-btn">تعديل</a>
                                <form action="{{ route('store.products.destroy', $product) }}" method="POST" class="store-product-mobile-form" onsubmit="return confirm('حذف المنتج؟');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger store-product-mobile-btn">حذف</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="store-products-mobile-empty">لا توجد منتجات. <a href="{{ route('store.products.create') }}">إضافة منتج</a></p>
                    @endforelse
                </div>

                @if($products->hasPages())
                    <div class="store-products-pagination">{{ $products->links() }}</div>
                @endif
            </div>
        </div>
    </section>
@endsection
