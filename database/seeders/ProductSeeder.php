<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * منتجات تسوق عام + وجبات مطاعم + مشروبات كافيهات.
 */
class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $stores = Store::where('status', 'approved')->get();
        if ($stores->isEmpty()) {
            return;
        }

        $categories = Category::orderBy('order')->get();
        $catBySlug = $categories->keyBy('slug');

        $productsByStore = [
            'modern-electronics' => [
                ['name' => 'سماعات لاسلكية', 'price' => 85, 'category' => 'electronics', 'desc' => 'سماعات بلوتوث عالية الجودة.'],
                ['name' => 'شاحن متنقل 10000 مللي أمبير', 'price' => 45, 'category' => 'electronics', 'desc' => 'شاحن محمول سريع.'],
                ['name' => 'كابل شحن نوع C', 'price' => 12, 'category' => 'electronics', 'desc' => 'كابل شحن سريع.'],
                ['name' => 'حامل هاتف للسيارة', 'price' => 25, 'category' => 'electronics', 'desc' => 'حامل قابل للتعديل.'],
                ['name' => 'فلاشة USB 32 جيجا', 'price' => 35, 'category' => 'electronics', 'desc' => 'تخزين سريع.'],
            ],
            'happy-home' => [
                ['name' => 'طقم أواني طبخ 5 قطع', 'price' => 120, 'category' => 'home-kitchen', 'desc' => 'أواني غير لاصقة.'],
                ['name' => 'مفرمة كهربائية', 'price' => 65, 'category' => 'home-kitchen', 'desc' => 'للمنزل والمطبخ.'],
                ['name' => 'مكواة بخار', 'price' => 55, 'category' => 'home-kitchen', 'desc' => 'مكواة بخار عمودية.'],
                ['name' => 'ميزان مطبخ رقمي', 'price' => 28, 'category' => 'home-kitchen', 'desc' => 'دقة عالية.'],
                ['name' => 'طقم سكاكين مطبخ', 'price' => 75, 'category' => 'home-kitchen', 'desc' => '6 قطع فولاذ.'],
            ],
            'sport-fitness' => [
                ['name' => 'حبل قفز رياضي', 'price' => 18, 'category' => 'sports', 'desc' => 'مطاط متين.'],
                ['name' => 'سجادة يوغا', 'price' => 42, 'category' => 'sports', 'desc' => 'سمك 6 ملم.'],
                ['name' => 'دمبل 2 كيلو زوج', 'price' => 38, 'category' => 'sports', 'desc' => 'مطلي.'],
                ['name' => 'قناع تدريب', 'price' => 22, 'category' => 'sports', 'desc' => 'تدريب تحمل.'],
                ['name' => 'قارورة ماء رياضية', 'price' => 15, 'category' => 'sports', 'desc' => '750 مل.'],
            ],
            'libyan-home-restaurant' => [
                ['name' => 'بازين', 'price' => 25, 'category' => 'main-dishes', 'desc' => 'وجبة ليبية تقليدية.'],
                ['name' => 'شكشوكة', 'price' => 18, 'category' => 'main-dishes', 'desc' => 'بيض بالطماطم والفلفل.'],
                ['name' => 'مكرونة باللحم', 'price' => 22, 'category' => 'main-dishes', 'desc' => 'مكرونة مع مرق لحم.'],
                ['name' => 'سلطة ليبية', 'price' => 8, 'category' => 'starters', 'desc' => 'سلطة طازجة.'],
                ['name' => 'شوربة عدس', 'price' => 6, 'category' => 'starters', 'desc' => 'شوربة عدس ليبية.'],
                ['name' => 'بقلاوة', 'price' => 5, 'category' => 'desserts', 'desc' => 'حلويات شرقية.'],
                ['name' => 'عصيدة', 'price' => 7, 'category' => 'desserts', 'desc' => 'عصيدة ليبية.'],
            ],
            'nakheel-restaurant' => [
                ['name' => 'شاورما لحم', 'price' => 15, 'category' => 'fast-food', 'desc' => 'شاورما لحم طازجة.'],
                ['name' => 'برجر لحم', 'price' => 18, 'category' => 'fast-food', 'desc' => 'برجر مع البطاطس.'],
                ['name' => 'دجاج مشوي', 'price' => 28, 'category' => 'main-dishes', 'desc' => 'نصف دجاجة مشوية.'],
                ['name' => 'كباب', 'price' => 20, 'category' => 'main-dishes', 'desc' => 'كباب مشوي.'],
                ['name' => 'حمص', 'price' => 5, 'category' => 'starters', 'desc' => 'مقبلات.'],
            ],
            'cafe-nakheel' => [
                ['name' => 'قهوة عربية', 'price' => 5, 'category' => 'coffee', 'desc' => 'كوب قهوة عربية.'],
                ['name' => 'قهوة إسبريسو', 'price' => 6, 'category' => 'coffee', 'desc' => 'إسبريسو.'],
                ['name' => 'عصير برتقال', 'price' => 7, 'category' => 'juices', 'desc' => 'عصير طازج.'],
                ['name' => 'عصير مانجو', 'price' => 8, 'category' => 'juices', 'desc' => 'عصير مانجو طازج.'],
                ['name' => 'ليموناضة', 'price' => 4, 'category' => 'cold-drinks', 'desc' => 'ليموناضة منعشة.'],
                ['name' => 'ساندويتش جبن', 'price' => 12, 'category' => 'main-dishes', 'desc' => 'وجبة خفيفة.'],
            ],
            'cafe-raha' => [
                ['name' => 'كابتشينو', 'price' => 7, 'category' => 'coffee', 'desc' => 'كابتشينو.'],
                ['name' => 'شاي بالنعناع', 'price' => 3, 'category' => 'coffee', 'desc' => 'شاي أخضر بنعناع.'],
                ['name' => 'عصير فراولة', 'price' => 8, 'category' => 'juices', 'desc' => 'عصير فراولة طازج.'],
                ['name' => 'ميلك شيك', 'price' => 9, 'category' => 'cold-drinks', 'desc' => 'ميلك شيك.'],
                ['name' => 'كنافة', 'price' => 10, 'category' => 'desserts', 'desc' => 'كنافة بالجبن.'],
            ],
        ];

        $featuredNames = ['سماعات لاسلكية', 'طقم أواني طبخ 5 قطع', 'سجادة يوغا', 'بازين', 'شاورما لحم', 'قهوة عربية', 'كابتشينو'];

        foreach ($stores as $store) {
            $items = $productsByStore[$store->slug] ?? [];
            foreach ($items as $p) {
                $categoryId = ($catBySlug[$p['category']] ?? $categories->first())?->id;
                $slug = Str::slug($p['name']) . '-' . substr($store->id . '-' . md5($p['name']), 0, 6);
                $isFeatured = in_array($p['name'], $featuredNames);
                $stock = in_array($store->type, ['restaurant', 'cafe']) ? 999 : 50;
                Product::updateOrCreate(
                    ['store_id' => $store->id, 'slug' => $slug],
                    [
                        'category_id' => $categoryId,
                        'name' => $p['name'],
                        'description' => $p['desc'],
                        'price' => $p['price'],
                        'stock' => $stock,
                        'is_active' => true,
                        'is_featured' => $isFeatured,
                    ]
                );
            }
        }
    }
}
