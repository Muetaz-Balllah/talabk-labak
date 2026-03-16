@extends('layouts.app')

@section('title', 'لوحة المتجر - طلبك لبابك')

@section('content')
    <section class="page-section">
        <div class="container">
            @include('layouts.partials.dashboard-nav', ['type' => 'store'])

            <div class="section-header">
                <h1 class="section-title">لوحة المتجر</h1>
                <p class="section-subtitle">مرحباً، {{ $store->name }} — إدارة منتجاتك وطلباتك</p>
            </div>

            <div class="progress-card" style="margin-bottom: 1.5rem;">
                <div class="card-header">
                    <h2 class="card-title">بيانات المتجر</h2>
                    <p class="card-subtitle">معلومات متجرك وشعاره</p>
                </div>
                <div style="display: grid; gap: 0.75rem;">
                    @if($store->logo)
                        <div><img src="{{ asset('storage/' . $store->logo) }}" alt="شعار المتجر" style="max-width:100px;max-height:100px;object-fit:contain;border-radius:8px;"></div>
                    @endif
                    <p><span style="color: var(--text-secondary);">اسم المتجر:</span> <strong>{{ $store->name }}</strong></p>
                    <p><span style="color: var(--text-secondary);">الحالة:</span> <strong>{{ $store->status === 'approved' ? 'معتمد' : $store->status }}</strong></p>
                    @if($store->description)
                        <p><span style="color: var(--text-secondary);">الوصف:</span> {{ Str::limit($store->description, 120) }}</p>
                    @endif
                </div>
                <form action="{{ route('store.profile.update') }}" method="POST" enctype="multipart/form-data" style="margin-top:1rem;padding-top:1rem;border-top:1px solid var(--border-color);">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label class="form-label">تحديث الشعار</label>
                        <input type="file" name="logo" accept="image/*" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">الوصف (اختياري)</label>
                        <textarea name="description" rows="2" class="form-control" placeholder="وصف المتجر">{{ old('description', $store->description) }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ</button>
                </form>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
                <div class="progress-card" style="text-align: center; padding: 1.25rem;">
                    <p style="color: var(--text-secondary); font-size: 0.9rem; margin: 0;">عدد المنتجات</p>
                    <p style="font-size: 1.75rem; font-weight: 700; margin: 0.5rem 0 0; color: var(--primary-color);">{{ $productsCount }}</p>
                    <a href="{{ route('store.products.index') }}" class="btn btn-secondary" style="margin-top: 0.75rem; font-size: 0.9rem;">عرض</a>
                </div>
                <div class="progress-card" style="text-align: center; padding: 1.25rem;">
                    <p style="color: var(--text-secondary); font-size: 0.9rem; margin: 0;">طلبات المتجر</p>
                    <p style="font-size: 1.75rem; font-weight: 700; margin: 0.5rem 0 0; color: var(--secondary-color);">{{ $ordersCount }}</p>
                    <a href="{{ route('store.orders.index') }}" class="btn btn-secondary" style="margin-top: 0.75rem; font-size: 0.9rem;">عرض</a>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    @include('store.partials.new-orders-notification-script')
@endpush
