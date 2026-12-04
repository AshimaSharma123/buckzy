# Product page implementation (Stage 3, v0.4.0)

Local build only. Source: Figma "Buckzy (Copy)" (file `J2navklBOM3YY6FjqbBgS6`) > Final > **Product page** (`1020:1047`, 1440 x 5487).
This is the product **overview** page. The five product detail frames (Clearing and Settlement, Global Accounts, Stablecoins & Digital Assets,
FX and Treasury Services, Card Issuing Solutions) are a later stage (D3).

**Measurement method.** Neither Figma connection could inspect the file (no edit or Dev Mode access), so every value comes from the
Figma view-only render at 100% zoom, read at 50% and 62.5% screen scale, with colors sampled from the render. All geometry, font sizes and
colors in `assets/css/product.css` are therefore marked **ESTIMATE** (about +/-4px, approved). Line widths were used to tune font size and
letter-spacing (for example "The Frontier between Traditional" ~547px, "Global Clearing & Settlement" ~493px).

## What was built

| Pattern (slug) | Section | Figma y-range | WordPress y at 1440 |
|---|---|---|---|
| `buckzy/product-hero` | h1 "Global Clearing & Settlement Network", intro, IBAN Currency Selector (display-only), three stat cards | 88-664 | 89-666 |
| `buckzy/product-network` | Payout & Payin Network card + world map | 698-1130 | 700-1132 |
| `buckzy/product-feature-dark` | Embedded Banking navy band, four icon rows, visual | 1218-1918 | 1220-1920 |
| `buckzy/product-feature-cards` | "The Frontier between Traditional Finance and Digital Assets", subtitle, four cards | 1918-2666 | 1920-2668 |
| `buckzy/product-split` | FX and Treasury: text + 7-item check list left, illustration card right | 2666-3392 | 2668-3394 |
| `buckzy/product-split-reverse` | Unified Expense & Card Issuing Platform: illustration left, text + 6 items + Get Started | 3392-4118 | 3394-4120 |
| CTA band (global `bz-cta`) | "Ready to Expand your Global Reach?" + Contact Us | 4204-4576 | 4206-4579 |
| `buckzy/stats-strip` (global, unchanged) | 150+ / 50+ / 20+ | 4662-4882 | 4665-4884 |
| `buckzy/product-overview` | Starter layout: every section above, in Figma order | - | - |

Header and footer are the global components, unchanged. The footer renders ~11px taller than the Figma frame (4884-5500 versus 4882-5487);
that is the existing global footer, not part of this stage.

## How to build a product page
On activation (and once after updating to 0.5.0) the theme setup creates the "Products" page itself and links the header "Products" item to it; rules and safeguards are in docs/THEME-SETUP.md, section 2. To build another page by hand:

1. Pages > Add New. The "Product page: overview (all sections)" starter layout is offered for new pages (or insert it from Patterns > Buckzy sections).
2. Page Attributes / Template: **Product page**. The section styles only load with this template.
3. Edit any text in place. Each section is also available on its own in Patterns > Buckzy sections, so another page can reuse, reorder or drop sections.

Nothing product-specific is in `templates/template-product.php`; it only outputs the page content between the global header and footer.

## Files
- New: `patterns/product-hero.php`, `product-network.php`, `product-feature-dark.php`, `product-feature-cards.php`, `product-split.php`,
  `product-split-reverse.php`, `product-overview.php`; `assets/css/product.css`; this document.
- Changed: `inc/enqueue.php` (`buckzy_enqueue_product_assets()`, loads product.css only when `is_page_template( 'templates/template-product.php' )`),
  `inc/setup.php` (product.css added to editor styles), `templates/template-product.php` (doc comment only), `style.css` (Version 0.4.0 so
  WordPress re-reads the pattern files), `docs/DECISIONS.md`, `docs/TOKENS.md`, `docs/RESPONSIVE-PROPOSALS.md`.
- Not changed: `functions.php`, header, footer, `components.css`, `home.css`, homepage patterns, CTA and stats patterns.

CSS isolation (unchanged by the review): every selector in product.css starts with `:is(.page-template-template-product, .editor-styles-wrapper)` and every class is
prefixed `bz-product-`. The page reuses the global `.bz-stat`, `.bz-cta`, `.bz-stats` and button styles without overriding them (the CTA
and stats strip only get Figma spacing, inside the template scope).

## Architecture review (applied)
Compared with the homepage implementation; the 1440px layout is unchanged (pixel-identical except a sub-visible 2/255 tint in the stat cards).

| # | Change | Why |
|---|---|---|
| A1 | Hero columns, map, Embedded Banking visual, split grids and image cards are fluid (`minmax`, `aspect-ratio`, right-anchored slots, gap/offset as grid tracks). | At 1100-1439px the fixed Figma widths caused horizontal scrolling (page 1364px wide at 1280px). |
| A2 | `@media (min-width: 1440px)` holds `.bz-product-wrap` at 1294px, as `home.css` does for `.bz-wrap`. | With a scrollbar the column shrank to 1285px while fixed pieces stayed 1294px (right edges 9px apart). |
| B1 | Breakpoints moved from 1099/767 to the theme's 1439/1023/767; headings 40 / 32 / 28px like the homepage titles. | Consistency with tokens.css, components.css and home.css. |
| B2 | theme.json presets used where they exist (`h-2`, `lg`, `base`, `sm`, `xs`) and `--bz-blue-band` in the band gradient. 20px, 16px and 28px stay literal: the only 20px preset is named "Stat", which would be misleading for titles. | Design tokens. |
| B3 | Removed `.bz-product-stats .bz-stat { background: white }`. | Redundant on the white hero. |
| B4 | Band tint is its own modifier, `bz-product-split--alt`; `--reverse` only swaps the image side. | Either image side can use either tint. |
| B5 | product.css header explains the intentional duplication (below) and the breakpoints. | Documentation. |

Intentional duplication, kept: `.bz-product-slot` mirrors the homepage `.bz-slot` because home.css is loaded in the editor for every page and
positions `.bz-slot` absolutely there; `.bz-product-title` mirrors `.bz-section-title`, which is scoped to `.home`. Sharing either means moving it
to `components.css` (a later shared-components task with a homepage regression check). `product-overview.php` writes the CTA inline because the
`buckzy/cta-band` pattern links to `#`, which conflicts with the no-link decision.

Pages built from the patterns before this review: the Card Issuing section needs the `bz-product-split--alt` class added to keep its tint
(Advanced > Additional CSS classes). Only the local test page existed, and it was regenerated.

## Approved content decisions applied
- Embedded Banking visual: one image slot (flags and dashboard together, 760 x 510), no HTML recreation or balances.
- IBAN Currency Selector: display-only (heading, a styled "Select Currency" paragraph, the note). No select element, options or script.
- Get Started and Contact Us: drawn with the existing `bz-primary` / `bz-white` button styles but saved **without** an `href`, so they are
  not links and cannot be focused or clicked. Add the URL in the button block once destinations are approved (D7).

## Assets (Figma exports, integrated)

Exports supplied by the design team (PNG). Each export was matched against the Figma render to find its position, and the slot was sized
to the export, so these sizes and positions replace the earlier estimates. Images are decorative (`alt=""`), as on the homepage.

| File | Size | Used in (pattern → slot) | Figma position |
|---|---|---|---|
| `product/payout-section-map.png` | 870 x 432 | `product-network.php` → `bz-product-slot--network-map` | x 504, y 700 |
| `product/payout-right.png` | 140 x 122 | `product-network.php` → `bz-product-slot--network-lines` | x 318, y 706 |
| `product/payout-handicon.png` | 41 x 41 | `product-network.php` → `bz-product-slot--network-icon` | x 102, y 770 |
| `product/embedded-section-rightimg.png` | 797 x 584 (incl. card shadow) | `product-feature-dark.php` → `bz-product-slot--dark-visual` | x 606, y 1282 |
| `product/embedded-Vector1.png`, `embedded-icon-2.png`, `-3.png`, `-4.png` | 23x22, 25x17, 24x24, 21x28 | `product-feature-dark.php` → `bz-product-slot--row-icon` (rows 1-4) | x ~72 |
| `product/FX-right-img.png` | 586 x 556 (includes the white card) | `product-split.php` → `bz-product-slot--split` | x 724, y 2752 |
| `product/unified-left-img.png` | 586 x 556 (includes the white card) | `product-split-reverse.php` → `bz-product-slot--split` | x 126, y 3478 |
| `icons/blue-tick.png` | 26 x 18 (2x, drawn 13 x 9) | `.bz-product-checklist li::before` in product.css | - |
| `icons/down-arrow.png` | 24 x 14 (2x, drawn 12 x 7) | `.bz-product-selector__field::after` in product.css | - |
| `product/frontier-icon1.png` to `frontier-icon4.png` | 46x46, 53x35, 50x50, 52x51 (2x glyphs) | `product-feature-cards.php` → `bz-product-slot--chip` (cards 1-4: bank, card, globe, dollar) | Light-blue square from CSS; glyph drawn at half size, centred |

Icon slots draw their image at its own size (`object-fit: scale-down`), so 1x icons are never enlarged.

**Export notes:**
- Sharp on high-density screens: payout-handicon.png, payout-right.png, embedded-section-rightimg.png (4x), Frontier icons, tick, chevron (2x).
- Still 1x (soft on Retina): payout-section-map.png, FX-right-img.png, unified-left-img.png, embedded-icon*.png. 2x or 4x files with the
  same names can be dropped in; no code change is needed because the slots are sized in CSS.
- The dashboard in `embedded-section-rightimg.png` has no red "A" avatar next to "ABC CompanyLLC"; Figma shows one.

**Existing assets reviewed and not reused:** `home/payments-world-map.png` (light-blue map with routes, not the navy choropleth),
`home/tile-fx-treasury.png` and `home/tile-card-issuing.png` (different compositions from the Product page illustrations).
**Reused:** logo, footer badges, LinkedIn icon, button arrow (`icons/right-arrow-vector.png`) through the global components.

## Remaining deviations (known)
1. All values are estimates (see above); confirm with Dev Mode when access is available.
2. Frontier card 3 ("Global Liquidity"): Figma breaks after "rates for", the build breaks after "rates". The four Figma text boxes have
   slightly different widths; one shared 250px measure matches cards 1, 2 and 4.
3. Four exports are still 1x and look soft on Retina screens; see "Assets" above.
4. Global header: Figma shows chevrons after Products, Industries, About Us, Resources and a globe icon; the existing header shows them only when
   menu items have children / the globe export exists (D13, D17). Unchanged in this stage, as instructed.
5. Footer height differs by ~11px (global component, unchanged).
6. Body text grey (#62686d) is sampled and does not match an existing token; it is a local variable in product.css. Confirm the token.

## Verification (local)
- PHP lint (PHP 8.5): all 7 patterns, `inc/enqueue.php`, `inc/setup.php`, `templates/template-product.php`: no syntax errors.
- Patterns: all 7 registered; `parse_blocks` / `serialize_blocks` round-trip identical; only core blocks; no stray HTML; no `href` in any product pattern.
- Template selector: `get_page_templates()` lists "Product page" (`templates/template-product.php`).
- Test page "Products (template test)" (`/product-template-test/`, local database only) renders all sections; page height 5501px vs Figma 5487px (difference is the global footer).
- Stylesheets: homepage loads tokens, base, components, home (no product.css, no `bz-product` elements); product page loads tokens, base, components, product (no home.css).
- product.css: braces balanced; 86 source rules = 86 CSSOM rules in Chrome (nothing dropped).
- Browser console: no errors on the product page or the homepage. DM Sans loaded. No new PHP notices in `debug.log`.
- Below 1440px proposal: no horizontal overflow at 1425 (1440 with scrollbar), 1280, 1100, 1024, 900 and 375px; no console errors.
- Not done: the block editor check in a logged-in session (the browser was not signed in), WPCS/PHPCS and stylelint (not installed).
