<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'featured' => Product::active()->where('is_featured', true)->with('category')->orderBy('name')->take(8)->get(),
            'newArrivals' => Product::active()->with('category')->latest()->take(4)->get(),
            'categories' => Category::withCount(['products' => fn ($q) => $q->active()])->orderBy('sort_order')->get(),
        ]);
    }
}
