@extends('layouts.app')

@section('title', 'تتبع طلبي')

@section('content')
<section class="progress-section">
    <h2 class="section-title">تتبع الطلب</h2>
    <p class="section-subtitle">أدخل رمز الطلب الذي استلمته عند إتمام الطلب</p>

    @if(session('success'))
        <div class="notification success">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="notification error">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('order.track.result') }}" method="GET" style="max-width: 500px; margin: 0 auto;">
        <div class="form-group">
            <label class="form-label">رمز الطلب</label>
            <input type="text" name="order_code" value="{{ session('order_code') ?? old('order_code') }}" required
                   class="form-control" placeholder="مثال: ABC12XYZ">
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 14px;">تتبع</button>
    </form>
</section>
@endsection
