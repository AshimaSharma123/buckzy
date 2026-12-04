# Stablecoins & Digital Assets page (theme 0.14.0)

Source: Figma "Buckzy (Copy)", Final page, frame "Stablecoins & Digital Assets" (node 1555:233), 1440 desktop only.
This is the dedicated detail frame, not the Stablecoins section of the Products overview page.

## Page
- Title "Stablecoins & Digital Assets", slug `/stablecoins-digital-assets/` (no URL was defined in the docs or menus;
  every Stablecoins link in the header and footer still points to `/products/`), template "Stablecoins page"
  (`templates/template-stablecoins.php`). Local page ID 2227.
- Created once by `inc/stablecoins-setup.php` (option `buckzy_stablecoins_setup`, meta `_buckzy_generated_stablecoins`,
  admin_init priority 29, also in the activation list in `inc/theme-setup.php`). Same safeguards as Clearing and
  Global Accounts: it never edits an existing page; a page with the same slug or title is reused only if it already
  uses the template. Locally it was run once with the theme's own function (`buckzy_sc_setup_page_run()`).
- Content = the patterns expanded into normal editable blocks (checked: 0 leftover pattern references, no freeform blocks).
- Menus: not changed (edited by hand). Pointing the Stablecoins menu items at this page needs a team decision.
- SEO: none written (core SEO scope; WordPress's own title is used).
- Scope: D3 (which product detail pages are in scope) is still open with the client.

## Sections (patterns)
| Pattern | Content |
| --- | --- |
| `buckzy/stablecoins-hero` | Eyebrow "Digital Assets", H1, text, Explore Solutions, portal screenshot slot |
| `buckzy/stablecoins-infrastructure` | Two-tone heading "Digital Asset Infrastructure Built to Scale", intro, 4 cards with icons |
| `buckzy/stablecoins-traditional` | Tinted band: heading, text, Learn More; "Asset overview" graphic slot |
| `buckzy/stablecoins-overview` | All of the above + CTA band "Ready to Expand your Global Reach?" / "Talk to Us" + stats strip |

Styles: `assets/css/product-detail.css` (shared; its selectors now also list `.page-template-template-stablecoins`)
+ `assets/css/stablecoins.css` (prefix `bz-stablecoins-`), both loaded only with this template (`inc/stablecoins.php`)
and in the editor. No script: Figma shows no interaction beyond the buttons.

## Links
- Talk to Us (CTA band) → `/contact-us/` (200), the same band and destination as Clearing and Global Accounts `[PENDING APPROVAL]`.
- Explore Solutions (hero) and Learn More (band): no destination in the docs or Figma (D7), so they have no link.
  Add the link in the editor once decided.

## Assets
Reused (existing Figma exports from the Industry Solutions icon set; same style as Figma, confirm they are the same icons):
- Instant on / off-ramp → `industries/buckzy-icon1.png` (code brackets)
- Wallet-as-a-Service → `industries/bridge-icon4.png` (wallet with coins)
- Global liquidity → `industries/infra-icon2.png` (globe with arrows)

Missing (placeholder slots), export into `assets/img/stablecoins/`:
- `hero-dashboard.png`: Buckzy portal screenshot with the "Send Payment" crypto form, about 512 x 392
- `asset-overview.png`: "Asset overview" card graphic on its light-blue panel, about 544 x 383
- `icon-institutional.png`: red map pin icon, about 32 x 32

A new export shows up through the patterns on new pages. On the existing page (2227), replace the placeholder
paragraph with an Image block in the editor (the page content is not regenerated). Add new exports to
`tools/optimize-images.py` (see `IMAGES.md`).

## Verification (local, 2026-12-01)
- Figma comparison at 1440, section by section (Figma prototype render next to the local page, positions measured in
  the browser): hero panel, button, section heading, intro, cards, band, graphic and CTA band are within about 4px
  of Figma. Fixed during the comparison: hero text width, button spacing, section spacing, heading and intro size,
  card text 15px, graphic inset 54px from the right.
- Known differences: the three placeholders; the band text wraps onto 2 lines where Figma uses 3 (font
  rendering); unlinked buttons keep the pointer cursor (same as the other pages' unlinked buttons).
- Responsive: 1440, 1280, 1024, 768, 375, 360 have no horizontal overflow (cards 4 → 2 → 1 columns; hero and band
  stack below 1024). Tablet and mobile are proposals (Figma has desktop only, D5).
- No console errors; no PHP errors; PHP lint clean.
- Regression: `/`, `/products/`, `/clearing-and-settlement/`, `/global-accounts/`, `/industries/`, `/about-us/`,
  `/contact-us/`, `/contact-sales/`, `/blogs/` return 200 with no PHP notices. The only shared-file change is the added
  template class in `product-detail.css` selectors.

## Images wired in (2026-12-01)
Uploaded files in `assets/img/stablecoins-digital-assets/`: `stable-banner` (hero dashboard), `traditional-img`
(Asset overview graphic), `instant-icon`, `wallet-icon`, `global-liquidity`, `Institutional-icon` (the four card
icons; they replace the reused Industry Solutions icons). Icons are 2x exports, shown at half size (sizes set in
`stablecoins.css`, card icon slot 38px tall so titles align). Page 2227 updated in place (backup:
`C:/xampp1/buckzy-backups/sc-page-2227-before-images.html`). The two large images are served as WebP (247 KB / 1.4 MB
PNG to 36 KB / 24 KB). No placeholders remain on this page; the "Missing" list above is superseded.
