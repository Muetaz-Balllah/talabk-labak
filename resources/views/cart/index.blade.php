@extends('layouts.app')

@section('title', 'سلة المشتريات - طلبك لبابك')

@section('content')
    <section class="page-section">
        <div class="container">
            <div class="section-header">
                <h1 class="section-title">سلة المشتريات</h1>
                <p class="section-subtitle">راجع مشترياتك ثم أتمم الطلب — التوصيل في جميع أنحاء ليبيا</p>
            </div>

            @if($items->isEmpty())
                <div class="progress-card" style="text-align: center; max-width: 480px; margin: 0 auto;">
                    <div class="card-header">
                        <h2 class="card-title">السلة فارغة</h2>
                        <p class="card-subtitle">لم تضف أي منتجات بعد. تصفّح المتاجر واختر ما يناسبك.</p>
                    </div>
                    <a href="{{ route('explore') }}" class="btn btn-primary" style="display: inline-flex;"><i class="fas fa-store"></i> استكشف المنتجات</a>
                </div>
            @else
            <div class="progress-card cart-card">
                {{-- عرض الجدول: للشاشات الكبيرة فقط --}}
                <div class="cart-table-wrap">
                    <div class="table-scroll-wrap delivery-table-wrapper" style="box-shadow: none; border: none;">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>المنتج</th>
                                    <th>المتجر</th>
                                    <th>السعر (د.ل)</th>
                                    <th>الكمية</th>
                                    <th>الإجمالي</th>
                                    <th>إجراء</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($items as $item)
                                    @php
                                        $maxStock = (int) $item->product->stock;
                                        $maxQty = ($maxStock > 0) ? $maxStock : 999;
                                        $currentQty = min($item->quantity, $maxQty);
                                        if ($currentQty < 1) { $currentQty = 1; }
                                        $unitPrice = (float) $item->product->price;
                                        $lineTotal = $unitPrice * $currentQty;
                                    @endphp
                                    <tr class="cart-row">
                                        <td>{{ $item->product->name }}</td>
                                        <td>{{ $item->product->store->name }}</td>
                                        <td>{{ number_format($item->product->price) }} د.ل <span style="color:var(--text-secondary);font-size:0.85rem;">(متاح: {{ $maxStock > 0 ? $maxStock : '—' }})</span></td>
                                        <td>
                                            <form method="POST" action="{{ route('cart.updateQuantity') }}" class="cart-qty-form" data-max-qty="{{ $maxQty }}">
                                                @csrf
                                                <input type="hidden" name="quantity" class="cart-qty-input" value="{{ $currentQty }}">
                                                @if($isGuest)
                                                    <input type="hidden" name="product_id" value="{{ $item->product->id }}">
                                                @else
                                                    <input type="hidden" name="cart_item_id" value="{{ $item->id }}">
                                                @endif
                                                <div class="cart-qty-control">
                                                    <button type="button" class="cart-qty-btn cart-qty-minus" aria-label="تقليل">−</button>
                                                    <span class="cart-qty-value">{{ $currentQty }}</span>
                                                    <button type="button" class="cart-qty-btn cart-qty-plus" aria-label="زيادة">+</button>
                                                </div>
                                            </form>
                                        </td>
                                        <td class="cart-row-total" data-line-total="{{ $lineTotal }}">{{ number_format($lineTotal) }} د.ل</td>
                                        <td>
                                            @if($isGuest)
                                                <form action="{{ route('cart.removeItem') }}" method="POST" class="cart-remove-form" onsubmit="return confirm('حذف هذا المنتج من السلة؟');">
                                                    @csrf
                                                    <input type="hidden" name="product_id" value="{{ $item->product->id }}">
                                                    <button type="submit" class="btn btn-danger" style="padding: 8px 14px;"><i class="fas fa-trash-alt"></i> حذف</button>
                                                </form>
                                            @else
                                                <form action="{{ route('cart.remove', $item) }}" method="POST" class="cart-remove-form" onsubmit="return confirm('حذف هذا المنتج من السلة؟');">
                                                    @csrf
                                                    <button type="submit" class="btn btn-danger" style="padding: 8px 14px;"><i class="fas fa-trash-alt"></i> حذف</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- عرض البطاقات: للشاشات الصغيرة فقط --}}
                <div class="cart-mobile-list">
                    @foreach($items as $item)
                        @php
                            $product = $item->product;
                            $maxStock = (int) $product->stock;
                            $maxQty = ($maxStock > 0) ? $maxStock : 999;
                            $qty = min($item->quantity, $maxQty);
                            if ($qty < 1) { $qty = 1; }
                            $unitPrice = (float) $product->price;
                            $lineTotal = $unitPrice * $qty;
                        @endphp
                        <div class="cart-mobile-item cart-row">
                            <div class="cart-mobile-item-main">
                                @if($product->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($product->image))
                                    <div class="cart-mobile-item-img">
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                                    </div>
                                @else
                                    <div class="cart-mobile-item-img cart-mobile-item-img-placeholder">
                                        <i class="fas fa-image"></i>
                                    </div>
                                @endif
                                <div class="cart-mobile-item-info">
                                    <p class="cart-mobile-item-name">{{ $product->name }}</p>
                                    <p class="cart-mobile-item-store">{{ $product->store->name }}</p>
                                    <p class="cart-mobile-item-price">{{ number_format($product->price) }} د.ل <span class="cart-mobile-line">× <span class="cart-qty-value" data-qty="{{ $qty }}">{{ $qty }}</span> = <span class="cart-line-total" data-line-total="{{ $lineTotal }}">{{ number_format($lineTotal) }}</span> د.ل</span></p>
                                    <p class="cart-mobile-item-available">متاح: {{ $maxStock > 0 ? $maxStock : '—' }}</p>
                                </div>
                            </div>
                            <div class="cart-mobile-item-actions">
                                <form method="POST" action="{{ route('cart.updateQuantity') }}" class="cart-qty-form cart-qty-form-mobile" data-max-qty="{{ $maxQty }}">
                                    @csrf
                                    <input type="hidden" name="quantity" class="cart-qty-input" value="{{ $qty }}">
                                    @if($isGuest)
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    @else
                                        <input type="hidden" name="cart_item_id" value="{{ $item->id }}">
                                    @endif
                                    <div class="cart-qty-control cart-qty-control-mobile">
                                        <button type="button" class="cart-qty-btn cart-qty-minus" aria-label="تقليل">−</button>
                                        <span class="cart-qty-value">{{ $qty }}</span>
                                        <button type="button" class="cart-qty-btn cart-qty-plus" aria-label="زيادة">+</button>
                                    </div>
                                </form>
                                @if($isGuest)
                                    <form action="{{ route('cart.removeItem') }}" method="POST" class="cart-mobile-remove-form cart-remove-form" onsubmit="return confirm('حذف هذا المنتج من السلة؟');">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <button type="submit" class="btn btn-danger cart-mobile-btn-remove"><i class="fas fa-trash-alt"></i> حذف</button>
                                    </form>
                                @else
                                    <form action="{{ route('cart.remove', $item) }}" method="POST" class="cart-mobile-remove-form cart-remove-form" onsubmit="return confirm('حذف هذا المنتج من السلة؟');">
                                        @csrf
                                        <button type="submit" class="btn btn-danger cart-mobile-btn-remove"><i class="fas fa-trash-alt"></i> حذف</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="cart-footer">
                    <p class="cart-footer-total">المجموع: <span id="cart-footer-total">{{ number_format($items->sum(fn($i) => $i->product->price * $i->quantity)) }}</span> د.ل</p>
                    <a href="{{ route('checkout.index') }}" class="btn btn-primary cart-footer-btn"><i class="fas fa-check-circle"></i> إتمام الطلب — التوصيل إلى باب المنزل</a>
                </div>
            </div>
            @endif
        </div>
    </section>
    <style>
    .cart-qty-control { display: inline-flex; align-items: center; border: 1px solid var(--border-color, #e5e7eb); border-radius: 999px; overflow: hidden; background: var(--card-bg, #fff); box-shadow: 0 1px 2px rgba(0,0,0,0.04); }
    .cart-qty-btn { width: 36px; height: 36px; border: none; background: #f8fafc; color: #475569; cursor: pointer; font-size: 1.25rem; line-height: 1; display: flex; align-items: center; justify-content: center; transition: background 0.15s; }
    .cart-qty-btn:hover { background: #e2e8f0; color: #1e293b; }
    .cart-qty-btn:active { background: #cbd5e1; }
    .cart-qty-value { min-width: 2.25rem; padding: 0 0.5rem; font-weight: 600; font-size: 1rem; text-align: center; color: var(--text-color, #1f2937); }
    .cart-qty-control-mobile .cart-qty-btn { width: 42px; height: 42px; font-size: 1.35rem; }
    .cart-qty-control-mobile .cart-qty-value { min-width: 2.5rem; font-size: 1.05rem; }
    </style>
    <script>
    (function() {
        // تحديث الكمية عبر إرسال النموذج فعلياً — يُحفظ في السيرفر ثم إعادة تحميل الصفحة
        document.querySelectorAll('.cart-qty-form').forEach(function(form) {
            var input = form.querySelector('.cart-qty-input');
            var display = form.querySelector('.cart-qty-value');
            var maxQty = parseInt(form.getAttribute('data-max-qty'), 10) || 999;

            form.querySelectorAll('.cart-qty-minus').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    var v = parseInt(input.value, 10) || 0;
                    var newQty = Math.max(0, v - 1);
                    input.value = newQty;
                    if (display) display.textContent = newQty;
                    btn.disabled = true;
                    form.submit();
                });
            });
            form.querySelectorAll('.cart-qty-plus').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    var v = parseInt(input.value, 10) || 0;
                    if (v >= maxQty) return;
                    var newQty = v + 1;
                    input.value = newQty;
                    if (display) display.textContent = newQty;
                    btn.disabled = true;
                    form.submit();
                });
            });
        });
    })();
    </script>
@endsection
