<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\InventoryService;
use App\Support\ProductArt;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'category' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:active,inactive,low'],
        ]);

        $products = Product::with('category')
            ->filter(['q' => $filters['q'] ?? null, 'category' => $filters['category'] ?? null, 'sort' => 'name'])
            ->when(($filters['status'] ?? null) === 'active', fn ($q) => $q->where('is_active', true))
            ->when(($filters['status'] ?? null) === 'inactive', fn ($q) => $q->where('is_active', false))
            ->when(($filters['status'] ?? null) === 'low', fn ($q) => $q->lowStock())
            ->paginate(15)->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'categories' => Category::orderBy('sort_order')->get(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', $this->formData(new Product([
            'is_active' => true, 'low_stock_threshold' => 5, 'art_shape' => 'vase', 'art_tone' => 'sand',
        ])));
    }

    public function store(ProductRequest $request, InventoryService $inventory): RedirectResponse
    {
        $data = $request->safe()->except(['image', 'remove_image', 'stock']);
        $initialStock = (int) $request->validated('stock');

        $product = DB::transaction(function () use ($data, $initialStock, $request, $inventory) {
            $product = Product::create($data + ['stock' => 0]);
            if ($initialStock > 0) {
                $inventory->adjust($product, $initialStock, 'initial', $request->user(), 'Stock entered when the product was created.');
            }

            return $product;
        });

        if ($request->hasFile('image')) {
            $product->update(['image_path' => $request->file('image')->store('products', 'public')]);
        }

        return redirect()->route('admin.products.index')->with('status', "Product “{$product->name}” created.");
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', $this->formData($product));
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->safe()->except(['image', 'remove_image', 'stock']);

        if ($request->hasFile('image') || $request->boolean('remove_image')) {
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }
            $data['image_path'] = $request->hasFile('image')
                ? $request->file('image')->store('products', 'public')
                : null;
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('status', "Product “{$product->name}” updated.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        // Products that were ordered are kept for order history; hide them instead.
        if ($product->orderItems()->exists()) {
            $product->update(['is_active' => false]);

            return back()->with('status', "“{$product->name}” has orders, so it was hidden from the shop instead of deleted.");
        }

        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }
        $product->delete();

        return back()->with('status', "Product “{$product->name}” deleted.");
    }

    private function formData(Product $product): array
    {
        return [
            'product' => $product,
            'categories' => Category::orderBy('sort_order')->get(),
            'shapes' => ProductArt::SHAPES,
            'tones' => array_keys(ProductArt::TONES),
        ];
    }
}
