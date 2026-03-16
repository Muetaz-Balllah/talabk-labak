@php
    $product = $product ?? null;
    if (!$product) return;
    $stock = (int) $product->stock;
    $isFoodService = $product->store && ($product->store->type === 'restaurant' || $product->store->type === 'cafe');
@endphp
<div class="product-card" data-product-id="{{ $product->id }}" data-stock="{{ $stock }}" data-category-id="{{ $product->category_id ?? '' }}" data-food-service="{{ $isFoodService ? '1' : '0' }}">
    @if($product->image)
        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-image">
    @else
        <div class="product-image" style="background: var(--background-color); display: flex; align-items: center; justify-content: center;">
            <i class="fas fa-image" style="font-size: 3rem; color: var(--text-secondary);"></i>
        </div>
    @endif
    <div class="product-info">
        <div class="product-name">{{ $product->name }}</div>
        <div class="product-store">{{ $product->store->name ?? '' }}</div>
        <div class="product-price">{{ number_format($product->price) }} د.ل</div>
        @if($isFoodService)
            <div class="product-stock" style="font-size:0.9rem;color:var(--text-secondary);margin-bottom:0.5rem;">اطلب الكمية التي تريد</div>
            <form action="{{ route('cart.store') }}" method="POST" class="add-to-cart-form" data-ajax-add>
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <label class="form-label" style="font-size:0.85rem;margin-bottom:0.25rem;">الكمية</label>
                <input type="number" name="quantity" value="1" min="1" max="99" class="form-control" style="width:80px;margin-bottom:0.5rem;">
                <button type="submit" class="add-to-cart-btn"><i class="fas fa-cart-plus"></i> إضافة للسلة</button>
            </form>
        @else
            <div class="product-stock" style="font-size:0.9rem;color:var(--text-secondary);margin-bottom:0.5rem;">المتاح: {{ $stock }}</div>
            @if($stock > 0)
                <form action="{{ route('cart.store') }}" method="POST" class="add-to-cart-form" data-ajax-add>
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="add-to-cart-btn"><i class="fas fa-cart-plus"></i> إضافة للسلة</button>
                </form>
            @else
                <span class="add-to-cart-btn" style="opacity:0.6;cursor:not-allowed;"><i class="fas fa-times"></i> نفد</span>
            @endif
        @endif
    </div>
</div>
