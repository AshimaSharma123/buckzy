# Design tokens (Stage 0)

Source: Figma file "Buckzy (Copy)", page **Final**, 1440px desktop frames. Values were read from the Figma frames (Home Page, header, hero, payments network card, industries band, CTA band). Tablet and mobile designs do not exist yet, so nothing here is responsive-specific.

Tokens are defined once in `theme.json` (colors, font, sizes) and `assets/css/tokens.css` (radii, layout, translucent tones).

## Colors
| Token | Value | Seen in |
|---|---|---|
| navy | #003069 | Primary button, header Contact button |
| navy-deep | #00224a | Headings |
| blue-accent | #5c8ac0 | Highlighted words in headings |
| blue-band | #184088 | CTA band, button text on the band |
| sky-glow | #11a3e3 | Highlighted industry card border and glow |
| ink | #181818 | Body and header text (nav uses #191919) |
| slate | #647790 | Muted card text |
| border | #dedede | Outline button, input borders |
| text-muted | rgba(0,34,74,0.6) | Eyebrow and descriptions |
| tint | rgba(0,48,105,0.1) | Icon chips |
| on-dark-muted | rgba(255,255,255,0.7) | Text on the dark industries band |

## Typography
Family: **DM Sans** (self-hosted variable font, latin and latin-ext subsets for PT, ES and FR accents). Figma uses optical size 14 and ligatures off.

| Role | Size | Weight |
|---|---|---|
| Hero heading | 48px | 500 |
| Section heading | 40px | 500 |
| CTA band heading | 60px | 500 |
| Card title | about 26px (25.7 in Figma) | 500 |
| Industry item title | 22px | 500 |
| Stat text | 20px | 600 |
| Nav, buttons | 15px (CTA band button 17px) | 500 / 600 |
| Body | 14px, line height about 23px | 400 |
| Caption | 13px | 500 |

## Layout and shape
- Canvas 1440px, content column 1300px with 70px gutters (provisional: inferred from the logo and button positions).
- Header height 89px with a 1px rgba(0,0,0,0.1) bottom border.
- Radii: button 6px, panel 12px, card about 15px, icon chip 8px, small chip 4px.

## Inferred values (verify against Figma when access allows)
- Letter-spacing of -5% on the 60px CTA heading and (by measurement) the 40px section heading. The 48px hero heading measures as 0.
- Stats strip background is a gradient bitmap in Figma; the CSS gradient uses colors sampled from its corners (#c7c3e0 bottom-left, #f2c7de bottom-middle, #f6b6c7 bottom-right, fading to near-white at the top).
- Divider lines rgba(0,0,0,0.05) and stat card border rgba(0,34,74,0.06), sampled from renders.

## Not yet defined (needs Figma review in later stages)
- A formal spacing scale: the design uses ad-hoc values, so spacing will be taken per section.
- Heading sizes for the industry pages. Product page sizes are recorded below as estimates.
- Hover, focus and active states for buttons, cards and links.
- Shadow values other than the highlighted industry card glow.

## Product page (Stage 3, ESTIMATES from the view-only render)
| Role | Value |
|---|---|
| Page and section headings | 40px / 500 / 52px line / -5% tracking (h1 on the product page is also 40px) |
| Card title (network card) | 28px / 500 |
| Selector title, Frontier card title | 20px / 600 and 20px / 500 |
| Embedded Banking row title | 22px / 400, white |
| Body text | 16px / 28-29px line; cards and lists 15px |
| Check-list items | 15px / 600, 40px rhythm |
| Body grey | #62686d (sampled; not a token, D25) |
| Selector card | #ecf2ff fill, #d6e3fa border, 12px radius |
| FX band / Card Issuing band | #f3f6ff / #f7fcff |
| Icon chip | #e2efff, 8px radius |
| Embedded Banking band | gradient #183463 to #184088 |
| Content width | 1294px (x 72-1366) |

## Industry Solutions page (Stage 4, ESTIMATES from the view-only render)
| Role | Value |
|---|---|
| Hero heading (h1) | 56px / 500 / 66px line / -3% tracking (no preset; h1 preset is 48px) |
| Hero intro | 16px / 29px, centred, max 730px |
| Hero card | #f0f4fd fill, 24px radius, 1294px wide |
| Section headings | 40px / 500 / 52px line / -5% tracking (same as the Product page) |
| Section label | 14px / 500, blue-accent (#5c8ac0) |
| Intro and feature text | 16px / 26px, body grey #62686d (D25) |
| Feature title | 18px / 500 / 26px, navy-deep; 24px icon, 12px gap |
| Band tints | #f7fcff (Marketplaces, Crypto, Remittances), #f3f6ff (Corporates, Why Buckzy) |
| Why Buckzy cards | white, 1px #ececec border, 10px radius, ~310 x 85; 46px icon tile #e2efff, 6px radius; value 20px / 600 |
| Content width | 1294px (x 72-1366) |
