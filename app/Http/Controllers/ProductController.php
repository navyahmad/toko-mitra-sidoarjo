<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Katalog produk
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search'      => ['nullable', 'string', 'max:100'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'min_price'   => ['nullable', 'numeric', 'min:0'],
            'max_price'   => ['nullable', 'numeric', 'min:0'],
            'sort'        => ['nullable', 'string', 'in:latest,price_asc,price_desc,rating'],
        ]);

        $query = Product::with('category')
            ->where('is_active', true);

        if (!empty($validated['search'])) {
            $query->where('name', 'like', '%' . $validated['search'] . '%');
        }

        if (!empty($validated['category_id'])) {
            $query->where('category_id', $validated['category_id']);
        }

        if (!empty($validated['min_price'])) {
            $query->where('price', '>=', $validated['min_price']);
        }
        if (!empty($validated['max_price'])) {
            $query->where('price', '<=', $validated['max_price']);
        }

        match ($validated['sort'] ?? 'latest') {
            'price_asc'  => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'rating'     => $query->orderBy('rating_avg', 'desc'),
            default      => $query->latest(),
        };

        $products   = $query->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('products.index', compact('products', 'categories'));
    }

    // Detail produk
    public function show(int $id)
    {
        $product = Product::with([
            'category',
            'testimonials' => fn($q) => $q->where('is_approved', true)->latest()->take(5),
        ])->findOrFail($id);

        $product->updateRatings();

        return view('products.show', compact('product'));
    }
}
