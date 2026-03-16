@extends('layouts.app')

@section('title', 'لوحة الزبون - طلبك لبابك')

@section('content')
    <section class="page-section">
        <div class="container">
            @include('layouts.partials.dashboard-nav', ['type' => 'customer'])

            <div class="section-header">
                <h1 class="section-title">لوحة الزبون</h1>
                <p class="section-subtitle">مرحباً، {{ $user->name }} — بياناتك وطلباتك</p>
            </div>

            @if(session('success'))
                <div class="notification success" style="margin-bottom: 1rem;">{{ session('success') }}</div>
            @endif

            <div class="progress-card" style="margin-bottom: 1.5rem;">
                <div class="card-header">
                    <h2 class="card-title">بياناتي</h2>
                    <p class="card-subtitle">معلومات الحساب — تُستخدم عند إتمام الطلب</p>
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem;">
                    <div style="padding: 1rem; background: var(--background-color); border-radius: 12px;">
                        <p style="color: var(--text-secondary); font-size: 0.9rem; margin: 0;">الاسم</p>
                        <p style="font-weight: 700; margin: 0.25rem 0 0;">{{ $user->name }}</p>
                    </div>
                    <div style="padding: 1rem; background: var(--background-color); border-radius: 12px;">
                        <p style="color: var(--text-secondary); font-size: 0.9rem; margin: 0;">البريد</p>
                        <p style="font-weight: 700; margin: 0.25rem 0 0;">{{ $user->email }}</p>
                    </div>
                    <div style="padding: 1rem; background: var(--background-color); border-radius: 12px;">
                        <p style="color: var(--text-secondary); font-size: 0.9rem; margin: 0;">الهاتف</p>
                        <p style="font-weight: 700; margin: 0.25rem 0 0;">{{ $user->phone ?: '—' }}</p>
                    </div>
                    <div style="padding: 1rem; background: var(--background-color); border-radius: 12px;">
                        <p style="color: var(--text-secondary); font-size: 0.9rem; margin: 0;">العنوان الافتراضي</p>
                        <p style="font-weight: 600; margin: 0.25rem 0 0; font-size: 0.9rem;">{{ Str::limit($user->default_address ?: '—', 40) }}</p>
                    </div>
                </div>
                <div style="margin-top: 1rem;">
                    <a href="{{ route('customer.profile.index') }}" class="btn btn-primary"><i class="fas fa-user-edit"></i> تعديل بياناتي</a>
                </div>
            </div>

            <div class="progress-card" style="overflow: hidden;">
                <div class="card-header" style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 0.5rem;">
                    <div>
                        <h2 class="card-title">آخر الطلبات</h2>
                        <p class="card-subtitle">متابعة الطلبات وتفاصيلها</p>
                    </div>
                    <a href="{{ route('customer.orders.index') }}" class="btn btn-primary">عرض الكل</a>
                </div>
                @if($orders->isEmpty())
                    <div style="padding: 2rem; text-align: center;">
                        <p class="section-subtitle" style="margin: 0;">لا توجد طلبات بعد.</p>
                        <a href="{{ route('explore') }}" class="btn btn-primary" style="margin-top: 1rem;"><i class="fas fa-store"></i> التسوق الآن</a>
                    </div>
                @else
                    <div class="table-scroll-wrap delivery-table-wrapper" style="box-shadow: none; border: none;">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>رمز الطلب</th>
                                    <th>التاريخ</th>
                                    <th>المبلغ</th>
                                    <th>الحالة</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                    <tr>
                                        <td>{{ $order->order_code ?? '#' . $order->id }}</td>
                                        <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                                        <td>{{ number_format($order->total) }} د.ل</td>
                                        <td>{{ $order->status }}</td>
                                        <td><a href="{{ route('customer.orders.show', $order) }}" class="btn btn-sm">تفاصيل</a></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
