<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use App\Models\Category;
use App\Models\DeliveryCity;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Store;

class HomeController extends Controller
{
    public function index()
    {
        $deliveryCities = DeliveryCity::orderBy('name')->get();
        $targetAmount = (float) Setting::get('target_amount', '2000');
        $currentAmount = (float) Setting::get('current_amount', '0');
        $active = filter_var(Setting::get('target_active', '1'), FILTER_VALIDATE_BOOLEAN);
        $ads = Advertisement::orderBy('order')->orderBy('id')->get();

        // فئات تسوق عام
        $categoriesGeneral = Category::whereNull('parent_id')
            ->where(function ($q) {
                $q->whereNull('section')->orWhere('section', 'general');
            })
            ->with('children')
            ->orderBy('order')
            ->get();

        // فئات مطاعم وكافيهات (قسم واحد)
        $categoriesFood = Category::whereNull('parent_id')
            ->where('section', 'food')
            ->with('children')
            ->orderBy('order')
            ->get();

        $limit = 12;
        $productQueryStore = fn () => Product::where('is_active', true)->where('is_approved', true)
            ->whereHas('store', fn ($q) => $q->where('status', 'approved')->where('type', 'store'))
            ->with('store');
        $productQueryFood = fn () => Product::where('is_active', true)->where('is_approved', true)
            ->whereHas('store', fn ($q) => $q->where('status', 'approved')->whereIn('type', ['restaurant', 'cafe']))
            ->with('store');

        $featuredGeneral = $productQueryStore()->where('is_featured', true)->latest()->take($limit)->get();
        $trendingGeneral = Product::where('is_active', true)->where('is_approved', true)
            ->whereHas('store', fn ($q) => $q->where('status', 'approved')->where('type', 'store'))
            ->withCount('orderItems')->with('store')
            ->orderByDesc('order_items_count')->take($limit)->get();
        $newGeneral = $productQueryStore()->latest()->take($limit)->get();

        $featuredFood = $productQueryFood()->where('is_featured', true)->latest()->take($limit)->get();
        $trendingFood = Product::where('is_active', true)->where('is_approved', true)
            ->whereHas('store', fn ($q) => $q->where('status', 'approved')->whereIn('type', ['restaurant', 'cafe']))
            ->withCount('orderItems')->with('store')
            ->orderByDesc('order_items_count')->take($limit)->get();
        $newFood = $productQueryFood()->latest()->take($limit)->get();

        $stores = Store::where('status', 'approved')->latest()->take(6)->get();

        return view('home', compact(
            'categoriesGeneral',
            'categoriesFood',
            'featuredGeneral',
            'trendingGeneral',
            'newGeneral',
            'featuredFood',
            'trendingFood',
            'newFood',
            'stores',
            'deliveryCities',
            'targetAmount',
            'currentAmount',
            'active',
            'ads'
        ));
    }
}
