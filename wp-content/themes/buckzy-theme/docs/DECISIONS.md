# Open decisions register

Recorded for approval. Nothing here has been resolved by the development team.

| # | Decision | Owner | Status |
|---|---|---|---|
| D1 | Figma versus client document conflicts: hero copy and "changing message," menu items (Developers, Pricing, Industries), products (4 versus 5, FX placement), industries (7 versus 9, Media & Entertainment) | Client | Open |
| D2 | Confirm Final page is the source of truth, Page 1 and Etxra are archive | Client | Treated as archive per instruction |
| D3 | Product template scope: overview, reusable detail template, or both; which of the five detail pages are in scope | Client | Open |
| D4 | Hero slider (slide content), currency selector behavior and data, menu dropdown designs | Design and client | Open: nothing invented |
| D5 | Mobile and tablet designs, or approval of proposed adaptations | Design and client | Open |
| D6 | WPML licence, European or Brazilian Portuguese, source of PT/ES/FR translations | Client | Open: WPML not installed |
| D7 | Target URLs for Sign in, Contact, Schedule a Demo, Get Started, Learn More | Client | Open |
| D8 | Existing site access to document SEO plugin, URL structure, redirects, sitemap | Client | Open: no live site touched |
| D9 | Export of all Figma assets; licence check on the Noun Project icon credit on the Etxra page | Design | Open |

## Raised during Stage 0
| # | Decision | Owner | Status |
|---|---|---|---|
| D10 | Container width: 1300px inferred from Figma positions; confirm against the design system | Design | Provisional |
| D11 | Figma file access: the working copy is "Buckzy (Copy)"; confirm it matches the original | Design | Open |

## Raised during Stage 1
| # | Decision | Owner | Status |
|---|---|---|---|
| D12 | Language switcher: the Figma shows globe, code and chevron only. The open state (language list) is not designed. Display-only until a design exists. | Design | Open: nothing invented |
| D13 | Header dropdown or mega-menu panels (Products, Industries, About Us, Resources show chevrons). Only top-level links render; chevrons appear when the WordPress menu item has children. | Design | Open (also D4) |
| D14 | Header behavior: sticky versus static, and any scroll state. Built static, as only the static frame exists. | Design | Open |
| D15 | Menu items for the header (Products, Industries, About Us, Blogs, Resources) follow the Figma header, which differs from the client document (D1). Menus are created in WordPress, so nothing is fixed in code. | Client | Open (D1) |
| D16 | Stats strip and CTA band text differ per page in the design (CTA reads "Schedule a Demo" on Home and Industry, "Contact Us" on Product). Built as patterns, so each page owns its own copy. If a single shared edit point is wanted, switch to synced patterns. | Client | Open |
| D17 | Figma assets for Stage 1 could not be exported (see report): logo, arrow, chevron and globe icons, LinkedIn icon, four award badges, stats strip background bitmap. Placeholders are in place and marked in the CSS. | Design | Blocked: needs exports |
| D18 | Large headings appear to use -5% letter-spacing (CTA 60px, section heading 40px) although the design data did not list it; inferred from renders. The 48px hero heading shows none. Verify when Figma access allows. | Design | Inferred |
