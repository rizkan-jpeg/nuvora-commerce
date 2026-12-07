<p align="center"><img src="docs/screenshots/desktop-01-home.png" alt="NUVORA storefront home page" width="100%"></p>

# NUVORA Commerce

A full-stack e-commerce demo for **NUVORA**, a *fictional* home-and-living brand. It has a customer storefront and an admin back office, built with Laravel 13, MySQL and Tailwind CSS.

| | |
|---|---|
| **Project type** | Independent portfolio project (concept). Not client work. NUVORA is not a real company. |
| **Status** | Feature-complete demo, tested locally. Not deployed yet. |
| **Author** | Rizkan Aziz |
| **Built with** | AI-assisted development (Claude Code). See [How this was built](#how-this-was-built). |

> Payments, shipping and order tracking are **simulated**. No payment gateway is connected and no card data is ever requested. All products, customers and orders are synthetic.

---

## Problem statement

Many small Indonesian home-goods sellers still take orders through chat apps. They track stock by hand and can't tell what actually sold. A real online store has to keep catalogue, stock, orders and reporting consistent with each other. One example: two people buying the last item at the same time must not both succeed.

## Objectives

- Build a storefront that is pleasant to browse on a phone and a laptop.
- Make the commerce rules correct: server-side prices, locked stock, promo limits and an order state machine.
- Give the shop owner the tools to run the store: products, stock, orders, customers, promos and sales reports.
- Document and test the project well enough that someone else can run, read and extend it.

## Features

**Customer**
- Home page with featured products and new arrivals
- Catalogue with categories, search (name, material, SKU), price and material filters, in-stock filter, sorting and pagination
- Product pages with stock status and related products
- Wishlist (signed-in users)
- Bag with quantity updates, promo codes and a free-shipping threshold
- Register, sign in and sign out, with rate-limited login
- Simulated checkout (bank transfer, e-wallet or cash on delivery)
- Order history and order detail with a tracking timeline
- Simulated payment and cancellation of unpaid orders
- Public order tracking by order number plus email
- Profile and password management

**Admin**
- Dashboard: 30-day revenue, average order, orders to fulfil, a daily revenue chart, top products, low stock and recent orders
- Products: create, edit, hide or delete, with validated image upload
- Categories: create, edit, delete (blocked while a category still has products)
- Inventory: restock or adjust stock, with a full stock ledger (who changed what, when and why)
- Orders: filter by status, date and keyword, then move each order through allowed statuses
- Customers: list with order count, revenue and last order; customer detail page
- Promos: percentage or fixed discounts with caps, minimum spend, date windows and usage limits
- Reports: revenue by day, top products and revenue by category for any date range, plus CSV export

## Screenshots

All screenshots are taken from the application running locally with its seeded demo data.

| Storefront | Product |
|---|---|
| ![Catalogue filtered to ceramics under Rp 500.000](docs/screenshots/desktop-04-shop-filtered.png) | ![Product detail page](docs/screenshots/desktop-05-product.png) |
| **Bag with promo** | **Order tracking** |
| ![Bag](docs/screenshots/desktop-06-bag.png) | ![Order detail with tracking timeline](docs/screenshots/desktop-10-order-tracking.png) |
| **Admin dashboard** | **Admin order detail** |
| ![Admin dashboard](docs/screenshots/admin-01-dashboard.png) | ![Admin order detail](docs/screenshots/admin-03-order-detail.png) |
| **Inventory ledger** | **Sales report** |
| ![Inventory history for a product](docs/screenshots/admin-06-inventory.png) | ![Sales report](docs/screenshots/admin-09-reports.png) |

<p align="center">
<img src="docs/screenshots/mobile-01-home.png" alt="Mobile home" width="24%">
<img src="docs/screenshots/mobile-02-shop.png" alt="Mobile catalogue" width="24%">
<img src="docs/screenshots/mobile-04-menu.png" alt="Mobile menu" width="24%">
<img src="docs/screenshots/mobile-05-admin-dashboard.png" alt="Mobile admin dashboard" width="24%">
</p>

## Technology stack

| Layer | Choice | Why |
|---|---|---|
| Backend | Laravel 13 (PHP 8.4) | MVC, Eloquent ORM, validation, authorization and testing out of the box |
| Database | MySQL / MariaDB (dev: MariaDB 10.4) | Relational data with foreign keys and row locking for stock |
| Frontend | Blade templates, Tailwind CSS 4, ~60 lines of vanilla JS | Server-rendered pages work without JavaScript; JS only enhances |
| Build | Vite 8, fonts self-hosted at build time | No runtime CDN requests |
| Tests | PHPUnit 12 on SQLite in-memory | Fast and isolated |

No admin panel package, no front-end framework, no charting library: the bar chart is plain HTML/CSS with an accessible data table.

## Architecture

```
Browser ──► routes/web.php ──► Controllers (thin) ──► Services (business rules) ──► Eloquent models ──► MySQL
                │                     │
                │                     └─► Form Requests (validation) · Policies (authorization)
                └─► middleware: auth, admin, throttle
```

The commerce rules live in `app/Services`:

| Service | Responsibility |
|---|---|
| `Cart` | Session-backed bag. Stores only product IDs and quantities, and always re-reads price and stock from the database. |
| `CheckoutService` | One transaction: lock the product rows, check stock, snapshot prices, apply and count the promo, create the order, write ledger entries. |
| `OrderStatusService` | State machine (`pending_payment → paid → processing → shipped → delivered`, with cancellation allowed before shipping). Cancelling returns stock. |
| `InventoryService` | The only code that changes stock. Every change writes an `inventory_movements` row. |
| `SalesReport` | Revenue, daily series, top products and category breakdown for a date range. |

More detail: [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md) · [docs/DATABASE.md](docs/DATABASE.md) (ERD) · [docs/DESIGN_SYSTEM.md](docs/DESIGN_SYSTEM.md)

## Database structure

```mermaid
erDiagram
    users ||--o{ orders : places
    users ||--o{ wishlist_items : saves
    products ||--o{ wishlist_items : "saved in"
    categories ||--o{ products : groups
    products ||--o{ order_items : "sold as"
    orders ||--|{ order_items : contains
    orders ||--|{ order_status_histories : "moves through"
    promos ||--o{ orders : "applied to"
    products ||--o{ inventory_movements : "stock ledger"
```

## Installation

Requirements: PHP ≥ 8.3 with `pdo_mysql`, Composer 2, Node.js ≥ 20, and MySQL 8 or MariaDB ≥ 10.4.

```bash
git clone https://github.com/<your-username>/nuvora-commerce.git
cd nuvora-commerce
composer install
cp .env.example .env
php artisan key:generate
# create an empty database (e.g. "nuvora") and set DB_* in .env
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Open http://localhost:8000.

### Environment configuration

| Variable | Purpose |
|---|---|
| `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Database connection |
| `APP_TIMEZONE` | Defaults to `Asia/Jakarta` |
| `SHOP_SHIPPING_FEE` | Flat shipping fee in Rupiah (default 25000) |
| `SHOP_FREE_SHIPPING_THRESHOLD` | Free shipping from this amount (default 1500000) |

`.env` is git-ignored. Never commit real credentials.

## Demo accounts

Created by the seeder for **local demo use only**:

| Role | Email | Password |
|---|---|---|
| Customer | `customer@nuvora.test` | `NuvoraDemo2026` |
| Admin | `admin@nuvora.test` | `NuvoraAdmin2026` |

Demo promo codes: `WELCOME10` (10% off, max Rp 250.000, min. Rp 300.000), `NUVORA50` (Rp 50.000 off from Rp 750.000), `RAMADAN25` (expired, to show validation).

If you deploy this publicly, change these passwords or make the admin read-only.

## Usage guide

1. Browse the shop, filter by category, price or material, and open a product.
2. Add items to the bag and apply `WELCOME10`.
3. Sign in as the demo customer and check out with any made-up address.
4. On the order page, press **Simulate payment**.
5. Sign in as admin, open **Orders**, and move the order to *Being prepared*, *Shipped*, then *Delivered*. The customer's tracking timeline updates.
6. Open **Inventory** to see the sale in the product's stock ledger, and **Reports** for the revenue.

## Testing

```bash
php artisan test
```

Current result: **46 tests, 220 assertions, all passing** (run on 8 Dec 2026). The suite covers:

- Registration, sign-in, rate limiting, and the fact that registration can't grant admin rights
- Catalogue search, every filter, sorting, invalid filter input and hidden products
- Bag limits, sold-out and hidden products, checkout totals, free shipping, stock changes while someone checks out, and prices that can't be tampered with
- Promo rules: expired, minimum spend, usage limit and discount cap
- Order ownership, simulated payment, cancellation returning stock, and allowed or blocked status transitions
- Admin access control, CRUD validation, rejected non-image uploads, the stock ledger and report totals

See [docs/TESTING.md](docs/TESTING.md) for the manual QA checklist and results.

## Live demo

Not deployed yet. Laravel + MySQL hosting options and their costs are being compared before anything is published.

## Limitations

- Payments, shipping and tracking are simulations by design.
- The bag lives in the session, so it doesn't follow a user to another device.
- No email notifications or password reset emails (no mail service is configured).
- One currency (IDR) and one language (English UI).
- Product images are generated illustrations unless an admin uploads a photo.
- The admin role is a single flag; there is no fine-grained staff permission system.

## Future improvements

- Payment gateway sandbox integration (e.g. Midtrans sandbox)
- Persist bags for signed-in users and merge them on sign-in
- Email notifications through a queue
- Product variants (size, colour) with per-variant stock
- Browser end-to-end tests (Playwright) in CI

## How this was built

This is an independent portfolio project by Rizkan Aziz. Rizkan wrote the brief: the brand concept, the feature list, the quality bar and the honesty rules (fictional brand, synthetic data, simulated payments). An AI coding assistant (Claude Code) generated most of the code, tests and documentation from that brief. The application was then run, tested and checked in a browser on a local machine. Rizkan is reviewing the code and practising changes on it using the architecture notes in [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md).

<!-- Update this section in your own words once you have reviewed and modified the code yourself. -->


## License

[MIT](LICENSE). The NUVORA name and identity are fictional and used only for this demo.
