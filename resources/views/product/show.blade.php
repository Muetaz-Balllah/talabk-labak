@extends('layouts.app')

@section('title', $product->name . ' - طلبك لبابك')

@section('content')
    <section class="page-section">
        <div class="container">
            <div class="progress-card product-detail-card" style="max-width: 900px; margin: 0 auto; overflow: hidden;">
                <div class="product-detail-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 0; min-height: 320px;">
                    <div style="background: var(--background-color);">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; min-height: 320px; object-fit: cover;">
                        @else
                            <div style="width: 100%; height: 320px; display: flex; align-items: center; justify-content: center;"><i class="fas fa-image" style="font-size: 5rem; color: var(--text-secondary);"></i></div>
                        @endif
                    </div>
                    <div style="padding: 2rem;">
                        <p style="color: var(--text-secondary); margin-bottom: 0.5rem; font-size: 0.95rem;">{{ $product->store->name }}</p>
                        <h1 class="section-title" style="margin-bottom: 1rem; font-size: 1.75rem;">{{ $product->name }}</h1>
                        <p class="product-price" style="font-size: 1.75rem; font-weight: 700; margin-bottom: 0.5rem;">{{ number_format($product->price) }} د.ل</p>
                        <p style="color: var(--text-secondary); margin-bottom: 1.25rem;">المتاح: {{ (int) $product->stock }}</p>
                        @if($product->description)
                            <p style="color: var(--text-primary); margin-bottom: 1.5rem; line-height: 1.7;">{{ $product->description }}</p>
                        @endif
                        @if(!auth()->user()?->isStoreOwner() || auth()->user()?->store_id != $product->store_id)
                            @if((int) $product->stock > 0)
                                <form action="{{ route('cart.store') }}" method="POST" class="form-group" data-ajax-add>
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <label class="form-label">الكمية (الحد الأقصى {{ (int) $product->stock }})</label>
                                    <input type="number" name="quantity" value="1" min="1" max="{{ (int) $product->stock }}" class="form-control" style="max-width: 120px; margin-bottom: 1rem;">
                                    <button type="submit" class="submit-btn add-to-cart-btn" style="width: 100%;"><i class="fas fa-cart-plus"></i> إضافة للسلة</button>
                                </form>
                            @else
                                <p style="color: var(--text-secondary);">نفد المخزون.</p>
                            @endif
                        @endif
                        <a href="{{ route('explore') }}" class="btn btn-secondary" style="margin-top: 1rem; display: inline-flex;"><i class="fas fa-arrow-right"></i> العودة للمنتجات</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('styles')
@media (max-width: 768px) {
    .product-detail-grid { grid-template-columns: 1fr !important; }
}
@endpush
