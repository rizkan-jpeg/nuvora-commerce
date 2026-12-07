<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\InventoryMovement;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Fictional NUVORA catalogue. Product names, prices and stock are invented
 * demo data and do not describe real products.
 */
class CatalogSeeder extends Seeder
{
    private const CATEGORIES = [
        ['Living', 'Chairs, sofas, stools and shelving for everyday rooms.'],
        ['Dining', 'Tables made to gather around.'],
        ['Lighting', 'Lamps and candles for warm, low light.'],
        ['Textiles', 'Cushions and throws in natural fibres.'],
        ['Ceramics', 'Stoneware for the table and the shelf.'],
    ];

    // name, category, shape, tone, price, compare_at, stock, material, dimensions, colour, featured, summary
    private const PRODUCTS = [
        ['Lembah Lounge Chair', 'Living', 'chair', 'oat', 4850000, null, 9, 'Teak', 'W 72 × D 78 × H 80 cm', 'Natural', true, 'A low, deep lounge chair in solid teak with a removable linen cushion.'],
        ['Sora Two-Seat Sofa', 'Living', 'sofa', 'stone', 12900000, 14500000, 4, 'Linen', 'W 168 × D 88 × H 76 cm', 'Stone grey', true, 'A compact two-seater with feather-wrapped cushions and a washable linen cover.'],
        ['Senja Three-Seat Sofa', 'Living', 'sofa', 'clay', 16750000, null, 2, 'Bouclé', 'W 214 × D 92 × H 74 cm', 'Terracotta', false, 'A generous three-seater in a warm bouclé weave.'],
        ['Pagi Accent Chair', 'Living', 'chair', 'sage', 3950000, null, 7, 'Oak', 'W 58 × D 62 × H 84 cm', 'Sage', false, 'A slim upholstered chair that fits beside a desk or a reading lamp.'],
        ['Teduh Side Stool', 'Living', 'stool', 'sand', 1250000, null, 14, 'Teak', 'Ø 38 × H 45 cm', 'Natural', false, 'A three-legged stool that also works as a small side table.'],
        ['Arus Low Stool', 'Living', 'stool', 'ink', 980000, 1150000, 3, 'Ash', 'Ø 34 × H 30 cm', 'Black', false, 'A low ebonised stool for entryways and plants.'],
        ['Rak Open Shelf', 'Living', 'shelf', 'ink', 3400000, null, 6, 'Steel', 'W 80 × D 32 × H 160 cm', 'Black', false, 'A powder-coated steel shelf with three fixed levels.'],
        ['Meja Teak Dining Table', 'Dining', 'table', 'sand', 9800000, null, 5, 'Teak', 'W 180 × D 90 × H 75 cm', 'Natural', true, 'A solid teak dining table that seats six, finished with natural oil.'],
        ['Kopi Coffee Table', 'Dining', 'table', 'ink', 4200000, null, 8, 'Ash', 'W 110 × D 60 × H 38 cm', 'Black', false, 'A long, low coffee table with a lower shelf for books.'],
        ['Ruang Round Side Table', 'Dining', 'table', 'moss', 1850000, null, 10, 'Oak', 'Ø 45 × H 52 cm', 'Olive', false, 'A small round table stained deep olive.'],
        ['Pelita Table Lamp', 'Lighting', 'lamp', 'oat', 1150000, null, 18, 'Linen & brass', 'Ø 30 × H 48 cm', 'Oat', true, 'A pleated linen shade on a brushed brass stem.'],
        ['Bulan Floor Lamp', 'Lighting', 'lamp', 'ink', 2650000, null, 6, 'Steel', 'Ø 40 × H 152 cm', 'Black', false, 'A tall reading lamp with a weighted base and a dimmer.'],
        ['Rimba Desk Lamp', 'Lighting', 'lamp', 'moss', 1890000, 2100000, 11, 'Ceramic', 'Ø 26 × H 40 cm', 'Moss', false, 'A glazed ceramic base with a fabric shade.'],
        ['Tenang Soy Candle', 'Lighting', 'candle', 'sand', 185000, null, 40, 'Soy wax', '220 g', 'Cream', false, 'Sandalwood and vetiver in a reusable stoneware cup.'],
        ['Kabut Scented Candle', 'Lighting', 'candle', 'sage', 210000, 260000, 25, 'Soy wax', '240 g', 'Sage', false, 'Green tea and fig, about 45 hours of burn time.'],
        ['Bara Pillar Candle Set', 'Lighting', 'candle', 'rust', 240000, null, 0, 'Paraffin-free wax', 'Set of 3', 'Rust', false, 'Three unscented pillar candles in graduated heights.'],
        ['Awan Linen Cushion', 'Textiles', 'pillow', 'oat', 395000, null, 30, 'Linen', '50 × 50 cm', 'Oat', true, 'Stonewashed linen cover with a feather insert.'],
        ['Ombak Woven Cushion', 'Textiles', 'pillow', 'sage', 425000, null, 22, 'Cotton', '45 × 45 cm', 'Sage', false, 'A textured hand-loomed cotton cover.'],
        ['Gambut Bouclé Cushion', 'Textiles', 'pillow', 'moss', 465000, null, 4, 'Bouclé', '40 × 60 cm', 'Moss', false, 'A lumbar cushion in a soft looped bouclé.'],
        ['Tanah Wool Throw', 'Textiles', 'throw', 'clay', 890000, null, 12, 'Wool', '130 × 180 cm', 'Terracotta', true, 'A brushed wool throw with knotted fringe.'],
        ['Hujan Cotton Throw', 'Textiles', 'throw', 'stone', 650000, null, 15, 'Cotton', '130 × 170 cm', 'Grey', false, 'A lightweight waffle-weave throw for warm evenings.'],
        ['Kala Stoneware Vase', 'Ceramics', 'vase', 'clay', 545000, null, 16, 'Stoneware', 'Ø 18 × H 28 cm', 'Terracotta', true, 'A hand-thrown vase with a matte, unglazed exterior.'],
        ['Batu Tall Vase', 'Ceramics', 'vase', 'stone', 720000, null, 9, 'Stoneware', 'Ø 16 × H 42 cm', 'Grey', false, 'A tall, narrow vase for branches and dried stems.'],
        ['Embun Serving Bowl', 'Ceramics', 'bowl', 'sage', 385000, null, 20, 'Stoneware', 'Ø 28 × H 10 cm', 'Sage', false, 'A wide bowl with a celadon glaze, dishwasher safe.'],
        ['Karang Salad Bowl', 'Ceramics', 'bowl', 'oat', 340000, null, 13, 'Stoneware', 'Ø 24 × H 9 cm', 'Oat', false, 'A speckled glaze bowl for salads and noodles.'],
        ['Pasir Dinner Plate Set', 'Ceramics', 'plate', 'sand', 560000, null, 18, 'Stoneware', 'Set of 4, Ø 27 cm', 'Sand', false, 'Four dinner plates with a raw clay rim.'],
        ['Fajar Side Plate Set', 'Ceramics', 'plate', 'clay', 420000, 480000, 10, 'Stoneware', 'Set of 4, Ø 20 cm', 'Terracotta', false, 'Four side plates in a warm terracotta glaze.'],
        ['Lumpur Mug Pair', 'Ceramics', 'mug', 'rust', 275000, null, 24, 'Stoneware', '2 × 350 ml', 'Rust', true, 'Two everyday mugs with a comfortable wide handle.'],
        ['Malam Espresso Cups', 'Ceramics', 'mug', 'ink', 230000, null, 5, 'Porcelain', '4 × 90 ml', 'Black', false, 'Four small cups in a satin black glaze.'],
    ];

    public function run(): void
    {
        $categories = collect(self::CATEGORIES)->mapWithKeys(fn ($c, $i) => [
            $c[0] => Category::create([
                'name' => $c[0], 'slug' => Str::slug($c[0]), 'description' => $c[1], 'sort_order' => $i + 1,
            ]),
        ]);

        foreach (self::PRODUCTS as $i => [$name, $cat, $shape, $tone, $price, $compare, $stock, $material, $dims, $colour, $featured, $summary]) {
            $product = Product::create([
                'category_id' => $categories[$cat]->id,
                'name' => $name,
                'slug' => Str::slug($name),
                'sku' => 'NV-'.strtoupper(substr($cat, 0, 3)).'-'.str_pad((string) ($i + 101), 4, '0', STR_PAD_LEFT),
                'summary' => $summary,
                'description' => $this->description($summary, $cat, $material, $dims),
                'price' => $price,
                'compare_at_price' => $compare,
                'stock' => $stock,
                'low_stock_threshold' => $price > 3000000 ? 2 : 5,
                'material' => $material,
                'dimensions' => $dims,
                'color' => $colour,
                'art_shape' => $shape,
                'art_tone' => $tone,
                'is_active' => true,
                'is_featured' => $featured,
                // Spread creation dates so "Newest" sorting is meaningful.
                'created_at' => now()->subDays(90 - $i * 3),
                'updated_at' => now()->subDays(90 - $i * 3),
            ]);

            InventoryMovement::create([
                'product_id' => $product->id,
                'change' => $stock,
                'stock_after' => $stock,
                'reason' => 'initial',
                'note' => 'Opening stock (demo data).',
                'created_at' => $product->created_at,
            ]);
        }
    }

    private function description(string $summary, string $category, string $material, string $dims): string
    {
        $care = match ($category) {
            'Textiles' => 'Wash cold on a gentle cycle and dry flat.',
            'Ceramics' => 'Dishwasher safe; avoid sudden temperature changes.',
            'Lighting' => 'Dust with a dry cloth. Never leave a lit candle unattended.',
            default => 'Wipe with a soft, dry cloth and keep away from direct heat.',
        };

        return $summary."\n\n"
            .'Made in small batches from '.strtolower($material).', so texture and colour vary slightly from piece to piece.'."\n\n"
            ."Size: {$dims}. Care: {$care}";
    }
}
