<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function show(Product $product)
    {
        if (! $product->is_active || ! $product->is_approved) {
            abort(404);
        }
        $product->load(['store', 'category']);

        return view('product.show', compact('product'));
    }
}
