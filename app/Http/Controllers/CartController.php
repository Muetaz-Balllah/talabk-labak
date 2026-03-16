<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Services\GuestCartService;
use Illuminate\Http\Request;

/**
 * السلة: تعمل للمستخدم المسجّل (قاعدة البيانات) وللضيف (الجلسة).
 * الضيف لا يحتاج حساب — فقط إضافة للسلة ثم إدخال بياناته عند إتمام الطلب.
 */
class CartController extends Controller
{
    public function __construct(
        private GuestCartService $guestCart
    ) {}

    public function index()
    {
        if (auth()->check()) {
            $items = auth()->user()->cartItems()->with('product.store')->get();
            return view('cart.index', [
                'items' => $items,
                'isGuest' => false,
            ]);
        }

        $items = $this->guestCart->getItemsWithProducts();
        return view('cart.index', [
            'items' => $items,
            'isGuest' => true,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1|max:999',
        ]);

        $product = Product::with('store')->findOrFail($request->product_id);
        if (! $product->is_active || ! $product->is_approved) {
            $msg = 'المنتج غير متاح.';
            return $request->expectsJson() ? response()->json(['success' => false, 'message' => $msg], 422) : back()->with('error', $msg);
        }

        $quantity = (int) $request->input('quantity', 1);
        $isFoodService = $product->store && $product->store->isFoodService();
        if (! $isFoodService) {
            $quantity = min($quantity, max(0, (int) $product->stock));
            if ($quantity < 1) {
                $msg = 'الكمية المتاحة: ' . $product->stock . ' — لا يمكن الطلب أكثر من المتاح.';
                return $request->expectsJson() ? response()->json(['success' => false, 'message' => $msg], 422) : back()->with('error', $msg);
            }
        } else {
            $quantity = max(1, $quantity);
        }

        if (auth()->check()) {
            $cartItem = CartItem::firstOrNew([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
            ]);
            $newQty = ($cartItem->exists ? $cartItem->quantity : 0) + $quantity;
            if (! $isFoodService) {
                $newQty = min($newQty, (int) $product->stock);
            }
            $cartItem->quantity = $newQty;
            $cartItem->save();
            // حجز المخزون: خصم الكمية المضافة (المطاعم/كافيهات لا نخفض مخزون)
            if (! $isFoodService && $quantity > 0) {
                $product->decrement('stock', $quantity);
            }
        } else {
            $current = $this->guestCart->all()[$product->id] ?? 0;
            $newQty = $current + $quantity;
            if (! $isFoodService) {
                $newQty = min($newQty, (int) $product->stock);
            }
            $this->guestCart->update($product->id, $newQty);
            if ($newQty < 1) {
                $this->guestCart->remove($product->id);
            } elseif (! $isFoodService && $quantity > 0) {
                $product->decrement('stock', $quantity);
            }
        }

        $cartCount = auth()->check()
            ? auth()->user()->cartItems()->sum('quantity')
            : $this->guestCart->count();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'تمت الإضافة إلى السلة.',
                'cart_count' => $cartCount,
            ]);
        }
        return back()->with('success', 'تمت الإضافة إلى السلة.');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        if ($cartItem->user_id !== auth()->id()) {
            abort(403, 'غير مصرح بتعديل هذا العنصر.');
        }
        $request->validate(['quantity' => 'required|integer|min:0|max:999']);
        $product = $cartItem->product;
        $isFoodService = $product->store && $product->store->isFoodService();
        $max = $isFoodService ? 999 : max(1, (int) $product->stock);
        $qty = min((int) $request->quantity, $max);
        if ($qty < 1) {
            $cartItem->delete();
            if ($request->expectsJson()) {
                $cartTotal = auth()->user()->cartItems()->with('product')->get()->sum(fn ($i) => $i->product->price * $i->quantity);
                return response()->json(['success' => true, 'removed' => true, 'quantity' => 0, 'line_total' => 0, 'cart_total' => $cartTotal]);
            }
            return back()->with('success', 'تم حذف العنصر من السلة.');
        }
        $cartItem->update(['quantity' => $qty]);
        $lineTotal = (float) $product->price * $qty;
        $cartTotal = auth()->user()->cartItems()->with('product')->get()->sum(fn ($i) => $i->product->price * $i->quantity);
        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'quantity' => $qty, 'line_total' => $lineTotal, 'cart_total' => $cartTotal]);
        }
        return back()->with('success', 'تم تحديث السلة.');
    }

    /**
     * تحديث كمية عنصر في السلة — يعمل للضيف (product_id) وللمستخدم المسجّل (cart_item_id).
     * يُستدعى عبر AJAX من صفحة السلة لضمان حفظ التغيير فعلياً.
     */
    public function updateQuantity(Request $request)
    {
        $isAuth = auth()->check();
        if ($isAuth) {
            $request->validate([
                'cart_item_id' => 'required|exists:cart_items,id',
                'quantity' => 'required|integer|min:0|max:999',
            ]);
            $cartItem = CartItem::with('product.store')->findOrFail($request->cart_item_id);
            if ($cartItem->user_id !== auth()->id()) {
                abort(403, 'غير مصرح بتعديل هذا العنصر.');
            }
            $product = $cartItem->product;
            $product->loadMissing('store');
            $isFoodService = $product->store && $product->store->isFoodService();
            $oldQty = (int) $cartItem->quantity;
            $max = $isFoodService ? 999 : max(1, (int) $product->stock);
            $qty = min((int) $request->quantity, $max);
            if ($qty < 1) {
                if (! $isFoodService && $oldQty > 0) {
                    $product->increment('stock', $oldQty);
                }
                $cartItem->delete();
                $cartTotal = auth()->user()->cartItems()->with('product')->get()->sum(fn ($i) => $i->product->price * $i->quantity);
                return $request->expectsJson()
                    ? response()->json(['success' => true, 'removed' => true, 'quantity' => 0, 'line_total' => 0, 'cart_total' => $cartTotal])
                    : redirect()->route('cart.index')->with('success', 'تم حذف العنصر من السلة.');
            }
            if (! $isFoodService) {
                if ($qty > $oldQty) {
                    $product->decrement('stock', $qty - $oldQty);
                } elseif ($qty < $oldQty) {
                    $product->increment('stock', $oldQty - $qty);
                }
            }
            $cartItem->update(['quantity' => $qty]);
            $lineTotal = (float) $product->price * $qty;
            $cartTotal = auth()->user()->cartItems()->with('product')->get()->sum(fn ($i) => $i->product->price * $i->quantity);
            return $request->expectsJson()
                ? response()->json(['success' => true, 'quantity' => $qty, 'line_total' => $lineTotal, 'cart_total' => $cartTotal])
                : redirect()->route('cart.index')->with('success', 'تم تحديث السلة.');
        }

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:0|max:999',
        ]);
        $product = Product::with('store')->findOrFail($request->product_id);
        $product->loadMissing('store');
        $isFoodService = $product->store && $product->store->isFoodService();
        $oldQty = (int) ($this->guestCart->all()[$request->product_id] ?? 0);
        $max = $isFoodService ? 999 : max(1, (int) $product->stock);
        $qty = min((int) $request->quantity, $max);
        if (! $isFoodService) {
            if ($qty < $oldQty) {
                $product->increment('stock', $oldQty - $qty);
            } elseif ($qty > $oldQty) {
                $product->decrement('stock', $qty - $oldQty);
            }
        }
        $this->guestCart->update((int) $request->product_id, $qty);
        $lineTotal = $qty < 1 ? 0 : (float) $product->price * $qty;
        $cartTotal = 0;
        foreach ($this->guestCart->getItemsWithProducts() as $i) {
            $cartTotal += (float) $i->product->price * $i->quantity;
        }
        return $request->expectsJson()
            ? response()->json(['success' => true, 'quantity' => $qty, 'line_total' => $lineTotal, 'cart_total' => $cartTotal, 'removed' => $qty < 1])
            : back()->with('success', 'تم تحديث السلة.');
    }

    public function destroy(CartItem $cartItem)
    {
        if ($cartItem->user_id !== auth()->id()) {
            abort(403, 'غير مصرح بحذف هذا العنصر.');
        }
        $product = $cartItem->product;
        $product->loadMissing('store');
        if ($product->store && ! $product->store->isFoodService() && $cartItem->quantity > 0) {
            $product->increment('stock', $cartItem->quantity);
        }
        $cartItem->delete();
        return back()->with('success', 'تم الحذف من السلة.');
    }

    /** حذف عنصر من سلة الضيف. */
    public function removeItem(Request $request)
    {
        if (auth()->check()) {
            return redirect()->route('cart.index');
        }
        $request->validate(['product_id' => 'required|exists:products,id']);
        $productId = (int) $request->product_id;
        $qty = (int) ($this->guestCart->all()[$productId] ?? 0);
        $this->guestCart->remove($productId);
        if ($qty > 0) {
            $product = Product::with('store')->find($productId);
            if ($product && (!$product->store || ! $product->store->isFoodService())) {
                $product->increment('stock', $qty);
            }
        }
        return back()->with('success', 'تم الحذف من السلة.');
    }
}
