<?php

namespace App\View\Composers;

use App\Models\Category;
use App\Services\Cart;
use Illuminate\View\View;

/** Shares the bag count and navigation categories with the storefront layout. */
class CartComposer
{
    public function __construct(private Cart $cart) {}

    public function compose(View $view): void
    {
        $view->with('cartCount', $this->cart->count());
        $view->with('navCategories', once(fn () => Category::orderBy('sort_order')->get(['name', 'slug'])));
    }
}
