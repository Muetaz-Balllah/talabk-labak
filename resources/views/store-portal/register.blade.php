@extends('layouts.app')

@section('title', 'إنشاء حساب متجر - طلبك لبابك')

@section('content')
    <section class="page-section">
        <div class="container">
            <div class="section-header">
                <h1 class="section-title">صفحة المتاجر</h1>
                <p class="section-subtitle">إنشاء حساب جديد كصاحب متجر — إضافة منتجاتك بعد موافقة الإدارة</p>
            </div>

            <div class="progress-card login-card" style="max-width: 480px; margin: 0 auto;">
                <div class="card-header">
                    <h2 class="card-title">إنشاء حساب متجر</h2>
                    <p class="card-subtitle">جميع الأسعار بالدينار الليبي</p>
                </div>
                <form action="{{ route('register') }}" method="POST">
                    @csrf
                    <input type="hidden" name="role" value="store_owner">
                    <div class="form-group">
                        <label class="form-label">الاسم</label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="form-control" placeholder="الاسم الكامل">
                        @error('name') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">البريد الإلكتروني</label>
                        <input type="email" name="email" value="{{ old('email') }}" required class="form-control" placeholder="example@email.com">
                        @error('email') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">كلمة المرور</label>
                        <input type="password" name="password" required class="form-control" placeholder="••••••••">
                        @error('password') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">تأكيد كلمة المرور</label>
                        <input type="password" name="password_confirmation" required class="form-control" placeholder="••••••••">
                    </div>
                    <div class="form-group">
                        <label class="form-label">اسم المتجر</label>
                        <input type="text" name="store_name" value="{{ old('store_name') }}" required class="form-control" placeholder="اسم المتجر">
                        @error('store_name') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="submit-btn" style="width: 100%;"><i class="fas fa-user-plus"></i> إنشاء الحساب</button>
                </form>
                <p style="text-align: center; margin-top: 1.5rem; color: var(--text-secondary);">
                    لديك حساب؟ <a href="{{ route('stores.login') }}" style="color: var(--primary-color); font-weight: 600;">تسجيل الدخول</a>
                </p>
            </div>
        </div>
    </section>
@endsection
