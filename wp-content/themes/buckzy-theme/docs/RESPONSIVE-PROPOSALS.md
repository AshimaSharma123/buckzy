# Responsive layouts (implemented)

No tablet or mobile designs exist in Figma. Stage 1 implements only a non-final fallback below 1100px so nothing overflows. The adaptations below were proposals and are now implemented (header menu button in assets/js/header.js; styles in components.css and home.css).

| Component | Needs design interpretation | Proposal |
|---|---|---|
| Header | Yes | Below 1024px, show logo, language indicator and a menu button; the primary menu opens in a simple full-width panel; the Sign in and Contact buttons move into the panel. No animation beyond a basic open and close. |
| Language indicator | Yes | Stays in the bar on tablet and moves into the panel on mobile. The open state is undesigned (D12). |
| Primary menu items with children | Yes | No dropdown exists in the design (D4). Proposal: top-level links only until the dropdown design is supplied. |
| Stats strip | Low | Three cards become one column below 768px, same card styling. |
| CTA band | Low | Side margins stay at the gutter; heading scales fluidly from 60px down to about 36px on mobile; the button stays centered. |
| Footer columns | Low | Three columns become one stacked column below 768px; award badges wrap under the legal text. |
| Footer legal and awards | Low | Legal text full width, badges in a wrapping row. |

Breakpoints proposed: desktop 1280px and up, tablet 768 to 1279px, mobile below 768px.
