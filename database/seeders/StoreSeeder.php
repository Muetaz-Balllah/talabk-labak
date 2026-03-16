<?php

namespace Database\Seeders;

use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * بيانات افتراضية للاختبار: متاجر (تسوق عام) + مطاعم + كافيهات.
 */
class StoreSeeder extends Seeder
{
    public function run(): void
    {
        $stores = [
            [
                'name' => 'متجر الإلكترونيات الحديث',
                'slug' => 'modern-electronics',
                'type' => 'store',
                'description' => 'هواتف، لابتوبات، إكسسوارات — طرابلس وبنغازي.',
            ],
            [
                'name' => 'متجر البيت السعيد',
                'slug' => 'happy-home',
                'type' => 'store',
                'description' => 'أدوات منزلية ومستلزمات مطبخ — توصيل لجميع المدن الليبية.',
            ],
            [
                'name' => 'متجر الرياضة واللياقة',
                'slug' => 'sport-fitness',
                'type' => 'store',
                'description' => 'ملابس رياضية، معدات، مكملات — خدمة توصيل سريعة.',
            ],
            [
                'name' => 'مطعم البيت الليبي',
                'slug' => 'libyan-home-restaurant',
                'type' => 'restaurant',
                'description' => 'أكلات ليبية تقليدية — وجبات رئيسية ومقبلات وحلويات.',
            ],
            [
                'name' => 'مطعم النخلة',
                'slug' => 'nakheel-restaurant',
                'type' => 'restaurant',
                'description' => 'وجبات عربية ومشويات — توصيل سريع.',
            ],
            [
                'name' => 'كافيه النخيل',
                'slug' => 'cafe-nakheel',
                'type' => 'cafe',
                'description' => 'قهوة ومشروبات ووجبات خفيفة — كافيه ومطعم.',
            ],
            [
                'name' => 'كافيه الراحة',
                'slug' => 'cafe-raha',
                'type' => 'cafe',
                'description' => 'عصائر طازجة وقهوة وحلويات.',
            ],
        ];

        $userEmails = [
            'store1@marketplace.test',
            'store2@marketplace.test',
            'store3@marketplace.test',
            'restaurant1@marketplace.test',
            'restaurant2@marketplace.test',
            'cafe1@marketplace.test',
            'cafe2@marketplace.test',
        ];

        foreach ($stores as $i => $data) {
            $store = Store::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'name' => $data['name'],
                    'type' => $data['type'] ?? 'store',
                    'description' => $data['description'],
                    'status' => 'approved',
                ]
            );

            $email = $userEmails[$i] ?? ('store' . ($i + 1) . '@marketplace.test');
            User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                    'role' => 'store_owner',
                    'store_id' => $store->id,
                ]
            );
        }
    }
}
