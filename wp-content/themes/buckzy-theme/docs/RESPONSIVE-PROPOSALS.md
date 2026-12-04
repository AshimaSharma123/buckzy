# Responsive layouts (implemented)

No tablet or mobile designs exist in Figma. Stage 1 implements only a non-final fallback below 1100px so nothing overflows. The adaptations below were proposals and are now implemented (header menu button in assets/js/header.js; styles in components.css and home.css).

| Component | Needs design interpretation | Proposal |
|---|---|---|
| Header | Yes | Below 1280px (was 1024px until the menu gained Developers and dropdowns), show logo, language indicator and a menu button; the primary menu opens in a simple full-width panel; the Sign in and Contact buttons move into the panel. No animation beyond a basic open and close. |
| Fixed header | Low | The header stays at the top while scrolling on every screen size (D14). Below 1280px the open menu panel scrolls inside the window. |
| Language indicator | Yes | Stays in the bar on tablet and mobile (not moved into the panel). Its list of languages comes from WPML and opens under the indicator; the list design is a proposal (D12, D77). |
| Primary menu items with children | Yes | Implemented as a proposal (D34): desktop dropdown panels (Products as a 4-column panel); in the menu panel below 1280px each item expands in place (one open at a time). |
| Stats strip | Low | Three cards become one column below 768px, same card styling. |
| CTA band | Low | Side margins stay at the gutter; heading scales fluidly from 60px down to about 36px on mobile; the button stays centered. |
| Footer columns | Low | Three columns become one stacked column below 768px; award badges wrap under the legal text. |
| Footer legal and awards | Low | Legal text full width, badges in a wrapping row. |

Breakpoints proposed: desktop 1280px and up, tablet 768 to 1279px, mobile below 768px.

## Product page below 1440px (PROPOSAL, not approved, D5)
Uses the theme breakpoints (tokens.css, components.css, home.css). Styles are at the end of `assets/css/product.css`.

| Range | Proposal |
|---|---|
| 1440 and up | Figma desktop. The column is held at the Figma width (1294px), also when a scrollbar leaves ~1425px. |
| 1024-1439 | Same composition, fluid: the hero columns, map, Embedded Banking visual, split grids and image cards shrink with the column. No rules of its own. |
| 768-1023 | Hero, network, Embedded Banking and both split sections stack (Card Issuing image moves below its text); Frontier cards 2 across; headings 32px (homepage step). |
| below 768 | Stat cards and Frontier cards one column; headings 28px (homepage step). |

## Industry Solutions page below 1440px (PROPOSAL, not approved, D5)
Same theme breakpoints. Styles are at the end of `assets/css/industry.css`.

| Range | Proposal |
|---|---|
| 1440 and up | Figma desktop. Column held at 1294px. |
| 1024-1439 | Same composition, fluid columns; illustration slots keep their proportions. No rules of its own. |
| 768-1023 | All two-column layouts stack in reading order. Image left and centred: text, illustration, features, button. Image right: text, features, button, illustration. Why Buckzy: text above the 2-column card grid. Headings 32px, hero heading 44px, section padding 64px. |
| below 768 | Why Buckzy cards one column; headings 28px, hero heading 34px, hero intro 16/26px, hero card padding 48px 20px. |

Checked for horizontal overflow at 1440, 1280, 1024, 900 and 375px: none.

## About Us page below 1440px (PROPOSAL, approved as proposed 2026-11-30, D5, D54)
Same theme breakpoints. Styles are at the end of `assets/css/about.css` and `assets/css/newsletter.css`.

| Range | Proposal |
|---|---|
| 1440 and up | Figma desktop. Column held at 1294px. |
| 1280-1439 | Same composition, fluid columns (split headers shrink proportionally). |
| 1024-1279 | Powering and Join Buckzy cards two per row; hero heading 52px. Everything else as desktop. |
| 768-1023 | Split headers stack (heading, then text); Vision and Mission stack with the photo above the text; leadership and countries two columns; newsletter text above the field. Headings 32px, hero heading 40px, section padding 64px. |
| below 768 | All grids one column; headings 28px, hero heading 32px, newsletter heading 26px, section padding 48px. |

Checked for horizontal overflow at 1440, 1280, 1024, 768, 375 and 360px: none.
