<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'طلبك لبابك - خدمة توصيل متكاملة')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        .toast-holder { position: fixed; top: 0; left: 0; right: 0; z-index: 10002; display: flex; justify-content: center; padding: 12px; pointer-events: none; }
        .toast-msg { display: flex; align-items: center; gap: 0.5rem; padding: 0.875rem 1.25rem; border-radius: 12px; box-shadow: var(--shadow-heavy); font-size: 0.95rem; max-width: 90%; opacity: 0; transform: translateY(-20px); transition: opacity 0.3s ease, transform 0.3s ease; }
        .toast-msg.toast-show { opacity: 1; transform: translateY(0); }
        .toast-msg.toast-hide { opacity: 0; transform: translateY(-10px); }
        .toast-msg.toast-success { background: var(--card-bg); border-right: 4px solid var(--success-color); color: var(--text-primary); }
        .toast-msg.toast-success i { color: var(--success-color); }
        .toast-msg.toast-error { background: var(--card-bg); border-right: 4px solid var(--danger-color); color: var(--text-primary); }
        .toast-msg.toast-error i { color: var(--danger-color); }
    </style>
    @stack('styles')
</head>
<body>
    <div id="toastContainer" class="toast-holder" aria-live="polite">
        @if(session('success'))
            <div id="flashNotification" class="toast-msg toast-success toast-show" data-toast-auto>
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div id="flashNotification" class="toast-msg toast-error toast-show" data-toast-auto>
                <i class="fas fa-exclamation-circle"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif
    </div>
    <div id="sidebar" class="sidebar">
        <div class="sidebar-header">
            <h2>القائمة</h2>
            <button type="button" class="close-btn" onclick="closeSidebar()">&times;</button>
        </div>
        <nav class="sidebar-nav">
            <a href="{{ route('home') }}" class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
                <span class="icon">🏠</span>
                الصفحة الرئيسية
            </a>
            <a href="{{ route('explore') }}" class="nav-item {{ request()->routeIs('explore') ? 'active' : '' }}">
                <span class="icon">🏪</span>
                المتاجر
            </a>
            <a href="{{ route('cart.index') }}" class="nav-item {{ request()->routeIs('cart.*') ? 'active' : '' }}">
                <span class="icon">🛒</span>
                سلة المشتريات
            </a>
            @auth
                @if(auth()->user()->isAdminOrSuper())
                    <a href="{{ route('home') }}" class="nav-item"><span class="icon">🏠</span> الرئيسية</a>
                    <a href="{{ route('my.logout') }}" class="nav-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <span class="icon">🚪</span>
                        تسجيل الخروج
                    </a>
                    <form id="logout-form" action="{{ route('my.logout') }}" method="POST" style="display: none;">@csrf</form>
                @elseif(auth()->user()->isStoreOwner())
                    <a href="{{ route('store.dashboard') }}" class="nav-item {{ request()->routeIs('store.*') ? 'active' : '' }}">
                        <span class="icon">🏬</span>
                        لوحة المتجر
                    </a>
                    <a href="{{ route('my.logout') }}" class="nav-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <span class="icon">🚪</span>
                        تسجيل الخروج
                    </a>
                    <form id="logout-form" action="{{ route('my.logout') }}" method="POST" style="display: none;">@csrf</form>
                @elseif(auth()->user()->isCustomer())
                    <a href="{{ route('customer.dashboard') }}" class="nav-item {{ request()->routeIs('customer.*') ? 'active' : '' }}">
                        <span class="icon">👤</span>
                        لوحة الزبون (حسابي)
                    </a>
                    <a href="{{ route('customer.orders.index') }}" class="nav-item {{ request()->routeIs('customer.orders.*') ? 'active' : '' }}">
                        <span class="icon">📋</span>
                        طلباتي
                    </a>
                    <a href="{{ route('my.logout') }}" class="nav-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <span class="icon">🚪</span>
                        تسجيل الخروج
                    </a>
                    <form id="logout-form" action="{{ route('my.logout') }}" method="POST" style="display: none;">@csrf</form>
                @else
                    <a href="{{ route('account') }}" class="nav-item {{ request()->routeIs('account') ? 'active' : '' }}">
                        <span class="icon">👤</span>
                        حسابي
                    </a>
                    <a href="{{ route('orders.index') }}" class="nav-item {{ request()->routeIs('orders.*') ? 'active' : '' }}">
                        <span class="icon">📋</span>
                        طلباتي
                    </a>
                    <a href="{{ route('my.logout') }}" class="nav-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <span class="icon">🚪</span>
                        تسجيل الخروج
                    </a>
                    <form id="logout-form" action="{{ route('my.logout') }}" method="POST" style="display: none;">@csrf</form>
                @endif
            @elseif(session('driver_id'))
                <a href="{{ route('driver.dashboard') }}" class="nav-item {{ request()->routeIs('driver.*') ? 'active' : '' }}">
                    <span class="icon">🏍️</span>
                    لوحة السائق (حسابي)
                </a>
                <a href="{{ route('my.logout') }}" class="nav-item" onclick="event.preventDefault(); document.getElementById('driver-logout-form').submit();">
                    <span class="icon">🚪</span>
                    تسجيل الخروج
                </a>
                <form id="driver-logout-form" action="{{ route('my.logout') }}" method="POST" style="display: none;">@csrf</form>
            @else
                <a href="{{ route('my') }}" class="nav-item {{ request()->routeIs('my') ? 'active' : '' }}">
                    <span class="icon">🔐</span>
                    حسابي (تسجيل دخول / إنشاء حساب)
                </a>
            @endauth
        </nav>
    </div>

    <div id="overlay" class="overlay" onclick="closeSidebar()"></div>

    <header class="header">
        <button type="button" class="hamburger-btn" onclick="openSidebar()" aria-label="فتح القائمة">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <h1 class="site-title">طلبك لبابك</h1>
        <a href="{{ route('cart.index') }}" class="cart-icon-header" aria-label="سلة المشتريات" style="text-decoration: none; color: inherit;">
            <i class="fas fa-shopping-cart"></i>
            <span class="cart-badge" id="cartBadge">{{ $cartCount ?? 0 }}</span>
        </a>
    </header>

    <main class="main-content">
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-social">
                <span class="footer-social-label">تواصل معنا</span>
                <div class="footer-social-icons">
                    <a href="https://wa.me/message/DUOVZ7S5PQB5J1" target="_blank" rel="noopener" class="footer-social-icon" title="واتساب" aria-label="واتساب"><img src="{{ asset('images/whatsapp.svg') }}" alt="" class="footer-social-img"></a>
                    <a href="https://www.facebook.com/share/1Cxqkb6hG2/?mibextid=wwXIfre" target="_blank" rel="noopener" class="footer-social-icon" title="فيسبوك" aria-label="فيسبوك"><img src="{{ asset('images/facebook.svg') }}" alt="" class="footer-social-img"></a>
                    <a href="https://www.instagram.com/talabak_li_babak?igsh=MWVhc2tpc3czMTJ0bg%3D%3D&utm_source=qr" target="_blank" rel="noopener" class="footer-social-icon" title="انستقرام" aria-label="انستقرام"><img src="{{ asset('images/instagram.svg') }}" alt="" class="footer-social-img"></a>
                </div>
            </div>
            <p>&copy; {{ date('Y') }} طلبك لبابك - جميع الحقوق محفوظة</p>
        </div>
    </footer>

    <script>
        function openSidebar() {
            document.getElementById('sidebar').classList.add('active');
            document.getElementById('overlay').classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        function closeSidebar() {
            document.getElementById('sidebar').classList.remove('active');
            document.getElementById('overlay').classList.remove('active');
            document.body.style.overflow = '';
        }
        document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closeSidebar(); });

        function showToast(message, type) {
            type = type || 'success';
            var container = document.getElementById('toastContainer');
            if (!container) return;
            var el = document.createElement('div');
            el.className = 'toast-msg toast-' + type;
            el.innerHTML = '<i class="fas fa-' + (type === 'success' ? 'check-circle' : 'exclamation-circle') + '"></i><span>' + (message || '') + '</span>';
            container.appendChild(el);
            requestAnimationFrame(function() { el.classList.add('toast-show'); });
            setTimeout(function() {
                el.classList.remove('toast-show');
                el.classList.add('toast-hide');
                setTimeout(function() { if (el.parentNode) el.parentNode.removeChild(el); }, 320);
            }, 3000);
        }

        (function runAutoToasts() {
            var list = document.querySelectorAll('#toastContainer [data-toast-auto]');
            for (var i = 0; i < list.length; i++) {
                (function(el) {
                    setTimeout(function() {
                        el.classList.remove('toast-show');
                        el.classList.add('toast-hide');
                        setTimeout(function() { if (el.parentNode) el.parentNode.removeChild(el); }, 320);
                    }, 3000);
                })(list[i]);
            }
        })();

        document.addEventListener('submit', function(e) {
            var form = e.target;
            if (form && form.getAttribute('data-ajax-add') !== null && form.method === 'post' && form.action) {
                e.preventDefault();
                var btn = form.querySelector('button[type="submit"]');
                if (btn) btn.disabled = true;
                var productId = (form.querySelector('input[name="product_id"]') || {}).value;
                var quantity = parseInt((form.querySelector('input[name="quantity"]') || {}).value, 10) || 1;
                var card = form.closest('.product-card');
                var fd = new FormData(form);
                var token = document.querySelector('meta[name="csrf-token"]');
                if (token) fd.append('_token', token.getAttribute('content'));
                fetch(form.action, {
                    method: 'POST',
                    body: fd,
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                }).then(function(r) { return r.json().then(function(d) { return { ok: r.ok, data: d }; }); })
                .then(function(r) {
                    if (btn) btn.disabled = false;
                    var badge = document.getElementById('cartBadge');
                    if (badge && r.data.cart_count !== undefined) badge.textContent = r.data.cart_count;
                    if (r.ok && card && card.getAttribute('data-food-service') !== '1') {
                        var stockEl = card.querySelector('.product-stock');
                        var current = parseInt(card.getAttribute('data-stock'), 10) || 0;
                        var next = Math.max(0, current - quantity);
                        card.setAttribute('data-stock', next);
                        if (stockEl) stockEl.textContent = 'المتاح: ' + next;
                        if (next <= 0) {
                            var wrap = form.parentNode;
                            var span = document.createElement('span');
                            span.className = 'add-to-cart-btn';
                            span.style.cssText = 'opacity:0.6;cursor:not-allowed;';
                            span.innerHTML = '<i class="fas fa-times"></i> نفد';
                            wrap.replaceChild(span, form);
                        }
                    }
                    var msg = r.data.message || (r.ok ? 'تمت الإضافة إلى السلة.' : 'حدث خطأ.');
                    showToast(msg, r.ok ? 'success' : 'error');
                }).catch(function() {
                    if (btn) btn.disabled = false;
                    showToast('حدث خطأ في الاتصال.', 'error');
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
