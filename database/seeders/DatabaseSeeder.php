<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SuperAdminSeeder::class,
            AdminSeeder::class,
            CategorySeeder::class,
            DeliveryCitySeeder::class,
            SettingSeeder::class,
            StoreSeeder::class,
            ProductSeeder::class,
            DriverSeeder::class,
            TestUserSeeder::class,
            OrderSeeder::class,
        ]);
    }
}
