<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Store;
use Illuminate\Http\Request;

/**
 * استكشاف المتاجر فقط (لا منتجات مباشرة).
 * فلترة حسب النوع: تسوق عام (store) أو مطاعم وكافيهات (restaurant).
 */
class ExploreController extends Controller
{
    public function index(Request $request)
    {
        $query = Store::where('status', 'approved')->withCount(['products' => function ($q) {
            $q->where('is_active', true)->where('is_approved', true);
        }]);

        if ($request->filled('type')) {
            if ($request->type === 'restaurant') {
                $query->whereIn('type', ['restaurant', 'cafe']);
            } else {
                $query->where('type', $request->type);
            }
        }
        if ($request->filled('category')) {
            $query->whereHas('products', function ($q) use ($request) {
                $q->where('category_id', $request->category)->where('is_active', true)->where('is_approved', true);
            });
        }
        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->q . '%')
                    ->orWhere('description', 'like', '%' . $request->q . '%');
            });
        }

        $stores = $query->latest()->paginate(12);
        $categories = Category::whereNull('parent_id')->with('children')->orderBy('order')->get();

        return view('explore', compact('stores', 'categories'));
    }
}
