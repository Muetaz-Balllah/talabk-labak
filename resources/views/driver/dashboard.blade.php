@extends('layouts.app')

@section('title', 'لوحة السائق - طلبك لبابك')

@push('styles')
<style>
/* طلبات السائق: جدول للشاشات الكبيرة، بطاقات للهواتف */
.driver-orders-table-wrap { display: block; }
.driver-orders-cards { display: none; }
@media (max-width: 768px) {
    .driver-orders-table-wrap { display: none !important; }
    .driver-orders-cards { display: block !important; }
}

.driver-orders-cards {
    padding: 0 0.5rem 1rem;
}
.driver-order-card {
    background: var(--card-bg, #fff);
    border: 1px solid var(--border-color, #e5e7eb);
    border-radius: 12px;
    margin-bottom: 1rem;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0,0,0,0.06);
}
.driver-order-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.85rem 1rem;
    background: var(--background-color, #f9fafb);
    border-bottom: 1px solid var(--border-color, #e5e7eb);
}
.driver-order-card-code {
    font-weight: 700;
    font-size: 1rem;
    color: var(--text-color, #1f2937);
}
.driver-order-card-status {
    font-size: 0.85rem;
    font-weight: 600;
    padding: 0.25rem 0.6rem;
    border-radius: 9999px;
    background: var(--primary-color, #2563eb);
    color: #fff;
}
.driver-order-card-body {
    padding: 1rem;
}
.driver-order-card-row {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: flex-start;
    gap: 0.35rem;
    margin-bottom: 0.65rem;
    font-size: 0.9rem;
}
.driver-order-card-row:last-child { margin-bottom: 0; }
.driver-order-card-label {
    color: var(--text-secondary, #6b7280);
    flex-shrink: 0;
    font-size: 0.85rem;
}
.driver-order-card-value {
    text-align: left;
    word-break: break-word;
    max-width: 70%;
}
.driver-order-card-link {
    color: var(--primary-color);
    text-decoration: none;
    font-weight: 500;
}
.driver-order-card-link:active { opacity: 0.8; }
.driver-order-card-map {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
}
.driver-order-card-total {
    margin-top: 0.75rem;
    padding-top: 0.75rem;
    border-top: 1px solid var(--border-color, #e5e7eb);
    font-weight: 700;
    font-size: 1rem;
}
.driver-order-card-actions {
    padding: 0 1rem 1rem;
}
.driver-order-card-form {
    width: 100%;
}
.driver-order-card-select-label {
    display: block;
    font-size: 0.85rem;
    color: var(--text-secondary);
    margin-bottom: 0.35rem;
}
.driver-order-card-select {
    width: 100%;
    padding: 0.65rem 0.75rem;
    border: 1px solid var(--border-color, #e5e7eb);
    border-radius: 10px;
    font-size: 1rem;
    background: #fff;
    -webkit-appearance: none;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%236b7280' viewBox='0 0 16 16'%3E%3Cpath d='M8 11L3 6h10l-5 5z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: left 0.75rem center;
    padding-left: 2rem;
}
</style>
@endpush

@section('content')
    <section class="page-section">
        <div class="container">
            @include('layouts.partials.dashboard-nav', ['type' => 'driver'])

            <div class="section-header">
                <h1 class="section-title">لوحة السائق</h1>
                <p class="section-subtitle">مرحباً، {{ $driver->name }}</p>
            </div>

            <div class="progress-card" style="margin-bottom: 1.5rem;">
                <div class="card-header">
                    <h2 class="card-title">بياناتي</h2>
                    <p class="card-subtitle">معلومات الحساب والإحصائيات</p>
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 1rem;">
                    <div style="padding: 1rem; background: var(--background-color); border-radius: 12px;">
                        <p style="color: var(--text-secondary); font-size: 0.9rem; margin: 0;">الاسم</p>
                        <p style="font-weight: 700; margin: 0.25rem 0 0;">{{ $driver->name }}</p>
                    </div>
                    <div style="padding: 1rem; background: var(--background-color); border-radius: 12px;">
                        <p style="color: var(--text-secondary); font-size: 0.9rem; margin: 0;">اسم المستخدم</p>
                        <p style="font-weight: 700; margin: 0.25rem 0 0;">{{ $driver->username }}</p>
                    </div>
                    <div style="padding: 1rem; background: var(--background-color); border-radius: 12px;">
                        <p style="color: var(--text-secondary); font-size: 0.9rem; margin: 0;">الرصيد</p>
                        <p style="font-size: 1.25rem; font-weight: 700; margin: 0.25rem 0 0; color: var(--primary-color);">{{ number_format($driver->balance) }} د.ل</p>
                    </div>
                    <div style="padding: 1rem; background: var(--background-color); border-radius: 12px;">
                        <p style="color: var(--text-secondary); font-size: 0.9rem; margin: 0;">إجمالي التوصيلات</p>
                        <p style="font-size: 1.25rem; font-weight: 700; margin: 0.25rem 0 0; color: var(--secondary-color);">{{ $driver->total_deliveries }}</p>
                    </div>
                    <div style="padding: 1rem; background: var(--background-color); border-radius: 12px; grid-column: span 1;">
                        <p style="color: var(--text-secondary); font-size: 0.9rem; margin: 0;">حالتي</p>
                        <form action="{{ route('driver.toggle-availability') }}" method="POST" style="margin-top: 0.5rem;">
                            @csrf
                            <button type="submit" class="driver-self-availability-switch {{ $driver->is_available ? 'is-available' : 'is-unavailable' }}" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.4rem 0.75rem; border: 1px solid #d1d5db; border-radius: 9999px; cursor: pointer; font-size: 0.9rem; font-weight: 600; transition: background 0.2s, border-color 0.2s; {{ $driver->is_available ? 'background: #d1fae5; border-color: #10b981; color: #065f46;' : 'background: #fee2e2; border-color: #ef4444; color: #991b1b;' }}">
                                <span style="width: 0.65rem; height: 0.65rem; border-radius: 50%; background: currentColor; opacity: 0.9;"></span>
                                {{ $driver->is_available ? 'متاح' : 'غير متاح' }}
                            </button>
                        </form>
                        <p style="font-size: 0.75rem; color: var(--text-secondary); margin: 0.35rem 0 0;">انقر لتغيير إمكانية تعيينك لطلبات جديدة</p>
                    </div>
                </div>
            </div>

            <div class="progress-card" style="overflow: hidden;">
                <div class="card-header">
                    <h2 class="card-title">طلبات التوصيل المكلّف بها</h2>
                    <p class="card-subtitle">الطلبات المسندة إليك — تحديث الحالة من القائمة</p>
                </div>
                <div id="driver-orders-container">
                @if(session('success'))
                    <div style="padding: 1rem; margin: 0 1rem 1rem; background: #d1fae5; color: #065f46; border-radius: 12px;">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div style="padding: 1rem; margin: 0 1rem 1rem; background: #fee2e2; color: #991b1b; border-radius: 12px;">{{ session('error') }}</div>
                @endif
                @if($orders->isEmpty())
                    <div style="padding: 2rem; text-align: center;">
                        <p class="section-subtitle" style="margin: 0;">لا توجد طلبات مكلّف بها حالياً.</p>
                    </div>
                @else
                    @php
                        $statusLabels = [
                            'pending' => 'قيد الانتظار',
                            'confirmed' => 'جاهز للتوصيل',
                            'shipped' => 'في الطريق',
                            'delivered' => 'تم التسليم',
                            'cancelled' => 'ملغي',
                        ];
                    @endphp

                    {{-- الجدول: للشاشات المتوسطة والكبيرة فقط --}}
                    <div class="driver-orders-table-wrap">
                        <div class="table-scroll-wrap delivery-table-wrapper" style="box-shadow: none; border: none;">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>رمز الطلب</th>
                                        <th>العميل</th>
                                        <th>هاتف المستلم</th>
                                        <th>عنوان التوصيل / الخريطة</th>
                                        <th>المدينة</th>
                                        <th>ملاحظات</th>
                                        <th>المبلغ</th>
                                        <th>الحالة</th>
                                        <th>تحديث الحالة</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($orders as $order)
                                        @php
                                            $currentLabel = $statusLabels[$order->status] ?? $order->status;
                                            $nextOptions = \App\Http\Controllers\Driver\OrderController::nextStatusOptions($order->status);
                                        @endphp
                                        <tr>
                                            <td><strong>{{ $order->order_code ?? $order->id }}</strong></td>
                                            <td>{{ $order->customerName() }}</td>
                                            <td>
                                                @if($order->deliveryPhone() !== '—')
                                                    <a href="tel:{{ $order->deliveryPhone() }}" style="color: var(--primary-color);">{{ $order->deliveryPhone() }}</a>
                                                @else — @endif
                                            </td>
                                            <td>
                                                @if($order->location_map_url)
                                                    <a href="{{ $order->location_map_url }}" target="_blank" rel="noopener noreferrer" style="color: var(--primary-color); font-weight: 600; display: inline-flex; align-items: center; gap: 0.25rem;">
                                                        <i class="fas fa-map-marker-alt"></i>
                                                        {{ Str::limit($order->deliveryAddress(), 30) }} — فتح على الخريطة
                                                    </a>
                                                @else
                                                    {{ Str::limit($order->deliveryAddress(), 40) }}
                                                @endif
                                            </td>
                                            <td>{{ $order->delivery_city ?? '—' }}</td>
                                            <td>{{ Str::limit($order->guest_notes ?? '—', 20) }}</td>
                                            <td>{{ number_format($order->total) }} د.ل</td>
                                            <td><strong>{{ $currentLabel }}</strong></td>
                                            <td>
                                                @if(!empty($nextOptions))
                                                    <form action="{{ route('driver.orders.update-status', $order) }}" method="POST" style="display: inline;">
                                                        @csrf
                                                        <select name="status" onchange="if(this.value) this.form.submit()" style="padding: 0.35rem 0.5rem; border-radius: 8px; border: 1px solid #d1d5db; min-width: 140px;">
                                                            <option value="">— اختر الحالة —</option>
                                                            @foreach($nextOptions as $value => $label)
                                                                <option value="{{ $value }}">{{ $label }}</option>
                                                            @endforeach
                                                        </select>
                                                    </form>
                                                @else
                                                    <span style="color: var(--text-secondary);">—</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- البطاقات: للهواتف فقط --}}
                    <div class="driver-orders-cards">
                        @foreach($orders as $order)
                            @php
                                $currentLabel = $statusLabels[$order->status] ?? $order->status;
                                $nextOptions = \App\Http\Controllers\Driver\OrderController::nextStatusOptions($order->status);
                            @endphp
                            <div class="driver-order-card">
                                <div class="driver-order-card-header">
                                    <span class="driver-order-card-code">طلب #{{ $order->order_code ?? $order->id }}</span>
                                    <span class="driver-order-card-status">{{ $currentLabel }}</span>
                                </div>
                                <div class="driver-order-card-body">
                                    <div class="driver-order-card-row">
                                        <span class="driver-order-card-label">العميل</span>
                                        <span class="driver-order-card-value">{{ $order->customerName() }}</span>
                                    </div>
                                    <div class="driver-order-card-row">
                                        <span class="driver-order-card-label">هاتف المستلم</span>
                                        <span class="driver-order-card-value">
                                            @if($order->deliveryPhone() !== '—')
                                                <a href="tel:{{ $order->deliveryPhone() }}" class="driver-order-card-link">{{ $order->deliveryPhone() }}</a>
                                            @else — @endif
                                        </span>
                                    </div>
                                    <div class="driver-order-card-row">
                                        <span class="driver-order-card-label">العنوان</span>
                                        <span class="driver-order-card-value">
                                            @if($order->location_map_url)
                                                <a href="{{ $order->location_map_url }}" target="_blank" rel="noopener noreferrer" class="driver-order-card-link driver-order-card-map">
                                                    <i class="fas fa-map-marker-alt"></i> {{ Str::limit($order->deliveryAddress(), 35) }} — فتح الخريطة
                                                </a>
                                            @else
                                                {{ $order->deliveryAddress() ? Str::limit($order->deliveryAddress(), 50) : '—' }}
                                            @endif
                                        </span>
                                    </div>
                                    @if($order->delivery_city)
                                    <div class="driver-order-card-row">
                                        <span class="driver-order-card-label">المدينة</span>
                                        <span class="driver-order-card-value">{{ $order->delivery_city }}</span>
                                    </div>
                                    @endif
                                    @if($order->guest_notes)
                                    <div class="driver-order-card-row">
                                        <span class="driver-order-card-label">ملاحظات</span>
                                        <span class="driver-order-card-value">{{ Str::limit($order->guest_notes, 40) }}</span>
                                    </div>
                                    @endif
                                    <div class="driver-order-card-row driver-order-card-total">
                                        <span class="driver-order-card-label">المبلغ</span>
                                        <span class="driver-order-card-value">{{ number_format($order->total) }} د.ل</span>
                                    </div>
                                </div>
                                @if(!empty($nextOptions))
                                <div class="driver-order-card-actions">
                                    <form action="{{ route('driver.orders.update-status', $order) }}" method="POST" class="driver-order-card-form">
                                        @csrf
                                        <label class="driver-order-card-select-label">تحديث الحالة</label>
                                        <select name="status" onchange="if(this.value) this.form.submit()" class="driver-order-card-select">
                                            <option value="">— اختر الحالة —</option>
                                            @foreach($nextOptions as $value => $label)
                                                <option value="{{ $value }}">{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </div>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    @if($orders->hasPages())
                        <div style="padding: 1rem;">{{ $orders->links() }}</div>
                    @endif
                @endif
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
(function() {
    var pollInterval = 45000;
    var lastCount = null;
    var ordersCountUrl = '{{ route("driver.notifications.orders-count") }}';
    var soundUrl = '{{ asset("sounds/notfication_sound_driver.mp3") }}';
    var dashboardUrl = '{{ route("driver.dashboard") }}';

    function playNewOrderSound() {
        try {
            var audio = new Audio(soundUrl);
            audio.volume = 0.6;
            audio.play().catch(function() { playFallbackBeep(); });
        } catch (e) { playFallbackBeep(); }
        function playFallbackBeep() {
            try {
                var C = window.AudioContext || window.webkitAudioContext;
                if (!C) return;
                var ctx = new C();
                var g = ctx.createGain();
                g.gain.value = 0.15;
                g.connect(ctx.destination);
                var o = ctx.createOscillator();
                o.type = 'sine';
                o.frequency.value = 880;
                o.connect(g);
                o.start(ctx.currentTime);
                o.stop(ctx.currentTime + 0.1);
            } catch (e2) {}
        }
    }

    function showNewOrderToast() {
        var style = 'position:fixed;top:16px;left:50%;transform:translateX(-50%) translateY(-24px);z-index:10003;display:flex;align-items:center;gap:12px;padding:14px 20px;background:#fff;border-radius:12px;box-shadow:0 4px 20px rgba(0,0,0,0.15);border-right:4px solid #2563eb;opacity:0;transition:opacity 0.3s ease, transform 0.3s ease;max-width:90%;font-family:Cairo,sans-serif;';
        var el = document.createElement('div');
        el.setAttribute('role', 'alert');
        el.style.cssText = style;
        el.innerHTML = '<span style="font-size:1.5rem;">🔔</span><div><strong style="display:block;color:#1e40af;">طلب جديد مسند إليك</strong><p style="margin:4px 0 0;font-size:0.9rem;color:#6b7280;">تم تحديث قائمة الطلبات.</p></div>';
        document.body.appendChild(el);
        requestAnimationFrame(function() {
            el.style.transform = 'translateX(-50%) translateY(0)';
            el.style.opacity = '1';
        });
        setTimeout(function() {
            el.style.opacity = '0';
            el.style.transform = 'translateX(-50%) translateY(-10px)';
            setTimeout(function() { if (el.parentNode) el.parentNode.removeChild(el); }, 300);
        }, 4000);
    }

    function showBrowserNotification() {
        if (!window.Notification) return;
        if (Notification.permission === 'granted') {
            try {
                new Notification('طلبك لبابك', { body: 'تم تعيين طلب توصيل جديد إليك — تم تحديث القائمة.' });
            } catch (e) {}
        } else if (Notification.permission !== 'denied') {
            Notification.requestPermission();
        }
    }

    function requestNotificationPermission() {
        if (!window.Notification || Notification.permission !== 'default') return;
        Notification.requestPermission();
    }

    function refreshOrdersSection() {
        var container = document.getElementById('driver-orders-container');
        if (!container) return;
        fetch(dashboardUrl, { credentials: 'same-origin', headers: { 'Accept': 'text/html', 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function(r) { return r.text(); })
            .then(function(html) {
                var parser = new DOMParser();
                var doc = parser.parseFromString(html, 'text/html');
                var newBlock = doc.getElementById('driver-orders-container');
                if (newBlock && container) {
                    container.innerHTML = newBlock.innerHTML;
                }
            })
            .catch(function() {});
    }

    function onNewOrder() {
        playNewOrderSound();
        showNewOrderToast();
        showBrowserNotification();
        refreshOrdersSection();
    }

    function check() {
        fetch(ordersCountUrl, { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                var c = data.count != null ? data.count : 0;
                if (lastCount != null && c > lastCount) onNewOrder();
                lastCount = c;
            })
            .catch(function() {});
    }

    function showPermissionHint() {
        if (!window.Notification || Notification.permission !== 'default') return;
        if (sessionStorage.getItem('driver-notification-hint-shown')) return;
        var style = 'position:fixed;bottom:16px;left:50%;transform:translateX(-50%);z-index:10002;display:flex;align-items:center;gap:10px;padding:12px 16px;background:#fff;border-radius:12px;box-shadow:0 4px 16px rgba(0,0,0,0.12);border:1px solid #e5e7eb;max-width:96%;font-family:Cairo,sans-serif;';
        var el = document.createElement('div');
        el.style.cssText = style;
        el.innerHTML = '<span style="font-size:1.2rem;">🔔</span><div><strong style="font-size:0.9rem;">إشعارات الطلبات</strong><p style="margin:2px 0 0;font-size:0.8rem;color:#6b7280;">لتفعيل تنبيهات المتصفح عند تعيين طلب جديد لك</p></div><button type="button" style="padding:8px 14px;background:#2563eb;color:#fff;border:none;border-radius:8px;cursor:pointer;font-size:0.85rem;">تفعيل</button>';
        var btn = el.querySelector('button');
        btn.addEventListener('click', function() {
            Notification.requestPermission();
            sessionStorage.setItem('driver-notification-hint-shown', '1');
            el.remove();
        });
        document.body.appendChild(el);
    }

    if (ordersCountUrl) {
        check();
        setInterval(check, pollInterval);
        setTimeout(function() {
            requestNotificationPermission();
            showPermissionHint();
        }, 2000);
    }
})();
</script>
@endpush
