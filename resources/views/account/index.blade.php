@extends('layouts.app')

@section('title', 'حسابي - طلبك لبابك')

@section('content')
    <section class="page-section">
        <div class="container">
            @include('layouts.partials.dashboard-nav', ['type' => 'customer'])

            <div class="section-header">
                <h1 class="section-title">حسابي</h1>
                <p class="section-subtitle">بياناتك وسجل طلباتك — تصميم موحد مع النظام</p>
            </div>

            @if(session('success'))
                <div class="notification success" style="margin-bottom: 1rem;">{{ session('success') }}</div>
            @endif
            <div class="progress-card" style="margin-bottom: 1.5rem;">
                <div class="card-header">
                    <h2 class="card-title">بياناتي</h2>
                    <p class="card-subtitle">معلومات الحساب — تُستخدم عند إتمام الطلب</p>
                </div>
                <form action="{{ route('account.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label class="form-label">الاسم</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">البريد الإلكتروني</label>
                        <input type="email" value="{{ $user->email }}" class="form-control" disabled>
                        <p style="font-size:0.85rem;color:var(--text-secondary);margin-top:0.25rem;">لا يمكن تغيير البريد</p>
                    </div>
                    <div class="form-group">
                        <label class="form-label">رقم الهاتف</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control" placeholder="0912345678">
                    </div>
                    <div class="form-group">
                        <label class="form-label">العنوان الافتراضي للتوصيل</label>
                        <textarea name="default_address" rows="2" class="form-control" placeholder="يُملأ تلقائياً عند استخدام الخريطة في إتمام الطلب">{{ old('default_address', $user->default_address) }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ التعديلات</button>
                </form>
            </div>

            <div class="progress-card" style="overflow: hidden;">
                <div class="card-header">
                    <h2 class="card-title">طلباتي السابقة</h2>
                    <p class="card-subtitle">متابعة الطلبات وتفاصيلها</p>
                </div>
                @forelse($orders as $order)
                    <a href="{{ route('orders.show', $order) }}" class="order-row-link" style="display: block; padding: 1rem 1.5rem; border-bottom: 1px solid var(--border-color); text-decoration: none; color: inherit;">
                        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 0.5rem;">
                            <span><strong>طلب #{{ $order->id }}</strong> — {{ $order->order_code }} — {{ $order->created_at->format('Y-m-d H:i') }}</span>
                            <span>{{ number_format($order->total) }} د.ل — <span style="color: var(--text-secondary);">{{ $order->status }}</span></span>
                        </div>
                    </a>
                @empty
                    <div style="padding: 2rem; text-align: center;">
                        <p class="section-subtitle" style="margin: 0;">لا توجد طلبات.</p>
                        <a href="{{ route('explore') }}" class="btn btn-primary" style="margin-top: 1rem;"><i class="fas fa-store"></i> التسوق الآن</a>
                    </div>
                @endforelse
            </div>
            @if($orders->hasPages())
                <div style="margin-top: 1rem;">{{ $orders->links() }}</div>
            @endif
        </div>
    </section>
@endsection
