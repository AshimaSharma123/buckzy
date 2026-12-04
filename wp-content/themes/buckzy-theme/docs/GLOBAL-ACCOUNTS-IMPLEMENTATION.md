# Global Accounts page (theme 0.13.0)

Source: Figma "Buckzy (Copy)", Final page, frame "Global Accounts" (node 1020:2988), 1440 desktop only.

## Page
- Title "Global Accounts", slug `/global-accounts/`, template "Global Accounts page"
  (`templates/template-global-accounts.php`). Local page ID 2226.
- Created once by `inc/global-accounts-setup.php` (option `buckzy_global_accounts_setup`, meta
  `_buckzy_generated_global_accounts`, admin_init priority 28). Same safeguards as the Clearing setup: it never edits an
  existing page; a page with the same slug or title is reused only if it already uses the template.
- Content = the patterns expanded into normal editable blocks.
- Menus: not added. No existing header or footer item points to Global Accounts, and menus are edited by hand
  (Appearance → Menus). Adding a "Global Accounts" item to the Products dropdown needs a team decision.
- SEO: none written (core SEO scope; WordPress's own title is used).

## Sections (patterns)
| Pattern | Content |
| --- | --- |
| `buckzy/global-accounts-hero` | Eyebrow "Embedded Banking – Named Accounts", H1, text, Get Started, dashboard image slot |
| `buckzy/global-accounts-fiat` | Bank illustration slot, "Fiat Named Accounts", text, 4-item checklist |
| `buckzy/global-accounts-capabilities` | Heading, intro, 5 cards with CSS-drawn illustrations (not interactive, as in Figma) |
| `buckzy/global-accounts-overview` | All of the above + CTA band "Ready to Expand your Global Reach?" / "Talk to Us" + stats strip |

Styles: `assets/css/product-detail.css` (shared) + `assets/css/global-accounts.css` (prefix `bz-global-accounts-`),
both loaded only with this template (`inc/global-accounts.php`) and in the editor.

## Links
- Get Started (hero) → `/contact-sales/` (200)
- Talk to Us (CTA band) → `/contact-us/` (200)

## Missing assets (placeholders shown)
Export from Figma into `assets/img/global-accounts/` with these names. The patterns pick them up for new pages; on
the existing page (2226) the placeholders are saved in the page content, so replace them in the editor (image slots:
an Image block; card icons: the `<img>` in the Custom HTML block):
- `hero-dashboard.png` (about 585 x 418), `fiat-named-accounts.png` (about 674 x 537)
- `flag-usd.png`, `flag-eur.png`, `flag-sgd.png`, `flag-gbp.png`
- `icon-thumbs-up.png`, `icon-thumbs-down.png`, `icon-revenue-ops.png`, `icon-link.png`, `icon-copy.png`
- `coin-btc.png`, `coin-sol.png`, `coin-usdt.png`, `coin-usdc.png`, `coin-eth.png`

The Figma MCP returned "no edit access" for this file, so the exports could not be made from here. They need someone
with edit/export access to the file.

## Capability cards matched to Figma (2026-12-01, after review)
Values read from the Figma layers (no longer estimates): cards `#f3f8ff`, 12px corners, 25px padding, row A 290px and
the wide card 316px tall; titles 24px medium (large title 34px); card text 16px, navy at 60%, 29px lines, 64px from
the card top (Operating Bank Accounts: 68px, 494px wide). Checklist rows 595 x 40 at (53, 166), 10px apart, `#dee8ff`
at 60%, 5px corners, shadow 0 4px 4px rgba(0,0,0,.12); checkbox 16px `#0059bb`; label 14px semibold `#003069`;
like / dislike 20px, 33px apart. Revenue Ops row 438 x 64 at (53, 158): icon 24px, toggle 48 x 24 `#0059bb` with a
20px `#edf1f8` knob. Checkbox: Figma's vector (blue square, tick cut out) as a CSS background. Checked at 1440 against Figma (all positions exact); no overflow at 1280, 1024, 768, 375.

Stablecoin Wallets card: chips 154 x 40, 16px apart, `#e7eeff` with a 1px `#c4c6cf` border, 4px corners, 14px bold
`#111c2c`, letter-spacing 0.7px. Coins row (1280px and wider): 575 x 124 centred in the card, 37px under the chips;
rings are two 28% white circles with a 4px blur (114 / 77px, USDT 124 / 84px) at x 0, 116, 226, 345, 461 in the
row; coins at their Figma sizes and offsets (BTC 42x43, SOL 41x42, USDT 59x60, USDC 41x42, ETH 52x54). Below 1280px
the rings wrap in a centred row (proposal). Coin images are placeholders until the team uploads them.

## Verification (local, 2026-12-01)
- Figma comparison at 1440, section by section (Figma prototype render next to the local page): hero, Fiat Named
  Accounts, Powerful Financial Capabilities, CTA band and stats strip match in order, copy, layout and spacing.
  Changed after the comparison: capabilities intro max-width 530 → 500px (matches the Figma line break); chip and vIBAN
  field fills sampled from Figma (`--bz-ga-chip` #e7edff, `--bz-ga-field` #f0f3ff; they were white).
- Known remaining differences: the image and icon placeholders above; Figma's "Talk to Us" button is slightly
  larger than the shared CTA band button (shared component, left unchanged to protect other pages).
- Responsive: 1440, 1280, 1024, 768, 375, 360 have no horizontal overflow. Tablet and mobile layouts are proposals
  (Figma has desktop only, D5).
- No console errors; no PHP errors; PHP lint clean on all Global Accounts files.
- Regression: `/`, `/products/`, `/clearing-and-settlement/`, `/industries/`, `/about-us/`, `/contact-us/`,
  `/contact-sales/`, `/blogs/` return 200 with no PHP notices. The CSS changes are scoped to this template.

## Images wired in (2026-12-01)
Uploaded files in `assets/img/global-acc/` are used under their own names: `global-img` (hero dashboard),
`fiat-img` (bank illustration), `usd/eur/sgd/gbp` (flags), `thumb-up/down`, `optimized-icon` (Revenue Ops row),
`virtual-img` (vIBAN link tile), `stablecoin-1..5` (BTC, SOL, USDT, USDC, ETH). Patterns and `buckzy_ga_icon()` read
this folder; page 2226 was updated in place (backup: `C:/xampp1/buckzy-backups/ga-page-2226-before-images.html`).
The two large images are served as WebP (1.2 MB + 2.5 MB PNG to 50 KB + 73 KB; `tools/optimize-images.py`,
manifest 116 -> 131 entries). Still a placeholder: `icon-copy.png` (copy icon in the vIBAN field; not uploaded).
The "Missing assets" list above is superseded by this section.
