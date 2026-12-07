<?php

namespace App\Http\Controllers\Account;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\CheckoutException;
use App\Services\OrderStatusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(private OrderStatusService $statuses) {}

    public function index(Request $request): View
    {
        return view('account.orders.index', [
            'orders' => $request->user()->orders()->withCount('items')->latest('placed_at')->paginate(10),
        ]);
    }

    public function show(Order $order): View
    {
        Gate::authorize('view', $order);
        $order->load(['items.product', 'statusHistory']);

        return view('account.orders.show', ['order' => $order]);
    }

    /** Simulated payment: no gateway is contacted and no payment data is collected. */
    public function pay(Request $request, Order $order): RedirectResponse
    {
        Gate::authorize('pay', $order);

        try {
            $this->statuses->transition($order, OrderStatus::Paid, $request->user(), 'Simulated payment confirmed by customer.');
        } catch (CheckoutException $e) {
            return back()->withErrors(['order' => $e->getMessage()]);
        }

        return back()->with('status', 'Payment simulated successfully. Your order is now paid.');
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        Gate::authorize('cancel', $order);

        $this->statuses->transition($order, OrderStatus::Cancelled, $request->user(), 'Cancelled by customer before payment.');

        return back()->with('status', "Order {$order->number} was cancelled and the items were returned to stock.");
    }
}
