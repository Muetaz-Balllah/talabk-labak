@extends('layouts.app')

@section('title', 'إرسال أو استلام الطلبيات - طلبك لبابك')

@section('content')
    <section class="page-section">
        <div class="container">
            <div class="section-header">
                <h1 class="section-title">إرسال أو استلام الطلبيات</h1>
                <p class="section-subtitle">خدمة توصيل متكاملة في ليبيا — نوصّل طلبك إلى باب منزلك</p>
            </div>

            <div class="progress-card" style="max-width: 720px; margin: 0 auto;">
                <div class="card-header">
                    <h2 class="card-title">كيف تعمل الخدمة؟</h2>
                    <p class="card-subtitle">جميع المعاملات بالدينار الليبي — الدفع عند الاستلام فقط</p>
                </div>
                <div style="display: grid; gap: 1.5rem; text-align: right;">
                    <div style="padding: 1rem 1.25rem; background: var(--background-color); border-radius: 12px; border-right: 4px solid var(--primary-color);">
                        <strong style="color: var(--primary-color);">١ — التصفح والاختيار</strong>
                        <p style="margin: 0.5rem 0 0; color: var(--text-primary);">تصفّح المتاجر والمنتجات، أضف ما تريده إلى السلة. لا تحتاج إلى إنشاء حساب — يمكنك إدخال بياناتك عند إتمام الطلب فقط.</p>
                    </div>
                    <div style="padding: 1rem 1.25rem; background: var(--background-color); border-radius: 12px; border-right: 4px solid var(--secondary-color);">
                        <strong style="color: var(--secondary-color);">٢ — إتمام الطلب</strong>
                        <p style="margin: 0.5rem 0 0; color: var(--text-primary);">أدخل اسمك ورقم هاتفك وعنوانك (أو رابط الموقع). نعمل في مدن ليبيا المختلفة — طرابلس، بنغازي، مصراتة، سبها، وغيرها.</p>
                    </div>
                    <div style="padding: 1rem 1.25rem; background: var(--background-color); border-radius: 12px; border-right: 4px solid var(--accent-color);">
                        <strong style="color: var(--accent-color);">٣ — التوصيل والدفع</strong>
                        <p style="margin: 0.5rem 0 0; color: var(--text-primary);">نسلّم الطلب إلى باب منزلك. الدفع بالدينار الليبي عند الاستلام فقط.</p>
                    </div>
                </div>
                <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--border-color); text-align: center;">
                    <p style="color: var(--text-secondary); margin-bottom: 0.75rem;">للتواصل معنا:</p>
                    <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 1rem;">
                        <a href="https://wa.me/message/DUOVZ7S5PQB5J1" target="_blank" rel="noopener" class="btn btn-primary"><i class="fas fa-phone"></i> واتساب</a>
                        <a href="{{ route('home') }}" class="btn btn-secondary"><i class="fas fa-home"></i> الصفحة الرئيسية</a>
                        <a href="{{ route('explore') }}" class="btn btn-secondary"><i class="fas fa-store"></i> المتاجر والمنتجات</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
