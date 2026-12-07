<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate(['q' => ['nullable', 'string', 'max:80']]);

        $customers = User::customers()
            ->when($filters['q'] ?? null, fn ($q, $t) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$t}%")->orWhere('email', 'like', "%{$t}%")))
            ->withCount('orders')
            ->withSum(['orders as lifetime_value' => fn ($q) => $q->whereIn('status', OrderStatus::revenueStatuses())], 'total')
            ->withMax('orders as last_order_at', 'placed_at')
            ->orderBy('name')
            ->paginate(20)->withQueryString();

        return view('admin.customers.index', compact('customers', 'filters'));
    }

    public function show(User $customer): View
    {
        abort_if($customer->isAdmin(), 404);

        return view('admin.customers.show', [
            'customer' => $customer,
            'orders' => $customer->orders()->withCount('items')->latest('placed_at')->get(),
            'lifetimeValue' => $customer->orders()->revenue()->sum('total'),
            'wishlistCount' => $customer->wishlist()->count(),
        ]);
    }
}
