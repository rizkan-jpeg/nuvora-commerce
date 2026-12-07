<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PromoType;
use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\Product;
use App\Models\Promo;
use App\Models\User;
use Carbon\CarbonImmutable;
use Faker\Factory as FakerFactory;
use Faker\Generator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Synthetic customers, promos and ~70 orders spread over the last 60 days.
 * All people, addresses and phone numbers are generated; emails use the
 * reserved example.com domain.
 */
class DemoStoreSeeder extends Seeder
{
    private const CITIES = [
        ['Banda Aceh', '23111'], ['Lhokseumawe', '24351'], ['Medan', '20112'], ['Jakarta Selatan', '12190'],
        ['Bandung', '40115'], ['Yogyakarta', '55213'], ['Surabaya', '60271'], ['Makassar', '90111'],
    ];

    private Generator $faker;

    /** product_id => list of [time, change, reason, reference] */
    private array $events = [];

    public function run(): void
    {
        mt_srand(2026);
        $this->faker = FakerFactory::create('id_ID');
        $this->faker->seed(2026);

        User::factory()->admin()->create([
            'name' => 'NUVORA Admin', 'email' => 'admin@nuvora.test', 'password' => 'NuvoraAdmin2026',
        ]);

        $demo = User::factory()->create([
            'name' => 'Demo Customer', 'email' => 'customer@nuvora.test', 'password' => 'NuvoraDemo2026',
            'phone' => '0812-0000-0001', 'address_line' => 'Jl. Contoh No. 1 (demo address)',
            'city' => 'Banda Aceh', 'postal_code' => '23111',
        ]);

        $customers = collect([$demo])->merge($this->customers(14));
        $promos = $this->promos();
        $products = Product::all();

        for ($i = 0; $i < 72; $i++) {
            // The demo customer gets every 6th order so the account has a useful history.
            $customer = $i % 6 === 0 ? $demo : $customers->random();
            // Every 4th order falls in the last five days so open orders exist to work on.
            $daysAgo = $i % 4 === 1 ? mt_rand(0, 4) : mt_rand(0, 58);
            $placedAt = CarbonImmutable::now()->subDays($daysAgo)->subMinutes(mt_rand(30, 900));
            $this->createOrder($customer, $placedAt, $products, $promos['WELCOME10']);
        }

        // Make sure the demo account has one unpaid order to try the simulated payment.
        $this->createOrder($demo, CarbonImmutable::now()->subHours(3), $products, null, OrderStatus::PendingPayment);

        $this->rebuildInventoryLedger($products);

        $promos['WELCOME10']->update([
            'used_count' => Order::where('promo_id', $promos['WELCOME10']->id)->where('status', '!=', OrderStatus::Cancelled)->count(),
        ]);

        $demo->wishlist()->attach($products->whereIn('slug', ['tanah-wool-throw', 'bulan-floor-lamp', 'kala-stoneware-vase'])->pluck('id'));
    }

    private function customers(int $count): Collection
    {
        return collect(range(1, $count))->map(function ($n) {
            $name = $this->faker->firstName().' '.$this->faker->lastName();
            [$city, $postal] = self::CITIES[array_rand(self::CITIES)];

            return User::factory()->create([
                'name' => $name,
                'email' => Str::slug($name, '.').$n.'@example.com',
                'phone' => '0812-0000-'.str_pad((string) (100 + $n), 4, '0', STR_PAD_LEFT),
                'address_line' => 'Jl. '.$this->faker->streetName().' No. '.mt_rand(1, 120),
                'city' => $city,
                'postal_code' => $postal,
                'created_at' => now()->subDays(mt_rand(5, 120)),
            ]);
        });
    }

    /** @return array<string, Promo> */
    private function promos(): array
    {
        return [
            'WELCOME10' => Promo::create([
                'code' => 'WELCOME10', 'description' => '10% off your first order (max Rp 250.000).',
                'type' => PromoType::Percent, 'value' => 10, 'max_discount' => 250000, 'min_subtotal' => 300000, 'is_active' => true,
            ]),
            'NUVORA50' => Promo::create([
                'code' => 'NUVORA50', 'description' => 'Rp 50.000 off orders above Rp 750.000.',
                'type' => PromoType::Fixed, 'value' => 50000, 'min_subtotal' => 750000, 'usage_limit' => 100, 'is_active' => true,
                'ends_at' => now()->addMonths(2),
            ]),
            'RAMADAN25' => Promo::create([
                'code' => 'RAMADAN25', 'description' => 'Expired seasonal campaign (kept to show validation).',
                'type' => PromoType::Percent, 'value' => 25, 'min_subtotal' => 0, 'is_active' => true,
                'starts_at' => now()->subMonths(9), 'ends_at' => now()->subMonths(8),
            ]),
        ];
    }

    private function createOrder(User $customer, CarbonImmutable $placedAt, Collection $products, ?Promo $promo, ?OrderStatus $forced = null): void
    {
        $available = $products->filter(fn ($p) => $p->created_at->lt($placedAt) && $p->stock > 0);
        if ($available->isEmpty()) {
            return;
        }

        $picked = $available->random(min(mt_rand(1, 3), $available->count()));
        $lines = $picked->map(fn (Product $p) => ['product' => $p, 'qty' => $p->price > 3000000 ? 1 : mt_rand(1, 2)]);
        $subtotal = $lines->sum(fn ($l) => $l['product']->price * $l['qty']);

        $usePromo = $promo && mt_rand(1, 5) === 1 && $promo->rejectionReason($subtotal) === null;
        $discount = $usePromo ? $promo->discountFor($subtotal) : 0;
        $shipping = $subtotal - $discount >= config('shop.free_shipping_threshold') ? 0 : config('shop.shipping_fee');

        $status = $forced ?? $this->statusForAge($placedAt);
        $timeline = $this->timeline($status, $placedAt);

        $order = Order::create([
            'number' => 'NV-'.$placedAt->format('ymd').'-'.strtoupper(Str::random(5)),
            'user_id' => $customer->id,
            'promo_id' => $usePromo ? $promo->id : null,
            'promo_code' => $usePromo ? $promo->code : null,
            'status' => $status,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'shipping_fee' => $shipping,
            'total' => $subtotal - $discount + $shipping,
            'payment_method' => collect(PaymentMethod::cases())->random(),
            'shipping_name' => $customer->name,
            'shipping_phone' => $customer->phone ?? '0812-0000-0000',
            'shipping_address' => $customer->address_line ?? 'Jl. Contoh No. 1',
            'shipping_city' => $customer->city ?? 'Banda Aceh',
            'shipping_postal_code' => $customer->postal_code ?? '23111',
            'tracking_number' => isset($timeline['shipped']) ? 'NVX'.strtoupper(Str::random(9)) : null,
            'placed_at' => $placedAt,
            'paid_at' => $timeline['paid'] ?? null,
            'created_at' => $placedAt,
            'updated_at' => end($timeline),
        ]);

        foreach ($lines as ['product' => $product, 'qty' => $qty]) {
            $order->items()->create([
                'product_id' => $product->id, 'product_name' => $product->name, 'product_sku' => $product->sku,
                'unit_price' => $product->price, 'quantity' => $qty, 'line_total' => $product->price * $qty,
            ]);
            $this->events[$product->id][] = [$placedAt, -$qty, 'sale', $order->number];
            if ($status === OrderStatus::Cancelled) {
                $this->events[$product->id][] = [$timeline['cancelled'], $qty, 'cancellation', $order->number];
            }
        }

        $notes = [
            'pending_payment' => 'Order placed.', 'paid' => 'Simulated payment confirmed.', 'processing' => 'Packing started.',
            'shipped' => 'Handed to courier (simulated).', 'delivered' => 'Delivered (simulated).', 'cancelled' => 'Cancelled.',
        ];
        foreach ($timeline as $key => $time) {
            $order->statusHistory()->create(['status' => $key, 'note' => $notes[$key], 'created_at' => $time]);
        }
    }

    private function statusForAge(CarbonImmutable $placedAt): OrderStatus
    {
        $age = $placedAt->diffInDays(now());
        $roll = mt_rand(1, 100);

        return match (true) {
            $age > 14 => $roll <= 92 ? OrderStatus::Delivered : OrderStatus::Cancelled,
            $age > 5 => match (true) {
                $roll <= 45 => OrderStatus::Delivered, $roll <= 75 => OrderStatus::Shipped,
                $roll <= 88 => OrderStatus::Processing, default => OrderStatus::Cancelled,
            },
            default => match (true) {
                $roll <= 25 => OrderStatus::PendingPayment, $roll <= 50 => OrderStatus::Paid,
                $roll <= 75 => OrderStatus::Processing, $roll <= 93 => OrderStatus::Shipped, default => OrderStatus::Cancelled,
            },
        };
    }

    /** @return array<string, CarbonImmutable> status value => time, in order */
    private function timeline(OrderStatus $status, CarbonImmutable $placedAt): array
    {
        $steps = ['pending_payment' => $placedAt];
        $now = CarbonImmutable::now();
        $at = fn (int $hours) => $placedAt->addHours($hours)->min($now);

        if ($status === OrderStatus::Cancelled) {
            $steps['cancelled'] = $at(mt_rand(2, 30));

            return $steps;
        }

        $path = ['paid' => mt_rand(1, 6), 'processing' => mt_rand(8, 24), 'shipped' => mt_rand(26, 60), 'delivered' => mt_rand(72, 150)];
        foreach ($path as $step => $hours) {
            if (array_search($status->value, array_keys(['pending_payment' => 0] + $path), true) < array_search($step, array_keys(['pending_payment' => 0] + $path), true)) {
                break;
            }
            $steps[$step] = $at($hours);
        }

        return $steps;
    }

    /**
     * Products keep the stock listed in CatalogSeeder as their *current* stock.
     * The ledger is rebuilt so that opening stock + every sale/cancellation
     * adds up to that number, with correct running totals.
     */
    private function rebuildInventoryLedger(Collection $products): void
    {
        foreach ($products as $product) {
            $events = collect($this->events[$product->id] ?? [])->sortBy(fn ($e) => $e[0]->timestamp)->values();
            $opening = $product->stock - $events->sum(fn ($e) => $e[1]);

            InventoryMovement::where('product_id', $product->id)->delete();

            $running = $opening;
            InventoryMovement::create([
                'product_id' => $product->id, 'change' => $opening, 'stock_after' => $opening,
                'reason' => 'initial', 'note' => 'Opening stock (demo data).', 'created_at' => $product->created_at,
            ]);

            foreach ($events as [$time, $change, $reason, $reference]) {
                $running += $change;
                InventoryMovement::create([
                    'product_id' => $product->id, 'change' => $change, 'stock_after' => $running,
                    'reason' => $reason, 'reference' => $reference, 'created_at' => $time,
                ]);
            }
        }
    }
}
