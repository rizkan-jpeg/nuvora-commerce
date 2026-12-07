<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\CheckoutException;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'low' => ['nullable', 'boolean'],
        ]);

        return view('admin.inventory.index', [
            'products' => Product::with('category')
                ->filter(['q' => $filters['q'] ?? null, 'sort' => 'name'])
                ->when($filters['low'] ?? false, fn ($q) => $q->lowStock())
                ->paginate(20)->withQueryString(),
            'lowCount' => Product::lowStock()->count(),
            'filters' => $filters,
        ]);
    }

    public function show(Product $product): View
    {
        return view('admin.inventory.show', [
            'product' => $product,
            'movements' => $product->inventoryMovements()->with('user')->paginate(20),
            'reasons' => ['restock', 'adjustment'],
        ]);
    }

    public function store(Request $request, Product $product, InventoryService $inventory): RedirectResponse
    {
        $data = $request->validate([
            'change' => ['required', 'integer', 'not_in:0', 'min:-100000', 'max:100000'],
            'reason' => ['required', Rule::in(['restock', 'adjustment'])],
            'note' => ['nullable', 'string', 'max:255'],
        ], ['change.not_in' => 'Enter a positive or negative number.']);

        if ($data['reason'] === 'restock' && $data['change'] < 0) {
            return back()->withErrors(['change' => 'A restock must add stock. Use “Manual adjustment” to remove stock.'])->withInput();
        }

        try {
            $inventory->adjust($product, $data['change'], $data['reason'], $request->user(), $data['note'] ?? null);
        } catch (CheckoutException $e) {
            return back()->withErrors(['change' => $e->getMessage()])->withInput();
        }

        return back()->with('status', "Stock for “{$product->name}” is now {$product->stock}.");
    }
}
