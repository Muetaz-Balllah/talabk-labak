@extends('layouts.app')

@section('title', 'إتمام الطلب - طلبك لبابك')

@section('content')
    <section class="page-section checkout-page">
        <div class="container checkout-container">
            <div class="section-header">
                <h1 class="section-title">إتمام الطلب</h1>
                <p class="section-subtitle">التوصيل إلى باب منزلك — رقم الهاتف وموقعك على الخريطة</p>
            </div>

            <div class="checkout-card">
                @if($isGuest)
                    <p class="checkout-guest-hint">لا تحتاج إلى حساب — أدخل بياناتك للتوصيل فقط.</p>
                @endif

                <form action="{{ route('checkout.store') }}" method="POST" id="checkoutForm" class="checkout-form">
                    @csrf

                    {{-- ملخص الطلب (الكميات من السلة — عدّل الكميات من صفحة السلة) --}}
                    <div class="checkout-summary-box">
                        <p class="checkout-summary-title">ملخص الطلب</p>
                        <ul class="checkout-summary-list">
                            @foreach($items as $item)
                                @php $product = $item->product; $qty = (int) $item->quantity; @endphp
                                <li>{{ $product->name }} × {{ $qty }} — {{ number_format($product->price * $qty) }} د.ل</li>
                            @endforeach
                        </ul>
                        <p class="checkout-summary-subtotal">السعر النهائي للمنتجات: {{ number_format($subtotal) }} د.ل</p>
                        <p class="checkout-summary-note">السعر النهائي + مصاريف التوصيل</p>
                    </div>

                    <div class="checkout-form-block">
                        @if($isGuest)
                            <div class="form-group">
                                <label class="form-label">الاسم الكامل</label>
                                <input type="text" name="guest_name" value="{{ old('guest_name') }}" required class="form-control" placeholder="اسم المستلم">
                                @error('guest_name') <p class="field-error">{{ $message }}</p> @enderror
                            </div>
                        @endif
                        <div class="form-group">
                            <label class="form-label">رقم الهاتف (ليبيا: 09...)</label>
                            @if($isGuest)
                                <input type="text" name="guest_phone" value="{{ old('guest_phone') }}" required class="form-control" placeholder="0912345678" maxlength="10">
                                @error('guest_phone') <p class="field-error">{{ $message }}</p> @enderror
                            @else
                                <input type="text" name="delivery_phone" value="{{ old('delivery_phone', auth()->user()->phone) }}" required class="form-control" placeholder="0912345678" maxlength="10">
                                @error('delivery_phone') <p class="field-error">{{ $message }}</p> @enderror
                            @endif
                        </div>
                    </div>

                    <div class="checkout-form-block">
                        <label class="form-label">الموقع على الخريطة / العنوان</label>
                        <div class="checkout-location-actions">
                            <button type="button" id="btnCurrentLocation" class="btn btn-primary checkout-btn-location"><i class="fas fa-location-crosshairs"></i> تحديد الموقع الحالي</button>
                        </div>
                        @if($isGuest)
                            <textarea name="guest_address" id="checkout-address" required class="form-control checkout-address-input" rows="2" placeholder="اضغط «تحديد الموقع الحالي» أو اكتب العنوان">{{ old('guest_address') }}</textarea>
                            @error('guest_address') <p class="field-error">{{ $message }}</p> @enderror
                        @else
                            <textarea name="delivery_address" id="checkout-address" required class="form-control checkout-address-input" rows="2" placeholder="اضغط «تحديد الموقع الحالي» أو اكتب العنوان">{{ old('delivery_address', auth()->user()->default_address) }}</textarea>
                            @error('delivery_address') <p class="field-error">{{ $message }}</p> @enderror
                        @endif
                        <input type="hidden" name="location_map_url" id="location_map_url" value="{{ old('location_map_url') }}">
                    </div>

                    <div id="checkoutMapWrap" class="checkout-map-wrap">
                        <div id="checkoutMap" class="checkout-map"></div>
                    </div>

                    <div class="checkout-form-block">
                        <label class="form-label">ملاحظات (اختياري)</label>
                        @if($isGuest)
                            <textarea name="guest_notes" class="form-control" rows="2" placeholder="ملاحظات للتوصيل أو للطلب">{{ old('guest_notes') }}</textarea>
                            @error('guest_notes') <p class="field-error">{{ $message }}</p> @enderror
                        @else
                            <textarea name="delivery_notes" class="form-control" rows="2" placeholder="ملاحظات للتوصيل أو للطلب">{{ old('delivery_notes') }}</textarea>
                            @error('delivery_notes') <p class="field-error">{{ $message }}</p> @enderror
                        @endif
                    </div>

                    <p class="checkout-payment-note"><i class="fas fa-info-circle"></i> الدفع عند الاستلام بالدينار الليبي فقط.</p>
                    <button type="submit" class="submit-btn checkout-submit"><i class="fas fa-check"></i> تأكيد الطلب</button>
                </form>
            </div>
        </div>
    </section>

    @push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
    @endpush
    @push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script>
    (function() {
        var mapEl = document.getElementById('checkoutMap');
        var addressEl = document.getElementById('checkout-address');
        var btnCurrent = document.getElementById('btnCurrentLocation');
        if (!mapEl || !addressEl) return;

        var map = L.map('checkoutMap').setView([32.8872, 13.1913], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap' }).addTo(map);
        var marker = null;
        var locationUrlInput = document.getElementById('location_map_url');

        function setMarker(lat, lng) {
            if (marker) map.removeLayer(marker);
            marker = L.marker([lat, lng]).addTo(map);
            map.setView([lat, lng], 16);
            if (locationUrlInput) {
                locationUrlInput.value = 'https://www.google.com/maps?q=' + lat + ',' + lng;
            }
        }
        function setAddressFromCoords(lat, lng) {
            fetch('https://nominatim.openstreetmap.org/reverse?format=json&lat=' + lat + '&lon=' + lng + '&zoom=18&addressdetails=1', {
                headers: { 'Accept-Language': 'ar' }
            }).then(function(r) { return r.json(); }).then(function(data) {
                var addr = data.display_name || (lat + ', ' + lng);
                addressEl.value = addr;
            }).catch(function() {
                addressEl.value = lat + ', ' + lng;
            });
        }

        map.on('click', function(e) {
            setMarker(e.latlng.lat, e.latlng.lng);
            setAddressFromCoords(e.latlng.lat, e.latlng.lng);
        });

        btnCurrent.addEventListener('click', function() {
            btnCurrent.disabled = true;
            if (!navigator.geolocation) {
                addressEl.placeholder = 'المتصفح لا يدعم الموقع. أدخل العنوان يدوياً.';
                btnCurrent.disabled = false;
                return;
            }
            navigator.geolocation.getCurrentPosition(
                function(pos) {
                    var lat = pos.coords.latitude;
                    var lng = pos.coords.longitude;
                    setMarker(lat, lng);
                    setAddressFromCoords(lat, lng);
                    btnCurrent.disabled = false;
                },
                function() {
                    addressEl.placeholder = 'لم يتم تحديد الموقع. أدخل العنوان يدوياً.';
                    btnCurrent.disabled = false;
                }
            );
        });
    })();
    </script>
    @endpush
@endsection
