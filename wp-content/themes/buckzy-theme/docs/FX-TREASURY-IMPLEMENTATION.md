# FX & Treasury Services page (theme 0.15.0)

Source: Figma "Buckzy (Copy)", Final page, frame "FX and Treasury Services" (node 1065:695), 1440 desktop only.
This is the dedicated detail frame, not the FX and Treasury section of the Products overview page.

## Scope
D3 (which product detail pages are in scope) is still **Open** with the client. The page was built on the project
team's instruction in chat on 2026-12-01, the same as Global Accounts and Stablecoins; it is not client-approved scope.

## Page
- Title "FX & Treasury Services", slug `/fx-treasury-services/` (no URL was defined in the docs or menus; the header
  item "FX & Treasury Management" has no link and the footer item "FX and Treasury Management" goes to `/products/`),
  template "FX & Treasury page" (`templates/template-fx-treasury.php`). Local page ID 2232.
- Created once by `inc/fx-treasury-setup.php` (option `buckzy_fx_treasury_setup`, meta `_buckzy_generated_fx_treasury`,
  admin_init priority 30, also in the activation list in `inc/theme-setup.php`). Same safeguards as the other detail
  pages: it never edits an existing page; a page with the same slug or title is reused only if it already uses the
  template. Locally it was run once with the theme's own function (`buckzy_fx_setup_page_run()`).
- Content = the patterns expanded into normal editable blocks (checked: 0 leftover pattern references, no freeform blocks).
- Menus: not changed (edited by hand). SEO: none written (core SEO scope).

## Sections (patterns)
| Pattern | Content |
| --- | --- |
| `buckzy/fx-treasury-hero` | Eyebrow "FX and Treasury", H1, text, Get Started, dashboard slot |
| `buckzy/fx-treasury-operations` | "Simplify Global Financial Operations", intro, 3 features (icon, title, text) |
| `buckzy/fx-treasury-spot` | "FX Spot Contracts": heading, 3 icon items, "Live FX Rates" graphic slot |
| `buckzy/fx-treasury-liquidity` | Tinted band, "Liquidity Services": heading, 3 icon items, "Treasury Overview" slot running to the page edge |
| `buckzy/fx-treasury-forward` | "FX Forward Contracts": heading, 3 icon items, "Forward Contract" card slot |
| `buckzy/fx-treasury-overview` | All of the above + CTA band "Ready to Expand your Global Reach?" / "Talk to Us" + stats strip |

The three split sections share one helper, `buckzy_fx_split_section()` in `inc/fx-treasury.php`.
Styles: `assets/css/product-detail.css` (shared; its selectors now also list `.page-template-template-fx-treasury`)
+ `assets/css/fx-treasury.css` (prefix `bz-fx-treasury-`), loaded only with this template and in the editor. No script.

## Content
All text is transcribed from the Figma frame (see `content.md` 4.5). Kept as designed until confirmed (D51):
"Unified fiat + c rypto treasury management" (space inside "crypto"). Product claims on the page (20+ currencies,
T+0 / T+1 settlement, contracts up to 5 years, zero hidden fees, AI-driven insights) are Figma copy, not verified
by the team.

## Links
- Get Started (hero) → `/contact-sales/` (200), as on Clearing and Global Accounts.
- Talk to Us (CTA band) → `/contact-us/` (200), as on the other detail pages `[PENDING APPROVAL]`.

## Assets
Reused: `industries/bridge-icon2.png` (bar chart with red arrow) for "Competitive real time market rates".

Missing (placeholder slots), export into `assets/img/fx-treasury/`:
- `hero-dashboard.png` (Treasury Overview + Currency Conversion + Market Rate cards, about 659 x 413)
- `live-fx-rates.png` (Live FX Rates card on the world map, about 655 x 392)
- `treasury-overview.png` (dashboard, about 707 x 502 visible; Figma crops it at the page edge)
- `forward-contract.png` (Forward Contract card, about 526 x 385)
- Feature icons (about 40 x 40): `icon-multi-currency.png`, `icon-liquidity-intelligence.png`, `icon-risk-management.png`
- Item icons (about 24 x 24): `icon-settlement.png`, `icon-api.png`, `icon-treasury-management.png`, `icon-pooling.png`,
  `icon-reporting.png`, `icon-lock-rates.png`, `icon-draw-down.png`, `icon-zero-fees.png`

On the existing page (2232) the placeholders are saved in the content: replace each with an Image block in the editor.
Small icon placeholders show an empty dashed box (their label is hidden but kept for the editor).

## Verification (local, 2026-12-01)
- Figma comparison at 1440 (Figma prototype render next to the local page, positions measured in the browser):
  hero panel, H1, button and dashboard, section heading, intro and feature columns (x 104 / 544 / 981), section
  eyebrows, item rows (110px apart), Liquidity band (y 1687), its dashboard (y 1773), Forward card and CTA band
  (y 3020) are within about 12px of Figma, most within 5px. Heading and text line breaks match Figma.
- Known differences: the 4 graphics and 11 icons are placeholders.
- Responsive: 1440, 1280, 1024, 768, 375, 360 have no horizontal overflow. Below 1280 the dashboard stops running to
  the edge; below 1024 hero, features and split sections stack (proposal, D5).
- No console errors; no PHP errors; PHP lint clean.
- Regression: `/`, `/products/`, `/clearing-and-settlement/`, `/global-accounts/`, `/stablecoins-digital-assets/`,
  `/industries/`, `/about-us/`, `/contact-us/`, `/contact-sales/`, `/blogs/` return 200 with no PHP notices. The only
  shared-file change is the added template class in `product-detail.css` selectors.

## Images wired in (2026-12-01)
Uploaded files in `assets/img/fx-treasury-services/` are used under their own names: `FX-banner` (hero dashboard),
`instant-right-img` (Live FX Rates), `maximize-right-img` (Treasury Overview), `forward-contract`; `operations-1..3`
(Multi Currency, Liquidity Intelligence, Risk Management); `instant-icon1..3` (rates, settlement, API; the first
replaces the reused Industry Solutions bar chart); `maximize-icon1..3` (treasury management, pooling, reporting);
`rates-icon1..3` (lock rates, draw down, zero fees). Icons are 2x exports shown at half size (per-file sizes in
`fx-treasury.css`). The four graphics are WebP (1.2-1.9 MB PNG to 52-152 KB). Page 2232 updated in place (backup
`C:/xampp1/buckzy-backups/fx-page-2232-before-images.html`). No placeholders remain; the "Missing" list above is superseded.

Correction (2026-12-01): the four graphics are 3x exports (689x450, 655x393, 722x531, 552x410 at 1x). The Treasury Overview
and Forward Contract exports already contain their panel, corners and shadow with a 14px / 10px margin, so the extra
radius and shadow CSS was removed and the slots now match the export size (panel left edge at Figma x 732 / 775).
