<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $general = [
            ['name' => 'إلكترونيات', 'slug' => 'electronics', 'order' => 1, 'section' => null],
            ['name' => 'ملابس', 'slug' => 'clothing', 'order' => 2, 'section' => null],
            ['name' => 'منزل ومطبخ', 'slug' => 'home-kitchen', 'order' => 3, 'section' => null],
            ['name' => 'رياضة', 'slug' => 'sports', 'order' => 4, 'section' => null],
        ];
        foreach ($general as $cat) {
            Category::updateOrCreate(
                ['slug' => $cat['slug']],
                ['name' => $cat['name'], 'order' => $cat['order'], 'section' => $cat['section'] ?? null]
            );
        }

        // قسم واحد: مطاعم وكافيهات
        $food = [
            ['name' => 'وجبات رئيسية', 'slug' => 'main-dishes', 'order' => 10, 'section' => 'food'],
            ['name' => 'مقبلات', 'slug' => 'starters', 'order' => 11, 'section' => 'food'],
            ['name' => 'حلويات', 'slug' => 'desserts', 'order' => 12, 'section' => 'food'],
            ['name' => 'أكلات سريعة', 'slug' => 'fast-food', 'order' => 13, 'section' => 'food'],
            ['name' => 'قهوة', 'slug' => 'coffee', 'order' => 20, 'section' => 'food'],
            ['name' => 'عصائر', 'slug' => 'juices', 'order' => 21, 'section' => 'food'],
            ['name' => 'مشروبات باردة', 'slug' => 'cold-drinks', 'order' => 22, 'section' => 'food'],
        ];
        foreach ($food as $cat) {
            Category::updateOrCreate(
                ['slug' => $cat['slug']],
                ['name' => $cat['name'], 'order' => $cat['order'], 'section' => $cat['section']]
            );
        }
    }
}
