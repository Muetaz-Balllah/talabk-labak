@extends('layouts.app')

@section('title', 'حسابك بانتظار الموافقة')

@section('content')
    <section class="page-section">
        <div class="container">
            <div class="progress-card" style="max-width: 480px; margin: 0 auto; text-align: center; padding: 2rem;">
                <div style="font-size: 4rem; margin-bottom: 1rem; opacity: 0.9;">⏳</div>
                <h1 class="section-title" style="font-size: 1.5rem; margin-bottom: 0.75rem;">حسابك بانتظار الموافقة</h1>
                <p class="section-subtitle" style="margin-bottom: 1.5rem;">
                    @if(($type ?? null) === 'store')
                        تم استلام طلبك. يرجى الانتظار حتى يوافق مسؤول النظام على تفعيل حساب متجرك.
                    @else
                        تم استلام طلبك. يرجى الانتظار حتى يوافق مسؤول النظام على تفعيل حسابك.
                    @endif
                </p>
                <p style="color: var(--text-secondary); font-size: 0.95rem; margin-bottom: 1.25rem;">للاستفسار يمكنك التواصل معنا عبر:</p>
                <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 1rem; margin-bottom: 1.5rem;">
                    <a href="https://wa.me/message/DUOVZ7S5PQB5J1" target="_blank" rel="noopener" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 0.5rem;">
                        <i class="fab fa-whatsapp"></i> واتساب
                    </a>
                    <a href="https://www.facebook.com/share/1Cxqkb6hG2/?mibextid=wwXIfre" target="_blank" rel="noopener" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 0.5rem;">
                        <i class="fab fa-facebook-f"></i> فيسبوك
                    </a>
                    <a href="https://www.instagram.com/talabak_li_babak?igsh=MWVhc2tpc3czMTJ0bg%3D%3D&utm_source=qr" target="_blank" rel="noopener" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 0.5rem;">
                        <i class="fab fa-instagram"></i> انستقرام
                    </a>
                </div>
                <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 0.75rem;">
                    <a href="{{ route('home') }}" class="btn btn-secondary"><i class="fas fa-home"></i> الرئيسية</a>
                    <a href="#" class="btn btn-secondary" onclick="event.preventDefault(); document.getElementById('pending-logout-form').submit();"><i class="fas fa-sign-out-alt"></i> تسجيل الخروج</a>
                    <form id="pending-logout-form" action="{{ route('my.logout') }}" method="POST" style="display: none;">@csrf</form>
                </div>
            </div>
        </div>
    </section>
@endsection
