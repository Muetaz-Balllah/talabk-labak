@extends('layouts.app')

@section('title', 'طلبك لبابك - خدمة توصيل متكاملة')

@push('styles')
<style>
/* شريط الأقسام: دائماً زرّان بجانب بعض (مثل Switch) على جميع الشاشات */
.section-switch-wrap {
    display: flex;
    flex-direction: row;
    flex-wrap: nowrap;
    width: 100%;
    max-width: 560px;
    margin: 0 auto;
    border: 2px solid var(--border-color, #e5e7eb);
    border-radius: var(--border-radius, 12px);
    overflow: hidden;
    background: var(--card-bg, #fff);
    box-shadow: 0 1px 3px rgba(0,0,0,0.06);
}
.section-switch-btn {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 0.2rem;
    padding: 0.9rem 0.5rem;
    border: none;
    border-right: 1px solid var(--border-color, #e5e7eb);
    cursor: pointer;
    font-family: inherit;
    text-align: center;
    background: var(--card-bg, #fff);
    color: var(--text-color, #1f2937);
    transition: background 0.2s, color 0.2s, border-color 0.2s;
}
.section-switch-btn:last-child { border-right: none; }
.section-switch-btn:hover { background: var(--background-color, #f9fafb); }
.section-switch-btn.active {
    background: rgba(var(--primary-rgb, 111, 168, 220), 0.15);
    color: var(--primary-color);
    font-weight: 600;
}
.section-switch-icon { font-size: 1.75rem; line-height: 1; }
.section-switch-label { font-size: 1rem; font-weight: 600; }
.section-switch-desc { font-size: 0.75rem; opacity: 0.85; }
@media (max-width: 400px) {
    .section-switch-wrap { max-width: 100%; }
    .section-switch-btn { padding: 0.7rem 0.35rem; }
    .section-switch-icon { font-size: 1.5rem; }
    .section-switch-label { font-size: 0.9rem; }
    .section-switch-desc { font-size: 0.7rem; }
}
</style>
@endpush

@section('content')
    {{-- قسم عرض المبلغ المستهدف (مطابق لـ zzz/index.html) --}}
    <section class="progress-section">
        <div class="container">
            <div class="progress-card">
                <div class="card-header">
                    <h2 class="card-title">
                        المبلغ المستهدف
                        <span id="activityStatus" class="activity-status {{ ($active ?? true) ? 'activity-on' : 'activity-off' }}" aria-live="polite">{{ ($active ?? true) ? 'نشط' : 'غير نشط' }}</span>
                    </h2>
                    <p class="card-subtitle">تتبع التقدم نحو الهدف</p>
                </div>

                @php
                    $target = $targetAmount > 0 ? (float) $targetAmount : 2000;
                    $current = (float) ($currentAmount ?? 0);
                    $percentage = $target > 0 ? min(100, ($current / $target) * 100) : 0;
                    $remaining = max($target - $current, 0);
                @endphp

                <div class="amount-display">
                    <div class="current-amount">
                        <span class="amount-value" id="currentAmount">{{ number_format($current, 0) }}</span>
                        <span class="currency">دينار ليبي</span>
                    </div>
                    <div class="divider">/</div>
                    <div class="target-amount">
                        <span class="amount-value" id="targetAmount">{{ number_format($target, 0) }}</span>
                        <span class="currency">دينار ليبي</span>
                    </div>
                </div>

                <div class="percentage-display">
                    <span class="percentage-text" id="percentageText">{{ number_format($percentage, 1) }}%</span>
                </div>

                <div class="progress-bar-container">
                    <div class="progress-bar" id="progressBar">
                        <div class="progress-fill" id="progressFill" style="width: {{ $percentage }}%"></div>
                    </div>
                </div>

                <div class="remaining-amount">
                    <span class="label">المبلغ المتبقي:</span>
                    <span class="value" id="remainingAmount">{{ number_format($remaining, 0) }}</span>
                    <span class="currency">دينار ليبي</span>
                </div>
                <p class="target-exceed-note">إذا تجاوزنا {{ number_format($target, 0) }} دينار سيتم تخصيص 80% من باقي المبلغ إلى الأسر المحتاجة — (لعيد الفطر)</p>
            </div>
        </div>
    </section>

    {{-- أقسام: تسوق عام | مطاعم وكافيهات — شريط تبديل (Switch) دائماً بجانب بعض على جميع الشاشات --}}
    <section class="shop-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">اختر القسم</h2>
                <p class="section-subtitle">تصفّح حسب نوع الخدمة — الفئات والمنتجات تتغير في نفس الصفحة</p>
            </div>
            <div class="section-switch-wrap">
                <button type="button" class="section-switch-btn section-btn active" data-section="general">
                    <span class="section-switch-icon">🛒</span>
                    <span class="section-switch-label">تسوق عام</span>
                    <span class="section-switch-desc">متاجر ومنتجات</span>
                </button>
                <button type="button" class="section-switch-btn section-btn" data-section="food">
                    <span class="section-switch-icon">🍽️</span>
                    <span class="section-switch-label">مطاعم وكافيهات</span>
                    <span class="section-switch-desc">وجبات ومشروبات وحلويات</span>
                </button>
            </div>

            {{-- محتوى قسم: تسوق عام --}}
            <div class="section-content" id="sectionContentGeneral" data-section="general">
                <div class="section-header" style="margin-top: 2rem;">
                    <h2 class="section-title">الفئات</h2>
                    <p class="section-subtitle">اختر فئة — يتم فلترة المنتجات أدناه في نفس الصفحة</p>
                </div>
                <div class="categories-grid filter-categories" style="margin-bottom:1rem;">
                    <button type="button" class="category-item filter-category-btn active" data-filter-category="" style="border:none;cursor:pointer;font-family:inherit;text-align:center;">
                        <span class="category-icon" style="width:48px;height:48px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;">📦</span>
                        <span class="category-name">كل الفئات</span>
                    </button>
                    @foreach($categoriesGeneral as $cat)
                        <button type="button" class="category-item filter-category-btn" data-filter-category="{{ $cat->id }}" style="border:none;cursor:pointer;font-family:inherit;text-align:center;">
                            @if($cat->icon && !str_starts_with($cat->icon ?? '', 'http'))
                                <img src="{{ asset('storage/' . $cat->icon) }}" alt="" style="width:48px;height:48px;object-fit:contain;">
                            @else
                                <span class="category-icon" style="width:48px;height:48px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;">🏷️</span>
                            @endif
                            <span class="category-name">{{ $cat->name }}</span>
                        </button>
                    @endforeach
                </div>
                <div class="section-header" style="margin-top: 1.5rem;">
                    <h2 class="section-title">استكشف المنتجات</h2>
                    <p class="section-subtitle">المميزة — الأكثر طلباً — الجديد</p>
                </div>
                <div class="explore-tabs">
                    <button type="button" class="explore-tab active" data-filter="featured" aria-pressed="true">المميزة</button>
                    <button type="button" class="explore-tab" data-filter="trending" aria-pressed="false">الأكثر طلباً</button>
                    <button type="button" class="explore-tab" data-filter="new" aria-pressed="false">الجديد</button>
                </div>
                <div class="products-panel" data-panel="featured" data-section="general">
                    <div class="products-grid">
                        @forelse($featuredGeneral as $product) @include('partials.product-card', ['product' => $product]) @empty
                        <p class="products-empty" style="grid-column: 1/-1;">لا توجد منتجات مميزة.</p> @endforelse
                    </div>
                </div>
                <div class="products-panel" data-panel="trending" data-section="general" style="display:none;">
                    <div class="products-grid">
                        @forelse($trendingGeneral as $product) @include('partials.product-card', ['product' => $product]) @empty
                        <p class="products-empty" style="grid-column: 1/-1;">لا توجد منتجات.</p> @endforelse
                    </div>
                </div>
                <div class="products-panel" data-panel="new" data-section="general" style="display:none;">
                    <div class="products-grid">
                        @forelse($newGeneral as $product) @include('partials.product-card', ['product' => $product]) @empty
                        <p class="products-empty" style="grid-column: 1/-1;">لا توجد منتجات جديدة.</p> @endforelse
                    </div>
                </div>
            </div>

            {{-- محتوى قسم: مطاعم وكافيهات (قسم واحد) --}}
            <div class="section-content" id="sectionContentFood" data-section="food" style="display:none;">
                <div class="section-header" style="margin-top: 2rem;">
                    <h2 class="section-title">فئات المطاعم والكافيهات</h2>
                    <p class="section-subtitle">اختر فئة — يتم فلترة الوجبات والمشروبات أدناه في نفس الصفحة</p>
                </div>
                <div class="categories-grid filter-categories" style="margin-bottom:1rem;">
                    <button type="button" class="category-item filter-category-btn active" data-filter-category="" style="border:none;cursor:pointer;font-family:inherit;text-align:center;">
                        <span class="category-icon" style="width:48px;height:48px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;">🍽️</span>
                        <span class="category-name">كل الفئات</span>
                    </button>
                    @foreach($categoriesFood as $cat)
                        <button type="button" class="category-item filter-category-btn" data-filter-category="{{ $cat->id }}" style="border:none;cursor:pointer;font-family:inherit;text-align:center;">
                            @if($cat->icon && !str_starts_with($cat->icon ?? '', 'http'))
                                <img src="{{ asset('storage/' . $cat->icon) }}" alt="" style="width:48px;height:48px;object-fit:contain;">
                            @else
                                <span class="category-icon" style="width:48px;height:48px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;">🍴</span>
                            @endif
                            <span class="category-name">{{ $cat->name }}</span>
                        </button>
                    @endforeach
                </div>
                <div class="section-header" style="margin-top: 1.5rem;">
                    <h2 class="section-title">استكشف الوجبات والمشروبات</h2>
                    <p class="section-subtitle">المميزة — الأكثر طلباً — الجديدة (اطلب الكمية التي تريد)</p>
                </div>
                <div class="explore-tabs">
                    <button type="button" class="explore-tab active" data-filter="featured" aria-pressed="true">المميزة</button>
                    <button type="button" class="explore-tab" data-filter="trending" aria-pressed="false">الأكثر طلباً</button>
                    <button type="button" class="explore-tab" data-filter="new" aria-pressed="false">الجديدة</button>
                </div>
                <div class="products-panel" data-panel="featured" data-section="food">
                    <div class="products-grid">
                        @forelse($featuredFood as $product) @include('partials.product-card', ['product' => $product]) @empty
                        <p class="products-empty" style="grid-column: 1/-1;">لا توجد وجبات أو مشروبات مميزة.</p> @endforelse
                    </div>
                </div>
                <div class="products-panel" data-panel="trending" data-section="food" style="display:none;">
                    <div class="products-grid">
                        @forelse($trendingFood as $product) @include('partials.product-card', ['product' => $product]) @empty
                        <p class="products-empty" style="grid-column: 1/-1;">لا توجد وجبات أو مشروبات.</p> @endforelse
                    </div>
                </div>
                <div class="products-panel" data-panel="new" data-section="food" style="display:none;">
                    <div class="products-grid">
                        @forelse($newFood as $product) @include('partials.product-card', ['product' => $product]) @empty
                        <p class="products-empty" style="grid-column: 1/-1;">لا توجد وجبات أو مشروبات جديدة.</p> @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- قسم أسعار التوصيل (مطابق لـ zzz) --}}
    <section class="delivery-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">أسعار التوصيل</h2>
                <p class="section-subtitle">تعرف على أسعار التوصيل لجميع المناطق</p>
            </div>

            <div class="table-scroll-wrap delivery-table-wrapper">
                <table class="delivery-table" role="table" style="display: {{ $deliveryCities->isEmpty() ? 'none' : 'table' }};">
                    <thead>
                        <tr>
                            <th scope="col" class="th-city">المدينة</th>
                            <th scope="col">السعر الأول</th>
                            <th scope="col">السعر الثاني</th>
                            <th scope="col">السعر الثالث</th>
                        </tr>
                    </thead>
                    <tbody id="deliveryTableBody">
                        @forelse($deliveryCities as $city)
                            <tr class="table-row">
                                <td class="city-name" data-label="المدينة"><span class="city-icon" aria-hidden="true">📍</span>{{ $city->name }}</td>
                                <td class="price" data-label="السعر الأول">
                                    @if($city->price1 !== null)
                                        <span class="price-value">{{ number_format($city->price1) }}</span><span class="price-currency">د.ل</span>
                                    @else
                                        <span class="na">—</span>
                                    @endif
                                </td>
                                <td class="price" data-label="السعر الثاني">
                                    @if($city->price2 !== null)
                                        <span class="price-value">{{ number_format($city->price2) }}</span><span class="price-currency">د.ل</span>
                                    @else
                                        <span class="na">—</span>
                                    @endif
                                </td>
                                <td class="price" data-label="السعر الثالث">
                                    @if($city->price3 !== null)
                                        <span class="price-value">{{ number_format($city->price3) }}</span><span class="price-currency">د.ل</span>
                                    @else
                                        <span class="na">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            {{-- لا صفوف — تظهر رسالة deliveryTableEmpty --}}
                        @endforelse
                    </tbody>
                </table>
                <p class="delivery-table-empty" id="deliveryTableEmpty" aria-hidden="true" style="display: {{ $deliveryCities->isEmpty() ? 'block' : 'none' }}; margin:0; padding:2rem; text-align:center; color:var(--text-secondary);">لا توجد مدن مسجلة حالياً.</p>
            </div>
        </div>
    </section>

    {{-- إعلانات دوارة (مطابق لـ zzz — تظهر فقط إن وُجدت إعلانات) --}}
    @if(isset($ads) && $ads->isNotEmpty())
    <section class="ads-rotator-section" id="adsRotatorSection">
        <div class="container">
            <h2 class="ads-section-title">إعلانات</h2>
            <div class="ads-rotator-wrapper {{ $ads->count() === 1 ? 'ads-rotator-single' : '' }}">
                <button type="button" class="ads-rotator-arrow ads-rotator-prev" id="adsRotatorPrev" aria-label="الإعلان السابق">‹</button>
                <div id="adsRotator" class="ads-rotator">
                    @foreach($ads as $i => $ad)
                        <div class="ad-slide {{ $i === 0 ? 'active' : '' }}" data-index="{{ $i }}">
                            @if($ad->link ?? null)
                                <a href="{{ $ad->link }}" target="_blank" rel="noopener" class="ad-slide-inner">
                                    @if($ad->image_url ?? null)<div class="ad-slide-image-wrap"><img class="ad-slide-img" src="{{ $ad->image_url }}" alt=""></div>@endif
                                    <div class="ad-slide-body">
                                        <div class="ad-slide-title">{{ $ad->title ?? $ad->advertiser_name ?? 'إعلان' }}</div>
                                        @if($ad->advertiser_name ?? null)<div class="ad-slide-advertiser">{{ $ad->advertiser_name }}</div>@endif
                                        @if($ad->description ?? null)<div class="ad-slide-desc">{{ $ad->description }}</div>@endif
                                    </div>
                                </a>
                            @else
                                <div class="ad-slide-inner">
                                    @if($ad->image_url ?? null)<div class="ad-slide-image-wrap"><img class="ad-slide-img" src="{{ $ad->image_url }}" alt=""></div>@endif
                                    <div class="ad-slide-body">
                                        <div class="ad-slide-title">{{ $ad->title ?? 'إعلان' }}</div>
                                        @if($ad->description ?? null)<div class="ad-slide-desc">{{ $ad->description }}</div>@endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
                <button type="button" class="ads-rotator-arrow ads-rotator-next" id="adsRotatorNext" aria-label="الإعلان التالي">›</button>
            </div>
        </div>
    </section>
    @endif
@endsection

@push('scripts')
<script>
(function() {
    var currentSection = 'general';
    var currentCategoryFilter = '';
    var currentTab = 'featured';

    function getVisibleContent() {
        return document.querySelector('.section-content[data-section="' + currentSection + '"]');
    }
    function applyCategoryFilter() {
        var content = getVisibleContent();
        if (!content) return;
        var cards = content.querySelectorAll('.products-panel .product-card');
        cards.forEach(function(card) {
            var catId = card.getAttribute('data-category-id') || '';
            var show = currentCategoryFilter === '' || catId === currentCategoryFilter;
            card.style.display = show ? '' : 'none';
        });
    }
    function updatePanelsVisibility() {
        var content = getVisibleContent();
        if (!content) return;
        content.querySelectorAll('.products-panel').forEach(function(p) {
            var match = p.getAttribute('data-section') === currentSection && p.getAttribute('data-panel') === currentTab;
            p.style.display = match ? '' : 'none';
        });
        applyCategoryFilter();
    }
    function setSection(section) {
        currentSection = section;
        currentCategoryFilter = '';
        currentTab = 'featured';
        document.querySelectorAll('.section-content').forEach(function(el) {
            el.style.display = el.getAttribute('data-section') === section ? '' : 'none';
        });
        document.querySelectorAll('.section-btn').forEach(function(b) {
            b.classList.toggle('active', b.getAttribute('data-section') === section);
        });
        document.querySelectorAll('.section-content[data-section="' + section + '"] .filter-category-btn').forEach(function(b, i) {
            b.classList.toggle('active', i === 0);
        });
        document.querySelectorAll('.section-content[data-section="' + section + '"] .explore-tab').forEach(function(t, i) {
            t.classList.toggle('active', i === 0);
            t.setAttribute('aria-pressed', i === 0 ? 'true' : 'false');
        });
        updatePanelsVisibility();
    }

    document.querySelectorAll('.section-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            setSection(this.getAttribute('data-section'));
        });
    });
    document.querySelectorAll('.section-content').forEach(function(content) {
        content.querySelectorAll('.filter-category-btn').forEach(function(btn) {
            btn.addEventListener('click', function() {
                if (content.getAttribute('data-section') !== currentSection) return;
                currentCategoryFilter = this.getAttribute('data-filter-category') || '';
                content.querySelectorAll('.filter-category-btn').forEach(function(b) { b.classList.remove('active'); });
                this.classList.add('active');
                applyCategoryFilter();
            });
        });
        content.querySelectorAll('.explore-tab').forEach(function(tab) {
            tab.addEventListener('click', function() {
                if (content.getAttribute('data-section') !== currentSection) return;
                currentTab = this.getAttribute('data-filter');
                content.querySelectorAll('.explore-tab').forEach(function(t) {
                    t.classList.remove('active');
                    t.setAttribute('aria-pressed', 'false');
                });
                this.classList.add('active');
                this.setAttribute('aria-pressed', 'true');
                updatePanelsVisibility();
            });
        });
    });

    var adsPrev = document.getElementById('adsRotatorPrev');
    var adsNext = document.getElementById('adsRotatorNext');
    if (adsPrev && adsNext) {
        var slides = document.querySelectorAll('#adsRotator .ad-slide');
        var current = 0;
        function showAd(i) {
            if (!slides.length) return;
            current = (i + slides.length) % slides.length;
            slides.forEach(function(s, j) { s.classList.toggle('active', j === current); });
        }
        adsPrev.addEventListener('click', function() { showAd(current - 1); });
        adsNext.addEventListener('click', function() { showAd(current + 1); });
        // التبديل التلقائي كل 5 ثوانٍ
        if (slides.length > 1) {
            setInterval(function() { showAd(current + 1); }, 5000);
        }
    }
})();
</script>
@endpush
