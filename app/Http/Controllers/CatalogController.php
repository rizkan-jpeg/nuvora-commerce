<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        return $this->renderCatalog($request);
    }

    public function category(Request $request, Category $category): View
    {
        return $this->renderCatalog($request, $category);
    }

    public function show(Request $request, Product $product): View
    {
        abort_unless($product->is_active, 404);
        $product->load('category');

        return view('shop.show', [
            'product' => $product,
            'related' => Product::active()->where('category_id', $product->category_id)
                ->whereKeyNot($product->id)->inRandomOrder()->take(4)->get(),
            'inWishlist' => $request->user()?->wishlist()->whereKey($product->id)->exists() ?? false,
        ]);
    }

    private function renderCatalog(Request $request, ?Category $category = null): View
    {
        // Invalid filter values are dropped instead of failing the page.
        $filters = validator($request->query(), [
            'q' => ['nullable', 'string', 'max:80'],
            'min' => ['nullable', 'integer', 'min:0'],
            'max' => ['nullable', 'integer', 'min:0'],
            'material' => ['nullable', 'string', 'max:80'],
            'in_stock' => ['nullable', 'boolean'],
            'sort' => ['nullable', Rule::in(array_keys(Product::SORTS))],
        ])->valid();

        if ($category) {
            $filters['category'] = $category->slug;
        }

        $products = Product::active()->with('category')->filter($filters)
            ->paginate(12)->withQueryString();

        return view('shop.index', [
            'products' => $products,
            'filters' => $filters,
            'currentCategory' => $category,
            'categories' => Category::orderBy('sort_order')->get(),
            'materials' => Product::active()->whereNotNull('material')->distinct()->orderBy('material')->pluck('material'),
            'wishlistIds' => $request->user()?->wishlist()->pluck('products.id')->all() ?? [],
        ]);
    }
}
