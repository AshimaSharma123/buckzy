# Card Issuing Solutions page (theme 0.16.0)

Source: Figma "Buckzy (Copy)", Final page, frame "Card Issuing Solutions" (node 1024:4367), 1440 desktop only.
This is the dedicated detail frame, not the "Unified Expense & Card Issuing Platform" section of the Products page.

## Scope
Local development proceeded under explicit project-team instruction while client-owned decision D3 remains open.
This does not constitute client approval or confirmation of final project scope. (Recorded as D75.)

## Status (2026-12-01)
| Stage | Status |
| --- | --- |
| Built locally | Yes |
| Uploaded to development | No |
| Content populated | No (text complete from Figma; 4 graphics and 7 icons are placeholders) |
| QA completed on development | No |
| Client approved | No |
| Ready for launch | No |

## Page
- Title "Card Issuing Solutions", slug `/card-issuing-solutions/`, template "Card Issuing page"
  (`templates/template-card-issuing.php`). Local page ID 2233. No local page existed before (checked: the URL
  returned 404 and the setup found no page with that slug or title).
- The development server has an **empty** page with the same title and slug (ID 110, created 2026-11-27, origin
  `[PENDING APPROVAL]`). It was not touched. When this theme is uploaded, the setup will find that page: it is
  reused only if it already uses the "Card Issuing page" template, otherwise it is left unchanged and an admin
  notice reports it, so someone must decide whether to assign the template to ID 110 or remove it first.
- Created once by `inc/card-issuing-setup.php` (option `buckzy_card_issuing_setup`, meta
  `_buckzy_generated_card_issuing`, admin_init priority 31, also in the activation list in `inc/theme-setup.php`).
  Locally it was run once with the theme's own function (`buckzy_ci_setup_page_run()`).
- Content = the patterns expanded into normal editable blocks (checked: 0 leftover pattern references, no freeform blocks).
- Menus: not changed (header "Card Issuing Solutions" group heading and footer item still go to `/products/`).
- SEO: none written (core SEO scope).

## Sections (patterns)
| Pattern | Content |
| --- | --- |
| `buckzy/card-issuing-hero` | Eyebrow "Card Issuing Solutions", H1, text, Get Started, card dashboard slot |
| `buckzy/card-issuing-platform` | "A Card Issuing Platform Designed To Scale", intro, 3 features (Physical Cards, Virtual Cards, Digital Payments) |
| `buckzy/card-issuing-programs` | "Flexible Card Programs For Every Business Model", intro, 2 tinted cards with graphics |
| `buckzy/card-issuing-grow` | "Build. Launch. Grow.", intro, 4 cards with icons |
| `buckzy/card-issuing-security` | "Secure Transactions Built Into Every Payment", 3 boxed items, shield illustration |
| `buckzy/card-issuing-overview` | All of the above + CTA band "Ready to Expand your Global Reach?" / "Get Started" + stats strip |

Styles: `assets/css/product-detail.css` (shared; its selectors now also list `.page-template-template-card-issuing`)
+ `assets/css/card-issuing.css` (prefix `bz-card-issuing-`), loaded only with this template and in the editor. No script.

## Content
All text is transcribed from the Figma frame (see `content.md` 4.5). Nothing was added or taken from the Products
page. Claims on the page are Figma copy, not verified by the team: "PCI DSS Level 1", Apple and Google Pay
ecosystems, interchange sharing, real time underwriting, Stablecoin wallets. On this page Figma's CTA band button
reads "Get Started" (the other detail pages read "Talk to Us").

## Links
- Get Started (hero) and Get Started (CTA band) → `/contact-sales/` (200), the same as the hero buttons on the other
  detail pages (D74 convention; not a Figma link) `[PENDING APPROVAL]`.

## Assets
Reused (existing Figma exports from the Industry Solutions icon set; same style as Figma, confirm they are the same icons):
- Physical Cards → `industries/treasury-icon4.png` (blue card with red top band)
- Grow Revenue → `industries/bridge-icon2.png` (bar chart with red arrow)
- API First Platform → `industries/buckzy-icon1.png` (code brackets)

Missing (placeholder slots), export into `assets/img/card-issuing/`:
- `hero-dashboard.png` (Card Dashboard with VISA and Mastercard cards, about 650 x 423)
- `secured-credit.png` (Credit Overview, Recent Activity, VISA card, Card Controls, about 468 x 342)
- `prepaid.png` (Prepaid Balance, Recent Transactions, card front and back, about 430 x 340)
- `secure-transactions.png` (shield and padlock illustration on its grey panel, about 673 x 538)
- Icons: `icon-virtual-cards.png`, `icon-digital-payments.png` (about 40 x 40); `icon-enhancing.png`,
  `icon-stablecoin.png` (about 34 x 34); `icon-pci.png`, `icon-tokenization.png`, `icon-fraud.png` (about 18 x 18)

On the existing page (2233) the placeholders are saved in the content: replace each with an Image block in the editor.
Small icon placeholders show an empty dashed box (label hidden, kept for the editor).

## Verification (local, 2026-12-01)
- Figma comparison at 1440 (Figma prototype render next to the local page, positions measured in the browser):
  hero panel (111-592 vs 108-589) and graphic, three section headings (y ~705 / 1150 / 1883), feature columns
  (x 104 / 544 / 981), program cards (1244-1771, both), Build cards (2002, 277 tall), security boxes and illustration
  (2311 vs 2313) and CTA band (2937 vs 2939) are within about 9px, most within 4px. Heading and box line breaks match.
- Known differences: the 4 graphics and 7 icons are placeholders; the "Grow Revenue" card text wraps wider than in
  Figma (Figma uses a narrower text box on that card only).
- Responsive: 1440, 1280, 1024, 768, 375, 360 have no horizontal overflow. Build cards 4 → 2 → 1 columns; hero,
  features, programs and security stack below 1024 (proposal, D5).
- No console errors; no PHP errors; PHP lint clean.
- Regression: `/`, `/products/`, `/clearing-and-settlement/`, `/global-accounts/`, `/stablecoins-digital-assets/`,
  `/fx-treasury-services/`, `/industries/`, `/about-us/`, `/contact-us/`, `/contact-sales/`, `/blogs/` return 200
  with no PHP notices. The only shared-file change is the added template class in `product-detail.css` selectors.

## Images wired in (2026-12-01)
Uploaded files in `assets/img/card-issuing-solutions/`: `card-dashboard-img` (hero, 3x), `secured-credit-card` and
`prepaid-card` (programs, 2x), `secured-transactions-rightimg` (security panel, 3x); icons (2x, shown at half size, per-file
sizes in `card-issuing.css`): `physical-cards`, `virtual-cards`, `digital-payments`, `grow-revenue`, `enhancing`, `API-first`,
`stablecoin-enabled`, `PCI-icon`, `dynamic-tokenization`, `AI-fraud`. They replace the reused Industry Solutions icons.
Graphics are WebP (0.6-2 MB PNG to 35-65 KB; the two programs cards use high-quality lossy WebP, 41 / 51 KB). Page 2233
updated in place (backup `C:/xampp1/buckzy-backups/ci-page-2233-before-images.html`). No placeholders remain; the "Missing" list above is superseded.
