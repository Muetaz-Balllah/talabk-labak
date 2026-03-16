@extends('layouts.app')

@section('title', 'تفاصيل الطلب - لوحة الزبون')

@section('content')
    <section class="page-section">
        <div class="container">
            @include('layouts.partials.dashboard-nav', ['type' => 'customer'])
            <div class="section-header">
                <h1 class="section-title">طلب #{{ $order->id }}</h1>
                <p class="section-subtitle">رمز الطلب: {{ $order->order_code }} — جميع المبالغ بالدينار الليبي (د.ل)</p>
            </div>

            <div class="progress-card" style="max-width: 640px; margin: 0 auto;">
                <div style="margin-bottom: 1.5rem;">
                    <p><span style="color: var(--text-secondary);">التاريخ:</span> {{ $order->created_at->format('Y-m-d H:i') }}</p>
                    <p><span style="color: var(--text-secondary);">الحالة:</span> {{ $order->status }}</p>
                    <p><span style="color: var(--text-secondary);">العميل:</span> {{ $order->customerName() }}</p>
                    @if($order->isGuest())
                        <p><span style="color: var(--text-secondary);">الهاتف:</span> {{ $order->guest_phone }}</p>
                        <p><span style="color: var(--text-secondary);">العنوان:</span> {{ $order->guest_address }}</p>
                    @else
                        <p><span style="color: var(--text-secondary);">الهاتف:</span> {{ $order->delivery_phone }}</p>
                        <p><span style="color: var(--text-secondary);">العنوان:</span> {{ $order->delivery_address }}</p>
                        @if($order->delivery_city)<p><span style="color: var(--text-secondary);">المدينة:</span> {{ $order->delivery_city }}</p>@endif
                    @endif
                </div>
                <h2 style="font-size: 1.15rem; margin: 1rem 0 0.75rem;">المنتجات</h2>
                <div class="table-scroll-wrap delivery-table-wrapper" style="box-shadow: none; border: 1px solid var(--border-color); border-radius: 12px;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>المنتج</th>
                                <th>الكمية</th>
                                <th>المبلغ (د.ل)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>{{ $item->product->name }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ number_format($item->price * $item->quantity) }} د.ل</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p style="margin-top: 1rem; color: var(--text-secondary);">رسوم التوصيل: {{ number_format($order->delivery_fee ?? 0) }} د.ل</p>
                <p class="product-price" style="font-size: 1.35rem; margin-top: 0.75rem;">المجموع: {{ number_format($order->total) }} د.ل</p>
                <a href="{{ route('customer.orders.index') }}" class="btn btn-secondary" style="margin-top: 1.25rem;"><i class="fas fa-arrow-right"></i> العودة لطلباتي</a>
            </div>
        </div>
    </section>
@endsection
