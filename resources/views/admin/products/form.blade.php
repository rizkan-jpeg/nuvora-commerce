<x-layouts.admin :title="$product->exists ? 'Edit '.$product->name : 'New product'">
    <form method="post" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" class="grid gap-6 xl:grid-cols-3" novalidate>
        @csrf
        @if ($product->exists) @method('put') @endif

        <div class="space-y-6 xl:col-span-2">
            <section class="panel space-y-5 p-5">
                <h2 class="font-medium">Details</h2>
                <x-field name="name" label="Name" :value="$product->name" required maxlength="120" />
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-field name="slug" label="URL slug" :value="$product->slug" hint="Leave empty to generate from the name." />
                    <x-field name="sku" label="SKU" :value="$product->sku" required placeholder="NV-LIV-0101" />
                </div>
                <x-field name="summary" label="Short summary" :value="$product->summary" required maxlength="200" hint="Shown on the product page under the price." />
                <x-field name="description" label="Description" type="textarea" rows="7" :value="$product->description" required hint="Separate paragraphs with a blank line." />
            </section>

            <section class="panel p-5">
                <h2 class="font-medium">Pricing & stock</h2>
                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <x-field name="price" label="Price (Rp)" type="number" min="1000" step="1000" :value="$product->price" required />
                    <x-field name="compare_at_price" label="Compare-at price (Rp)" type="number" min="0" step="1000" :value="$product->compare_at_price" hint="Optional. Shows the product as on sale." />
                    @if ($product->exists)
                        <div>
                            <p class="field-label">Stock</p>
                            <p class="text-sm"><span class="text-lg font-semibold tabular-nums">{{ $product->stock }}</span> · <a href="{{ route('admin.inventory.show', $product) }}" class="link">Adjust in Inventory</a></p>
                            <p class="mt-1 text-[12px] text-muted">Stock changes are logged, so they're made from Inventory.</p>
                        </div>
                    @else
                        <x-field name="stock" label="Opening stock" type="number" min="0" :value="0" required />
                    @endif
                    <x-field name="low_stock_threshold" label="Low-stock alert at" type="number" min="0" :value="$product->low_stock_threshold" required />
                </div>
            </section>

            <section class="panel p-5">
                <h2 class="font-medium">Attributes</h2>
                <div class="mt-5 grid gap-5 sm:grid-cols-3">
                    <x-field name="material" label="Material" :value="$product->material" />
                    <x-field name="dimensions" label="Dimensions" :value="$product->dimensions" />
                    <x-field name="color" label="Colour" :value="$product->color" />
                </div>
            </section>
        </div>

        <div class="space-y-6">
            <section class="panel space-y-4 p-5">
                <h2 class="font-medium">Visibility</h2>
                <div>
                    <label for="category_id" class="field-label">Category</label>
                    <select id="category_id" name="category_id" class="field-input" required>
                        <option value="">Choose…</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((int) old('category_id', $product->category_id) === $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active)) class="size-4 accent-ink"> Visible in the shop</label>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured)) class="size-4 accent-ink"> Feature on the home page</label>
            </section>

            <section class="panel space-y-4 p-5">
                <h2 class="font-medium">Image</h2>
                @if ($product->exists)
                    <x-shop.product-art :product="$product" class="aspect-[4/5] w-full max-w-[220px]" />
                @endif
                <div hidden><img id="image-preview" alt="Preview of the selected image" class="aspect-[4/5] w-full max-w-[220px] object-cover"></div>
                <div>
                    <label for="image" class="field-label">Upload photo</label>
                    <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp" data-image-preview="#image-preview" class="block w-full text-sm file:mr-3 file:rounded-sm file:border file:border-ink file:bg-white file:px-3 file:py-1.5 file:text-sm">
                    <p class="mt-1.5 text-[12px] text-muted">JPG, PNG or WebP, up to 2 MB, at least 400 × 400 px. Use only images you have the right to publish.</p>
                    @error('image')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                @if ($product->image_path)
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remove_image" value="1" class="size-4 accent-ink"> Remove photo and use the illustration</label>
                @endif
                <p class="text-[12px] text-muted">Without a photo, the shop shows a generated illustration:</p>
                <div class="grid grid-cols-2 gap-3">
                    <div><label for="art_shape" class="field-label">Shape</label><select id="art_shape" name="art_shape" class="field-input">@foreach ($shapes as $s)<option value="{{ $s }}" @selected(old('art_shape', $product->art_shape) === $s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
                    <div><label for="art_tone" class="field-label">Tone</label><select id="art_tone" name="art_tone" class="field-input">@foreach ($tones as $t)<option value="{{ $t }}" @selected(old('art_tone', $product->art_tone) === $t)>{{ ucfirst($t) }}</option>@endforeach</select></div>
                </div>
            </section>

            <div class="flex gap-3">
                <button class="btn-primary flex-1">{{ $product->exists ? 'Save changes' : 'Create product' }}</button>
                <a href="{{ route('admin.products.index') }}" class="btn-ghost">Cancel</a>
            </div>
        </div>
    </form>
</x-layouts.admin>
