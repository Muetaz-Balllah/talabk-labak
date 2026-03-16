@extends('layouts.app')

@section('title', 'تسجيل الدخول')

@section('content')
<div style="max-width: 420px; margin: 0 auto;">
    <div style="background: var(--white); border-radius: 20px; box-shadow: var(--shadow); overflow: hidden;">
        <div class="modal-header"><h3>تسجيل الدخول</h3></div>
        <div class="modal-body">
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">البريد الإلكتروني</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="form-control">
                    @error('email') <p style="color: #E74C3C; font-size: 14px; margin-top: 5px;">{{ $message }}</p> @enderror
                </div>
                <div class="form-group">
                    <label class="form-label">كلمة المرور</label>
                    <input type="password" name="password" required class="form-control">
                </div>
                <div class="form-group">
                    <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="checkbox" name="remember"><span>تذكرني</span>
                    </label>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">دخول</button>
            </form>
            <p style="text-align: center; margin-top: 20px; color: var(--text-light);">ليس لديك حساب؟ <a href="{{ route('register') }}" style="color: var(--primary-blue); font-weight: 600;">إنشاء حساب</a></p>
        </div>
    </div>
</div>
@endsection
