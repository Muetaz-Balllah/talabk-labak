<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'تسجيل حساب') — {{ config('app.name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style> body { font-family: 'Cairo', sans-serif; } </style>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
            <div class="bg-[#2d5016] text-white px-6 py-4 text-center">
                <h1 class="text-xl font-bold">لوحة الإدارة</h1>
                <p class="text-sm opacity-90">إنشاء حساب جديد — مسجّل منفصل عن الموقع</p>
            </div>
            <div class="p-6">
                @if(session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-lg text-sm">{{ session('success') }}</div>
                @endif
                @if(isset($errors) && $errors->any())
                    <div class="mb-4 p-3 bg-red-50 text-red-700 rounded-lg text-sm">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </div>
        </div>
        @if(Route::currentRouteName() !== 'admin.login')
        <p class="text-center mt-4 text-slate-500 text-sm">
            <a href="{{ route('admin.dashboard') }}" class="text-[#2d5016] font-medium">العودة للوحة التحكم</a>
        </p>
        @endif
    </div>
    @stack('scripts')
</body>
</html>
