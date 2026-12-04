# Product detail pages: Clearing and Settlement (theme 0.12.0)

Source: Figma "Buckzy (Copy)", Final page, Clearing and Settlement frame (1440 desktop only).

## Page
- Title "Clearing and Settlement", slug `/clearing-and-settlement/`, template "Product detail page"
  (`templates/template-product-detail.php`). Local page ID 2225.
- Created once by `inc/product-detail-setup.php` (option `buckzy_clearing_setup`, meta
  `_buckzy_generated_clearing`, admin_init priority 27). Never edits an existing page: a page with
  the same slug/title is reused only if it already uses the template, otherwise left alone and reported.
- Content = the patterns expanded into normal editable blocks.
- Menus (local, 2026-12-01, agreed in chat with the project team; no client sign-off on file): the existing items "Global Clearing & Settlement Network"
  (header Products dropdown, item 1097) and "Global Clearing & Settlement" (footer Products menu, item 31)
  now point to this page instead of /products/. Labels and order unchanged; backup in
  `C:/xampp1/buckzy-backups/menu-items-before-clearing-*.json`. Menus are not theme files: redo this in
  Appearance → Menus on dev.
- SEO: "Global Clearing and Settlement Network | Buckzy" + description (`inc/setup-content.php`, key `clearing`).

## Sections (patterns)
| Pattern | Content |
| --- | --- |
| `buckzy/clearing-hero` | Eyebrow, H1, text, Get Started, dashboard image slot |
| `buckzy/clearing-payout-network` | Heading + text, world map (reuses product map), 150+ card |
| `buckzy/clearing-features` | 6 features, 3 columns |
| `buckzy/clearing-capabilities` | Carousel of 4 cards with arrows |
| `buckzy/clearing-payin` | Globe slot, heading, 7-item checklist, Get Started |
| `buckzy/clearing-overview` | All of the above + CTA band "Talk to Us" + stats strip |

## Links
- Get Started (hero, pay-in) → `/contact-sales/`
- Talk to Us (CTA) → `/contact-us/`
These are assumptions (Figma has no prototype links); change them in the editor if needed.

## Files
- `inc/product-detail.php` (helpers, assets only for the template), `inc/product-detail-setup.php`
- `templates/template-product-detail.php`, `patterns/clearing-*.php`
- `assets/css/product-detail.css` (prefix `bz-pd-`, scoped to the template and the editor)
- `assets/js/product-detail.js` (carousel arrows: buttons, keyboard, disabled at ends, reduced motion)

## Hover
Buttons and links use the global hover in `components.css`. Feature and capability cards are not links in
Figma, so they get no hover (D72: hover only on clickable elements); carousel arrows get pointer + hover
only when enabled. All inside `@media (hover: hover) and (pointer: fine)`.

## Responsive (proposal, no Figma frames)
Checked at 1440, 1280, 1024, 768, 375, 360: no horizontal page overflow. ≤1279 card moves to the map's
right, dotted lines hidden; ≤1023 single-column hero/heads, 2 feature columns, map scales down;
≤767 single column, map above the card, carousel shows one card at 85% width.

## Images (team's Figma exports, uploaded 2026-12-01 to `assets/img/clearing-settlement/`)
| File | Placeholder it replaces | Figma layer / 1440 size |
| --- | --- | --- |
| `banner-img.png` (4x) | hero dashboard | "image 178797937", 590 x 408 at x 742, y 143 |
| `network-signal-img.png` | payout connector lines | 198 x 151 at (696, 126) in the map card |
| `payout-s-icon.png` | payout-markets stat icon | 30 x 30 icon on a 52 x 52 `#e3effd` square (radius 6) |
| `real-time-icon.png` | "Real Time Settlement Rails" icon | 32 x 32 |
| `tokenized-img.png` (3x) | Tokenized & Stablecoin Payments card | 331 x 294 in the 374 x 330 card image area |
| `global-acc-img.png` (3x) | Global Account Transfers card | 305 x 292 in the card image area |
| `payment-routing-img-3.png`, `-2.png`, `-1.png` | Intelligent Payment Routing card | three layers stacked at Figma positions: globe 217 x 217 at (47, 40), "Make Payment" card 186 x 178 incl. shadow at (177, 126), lines 150 x 130 at (39, 54) |
| `pay-in-network.png` (4x) | Pay-in globe | 609 x 483 at x 97 |

The routing card is built by `buckzy_pd_routing_block()` (inc/product-detail.php): three Image blocks in a
374 x 330 box (positions in product-detail.css); it falls back to the placeholder until all three files exist.
Layout changes to fit the exports (product-detail.css): card image area 330px tall with the Figma `#f3f7ff` tint
and 11px top corners, card title 24px below it; pay-in grid `609fr / 526fr`, 25px left padding; hero and globe
slots use the export proportions. The 6 large files are in `NATIVE` (lossless WebP at full resolution); the 4 small
ones keep their PNG. Page 2225 had not been edited since the setup created it, so its content was regenerated
(backup `C:/xampp1/buckzy-backups/clearing-2225-content-before-images-20261201-110234.html`, plus a revision).
Checked at 1440: hero (742,146 vs Figma 742,143), stat icon (1014,988 vs 1012,986), routing layers (offsets as in
Figma), pay-in globe (95,2679 vs 97,2682); no horizontal overflow at 1280, 1024, 768, 375.

Payout map section matched to Figma (same day, after a review): white card 1296 x 364 with 10px corners and the
Figma pink-to-blue glow on its right half (CSS gradients approximating the blurred ellipse); map 765 x 369 at (-5, 9);
connector lines 198 x 151 at (696, 126); stat card 264 x 150 at (909, 114), 15px corners. The borrowed map image
(`product/payout-section-map.png`) has an opaque white background, so it uses `mix-blend-mode: multiply` to let the
glow show through, as in Figma.

Still missing: the 4th capability card (image, title and text). Figma's carousel has five cards; the 4th reads
"Self Service Payee Management" and a 5th "Automated Compliance & Risk" exists beyond the frame edge. Adding them is
a content decision `[PENDING APPROVAL]`.

## Dev server
Not updated. Needs the theme files uploaded; the page is then created on the first admin visit
(pretty permalinks on dev are broken, so the link will be `/index.php/clearing-and-settlement/`).
