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
- Heading sizes for the product and industry pages and the smaller headings inside them.
- Hover, focus and active states for buttons, cards and links.
- Shadow values other than the highlighted industry card glow.
