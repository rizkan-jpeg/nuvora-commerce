<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\SalesReport;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $report = SalesReport::lastDays(30);

        return view('admin.dashboard', [
            'totals' => $report->totals(),
            'daily' => $report->daily(),
            'topProducts' => $report->topProducts(5),
            'toFulfil' => Order::whereIn('status', [OrderStatus::Paid, OrderStatus::Processing])->count(),
            'awaitingPayment' => Order::where('status', OrderStatus::PendingPayment)->count(),
            'newCustomers' => User::customers()->where('created_at', '>=', $report->from)->count(),
            'lowStock' => Product::lowStock()->where('is_active', true)->orderBy('stock')->take(6)->get(),
            'recentOrders' => Order::with('user')->latest('placed_at')->take(6)->get(),
        ]);
    }
}
