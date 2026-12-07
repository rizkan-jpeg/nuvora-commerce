<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(Request $request): View
    {
        return view('shop.wishlist', [
            'products' => $request->user()->wishlist()->with('category')
                ->orderByPivot('created_at', 'desc')->get(),
        ]);
    }

    public function toggle(Request $request, Product $product): RedirectResponse
    {
        $result = $request->user()->wishlist()->toggle($product->id);
        $added = ! empty($result['attached']);

        return back()->with('status', $added
            ? "{$product->name} was saved to your wishlist."
            : "{$product->name} was removed from your wishlist.");
    }
}
