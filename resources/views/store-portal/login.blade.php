@extends('layouts.app')

@section('title', 'صفحة المتاجر - تسجيل الدخول')

@section('content')
    <section class="page-section">
        <div class="container">
            <div class="section-header">
                <h1 class="section-title">صفحة المتاجر</h1>
                <p class="section-subtitle">تسجيل دخول أصحاب المتاجر — إدارة منتجاتك وطلباتك</p>
            </div>

            <div class="progress-card login-card" style="max-width: 420px; margin: 0 auto;">
                <div class="card-header">
                    <h2 class="card-title">تسجيل الدخول</h2>
                    <p class="card-subtitle">أدخل بريدك الإلكتروني وكلمة المرور</p>
                </div>
                @if($errors->any())
                    <div class="notification error" style="margin-bottom: 1rem;">{{ $errors->first() }}</div>
                @endif
                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">البريد الإلكتروني</label>
                        <input type="email" name="email" value="{{ old('email') }}" required class="form-control" placeholder="example@email.com" autofocus>
                    </div>
                    <div class="form-group">
                        <label class="form-label">كلمة المرور</label>
                        <input type="password" name="password" required class="form-control" placeholder="••••••••">
                    </div>
                    <input type="hidden" name="remember" value="1">
                    <button type="submit" class="submit-btn" style="width: 100%;"><i class="fas fa-sign-in-alt"></i> دخول</button>
                </form>
                <p style="text-align: center; margin-top: 1.5rem; color: var(--text-secondary);">
                    ليس لديك حساب متجر؟ <a href="{{ route('stores.register') }}" style="color: var(--primary-color); font-weight: 600;">إنشاء حساب متجر</a>
                </p>
            </div>
        </div>
    </section>
@endsection
