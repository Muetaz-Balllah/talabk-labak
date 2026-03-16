@extends('layouts.app')

@section('title', $store->name . ' - طلبك لبابك')

@section('content')
    <section class="page-section shop-section">
        <div class="container">
            <div class="section-header" style="text-align: right;">
                <h1 class="section-title">{{ $store->name }}</h1>
                @if($store->description)
                    <p class="section-subtitle">{{ $store->description }}</p>
                @endif
                <a href="{{ route('explore') }}" class="btn btn-secondary" style="margin-top: 0.5rem;"><i class="fas fa-arrow-right"></i> العودة للمتاجر</a>
            </div>

            @if($store->products->isNotEmpty())
            <div class="progress-card store-products-search" style="margin-bottom: 1.5rem;">
                <label for="storeProductSearch" class="form-label" style="display: block; margin-bottom: 0.5rem;">بحث في منتجات المتجر</label>
                <div class="store-search-row" style="display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: center;">
                    <input type="text" id="storeProductSearch" class="form-control" placeholder="اكتب اسم المنتج للبحث..." aria-label="بحث في منتجات المتجر">
                    <button type="button" id="storeSearchClear" class="btn btn-secondary" style="display: none;">مسح</button>
                </div>
                <p id="storeSearchCount" class="section-subtitle" style="margin-top: 0.5rem; margin-bottom: 0;"></p>
            </div>
            @endif

            <div class="products-grid" id="storeProductsGrid">
                @forelse($store->products as $product)
                    @include('partials.product-card', ['product' => $product])
                @empty
                    <p class="products-empty" style="grid-column: 1/-1;">لا توجد منتجات في هذا المتجر.</p>
                @endforelse
            </div>
            <p id="storeNoResults" class="products-empty" style="grid-column: 1/-1; display: none;">لا توجد منتجات تطابق البحث.</p>
        </div>
    </section>

    @push('scripts')
    <script>
    (function() {
        var searchEl = document.getElementById('storeProductSearch');
        var gridEl = document.getElementById('storeProductsGrid');
        var countEl = document.getElementById('storeSearchCount');
        var clearBtn = document.getElementById('storeSearchClear');
        var noResultsEl = document.getElementById('storeNoResults');
        if (!searchEl || !gridEl) return;

        var cards = gridEl.querySelectorAll('.product-card');
        function updateCount(visible) {
            var total = cards.length;
            if (countEl) countEl.textContent = visible === total ? 'عرض ' + total + ' منتج' : 'عرض ' + visible + ' من ' + total;
            if (clearBtn) clearBtn.style.display = searchEl.value.trim() ? '' : 'none';
            if (noResultsEl) noResultsEl.style.display = visible === 0 && total > 0 ? 'block' : 'none';
        }
        function filter() {
            var q = searchEl.value.trim().toLowerCase();
            var visible = 0;
            cards.forEach(function(card) {
                var name = (card.querySelector('.product-name') || {}).textContent || '';
                var show = !q || name.toLowerCase().indexOf(q) !== -1;
                card.style.display = show ? '' : 'none';
                if (show) visible++;
            });
            updateCount(visible);
        }
        searchEl.addEventListener('input', filter);
        searchEl.addEventListener('keyup', filter);
        if (clearBtn) {
            clearBtn.addEventListener('click', function() {
                searchEl.value = '';
                filter();
                searchEl.focus();
            });
        }
        updateCount(cards.length);
    })();
    </script>
    @endpush
@endsection
