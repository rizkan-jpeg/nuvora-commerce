<?php

namespace App\Http\Requests;

use App\Support\ProductArt;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => Str::slug($this->input('slug') ?: $this->input('name', '')),
            'sku' => strtoupper(trim((string) $this->input('sku'))),
            'is_active' => $this->boolean('is_active'),
            'is_featured' => $this->boolean('is_featured'),
        ]);
    }

    public function rules(): array
    {
        $product = $this->route('product');

        return [
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['required', 'string', 'max:140', Rule::unique('products')->ignore($product)],
            'sku' => ['required', 'string', 'max:40', 'regex:/^[A-Z0-9\-]+$/', Rule::unique('products')->ignore($product)],
            'summary' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string', 'max:5000'],
            'price' => ['required', 'integer', 'min:1000', 'max:100000000'],
            'compare_at_price' => ['nullable', 'integer', 'gt:price', 'max:100000000'],
            // Stock is only set on creation; later changes go through Inventory so they are logged.
            'stock' => [$product ? 'prohibited' : 'required', 'integer', 'min:0', 'max:100000'],
            'low_stock_threshold' => ['required', 'integer', 'min:0', 'max:1000'],
            'material' => ['nullable', 'string', 'max:80'],
            'dimensions' => ['nullable', 'string', 'max:80'],
            'color' => ['nullable', 'string', 'max:40'],
            'art_shape' => ['required', Rule::in(ProductArt::SHAPES)],
            'art_tone' => ['required', Rule::in(array_keys(ProductArt::TONES))],
            // Only real raster images (content-sniffed, not just by extension), max 2 MB, sane dimensions.
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:min_width=400,min_height=400,max_width=4000,max_height=4000'],
            'remove_image' => ['nullable', 'boolean'],
            'is_active' => ['boolean'],
            'is_featured' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'sku.regex' => 'SKU may contain only letters, numbers and dashes.',
            'compare_at_price.gt' => 'The “compare at” price must be higher than the selling price.',
            'stock.prohibited' => 'Change stock from the Inventory page so the change is logged.',
        ];
    }
}
