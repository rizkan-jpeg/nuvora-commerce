# NUVORA design system

**Direction:** modern, product-focused, clean. The products should do the talking: warm neutral backgrounds, near-black type, square-ish corners, generous whitespace, and very little decoration.

## Colour

| Token | Hex | Use |
|---|---|---|
| `paper` | `#F7F4EE` | Page background |
| `paper-deep` | `#EFE9DF` | Image wells, chips, hover |
| `ink` | `#1F1D1A` | Text, primary buttons |
| `muted` | `#6B665E` | Secondary text (≥ 4.5:1 on `paper`) |
| `line` / `line-strong` | `#E2DCD1` / `#CFC7B9` | Dividers, input borders |
| `clay` | `#A4472A` | Sale price and "Sale" tag only |
| `forest` | `#2F4A3A` | Success messages, "Delivered", "In stock" |
| `amber` | `#8A5A00` | Awaiting payment, low stock |
| `danger` | `#A12B2B` | Errors, cancelled, sold out |

Product illustrations use eight tones (sand, clay, sage, ink, stone, oat, moss, rust), defined in `app/Support/ProductArt.php`.

## Type

- **Instrument Serif:** display headings only (page titles, section titles, category index). Italic for emphasis.
- **Instrument Sans:** everything else. 400/500/600.
- Eyebrow labels: 11 px, semibold, 0.18em tracking, uppercase.
- Fonts are downloaded at build time and served from `/build`. No request goes to a third-party font CDN.

## Layout

- Max width 1320 px, side padding 20 px (mobile) / 32 px.
- Product images are always 4:5.
- Product grid: 2 columns on mobile, 3 on the catalogue (with a sidebar), 4 on the home page.
- The home page avoids a full-bleed hero. Instead a headline column sits beside an asymmetric product collage, followed by a text-only category index.

## Components

| Component | File |
|---|---|
| Buttons: `btn-primary`, `btn-secondary`, `btn-ghost`, `btn-danger`, size `btn-sm` | `resources/css/app.css` |
| Form field with label, hint and error | `components/field.blade.php` |
| Product card | `components/shop/product-card.blade.php` |
| Product art (photo or SVG) | `components/shop/product-art.blade.php` |
| Price with sale state | `components/shop/price.blade.php` |
| Order summary | `components/shop/summary.blade.php` |
| Tracking timeline | `components/shop/tracking.blade.php` |
| Status badge | `components/status-badge.blade.php` |
| Admin stat, bar chart | `components/admin/*` |

## Accessibility

- Skip link, landmarks, and `aria-current` on admin navigation.
- Every input has a `<label>`. Errors are linked with `aria-describedby` and fields get `aria-invalid`.
- Visible `:focus-visible` outline in `ink`.
- The chart is decorative for screen readers, and the same data is available in a `<details>` table.
- `prefers-reduced-motion` turns off transitions.
- Every interaction works without JavaScript (filters are GET forms, and quantity has a `<noscript>` button).

## Things this design intentionally avoids

No purple–blue gradients, glassmorphism, floating blobs, icon grids or carousels. Each component has one radius (2–4 px) and only one accent colour carries meaning (sale).
