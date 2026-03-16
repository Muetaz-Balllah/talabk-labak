@extends('layouts.app')

@section('title', 'تفاصيل الطلب - لوحة المتجر')

@section('content')
    <section class="page-section store-order-detail-page">
        <div class="container">
            @include('layouts.partials.dashboard-nav', ['type' => 'store'])

            <div class="section-header store-order-detail-header">
                <div>
                    <h1 class="section-title">طلب #{{ $order->id }}</h1>
                    <p class="section-subtitle">{{ $order->order_code }} — تحديث الحالة وقبول الطلب</p>
                </div>
                <a href="{{ route('store.orders.index') }}" class="btn btn-secondary store-order-back-btn"><i class="fas fa-arrow-right"></i> العودة للطلبات</a>
            </div>

            @if(session('success'))
                <div class="notification success store-order-success-msg">{{ session('success') }}</div>
            @endif

            <div class="progress-card store-order-info-card">
                <div class="card-header">
                    <h2 class="card-title">بيانات الطلب والعميل</h2>
                </div>
                <div class="store-order-info-grid">
                    <div class="store-order-info-row">
                        <span class="store-order-info-label">العميل</span>
                        <span class="store-order-info-value">{{ $order->customerName() }}</span>
                    </div>
                    <div class="store-order-info-row">
                        <span class="store-order-info-label">الهاتف</span>
                        <span class="store-order-info-value"><a href="tel:{{ $order->delivery_phone ?? $order->guest_phone }}" style="color: var(--primary-color);">{{ $order->delivery_phone ?? $order->guest_phone }}</a></span>
                    </div>
                    <div class="store-order-info-row">
                        <span class="store-order-info-label">العنوان</span>
                        <span class="store-order-info-value">{{ $order->delivery_address ?? $order->guest_address }}</span>
                    </div>
                    @if($order->guest_notes)
                    <div class="store-order-info-row">
                        <span class="store-order-info-label">ملاحظات</span>
                        <span class="store-order-info-value">{{ $order->guest_notes }}</span>
                    </div>
                    @endif
                    @if($order->location_map_url)
                    <div class="store-order-info-row store-order-info-row-full">
                        <a href="{{ $order->location_map_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary store-order-map-btn"><i class="fas fa-map-marker-alt"></i> فتح موقع التوصيل على الخريطة</a>
                    </div>
                    @endif
                    @if($order->delivery_city)
                    <div class="store-order-info-row">
                        <span class="store-order-info-label">المدينة</span>
                        <span class="store-order-info-value">{{ $order->delivery_city }}</span>
                    </div>
                    @endif
                    <div class="store-order-info-row">
                        <span class="store-order-info-label">الحالة</span>
                        <span class="store-order-info-value store-order-status-badge store-order-status-{{ $order->status }}">{{ $order->status }}</span>
                    </div>
                </div>
            </div>

            <div class="progress-card store-order-products-card">
                <div class="card-header">
                    <h2 class="card-title">منتجاتك في هذا الطلب</h2>
                </div>
                <div class="store-order-products-table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>المنتج</th>
                                <th>الكمية</th>
                                <th>المبلغ (د.ل)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $item)
                                <tr>
                                    <td>{{ $item->product->name }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ number_format($item->price * $item->quantity) }} د.ل</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="store-order-products-mobile">
                    @foreach($items as $item)
                        <div class="store-order-item-card">
                            <p class="store-order-item-name">{{ $item->product->name }}</p>
                            <p class="store-order-item-meta">الكمية: {{ $item->quantity }} — {{ number_format($item->price * $item->quantity) }} د.ل</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="progress-card store-order-status-card">
                <div class="card-header">
                    <h2 class="card-title">تحديث حالة الطلب</h2>
                    <p class="card-subtitle">قبول أو تحديث حالة الطلب</p>
                </div>
                <form action="{{ route('store.orders.updateStatus', $order) }}" method="POST" class="store-order-status-form">
                    @csrf
                    <div class="store-order-status-form-row">
                        <select name="status" class="form-control store-order-status-select">
                            <option value="pending" @if($order->status == 'pending') selected @endif>قيد الانتظار</option>
                            <option value="confirmed" @if($order->status == 'confirmed') selected @endif>مؤكد</option>
                            <option value="shipped" @if($order->status == 'shipped') selected @endif>تم الشحن</option>
                            <option value="delivered" @if($order->status == 'delivered') selected @endif>تم التوصيل</option>
                            <option value="cancelled" @if($order->status == 'cancelled') selected @endif>ملغي</option>
                        </select>
                        <button type="submit" class="btn btn-primary store-order-status-submit"><i class="fas fa-check"></i> تحديث الحالة</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
