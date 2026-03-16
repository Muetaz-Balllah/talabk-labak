@extends('layouts.app')

@section('title', 'تسجيل دخول السائقين - طلبك لبابك')

@section('content')
    <section class="page-section">
        <div class="container">
            <div class="section-header">
                <h1 class="section-title">صفحة السائقين</h1>
                <p class="section-subtitle">تسجيل دخول سائقي التوصيل — خدمة توصيل في ليبيا</p>
            </div>

            <div class="progress-card login-card" style="max-width: 420px; margin: 0 auto;">
                <div class="card-header">
                    <h2 class="card-title">تسجيل الدخول</h2>
                    <p class="card-subtitle">ادخل اسم المستخدم وكلمة المرور</p>
                </div>
                @if(session('success'))
                    <div class="notification success" style="margin-bottom: 1rem;">{{ session('success') }}</div>
                @endif
                <form action="{{ route('driver.login') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">اسم المستخدم</label>
                        <input type="text" name="username" value="{{ old('username') }}" required class="form-control" placeholder="اسم المستخدم" autofocus>
                        @error('username') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">كلمة المرور</label>
                        <input type="password" name="password" required class="form-control" placeholder="••••••••">
                    </div>
                    <button type="submit" class="submit-btn" style="width: 100%;"><i class="fas fa-sign-in-alt"></i> دخول</button>
                </form>
                <p style="text-align: center; margin-top: 1.5rem; color: var(--text-secondary);">
                    ليس لديك حساب؟ <a href="{{ route('driver.register') }}" style="color: var(--primary-color); font-weight: 600;">إنشاء حساب سائق</a>
                </p>
            </div>
        </div>
    </section>
@endsection
