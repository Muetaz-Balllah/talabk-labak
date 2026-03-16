<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
| إنشاء مسؤول نظام واحد فقط (بدون أي بيانات افتراضية أخرى).
| الاستخدام: php artisan admin:create
| أو مع تحديد البريد وكلمة المرور: php artisan admin:create --email=admin@site.com --password=كلمة_سر
*/
Artisan::command('admin:create {--email= : البريد الإلكتروني} {--password= : كلمة المرور}', function () {
    $email = $this->option('email') ?: 'admin@marketplace.test';
    $password = $this->option('password') ?: 'password';

    if (strlen($password) < 6) {
        $this->error('كلمة المرور يجب أن تكون 6 أحرف على الأقل.');
        return 1;
    }

    $user = User::firstOrCreate(
        ['email' => $email],
        [
            'name' => 'مسؤول النظام',
            'password' => Hash::make($password),
            'role' => 'super_admin',
            'store_id' => null,
        ]
    );

    if ($user->wasRecentlyCreated) {
        $this->info('تم إنشاء مسؤول النظام بنجاح.');
    } else {
        $this->info('مسؤول النظام موجود مسبقاً. تم تحديث كلمة المرور.');
        $user->update(['password' => Hash::make($password)]);
    }
    $this->line("البريد: {$email}");
    $this->line('الدخول من: /admin/login');
    return 0;
})->purpose('إنشاء مسؤول نظام واحد فقط (بدون بيانات افتراضية أخرى)');

/*
| حذف كل البيانات التي أضافها php artisan db:seed (مسح البيانات الافتراضية فقط).
| بعد التنفيذ شغّل: php artisan admin:create لإنشاء مسؤول نظام من جديد.
| تحذير: يحذف كل المستخدمين والطلبات والمتاجر والمنتجات والفئات ومدن التوصيل والإعدادات والسائقين.
*/
Artisan::command('seed:clear', function () {
    if (! $this->confirm('هل تريد حذف كل البيانات المُنبتة (مستخدمون، متاجر، منتجات، طلبات، فئات، إلخ)؟')) {
        return 0;
    }
    $tables = [
        'order_items', 'orders', 'cart_items', 'products', 'categories',
        'delivery_cities', 'settings', 'drivers', 'stores', 'users',
        'advertisements',
    ];
    Schema::disableForeignKeyConstraints();
    foreach ($tables as $table) {
        if (Schema::hasTable($table)) {
            DB::table($table)->truncate();
            $this->line("تم تفريغ: {$table}");
        }
    }
    Schema::enableForeignKeyConstraints();
    $this->info('تم حذف البيانات المُنبتة. شغّل: php artisan admin:create');
    return 0;
})->purpose('حذف كل البيانات التي أضافها db:seed');
