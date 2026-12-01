<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('name')
            ->get();

        $featuredProducts = Product::with(['category', 'variants' => fn ($q) => $q->where('is_active', true)])
            ->where('is_active', true)
            ->where('is_featured', true)
            ->latest()
            ->take(8)
            ->get();

        $latestProducts = Product::with(['category', 'variants' => fn ($q) => $q->where('is_active', true)])
            ->where('is_active', true)
            ->latest()
            ->take(8)
            ->get();

        return view('home', compact('categories', 'featuredProducts', 'latestProducts'));
    }

    public function catalog(Request $request)
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $availableColors = ProductVariant::where('is_active', true)
            ->select('color_name', 'color_hex')
            ->distinct()
            ->orderBy('color_name')
            ->get();

        $query = Product::with(['category', 'variants' => fn ($q) => $q->where('is_active', true)])
            ->where('is_active', true);

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('material', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($categorySlug = $request->input('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        if ($color = $request->input('color')) {
            $query->whereHas('variants', fn ($q) => $q->where('is_active', true)->where('color_name', $color)->where('stock', '>', 0));
        }

        if ($request->boolean('in_stock')) {
            $query->whereHas('variants', fn ($q) => $q->where('is_active', true)->where('stock', '>', 0));
        }

        match ($request->input('sort', 'latest')) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'name_asc' => $query->orderBy('name', 'asc'),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        return view('catalog.index', compact('products', 'categories', 'availableColors'));
    }

    public function show(string $slug)
    {
        $product = Product::with(['category', 'variants' => fn ($q) => $q->where('is_active', true)->orderByDesc('stock')])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $relatedProducts = Product::with(['category', 'variants' => fn ($q) => $q->where('is_active', true)])
            ->where('is_active', true)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('catalog.show', compact('product', 'relatedProducts'));
    }
}

