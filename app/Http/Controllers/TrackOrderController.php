<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrackOrderController extends Controller
{
    public function create(): View
    {
        return view('shop.track', ['order' => null]);
    }

    /** Guests can look up an order with its number plus the account email (both must match). */
    public function store(Request $request): View|RedirectResponse
    {
        $data = $request->validate([
            'number' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255'],
        ]);

        $order = Order::with('statusHistory')
            ->where('number', strtoupper(trim($data['number'])))
            ->whereRelation('user', 'email', strtolower($data['email']))
            ->first();

        if (! $order) {
            return redirect()->route('track.create')->withInput()
                ->withErrors(['number' => 'We could not find an order with that number and email.']);
        }

        return view('shop.track', ['order' => $order]);
    }
}
