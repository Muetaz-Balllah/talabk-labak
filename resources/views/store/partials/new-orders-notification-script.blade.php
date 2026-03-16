<script>
(function() {
    var pollInterval = 45000;
    var lastCount = null;
    var ordersCountUrl = '{{ route("store.notifications.orders-count") }}';
    var soundUrl = '{{ asset("sounds/notfication_sound_store.mp3") }}';
    var ordersPageUrl = '{{ route("store.orders.index") }}';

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
        var style = 'position:fixed;top:16px;left:50%;transform:translateX(-50%) translateY(-24px);z-index:10003;display:flex;align-items:center;gap:12px;padding:14px 20px;background:#fff;border-radius:12px;box-shadow:0 4px 20px rgba(0,0,0,0.15);border-right:4px solid #10b981;opacity:0;transition:opacity 0.3s ease, transform 0.3s ease;max-width:90%;font-family:Cairo,sans-serif;';
        var el = document.createElement('div');
        el.setAttribute('role', 'alert');
        el.style.cssText = style;
        el.innerHTML = '<span style="font-size:1.5rem;">🔔</span><div><strong style="display:block;color:#065f46;">طلب جديد</strong><p style="margin:4px 0 0;font-size:0.9rem;color:#6b7280;">تم تحديث قائمة الطلبات.</p></div>';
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
                new Notification('طلبك لبابك', { body: 'لديك طلب جديد — تم تحديث القائمة.' });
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
        var container = document.getElementById('store-orders-refresh');
        if (!container) return;
        fetch(ordersPageUrl, { credentials: 'same-origin', headers: { 'Accept': 'text/html', 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function(r) { return r.text(); })
            .then(function(html) {
                var parser = new DOMParser();
                var doc = parser.parseFromString(html, 'text/html');
                var newBlock = doc.getElementById('store-orders-refresh');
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
        if (sessionStorage.getItem('store-notification-hint-shown')) return;
        var style = 'position:fixed;bottom:16px;left:50%;transform:translateX(-50%);z-index:10002;display:flex;align-items:center;gap:10px;padding:12px 16px;background:#fff;border-radius:12px;box-shadow:0 4px 16px rgba(0,0,0,0.12);border:1px solid #e5e7eb;max-width:96%;font-family:Cairo,sans-serif;';
        var el = document.createElement('div');
        el.style.cssText = style;
        el.innerHTML = '<span style="font-size:1.2rem;">🔔</span><div><strong style="font-size:0.9rem;">إشعارات الطلبات</strong><p style="margin:2px 0 0;font-size:0.8rem;color:#6b7280;">لتفعيل تنبيهات المتصفح عند طلب جديد</p></div><button type="button" style="padding:8px 14px;background:#10b981;color:#fff;border:none;border-radius:8px;cursor:pointer;font-size:0.85rem;">تفعيل</button>';
        var btn = el.querySelector('button');
        btn.addEventListener('click', function() {
            Notification.requestPermission();
            sessionStorage.setItem('store-notification-hint-shown', '1');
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
