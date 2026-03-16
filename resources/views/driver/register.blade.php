@extends('layouts.app')

@section('title', 'إنشاء حساب سائق - طلبك لبابك')

@section('content')
    <section class="page-section">
        <div class="container">
            <div class="section-header">
                <h1 class="section-title">صفحة السائقين</h1>
                <p class="section-subtitle">انضم كسائق توصيل — الموافقة من الإدارة مطلوبة</p>
            </div>

            <div class="progress-card login-card" style="max-width: 480px; margin: 0 auto;">
                <div class="card-header">
                    <h2 class="card-title">إنشاء حساب سائق جديد</h2>
                    <p class="card-subtitle">سجّل بياناتك — سنراجع الطلب ونوافيك بالنتيجة</p>
                </div>
                @if(session('success'))
                    <div class="notification success" style="margin-bottom: 1rem;">{{ session('success') }}</div>
                @endif
                <form action="{{ route('driver.register') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">الاسم الكامل</label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="form-control" placeholder="الاسم الكامل">
                        @error('name') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">اسم المستخدم (للدخول لاحقاً)</label>
                        <input type="text" name="username" value="{{ old('username') }}" required class="form-control" placeholder="username">
                        @error('username') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">كلمة المرور</label>
                        <input type="password" name="password" required class="form-control" minlength="6" placeholder="••••••••">
                        @error('password') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">تأكيد كلمة المرور</label>
                        <input type="password" name="password_confirmation" required class="form-control" placeholder="••••••••">
                    </div>
                    <button type="submit" class="submit-btn" style="width: 100%;"><i class="fas fa-user-plus"></i> إنشاء الحساب</button>
                </form>
                <p style="text-align: center; margin-top: 1.5rem; color: var(--text-secondary);">
                    لديك حساب؟ <a href="{{ route('driver.login') }}" style="color: var(--primary-color); font-weight: 600;">تسجيل الدخول</a>
                </p>
            </div>
        </div>
    </section>
@endsection
