@extends('layouts.app')

@section('title', 'طلبات المتجر - لوحة المتجر')

@section('content')
    <section class="page-section">
        <div class="container">
            @include('layouts.partials.dashboard-nav', ['type' => 'store'])

            <div class="section-header">
                <h1 class="section-title">طلبات المتجر</h1>
                <p class="section-subtitle">الطلبات التي تحتوي على منتجات من متجرك — عرض التفاصيل وتحديث الحالة من صفحة كل طلب</p>
            </div>

            <div id="store-orders-refresh">
                <div id="store-orders-container" class="progress-card store-orders-list">
                    @forelse($orders as $order)
                        <a href="{{ route('store.orders.show', $order) }}" class="store-order-card">
                            <div class="store-order-card-main">
                                <p class="store-order-card-title">طلب #{{ $order->id }} — {{ $order->order_code }}</p>
                                <p class="store-order-card-date">{{ $order->created_at->format('Y-m-d H:i') }}</p>
                                <p class="store-order-card-customer">العميل: {{ $order->customerName() }}</p>
                                <span class="store-order-card-status store-order-status-{{ $order->status }}">{{ $order->status }}</span>
                            </div>
                            <span class="store-order-card-link"><i class="fas fa-chevron-left"></i> عرض التفاصيل</span>
                        </a>
                    @empty
                        <div class="store-orders-empty">
                            <p class="section-subtitle" style="margin: 0;">لا توجد طلبات.</p>
                        </div>
                    @endforelse
                </div>
                @if($orders->hasPages())
                    <div class="store-orders-pagination">{{ $orders->links() }}</div>
                @endif
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    @include('store.partials.new-orders-notification-script')
@endpush
