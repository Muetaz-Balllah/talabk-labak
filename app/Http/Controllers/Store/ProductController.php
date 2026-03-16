<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = auth()->user()->store->products()->with('category')->latest()->paginate(15);

        return view('store.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::orderBy('order')->get();

        return view('store.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|min:2',
            'description' => 'nullable|string|max:2000',
            'price' => 'required|numeric|min:0|max:99999999.99',
            'category_id' => 'nullable|exists:categories,id',
            'stock' => 'nullable|integer|min:0|max:999999',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $store = auth()->user()->store;
        $slug = Str::slug($request->name);
        $base = $slug;
        $i = 0;
        while ($store->products()->where('slug', $slug)->exists()) {
            $slug = $base . '-' . (++$i);
        }

        $data = [
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'stock' => $request->input('stock', 0),
            'is_approved' => false, // تحتاج موافقة الإدارة قبل العرض
        ];
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }
        $store->products()->create($data);

        return redirect()->route('store.products.index')->with('success', 'تم إضافة المنتج. حالته: في انتظار موافقة مسؤول النظام قبل ظهوره في الموقع.');
    }

    public function edit(Product $product)
    {
        if ($product->store_id !== auth()->user()->store->id) {
            abort(403);
        }
        $categories = Category::orderBy('order')->get();

        return view('store.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        if ($product->store_id !== auth()->user()->store->id) {
            abort(403);
        }
        $request->validate([
            'name' => 'required|string|max:255|min:2',
            'description' => 'nullable|string|max:2000',
            'price' => 'required|numeric|min:0|max:99999999.99',
            'category_id' => 'nullable|exists:categories,id',
            'stock' => 'nullable|integer|min:0|max:999999',
            'is_active' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'stock' => $request->input('stock', 0),
            'is_active' => $request->boolean('is_active', true),
            // is_featured يحدده مسؤول النظام فقط — لا يُحدّث من هنا
        ];
        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }
        $product->update($data);

        return redirect()->route('store.products.index')->with('success', 'تم تحديث المنتج.');
    }

    public function destroy(Product $product)
    {
        if ($product->store_id !== auth()->user()->store->id) {
            abort(403);
        }
        $product->delete();

        return redirect()->route('store.products.index')->with('success', 'تم حذف المنتج.');
    }
}
