<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * مستخدم افتراضي للاختبار: عميل (للتسوق وطلباتي).
 */
class TestUserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'customer@marketplace.test'],
            [
                'name' => 'عميل تجريبي',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'store_id' => null,
            ]
        );
    }
}
