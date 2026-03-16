<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * بيانات افتراضية للاختبار: طلبات نموذجية (ضيف + عناصر).
 */
class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::with('store')->where('is_active', true)->take(6)->get();
        if ($products->count() < 2) {
            return;
        }

        // طلب 1: ضيف — منتجان من متاجر مختلفة إن أمكن
        $order1 = Order::firstOrCreate(
            ['order_code' => 'DEMO001'],
            [
                'user_id' => null,
                'guest_name' => 'خالد الضيف',
                'guest_phone' => '0912345678',
                'guest_address' => 'طرابلس، حي الأندلس، بجانب المسجد الكبير',
                'guest_notes' => 'بعد العصر أفضل',
                'status' => 'confirmed',
                'delivery_fee' => 15,
                'total' => 0,
            ]
        );
        $this->addItemsToOrder($order1, $products->take(2), [2, 1]);
        $order1->load('items');
        $this->recalcTotal($order1);

        // طلب 2: ضيف — حالة معلق
        $order2 = Order::firstOrCreate(
            ['order_code' => 'DEMO002'],
            [
                'user_id' => null,
                'guest_name' => 'فاطمة علي',
                'guest_phone' => '0921112233',
                'guest_address' => 'بنغازي، شارع جمال عبد الناصر',
                'guest_notes' => null,
                'status' => 'pending',
                'delivery_fee' => 20,
                'total' => 0,
            ]
        );
        $this->addItemsToOrder($order2, $products->skip(2)->take(2), [1, 3]);
        $order2->load('items');
        $this->recalcTotal($order2);
    }

    private function addItemsToOrder(Order $order, $products, array $quantities): void
    {
        $i = 0;
        foreach ($products as $product) {
            $qty = $quantities[$i] ?? 1;
            OrderItem::firstOrCreate(
                [
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                ],
                [
                    'store_id' => $product->store_id,
                    'quantity' => $qty,
                    'price' => $product->price,
                ]
            );
            $i++;
        }
    }

    private function recalcTotal(Order $order): void
    {
        $order->load('items');
        $subtotal = $order->items->sum(fn ($i) => (float) $i->price * $i->quantity);
        $order->total = $subtotal + (float) $order->delivery_fee;
        $order->save();
    }
}
