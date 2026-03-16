@extends('layouts.app')

@section('title', 'حسابي - تسجيل الدخول')

@section('content')
    <section class="page-section">
        <div class="container">
            @if(session('success'))
                <div class="notification success" style="max-width: 400px; margin: 0 auto 1.5rem;">{{ session('success') }}</div>
            @endif
            @if(session('info'))
                <div class="notification" style="max-width: 400px; margin: 0 auto 1.5rem; background: var(--background-color); border-right: 4px solid var(--primary-color);">{{ session('info') }}</div>
            @endif

            <div style="max-width: 400px; margin: 0 auto;">
                {{-- تسجيل الدخول (يُعرض في البداية) --}}
                <div class="progress-card login-card" id="loginBox">
                    <div class="card-header">
                        <h2 class="card-title">تسجيل الدخول</h2>
                        <p class="card-subtitle">ادخل بريدك الإلكتروني أو اسم المستخدم (للسائق) وكلمة المرور</p>
                    </div>
                    <form action="{{ route('my.login') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">البريد الإلكتروني أو اسم المستخدم</label>
                            <input type="text" name="email_or_username" value="{{ old('email_or_username') }}" required class="form-control" placeholder="البريد أو اسم المستخدم" autocomplete="username">
                            @error('email_or_username') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">كلمة المرور</label>
                            <input type="password" name="password" required class="form-control" placeholder="••••••••" autocomplete="current-password">
                        </div>
                        <div class="form-group">
                            <label class="form-label" style="display: flex; align-items: center; gap: 0.5rem;">
                                <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                                تذكرني
                            </label>
                        </div>
                        <button type="submit" class="submit-btn" style="width: 100%;"><i class="fas fa-sign-in-alt"></i> دخول</button>
                    </form>
                    <p style="text-align: center; margin-top: 1.25rem; margin-bottom: 0;">
                        <span style="color: var(--text-secondary);">لا تملك حساباً؟</span>
                        <button type="button" id="showRegisterBtn" class="btn-link" style="background: none; border: none; color: var(--primary-color); font-weight: 600; cursor: pointer; padding: 0; font-size: inherit;">إنشاء حساب</button>
                    </p>
                </div>

                {{-- إنشاء حساب (مخفي في البداية) --}}
                <div class="progress-card login-card" id="registerBox" style="display: none;">
                    <div class="card-header">
                        <h2 class="card-title">إنشاء حساب جديد</h2>
                        <p class="card-subtitle">اختر نوع الحساب ثم أدخل بياناتك</p>
                    </div>
                    <form action="{{ route('my.register') }}" method="POST" id="registerForm">
                        @csrf
                        <input type="hidden" name="account_type" id="account_type" value="{{ old('account_type', 'customer') }}">
                        <div class="form-group">
                            <label class="form-label">نوع الحساب</label>
                            <select id="accountTypeSelect" class="form-control" required>
                                <option value="customer" {{ old('account_type') === 'customer' ? 'selected' : '' }}>زبون</option>
                                <option value="store_owner" {{ old('account_type') === 'store_owner' ? 'selected' : '' }}>صاحب متجر</option>
                                <option value="driver" {{ old('account_type') === 'driver' ? 'selected' : '' }}>سائق توصيل</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">الاسم الكامل</label>
                            <input type="text" name="name" value="{{ old('name') }}" required class="form-control" placeholder="الاسم الكامل">
                            @error('name') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                        <div class="form-group" id="fieldEmail">
                            <label class="form-label">البريد الإلكتروني</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="example@email.com">
                            @error('email') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                        <div class="form-group" id="fieldUsername" style="display: none;">
                            <label class="form-label">اسم المستخدم (للدخول لاحقاً)</label>
                            <input type="text" name="username" value="{{ old('username') }}" class="form-control" placeholder="username">
                            @error('username') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                        <div class="form-group" id="fieldStoreName" style="display: none;">
                            <label class="form-label">اسم المتجر</label>
                            <input type="text" name="store_name" value="{{ old('store_name') }}" class="form-control" placeholder="اسم المتجر">
                            @error('store_name') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">كلمة المرور</label>
                            <input type="password" name="password" id="regPassword" class="form-control" placeholder="••••••••">
                            @error('password') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">تأكيد كلمة المرور</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••">
                        </div>
                        <p id="pendingMessage" class="section-subtitle" style="display: none; margin-bottom: 0.75rem; font-size: 0.9rem;">بمجرد موافقة المسؤول النظام سيتم إنشاء حسابك.</p>
                        <button type="submit" class="submit-btn" style="width: 100%;"><i class="fas fa-user-plus"></i> إنشاء الحساب</button>
                    </form>
                    <p style="text-align: center; margin-top: 1.25rem; margin-bottom: 0;">
                        <span style="color: var(--text-secondary);">لديك حساب؟</span>
                        <button type="button" id="showLoginBtn" class="btn-link" style="background: none; border: none; color: var(--primary-color); font-weight: 600; cursor: pointer; padding: 0; font-size: inherit;">تسجيل الدخول</button>
                    </p>
                </div>
            </div>
        </div>
    </section>

    @push('scripts')
    <script>
    (function() {
        var loginBox = document.getElementById('loginBox');
        var registerBox = document.getElementById('registerBox');
        var showRegisterBtn = document.getElementById('showRegisterBtn');
        var showLoginBtn = document.getElementById('showLoginBtn');

        function showLogin() {
            if (loginBox) loginBox.style.display = '';
            if (registerBox) registerBox.style.display = 'none';
        }
        function showRegister() {
            if (loginBox) loginBox.style.display = 'none';
            if (registerBox) registerBox.style.display = '';
        }

        if (showRegisterBtn) showRegisterBtn.addEventListener('click', showRegister);
        if (showLoginBtn) showLoginBtn.addEventListener('click', showLogin);

        var sel = document.getElementById('accountTypeSelect');
        var accountType = document.getElementById('account_type');
        var fieldEmail = document.getElementById('fieldEmail');
        var fieldUsername = document.getElementById('fieldUsername');
        var fieldStoreName = document.getElementById('fieldStoreName');
        var pendingMessage = document.getElementById('pendingMessage');
        function toggleFields() {
            if (!sel) return;
            var v = sel.value;
            if (accountType) accountType.value = v;
            if (fieldEmail) fieldEmail.style.display = (v === 'driver') ? 'none' : 'block';
            if (fieldUsername) fieldUsername.style.display = (v === 'driver') ? 'block' : 'none';
            if (fieldStoreName) fieldStoreName.style.display = (v === 'store_owner') ? 'block' : 'none';
            if (pendingMessage) pendingMessage.style.display = (v === 'driver' || v === 'store_owner') ? 'block' : 'none';
            var emailInput = fieldEmail ? fieldEmail.querySelector('input') : null;
            if (emailInput) { emailInput.required = (v !== 'driver'); if (v === 'driver') emailInput.setAttribute('disabled', 'disabled'); else emailInput.removeAttribute('disabled'); }
            var un = document.querySelector('input[name="username"]');
            if (un) un.required = (v === 'driver');
            var sn = document.querySelector('input[name="store_name"]');
            if (sn) sn.required = (v === 'store_owner');
        }
        if (sel) { sel.addEventListener('change', toggleFields); toggleFields(); }

        @if(old('account_type') || $errors->has('name') || $errors->has('email') || $errors->has('username') || $errors->has('store_name'))
        showRegister();
        @endif
    })();
    </script>
    @endpush
@endsection
