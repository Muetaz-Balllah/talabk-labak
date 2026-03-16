@extends('layouts.app')

@section('title', 'طلباتي - لوحة الزبون')

@section('content')
    <section class="page-section">
        <div class="container">
            @include('layouts.partials.dashboard-nav', ['type' => 'customer'])
            <div class="section-header">
                <h1 class="section-title">طلباتي</h1>
                <p class="section-subtitle">عرض الطلبات السابقة وحالتها — جميع المبالغ بالدينار الليبي</p>
            </div>

            <div class="progress-card" style="overflow: hidden;">
                @forelse($orders as $order)
                    <a href="{{ route('customer.orders.show', $order) }}" style="display: block; padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--border-color); text-decoration: none; color: inherit; transition: background 0.2s;" class="order-row-link">
                        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 1rem;">
                            <div>
                                <p style="font-weight: 700; margin-bottom: 0.25rem;">طلب #{{ $order->id }} — {{ $order->order_code }}</p>
                                <p style="color: var(--text-secondary); font-size: 0.9rem;">{{ $order->created_at->format('Y-m-d H:i') }}</p>
                            </div>
                            <div style="text-align: left;">
                                <p class="product-price" style="margin: 0;">{{ number_format($order->total) }} د.ل</p>
                                <p style="color: var(--text-secondary); font-size: 0.9rem;">{{ $order->status }}</p>
                            </div>
                        </div>
                    </a>
                @empty
                    <div style="padding: 3rem; text-align: center;">
                        <p class="section-subtitle" style="margin: 0;">لا توجد طلبات.</p>
                        <a href="{{ route('explore') }}" class="btn btn-primary" style="margin-top: 1rem;">التسوق الآن</a>
                    </div>
                @endforelse
            </div>
            @if($orders->hasPages())
                <div style="margin-top: 1.5rem;">{{ $orders->links() }}</div>
            @endif
        </div>
    </section>
@endsection
