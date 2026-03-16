<?php

namespace Database\Seeders;

use App\Models\Driver;
use Illuminate\Database\Seeder;

/**
 * بيانات افتراضية للاختبار: سائقون معتمدون.
 */
class DriverSeeder extends Seeder
{
    public function run(): void
    {
        $drivers = [
            ['name' => 'أحمد التونسي', 'username' => 'driver1', 'password' => 'password'],
            ['name' => 'محمد الشريف', 'username' => 'driver2', 'password' => 'password'],
        ];

        foreach ($drivers as $d) {
            Driver::firstOrCreate(
                ['username' => $d['username']],
                [
                    'name' => $d['name'],
                    'password' => $d['password'],
                    'status' => 'approved',
                    'balance' => 0,
                    'total_deliveries' => 0,
                ]
            );
        }
    }
}
