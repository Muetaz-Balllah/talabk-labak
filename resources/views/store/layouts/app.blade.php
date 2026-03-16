<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'لوحة المتجر') — {{ config('app.name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style type="text/tailwindcss"> body { font-family: 'Cairo', sans-serif; } </style>
</head>
<body class="bg-gray-50 min-h-screen font-cairo">
    <header class="bg-white shadow px-4 py-3 flex justify-between items-center">
        <a href="{{ route('store.dashboard') }}" class="font-bold text-[#6FA8DC]">لوحة المتجر</a>
        <nav class="flex gap-4">
            <a href="{{ route('store.products.index') }}" class="text-gray-700 hover:text-[#6FA8DC]">المنتجات</a>
            <a href="{{ route('store.orders.index') }}" class="text-gray-700 hover:text-[#6FA8DC]">الطلبات</a>
            <a href="{{ route('home') }}" class="text-gray-500 text-sm">الموقع الرئيسي</a>
            <form action="{{ route('logout') }}" method="POST" class="inline">@csrf<button type="submit" class="text-red-600 text-sm">خروج</button></form>
        </nav>
    </header>
    <main class="container mx-auto px-4 py-6">
        @if(session('success'))<div class="mb-4 p-3 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="mb-4 p-3 bg-red-100 text-red-700 rounded">{{ session('error') }}</div>@endif
        @yield('content')
    </main>
</body>
</html>
