<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

/**
 * سلة الضيف: تخزين معرف المنتج والكمية في الجلسة فقط.
 * لا يتطلب حساب مستخدم — للوضوح نُفصل المنطق هنا.
 */
class GuestCartService
{
    private const SESSION_KEY = 'guest_cart';

    /** إرجاع المحتويات الحالية: [ product_id => quantity ] */
    public function all(): array
    {
        return session(self::SESSION_KEY, []);
    }

    /** إضافة أو تحديث كمية منتج */
    public function add(int $productId, int $quantity = 1): void
    {
        $cart = $this->all();
        $cart[$productId] = ($cart[$productId] ?? 0) + $quantity;
        session([self::SESSION_KEY => $cart]);
    }

    /** تحديث كمية منتج */
    public function update(int $productId, int $quantity): void
    {
        if ($quantity < 1) {
            $this->remove($productId);
            return;
        }
        $cart = $this->all();
        $cart[$productId] = $quantity;
        session([self::SESSION_KEY => $cart]);
    }

    /** حذف منتج من السلة */
    public function remove(int $productId): void
    {
        $cart = $this->all();
        unset($cart[$productId]);
        session([self::SESSION_KEY => $cart]);
    }

    /** تفريغ السلة (بعد إتمام الطلب) */
    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    /** عدد العناصر (مجموع الكميات) */
    public function count(): int
    {
        return (int) array_sum($this->all());
    }

    /**
     * جلب المنتجات مع الكميات من قاعدة البيانات.
     * يُستخدم لعرض السلة وصفحة الدفع.
     */
    public function getItemsWithProducts(): Collection
    {
        $cart = $this->all();
        if (empty($cart)) {
            return collect();
        }

        $products = Product::whereIn('id', array_keys($cart))
            ->where('is_active', true)
            ->with('store')
            ->get()
            ->keyBy('id');

        $items = collect();
        foreach ($cart as $productId => $quantity) {
            $product = $products->get($productId);
            if ($product) {
                $items->push((object) [
                    'product_id' => $product->id,
                    'product' => $product,
                    'quantity' => (int) $quantity,
                ]);
            }
        }

        return $items;
    }
}
