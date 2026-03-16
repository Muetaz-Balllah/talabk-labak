<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

/**
 * إدارة المنتجات: اعتماد المنتجات وحذفها من لوحة الإدارة.
 */
class ProductController extends Controller
{
    public function approve(Product $product)
    {
        $product->update(['is_approved' => true]);

        return back()->with('success', 'تم اعتماد المنتج لعرضه في الموقع.');
    }

    public function reject(Product $product)
    {
        $product->update(['is_approved' => false]);

        return back()->with('success', 'تم إلغاء اعتماد المنتج. لن يظهر للعملاء.');
    }

    public function deactivate(Product $product)
    {
        $product->update(['is_active' => false]);

        return back()->with('success', 'تم إيقاف عرض المنتج في الموقع.');
    }

    public function activate(Product $product)
    {
        $product->update(['is_active' => true]);

        return back()->with('success', 'تم تفعيل عرض المنتج.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return back()->with('success', 'تم حذف المنتج.');
    }
}
