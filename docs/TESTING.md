# Testing & QA report

Last run: **8 December 2026**, macOS 13.4, PHP 8.4.5, MariaDB 10.4.28, Node 23.10, Chrome 158.

## Automated tests

```bash
php artisan test
```

| Suite | Tests | Covers |
|---|---|---|
| `Feature/AuthTest` | 6 | Register, lowercase emails, no self-granted admin, validation, sign in/out, admin redirect, rate limit after 5 failures |
| `Feature/CatalogTest` | 7 | Home/shop render, search, category/price/material/stock filters, sorting, invalid filters ignored, hidden products 404 |
| `Feature/CartAndCheckoutTest` | 13 | Bag add/update/remove, stock cap, sold-out/hidden blocked, sign-in required, order creation and stock ledger, free shipping, stock race, validation, price tampering, promo apply and every rejection reason, wishlist |
| `Feature/OrderLifecycleTest` | 6 | Simulated payment, ownership (403), no double payment, cancellation restores stock, admin state machine, guest tracking |
| `Feature/AdminTest` | 11 | Access control for guests/customers, every admin page renders with seed data, product create/validate, stock locked on update, image upload accepts images and rejects PHP files, hide-instead-of-delete, inventory ledger and negative stock, category delete guard, promo validation, report totals and CSV |
| `Unit/PromoTest` | 3 | Percentage cap, fixed discount ≤ subtotal, status transitions |

**Result: 46 passed, 0 failed, 220 assertions.**

Two problems were found by these tests while building and then fixed:
1. Order-tracking "not found" errors were never displayed, because the error bag was attached to a returned view instead of the session. Fixed by redirecting with errors and input.
2. The image-upload test sent a `stock` field that the real edit form doesn't send. The test was wrong, not the app.

## Manual checks (browser)

| Check | Result |
|---|---|
| Installation from scratch (`composer install`, `migrate --seed`, `npm run build`) | Pass |
| Development server (`php artisan serve`) | Pass |
| Production asset build (`npm run build`) | Pass: CSS 45 KB (8.5 KB gzip), JS 1 KB |
| Database migration + seed on MariaDB 10.4 | Pass |
| Full customer journey in Chrome: sign in → add 2 products → `WELCOME10` → checkout → simulate payment → tracking shows "Paid" | Pass (totals checked by hand: 1.435.000 − 143.500 + 25.000 = 1.316.500) |
| Admin journey: dashboard, orders, status changes, inventory, reports | Pass |
| Wrong password shows an inline error | Pass |
| Browser console errors on visited pages | None |
| Laravel log errors during the session | None |
| Responsive layout at 375/390 px, 768 px, 1440 px | Pass after two fixes (header overflow on mobile; admin chart panel overflow) |
| Colour contrast (WCAG AA, text pairs in the palette) | Pass: lowest ratio 4.97:1 |
| Secrets in git (`git ls-files`, grep for DB password) | None found |

## Security review (basic)

- CSRF tokens on every form (Laravel default).
- Mass assignment: `role` is not fillable, and orders use `$guarded` and are created only by services.
- Authorization: `admin` middleware on `/admin/*`, `OrderPolicy` on customer order pages.
- Login is rate-limited (5 attempts per email+IP), and registration, checkout and tracking are throttled.
- Uploads are content-sniffed images only, with a size and dimension limit and random file names.
- SQL: Eloquent/bindings only. The `LIKE` search escapes `%` and `_`.
- Output is escaped by Blade, and the only raw output is the server-generated SVG in `ProductArt`, whose label is escaped with `e()`.
- `Model::shouldBeStrict()` in non-production catches lazy-loading and missing attributes.

## Not tested yet

- Deployment to a public host
- Real mobile devices (only Chrome's mobile emulation was used)
- Screen reader walkthrough (only structure and labels were checked)
- Load or performance testing beyond page-weight checks
