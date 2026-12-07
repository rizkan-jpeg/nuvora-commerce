<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PromoType;
use App\Http\Controllers\Controller;
use App\Models\Promo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PromoController extends Controller
{
    public function index(): View
    {
        return view('admin.promos.index', ['promos' => Promo::latest()->paginate(15)]);
    }

    public function create(): View
    {
        return view('admin.promos.form', ['promo' => new Promo(['is_active' => true, 'type' => PromoType::Percent, 'min_subtotal' => 0])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $promo = Promo::create($this->validated($request));

        return redirect()->route('admin.promos.index')->with('status', "Promo {$promo->code} created.");
    }

    public function edit(Promo $promo): View
    {
        return view('admin.promos.form', ['promo' => $promo]);
    }

    public function update(Request $request, Promo $promo): RedirectResponse
    {
        $promo->update($this->validated($request, $promo));

        return redirect()->route('admin.promos.index')->with('status', "Promo {$promo->code} updated.");
    }

    public function destroy(Promo $promo): RedirectResponse
    {
        // Orders keep the code as text, so deleting a promo never breaks history.
        $promo->delete();

        return back()->with('status', "Promo {$promo->code} deleted.");
    }

    private function validated(Request $request, ?Promo $promo = null): array
    {
        $request->merge([
            'code' => strtoupper(trim((string) $request->input('code'))),
            'is_active' => $request->boolean('is_active'),
        ]);

        return $request->validate([
            'code' => ['required', 'string', 'max:30', 'regex:/^[A-Z0-9]+$/', Rule::unique('promos')->ignore($promo)],
            'description' => ['nullable', 'string', 'max:160'],
            'type' => ['required', Rule::enum(PromoType::class)],
            'value' => ['required', 'integer', 'min:1', Rule::when($request->input('type') === 'percent', 'max:90')],
            'max_discount' => ['nullable', 'integer', 'min:1000'],
            'min_subtotal' => ['required', 'integer', 'min:0'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
            'is_active' => ['boolean'],
        ], ['code.regex' => 'Use only letters and numbers, e.g. WELCOME10.']);
    }
}
