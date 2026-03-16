<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'لوحة الإدارة') — {{ config('app.name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style type="text/tailwindcss"> body { font-family: 'Cairo', sans-serif; } </style>
    <style>
        .admin-table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }
        .admin-table-wrap table { min-width: 600px; }
        @media (max-width: 768px) {
            .admin-table-wrap table { font-size: 0.875rem; }
            .admin-table-wrap th, .admin-table-wrap td { padding: 0.5rem 0.4rem !important; }
            .admin-table-wrap .inline { display: inline-block; }
        }
        /* عرض الجدول للشاشة الكبيرة فقط */
        .admin-list-desktop { display: block; }
        .admin-list-mobile { display: none; }
        @media (max-width: 768px) {
            .admin-list-desktop { display: none !important; }
            .admin-list-mobile { display: block !important; }
        }
        /* بطاقات الشاشة الصغيرة — لوحة الإدارة */
        .admin-mobile-card {
            background: #fff;
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 0.75rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            border: 1px solid #e5e7eb;
        }
        .admin-mobile-card-row { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-start; gap: 0.35rem; margin-bottom: 0.5rem; font-size: 0.9rem; }
        .admin-mobile-card-row:last-of-type { margin-bottom: 0; }
        .admin-mobile-card-label { color: #6b7280; flex-shrink: 0; }
        .admin-mobile-card-value { text-align: left; word-break: break-word; }
        .admin-mobile-card-actions { margin-top: 0.75rem; padding-top: 0.75rem; border-top: 1px solid #e5e7eb; display: flex; flex-wrap: wrap; gap: 0.5rem; align-items: center; }
        .admin-mobile-card-actions form { display: inline; }
        .admin-mobile-card-actions .btn-link { color: #6FA8DC; text-decoration: none; font-size: 0.9rem; }
        .admin-mobile-card-title { font-weight: 700; font-size: 1rem; margin-bottom: 0.5rem; color: #1f2937; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen font-cairo">
    <header class="bg-white shadow px-4 py-3 flex justify-between items-center flex-wrap gap-2">
        <a href="{{ route('admin.dashboard') }}" class="font-bold text-[#93C47D]">{{ auth()->guard('admin')->user()->isSuperAdmin() ? 'لوحة مسؤول النظام' : 'لوحة الإدارة' }}</a>
        <nav class="flex gap-4 flex-wrap items-center">
            <a href="{{ route('admin.dashboard') }}" class="text-gray-700 hover:text-[#93C47D]">لوحة التحكم</a>
            <a href="{{ route('admin.stores.index') }}" class="text-gray-700 hover:text-[#93C47D]">المتاجر</a>
            <a href="{{ route('admin.drivers.index') }}" class="text-gray-700 hover:text-[#93C47D]">السائقون</a>
            <a href="{{ route('admin.orders.index') }}" class="text-gray-700 hover:text-[#93C47D]">الطلبات</a>
            @if(auth()->guard('admin')->user()->isSuperAdmin())
                <a href="{{ route('admin.users.index') }}" class="text-gray-700 hover:text-[#93C47D]">المستخدمون</a>
                <a href="{{ route('admin.register') }}" class="text-gray-700 hover:text-[#93C47D]">تسجيل حساب</a>
                <a href="{{ route('admin.settings.index') }}" class="text-gray-700 hover:text-[#93C47D]">الإعدادات</a>
                <a href="{{ route('admin.categories.index') }}" class="text-gray-700 hover:text-[#93C47D]">الفئات</a>
                <a href="{{ route('admin.ads.index') }}" class="text-gray-700 hover:text-[#93C47D]">الإعلانات</a>
            @endif
            <a href="{{ route('home') }}" class="text-gray-500 text-sm">الموقع الرئيسي</a>
            <form action="{{ route('admin.logout') }}" method="POST" class="inline">@csrf<button type="submit" class="text-red-600 text-sm">خروج</button></form>
        </nav>
    </header>
    <main class="container mx-auto px-4 py-6">
        @if(session('success'))<div class="mb-4 p-3 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="mb-4 p-3 bg-red-100 text-red-700 rounded">{{ session('error') }}</div>@endif
        @yield('content')
    </main>
</body>
</html>
