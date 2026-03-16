@extends('layouts.app')

@section('title', 'المتاجر - طلبك لبابك')

@section('content')
    <section class="page-section shop-section">
        <div class="container">
            <div class="section-header">
                <h1 class="section-title">المتاجر</h1>
                <p class="section-subtitle">اختر متجراً لتصفّح منتجاته وأسعاره والكميات المتاحة</p>
            </div>

            <div class="progress-card" style="margin-bottom: 2rem;">
                <form action="{{ route('explore') }}" method="GET" style="display: flex; flex-wrap: wrap; gap: 1rem; align-items: center;">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="بحث عن متجر..." class="form-control" style="max-width: 280px;">
                    <select name="type" class="form-control" style="max-width: 200px;">
                        <option value="">كل الأقسام</option>
                        <option value="store" @if(request('type') === 'store') selected @endif>تسوق عام</option>
                        <option value="restaurant" @if(request('type') === 'restaurant') selected @endif>مطاعم وكافيهات</option>
                    </select>
                    <select name="category" class="form-control" style="max-width: 220px;">
                        <option value="">كل الفئات</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @if(request('category') == $cat->id) selected @endif>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> بحث</button>
                </form>
            </div>

            <div class="stores-grid-explore" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem;">
                @forelse($stores as $store)
                    <a href="{{ route('store.show', $store) }}" class="progress-card" style="text-decoration: none; color: inherit; display: block; padding: 1.5rem; transition: transform 0.2s, box-shadow 0.2s;">
                        <div style="font-size: 2.5rem; margin-bottom: 0.75rem;">{{ $store->type === 'restaurant' ? '☕' : '🛒' }}</div>
                        <h3 class="section-title" style="font-size: 1.25rem; margin-bottom: 0.5rem;">{{ $store->name }}</h3>
                        @if($store->description)
                            <p style="color: var(--text-secondary); font-size: 0.95rem; margin-bottom: 0.75rem; line-height: 1.5;">{{ Str::limit($store->description, 80) }}</p>
                        @endif
                        <p style="color: var(--primary-color); font-weight: 600; margin: 0;">{{ $store->products_count ?? 0 }} منتج — تصفّح</p>
                    </a>
                @empty
                    <div class="progress-card" style="grid-column: 1 / -1; text-align: center; padding: 3rem;">
                        <p class="section-subtitle" style="margin: 0;">لا توجد متاجر تطابق البحث.</p>
                        <a href="{{ route('explore') }}" class="btn btn-primary" style="margin-top: 1rem;">عرض كل المتاجر</a>
                    </div>
                @endforelse
            </div>
            @if($stores->hasPages())
                <div style="margin-top: 2rem; display: flex; justify-content: center;">{{ $stores->withQueryString()->links() }}</div>
            @endif
        </div>
    </section>
@endsection
