@extends('layouts.app')

@section('title', 'نتيجة التتبع')

@section('content')
<section class="progress-section">
    <h2 class="section-title">حالة الطلب</h2>

    <div style="background: var(--white); border-radius: 15px; box-shadow: var(--shadow); padding: 24px; max-width: 560px; margin: 0 auto;">
        <p><strong>رمز الطلب:</strong> {{ $order->order_code }}</p>
        <p><strong>الحالة:</strong>
            @switch($order->status)
                @case('pending') <span style="color: #F39C12;">قيد المراجعة</span> @break
                @case('confirmed') <span style="color: #27AE60;">تم التأكيد</span> @break
                @case('shipped') <span style="color: #3498DB;">جاري التوصيل</span> @break
                @case('delivered') <span style="color: #27AE60;">تم التوصيل</span> @break
                @case('cancelled') <span style="color: #E74C3C;">ملغي</span> @break
                @default <span>{{ $order->status }}</span>
            @endswitch
        </p>
        <p><strong>المبلغ الإجمالي:</strong> {{ number_format($order->total) }} د.ل</p>
        @if($order->driver)
            <p><strong>السائق المكلف:</strong> {{ $order->driver->name }}</p>
        @endif
    </div>

    <p style="margin-top: 20px; text-align: center;">
        <a href="{{ route('order.track') }}" class="btn btn-secondary">تتبع طلب آخر</a>
    </p>
</section>
@endsection
