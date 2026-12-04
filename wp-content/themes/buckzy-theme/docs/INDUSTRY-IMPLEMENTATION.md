# Industry Solutions page implementation (Stage 4, v0.6.0)

Local build only. Source: Figma "Buckzy (Copy)" (file `J2navklBOM3YY6FjqbBgS6`) > Final > **Industry Solutions** (`1743:1849`, 1440 x 10150).
It is the only industry frame on the Final page: the nine industries are sections of this one page. No individual industry
detail pages exist in Figma, so none are built or created (D27).

**Measurement method.** Neither Figma connection could inspect the file (no edit or Dev Mode access), so every value comes from the
Figma view-only render at 50% and 100% zoom with the rulers on, and colours sampled from lossless crops. Values in
`assets/css/industry.css` are marked **ESTIMATE** (about +/-4px, approved, D29). Font sizes and column widths were tuned until the
rendered line breaks matched the Figma line breaks.

## What was built

| Pattern (slug) | Section | Layout / background | Figma y | WordPress y at 1440 |
|---|---|---|---|---|
| `buckzy/industry-hero` | "Financial Infrastructure Built for Your Industry" + Schedule a Demo | rounded card #f0f4fd | 112-596 | 112-597 |
| `buckzy/industry-banks` | Banks (`#banks`) | image left / white | 596-1375 | 597-1378 |
| `buckzy/industry-marketplaces` | Digital Marketplaces (`#digital-marketplaces`) | image right / #f7fcff | 1375-2271 | 1378-2272 |
| `buckzy/industry-gig` | Gig Economy (`#gig-economy`) | centred / white | 2271-3108 | 2272-3106 |
| `buckzy/industry-corporates` | Corporates (`#corporates`) | image left / #f3f6ff | 3108-3898 | 3106-3894 |
| `buckzy/industry-fintechs` | Fintechs (`#fintechs`) | image right / white | 3898-4847 | 3894-4840 |
| `buckzy/industry-crypto` | Crypto Platforms (`#crypto-platforms`) | centred / #f7fcff | 4847-5688 | 4840-5681 |
| `buckzy/industry-trade` | Global Trade Platforms (`#global-trade-payment-platforms`) | image left / white | 5688-6486 | 5681-6480 |
| `buckzy/industry-remittances` | Remittances Companies (`#remittances-companies`) | image right / #f7fcff | 6486-7303 | 6480-7296 |
| `buckzy/industry-students` | International Students (`#international-student-payments`) | centred / white | 7303-8258 | 7296-8252 |
| `buckzy/industry-why` | Why Buckzy, six stat cards, dotted world map | #f3f6ff | 8258-8752 | 8252-8747 |
| CTA band (global `bz-cta`) | "Ready to Expand your Global Reach?" + Schedule a Demo | | 8852-9228 | 8847-9220 |
| `buckzy/stats-strip` (global, unchanged) | 150+ / 50+ / 20+ | | 9330-9548 | 9322-9541 |
| `buckzy/industry-overview` | Starter layout: every section above, in Figma order | | - | - |

Header and footer are the global components, unchanged (the footer renders ~8px taller than the Figma frame, as on the other pages).
Text is copied word for word from Figma. Every section is within ~5px of its Figma height.

**Line breaks.** All headings, intros and feature texts break where Figma breaks them, except two that cannot be matched with one
column width per layout (Figma used narrower text boxes there): Global Trade feature 4 ("…intelligent routing, compliance" versus
Figma "…intelligent routing,") and Crypto feature 2 ("…through flexible" versus Figma "…through").

## How it is built

- **Patterns.** The nine industry sections share one builder, `buckzy_industry_section_markup()` in `inc/industry-patterns.php`; each
  pattern file only holds its Figma text, layout, tint and anchor. The output is ordinary block markup (groups, paragraphs, headings,
  images, buttons), so once inserted everything is edited in the block editor. Layouts: `bz-industry-section--media-left`,
  `--media-right`, `--centered`; tints `--tint`, `--tint-blue`.
- **Template.** `templates/template-industry.php` only outputs the page content between the global header and footer.
- **CSS.** `assets/css/industry.css`, loaded only when `is_page_template( 'templates/template-industry.php' )` (and in the editor).
  Every selector starts with `:is(.page-template-template-industry, .editor-styles-wrapper)` and every class is prefixed
  `bz-industry-`. Global buttons, `bz-cta`, `bz-stats`, header and footer are reused without overriding them (the CTA and stats strip
  only get Figma spacing inside the template scope).
- **Buttons** have no `href` until destinations are approved (D7, D32); they look as designed and show a default cursor.
- **Anchors** (D30) are the group block's HTML anchor (Block > Advanced > HTML anchor), so editors can see and change them.

## How to build an Industry Solutions page by hand

The theme setup creates the page itself (docs/THEME-SETUP.md, section 2b). To build another page by hand:

1. Pages > Add New. The "Industry Solutions page: overview (all sections)" starter layout is offered for new pages (or insert it from
   Patterns > Buckzy sections).
2. Page Attributes / Template: **Industry Solutions page**. The section styles only load with this template.
3. Edit any text in place. Each section is also available on its own in Patterns > Buckzy sections.

## Images and icons

The Figma exports are in `assets/img/industries/` (52 files, supplied 2026-11-27). Each pattern names its files (`'image'` and
`'icons'` in `patterns/industry-*.php`, the card list in `industry-why.php`); the builder outputs an Image block when the file exists
and a labelled, hatched placeholder when it does not. Never replace them with stock, AI-generated or homepage/product artwork.

The created page was regenerated with the Image blocks (it had not been edited; the placeholder versions are kept as revisions). No placeholders remain.

| Section | Illustration (3x export, drawn at 1x) | Feature icons (2x, drawn in a 24 x 24 box) |
|---|---|---|
| Banks | `infra-img.png` 1503 x 1116, 501px wide | `infra-icon1-4.png` |
| Digital Marketplaces | `payin-payout.png` 1914 x 1575, 638px | `payin-payout-icon1-4.png` |
| Gig Economy | `global-workforce.png` 1803 x 1329, 601px | `workforce-icon1-4.png` |
| Corporates | `treasury.png` 1794 x 1155, 598px | `treasury-icon1-4.png` |
| Fintechs | `buckzy.png` 1836 x 1575, 612px | `buckzy-icon1-4.png` |
| Crypto Platforms | `bridge-img.png` 1545 x 1545 (transparent), 515px | `bridge-icon1-4.png` |
| Global Trade Platforms | `borders-img.png` 1959 x 1035, 653px | `borders-icon1-4.png` |
| Remittances Companies | `real-time-remit.png` 1593 x 1188, 607px (see below) | `realtime-icon1-4.png` |
| International Students | `student-land.png` 1527 x 1245, 509px | `studentland-icon1-4.png` |

Why Buckzy stat icons (in the 46px #e2efff tile): `payout-countries-icon.png`, `iban-currencies.png`, `collection-markets.png`,
`api-endpoints.png`, `complaint.png` (ISO20022 Compliant), `level1-card-security.png`. World map behind the Why Buckzy text:
`whyBuckzy-map.png` 1455 x 861 (3x, already faint and transparent), drawn 485 x 287 at x ~13-498, y ~8428-8715.

Notes:
- **Remittances:** the export's proportions (1.34:1) differ from the Figma box (~607 x 525, 1.16:1). It is drawn at the Figma box
  width, so it is ~72px shorter than the Figma box. A re-export of the full box would match exactly.
- Several icons are not square (e.g. 43 x 50, 48 x 34, 56 x 43); they are drawn inside the 24 x 24 box at their own proportions.
- Spacing that depends on the real image sizes: Crypto's square image overlaps its row by 22px top and bottom (as in Figma); Global
  Trade's image sits 54px below the intro; Gig's bottom padding keeps the Figma section height. All ESTIMATE.

## Files
- New: `patterns/industry-hero.php`, `industry-banks.php`, `industry-marketplaces.php`, `industry-gig.php`, `industry-corporates.php`,
  `industry-fintechs.php`, `industry-crypto.php`, `industry-trade.php`, `industry-remittances.php`, `industry-students.php`,
  `industry-why.php`, `industry-overview.php`; `inc/industry-patterns.php`; `inc/industry-setup.php`; `assets/css/industry.css`; this document.
- Changed (additions only): `functions.php` (two requires), `inc/enqueue.php` (`buckzy_enqueue_industry_assets()`), `inc/setup.php`
  (industry.css in editor styles), `inc/theme-setup.php` (Industry steps in the runner), `templates/template-industry.php` (comment),
  `style.css` (Version 0.6.0), `docs/DECISIONS.md`, `TOKENS.md`, `RESPONSIVE-PROPOSALS.md`, `THEME-SETUP.md`.
- Not changed: header, footer, `components.css`, `home.css`, `product.css`, homepage and Product page patterns, `inc/product-setup.php`.

## Tests (2026-11-27, local)
- PHP lint: all new and changed PHP files.
- Setup scenarios (41 checks, run inside a rolled-back database transaction): fresh activation (page created with template and
  expanded content, "Industries" linked, Products link and order unchanged, footer items unlinked); re-activation (no duplicate, menu
  and page untouched); lost record (page marker prevents a duplicate); update path with a hand-made menu (page created, menu
  untouched) and with a setup-made menu (linked, position kept); existing unrelated `industries` page (left unchanged, nothing
  created or linked); existing page with the Industry template (reused unchanged); "Industries" already linked (left unchanged);
  missing pattern (nothing created, Products unaffected); visitor activation (deferred, then runs for an admin); concurrent run (locked).
- Local site: the update step created "Industry Solutions" (`/industries/`); the header menu here was made by hand, so it was left
  unchanged (add the page to it in Appearance > Menus).
- Block validation with the editor's own parser and validator: 0 invalid blocks in the page and in all 12 patterns, including the
  Image-block markup used once exports exist.
- 1440 comparison with Figma (positions above, line breaks); no horizontal overflow at 1440, 1280, 1024, 900 and 375px.
- Regression: homepage and Products page HTML identical and screenshots pixel-identical at 1440 before and after.
