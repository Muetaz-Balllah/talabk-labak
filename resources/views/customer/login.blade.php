@extends('layouts.app')

@section('title', 'تسجيل دخول الزبون - طلبك لبابك')

@section('content')
    <section class="page-section">
        <div class="container">
            <div class="section-header">
                <h1 class="section-title">صفحة الزبون</h1>
                <p class="section-subtitle">تسجيل دخول العملاء — شراء ومتابعة الطلبات</p>
            </div>

            <div class="progress-card login-card" style="max-width: 420px; margin: 0 auto;">
                <div class="card-header">
                    <h2 class="card-title">تسجيل الدخول</h2>
                    <p class="card-subtitle">ادخل بريدك الإلكتروني وكلمة المرور</p>
                </div>
                @if(session('success'))
                    <div class="notification success" style="margin-bottom: 1rem;">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="notification error" style="margin-bottom: 1rem;">{{ session('error') }}</div>
                @endif
                <form action="{{ route('customer.login') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">البريد الإلكتروني</label>
                        <input type="email" name="email" value="{{ old('email') }}" required class="form-control" placeholder="example@email.com" autofocus>
                        @error('email') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">كلمة المرور</label>
                        <input type="password" name="password" required class="form-control" placeholder="••••••••">
                    </div>
                    <div class="form-group">
                        <label class="form-label" style="display: flex; align-items: center; gap: 0.5rem;">
                            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                            تذكرني
                        </label>
                    </div>
                    <button type="submit" class="submit-btn" style="width: 100%;"><i class="fas fa-sign-in-alt"></i> دخول</button>
                </form>
                <p style="text-align: center; margin-top: 1.5rem; color: var(--text-secondary);">
                    ليس لديك حساب؟ <a href="{{ route('customer.register') }}" style="color: var(--primary-color); font-weight: 600;">إنشاء حساب زبون</a>
                </p>
            </div>
        </div>
    </section>
@endsection
