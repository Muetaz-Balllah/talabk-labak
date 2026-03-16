<?php

namespace Database\Seeders;

use App\Models\DeliveryCity;
use Illuminate\Database\Seeder;

class DeliveryCitySeeder extends Seeder
{
    public function run(): void
    {
        $cities = [
            ['name' => 'طرابلس', 'price1' => 15, 'price2' => 10, 'price3' => 7],
            ['name' => 'بنغازي', 'price1' => 20, 'price2' => 15, 'price3' => 10],
            ['name' => 'مصراتة', 'price1' => 18, 'price2' => 12, 'price3' => 8],
            ['name' => 'سبها', 'price1' => 25, 'price2' => 18, 'price3' => 12],
            ['name' => 'طبرق', 'price1' => 22, 'price2' => 16, 'price3' => 11],
            ['name' => 'البيضاء', 'price1' => 20, 'price2' => 14, 'price3' => 9],
        ];

        foreach ($cities as $city) {
            DeliveryCity::firstOrCreate(
                ['name' => $city['name']],
                $city
            );
        }
    }
}
