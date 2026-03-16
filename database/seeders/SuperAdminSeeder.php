<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@marketplace.test'],
            [
                'name' => 'مسؤول النظام',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
                'store_id' => null,
            ]
        );
    }
}
