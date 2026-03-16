@extends('layouts.app')

@section('title', 'إنشاء حساب - طلبك لبابك')

@section('content')
    <section class="page-section">
        <div class="container">
            <div class="section-header">
                <h1 class="section-title">إنشاء حساب</h1>
                <p class="section-subtitle">سجّل كعميل للشراء أو كصاحب متجر لعرض منتجاتك</p>
            </div>

            <div class="progress-card login-card" style="max-width: 480px; margin: 0 auto;">
                <div class="card-header">
                    <h2 class="card-title">حساب جديد</h2>
                    <p class="card-subtitle">جميع الخدمات في ليبيا — الدفع بالدينار الليبي عند الاستلام</p>
                </div>
                <form action="{{ route('register') }}" method="POST">
                    @csrf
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
                        <label class="form-label">نوع الحساب</label>
                        <select name="role" id="role" class="form-control">
                            <option value="customer" @if(old('role') == 'customer') selected @endif>عميل (شراء فقط)</option>
                            <option value="store_owner" @if(old('role') == 'store_owner') selected @endif>صاحب متجر (عرض منتجات)</option>
                        </select>
                    </div>
                    <div class="form-group" id="store_name_block" style="{{ old('role') == 'store_owner' ? '' : 'display:none' }}">
                        <label class="form-label">اسم المتجر</label>
                        <input type="text" name="store_name" value="{{ old('store_name') }}" class="form-control" placeholder="اسم المتجر">
                        @error('store_name') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="submit-btn" style="width: 100%;"><i class="fas fa-user-plus"></i> إنشاء الحساب</button>
                </form>
                <p style="text-align: center; margin-top: 1.5rem; color: var(--text-secondary);">لديك حساب؟ <a href="{{ route('login') }}" style="color: var(--primary-color); font-weight: 600;">تسجيل الدخول</a></p>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
document.getElementById('role').addEventListener('change', function() {
    document.getElementById('store_name_block').style.display = this.value === 'store_owner' ? 'block' : 'none';
});
</script>
@endpush
