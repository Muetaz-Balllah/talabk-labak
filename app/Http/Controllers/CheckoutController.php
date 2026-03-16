<?php

namespace App\Http\Controllers;

use App\Models\DeliveryCity;
use App\Models\Order;
use App\Models\OrderItem;
use App\Rules\LibyanPhone;
use App\Services\GuestCartService;
use Illuminate\Http\Request;

/**
 * إتمام الطلب: يعمل للمستخدم المسجّل وللضيف.
 * الضيف يُدخل اسمه ورقم الهاتف والعنوان فقط — بدون إنشاء حساب.
 */
class CheckoutController extends Controller
{
    public function __construct(
        private GuestCartService $guestCart
    ) {}

    public function index()
    {
        if (auth()->check()) {
            $items = auth()->user()->cartItems()->with('product.store')->get();
        } else {
            $items = $this->guestCart->getItemsWithProducts();
        }

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'السلة فارغة.');
        }

        $subtotal = $items->sum(fn ($i) => ($i->product->price ?? 0) * ($i->quantity ?? 0));
        $deliveryFee = 0;
        $firstCity = DeliveryCity::orderBy('name')->first();
        if ($firstCity) {
            if ($subtotal >= 100000) {
                $deliveryFee = (float) ($firstCity->price3 ?? 0);
            } elseif ($subtotal >= 50000) {
                $deliveryFee = (float) ($firstCity->price2 ?? 0);
            } else {
                $deliveryFee = (float) ($firstCity->price1 ?? 0);
            }
        }
        $total = $subtotal + $deliveryFee;

        return view('checkout.index', [
            'items' => $items,
            'isGuest' => ! auth()->check(),
            'subtotal' => $subtotal,
            'deliveryFee' => $deliveryFee,
            'total' => $total,
        ]);
    }

    public function store(Request $request)
    {
        $isGuest = ! auth()->check();

        if ($isGuest) {
            $request->validate([
                'guest_name' => 'required|string|min:2|max:255',
                'guest_phone' => ['required', 'string', 'max:20', new LibyanPhone],
                'guest_address' => 'required|string|max:500',
                'guest_notes' => 'nullable|string|max:500',
                'location_map_url' => 'nullable|string|max:500|url',
            ]);
            $items = $this->guestCart->getItemsWithProducts();
        } else {
            $request->validate([
                'delivery_address' => 'required|string|max:500',
                'delivery_phone' => ['required', 'string', 'max:20', new LibyanPhone],
                'delivery_notes' => 'nullable|string|max:500',
                'location_map_url' => 'nullable|string|max:500|url',
            ]);
            $items = auth()->user()->cartItems()->with('product')->get();
        }

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'السلة فارغة.');
        }

        foreach ($items as $item) {
            $product = $item->product ?? $item->product;
            $qty = $item->quantity ?? $item->quantity;
            $stock = (int) $product->stock;
            if ($qty > $stock) {
                return redirect()->route('cart.index')->with('error', 'الكمية المطلوبة من «' . $product->name . '» تتجاوز المتاح (' . $stock . '). حدّث السلة.');
            }
        }

        $subtotal = $items->sum(function ($item) {
            $product = $item->product ?? $item->product;
            $qty = $item->quantity ?? $item->quantity;
            return ($product->price ?? 0) * $qty;
        });

        $deliveryFee = 0;
        $firstCity = DeliveryCity::orderBy('name')->first();
        if ($firstCity) {
            if ($subtotal >= 100000) {
                $deliveryFee = (float) ($firstCity->price3 ?? 0);
            } elseif ($subtotal >= 50000) {
                $deliveryFee = (float) ($firstCity->price2 ?? 0);
            } else {
                $deliveryFee = (float) ($firstCity->price1 ?? 0);
            }
        }

        $total = $subtotal + $deliveryFee;

        $orderData = [
            'status' => 'pending',
            'delivery_fee' => $deliveryFee,
            'total' => $total,
        ];

        if ($isGuest) {
            $orderData['user_id'] = null;
            $orderData['guest_name'] = $request->guest_name;
            $orderData['guest_phone'] = $request->guest_phone;
            $orderData['guest_address'] = $request->guest_address;
            $orderData['guest_notes'] = $request->guest_notes;
            $orderData['delivery_address'] = $request->guest_address;
            $orderData['delivery_phone'] = $request->guest_phone;
            $orderData['delivery_city'] = null;
            $orderData['location_map_url'] = $request->location_map_url;
        } else {
            $orderData['user_id'] = auth()->id();
            $orderData['delivery_address'] = $request->delivery_address;
            $orderData['delivery_phone'] = $request->delivery_phone;
            $orderData['delivery_city'] = null;
            $orderData['guest_notes'] = $request->delivery_notes;
            $orderData['location_map_url'] = $request->location_map_url;
        }

        $order = Order::create($orderData);

        foreach ($items as $item) {
            $product = $item->product ?? $item->product;
            $product->loadMissing('store');
            $qty = $item->quantity ?? $item->quantity;
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'store_id' => $product->store_id,
                'quantity' => $qty,
                'price' => $product->price,
            ]);
            // المخزون يُخصم من السلة عند الإضافة/الزيادة — لا نخصم مرة ثانية عند إتمام الطلب
            // (المطاعم والكافيهات لا نخفض مخزونها أصلاً)
        }

        if ($isGuest) {
            $this->guestCart->clear();
        } else {
            auth()->user()->cartItems()->delete();
        }

        return redirect()
            ->route('home')
            ->with('success', 'تم إنشاء الطلب بنجاح. رقم الطلب: ' . $order->order_code)
            ->with('order_code', $order->order_code);
    }
}
