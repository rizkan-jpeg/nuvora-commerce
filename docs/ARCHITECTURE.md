# Architecture

## Request flow

```mermaid
flowchart LR
    B[Browser] --> R[routes/web.php]
    R --> M{Middleware<br/>auth · admin · throttle}
    M --> C[Controller]
    C --> V[Form Request /<br/>inline validation]
    C --> P[Policy<br/>OrderPolicy]
    C --> S[Service<br/>Cart · Checkout · OrderStatus · Inventory · SalesReport]
    S --> E[Eloquent models]
    E --> DB[(MySQL)]
    C --> T[Blade view + components]
    T --> B
```

Controllers are thin: they validate, authorize, call a service and return a view or redirect. Anything that must stay consistent across several tables lives in a service and runs inside a database transaction.

## Folder guide

| Path | What lives there |
|---|---|
| `app/Enums` | `OrderStatus` (labels + allowed transitions), `PaymentMethod`, `PromoType` |
| `app/Models` | Eloquent models and query scopes (`Product::filter()`, `Product::lowStock()`, `Order::revenue()`) |
| `app/Services` | Business rules: `Cart`, `CheckoutService`, `OrderStatusService`, `InventoryService`, `SalesReport` |
| `app/Http/Controllers` | Storefront controllers at the root, `Account/` for signed-in customers, `Admin/` for the back office, `Auth/` for sign-in and registration |
| `app/Http/Requests` | `CheckoutRequest`, `ProductRequest` (validation + normalisation) |
| `app/Http/Middleware/EnsureUserIsAdmin.php` | Blocks non-admins from `/admin/*` with a 403 |
| `app/Policies/OrderPolicy.php` | Who may view, pay or cancel an order |
| `app/Support` | `Money::format()` and `ProductArt` (SVG product illustrations) |
| `app/View/Composers/CartComposer.php` | Shares bag count and categories with the store layout |
| `config/shop.php` | Shipping fee, free-shipping threshold, max quantity per item |
| `database/migrations` | Schema |
| `database/seeders` | `CatalogSeeder` (fictional products), `DemoStoreSeeder` (synthetic customers, promos, 70+ orders, rebuilt stock ledger) |
| `resources/views/components` | Layouts (`layouts/shop`, `layouts/admin`), `field`, `status-badge`, `shop/*`, `admin/*` |
| `resources/css/app.css` | Design tokens and component utilities (Tailwind v4 `@theme` / `@utility`) |
| `resources/js/app.js` | Progressive enhancement only: toggles, confirm dialogs, auto-submit, image preview |
| `tests/Feature`, `tests/Unit` | Automated tests |

## Key decisions

**Cart in the session, prices from the database.** The session stores `product_id => quantity` and an optional promo code. Every read reloads the products, so a price change or a deactivated product shows up immediately. Checkout never trusts any amount from the request.

**Stock only changes through `InventoryService`.** The product form refuses a `stock` field on update. Restocks and adjustments go through Inventory, and sales and cancellations go through the order services. Every change writes an `inventory_movements` row with `stock_after`, so the history always adds up.

**Row locks at checkout.** `CheckoutService` runs `SELECT … FOR UPDATE` on the products and the promo inside a transaction. Two people buying the last item can't both succeed, and a promo with a usage limit can't be over-used.

**Order snapshot.** `order_items` copies product name, SKU and unit price. Editing or deleting a product later never changes past orders. Products that have orders are hidden instead of deleted.

**State machine.** `OrderStatus::allowedTransitions()` is the single source of truth. Both the admin form (it only offers allowed next statuses) and the service (it rejects anything else) use it.

**Authorization at two levels.** The `admin` middleware guards the whole `/admin` area. `OrderPolicy` guards customer order pages, so a customer can only see, pay or cancel their own orders. `role` is not mass-assignable, so registration can't create an admin.

**File uploads.** Product photos must be real images (content-sniffed), JPG/PNG/WebP, ≤ 2 MB and 400–4000 px. They are stored on the `public` disk under a random name and the old file is deleted on replace.

## How to add a feature (example: product reviews)

1. Migration `create_reviews_table` (`product_id`, `user_id`, `rating`, `body`, unique on product+user).
2. Model `Review` and the relations `Product::reviews()` and `User::reviews()`.
3. A Form Request with rules (`rating` 1–5, `body` max 1000).
4. A policy: only customers who have a *delivered* order containing the product can review it.
5. A route `POST /products/{product}/reviews` with a controller method.
6. Render the reviews on `shop/show.blade.php`.
7. A feature test for success, validation and the policy.
