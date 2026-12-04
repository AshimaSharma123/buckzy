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
| D13 | Header dropdown or mega-menu panels (Products, Industries, About Us, Resources show chevrons). Built as a proposal from the client menu document, see D34. | Design | Proposal built (D34) |
| D14 | Header behavior: sticky versus static, and any scroll state. Now fixed (sticky) at the top on all screen sizes, below the WordPress admin bar when shown; no separate scroll state (same white bar and bottom line). In-page links stop below it. | Design | Sticky approved (scroll state: none designed) |
| D15 | Menu items for the header (Products, Industries, About Us, Blogs, Resources) follow the Figma header, which differs from the client document (D1). Menus are created in WordPress, so nothing is fixed in code. | Client | Open (D1) |
| D16 | Stats strip and CTA band text differ per page in the design (CTA reads "Schedule a Demo" on Home and Industry, "Contact Us" on Product). Built as patterns, so each page owns its own copy. If a single shared edit point is wanted, switch to synced patterns. | Client | Open |
| D17 | Figma assets for Stage 1 could not be exported (see report): logo, arrow, chevron and globe icons, LinkedIn icon, four award badges, stats strip background bitmap. Placeholders are in place and marked in the CSS. | Design | Blocked: needs exports |
| D18 | Large headings appear to use -5% letter-spacing (CTA 60px, section heading 40px) although the design data did not list it; inferred from renders. The 48px hero heading shows none. Verify when Figma access allows. | Design | Inferred |

## Raised during Stage 3 (Product page)
| # | Decision | Owner | Status |
|---|---|---|---|
| D19 | Product page source is Final > "Product page" (1020:1047), built as the overview. The five detail frames follow later. | Client | Approved |
| D20 | Product page values are estimates from the view-only render (about +/-4px). Confirm with Dev Mode or edit access. | Design | Approved as estimates |
| D21 | Embedded Banking visual (flags and dashboard) is one exported image. | Client | Approved; export needed |
| D22 | IBAN Currency Selector is display-only until options and behaviour are designed (see D4). | Client | Approved |
| D23 | Get Started and Contact Us buttons on the Product page have no link until destinations are given (see D7). | Client | Approved |
| D24 | Product page exports: all supplied and integrated, including the 4 Frontier icons. Still needed: 2x/4x versions of the map, the FX and Card Issuing illustrations and the Embedded Banking row icons, and the dashboard's red "A" avatar. See docs/PRODUCT-IMPLEMENTATION.md. | Design | Partly resolved |
| D25 | Product page body grey (#62686d, sampled) is not an existing token. Confirm or map to a token. | Design | Open |
| D26 | Theme setup now creates the "Products" page (Product page template, overview sections) and links the header "Products" item when the header menu was created by the setup. Sites set up earlier get this on the next admin screen after the update. See docs/THEME-SETUP.md. | Client | Approved |

## Raised during Stage 4 (Industry Solutions page)
| # | Decision | Owner | Status |
|---|---|---|---|
| D27 | Industry source is Final > "Industry Solutions" (1743:1849). It is the only industry frame: the nine industries are sections of this page, so no individual industry detail pages are built or created. | Client | Approved |
| D28 | Built as nine per-industry patterns sharing three layouts (image left, image right, centred), plus hero, Why Buckzy and an overview starter pattern. | Client | Approved |
| D29 | Industry values are estimates from the view-only render (about +/-4px), as D20. Two Figma line breaks cannot be matched with one column width (Global Trade feature 4, Crypto feature 2; Figma uses narrower text boxes there). | Design | Approved as estimates |
| D30 | Section anchors: #banks, #digital-marketplaces, #gig-economy, #corporates, #fintechs, #crypto-platforms, #global-trade-payment-platforms, #remittances-companies, #international-student-payments (match the footer labels). Footer Industry Solutions items stay unlinked for now (D7). | Client | Approved |
| D31 | Industry exports: all 52 (9 illustrations, world map, 36 feature icons, 6 stat icons) supplied in assets/img/industries/ and integrated. Optional: a Remittances illustration re-export matching the Figma box (607 x 525). See docs/INDUSTRY-IMPLEMENTATION.md. | Design | Resolved (optional re-export) |
| D32 | All Industry page buttons (Schedule a Demo, Get in Touch) have no link until destinations are given (see D7). | Client | Approved |
| D33 | Theme setup creates the "Industry Solutions" page (slug industries, Industry template) and links the header "Industries" item only when the header menu was created by the setup and the item has no link. Sites set up earlier get this on the next admin screen after updating to 0.6.0. | Client | Approved |

## Raised during the header menu update
| # | Decision | Owner | Status |
|---|---|---|---|
| D34 | Header menu follows the client menu document merged with the Figma header: Products, Industries, Developers, About Us, Blogs, Resources. Products opens a 4-column panel (titles link to the Products page, features unlinked); Industries lists the nine page sections linked by anchor (not the document's 7, which included Media & Entertainment); Developers and Resources items are unlinked until URLs are given. The dropdown look is a proposal (no Figma design). | Client | Approved (look: proposal) |
| D35 | Header switches to the menu button below 1280px (was 1024px): six items with chevrons do not fit at 1024-1279px. Matches the 1280px desktop breakpoint already proposed in RESPONSIVE-PROPOSALS.md. | Design | Proposal |

## Raised during the core SEO check (docs/SEO-COMPATIBILITY.md)
| # | Decision | Owner | Status |
|---|---|---|---|
| D36 | Production launch: turn off "Discourage search engines" (on locally; it adds noindex site-wide and disables the sitemap). Decided: keep it ON on the local development site; turn it off manually on production at launch. | Client | Decided (manual at launch) |
| D37 | Production permalinks and server rewrites (local uses /index.php/ URLs; robots.txt and the sitemap return 404 without rewrites). Keep or redirect existing production URLs (D8). | Client | Open (D8) |
| D38 | Remove WordPress default and test content before launch (Hello world, Sample Page, Stage 1 test, Uncategorized, author archive appear in the sitemap). | Client | Open |
| D39 | WPML SEO checks (language URLs, canonicals, hreflang, language sitemaps) can only run once WPML and the languages are configured (D6). | Client | Open (D6) |

## Decisions on the SEO audit findings (2026-11-27)
Scope confirmed by the client: core SEO maintenance only. Additional on-page SEO and metadata optimization are out of scope.

| # | Decision | Owner | Status |
|---|---|---|---|
| D40 | Homepage H1 stays exactly as approved in Figma; it is not shortened or rewritten for SEO. SEO tools' "H1 should be 20-70 characters" warning (71 characters) is accepted. Note: the Home page currently shows "Super charge your business with our unified financial services platform" (edited in the block editor on 2026-11-27), while the theme pattern `buckzy/home-hero` contains "Super charge your business with Enterprise grade banking and faster payments"; confirm which one is the Figma-approved text. Neither was changed. **Update 2026-11-30 (approved in chat):** to clear the SEO tool's 71-character warning, the Home page H1 now reads "Supercharge your business with our unified financial services platform" (70 characters): only "Super charge" was joined into the standard spelling; wording, colours and layout unchanged; the previous version is in the page's Revisions. The `buckzy/home-hero` pattern (Figma text) was not changed. | Client | Decided (H1 at 70, 2026-11-30) |
| D41 | No meta descriptions at this stage. SEO tools' "missing description" warning is accepted. | Client | Decided |
| D42 | No custom description fields in the theme. | Client | Decided |
| D43 | No SEO plugin (Yoast, Rank Math or other) without separate approval. | Client | Decided |
| D44 | The current core SEO implementation stays unchanged (WordPress core titles, canonicals, robots, robots.txt and sitemaps; theme templates as in docs/SEO-COMPATIBILITY.md). | Client | Decided |

## Image delivery (docs/IMAGES.md)
| # | Decision | Owner | Status |
|---|---|---|---|
| D45 | Home, Products and Industry Solutions serve optimized WebP copies (19.3 MB to 2.1 MB), with width/height and core lazy loading added at render time. Originals, page content and patterns unchanged; no layout or SEO tag changes. | Client | Approved |
| D46 | 2x exports needed for images exported at 1x (Home tiles, hero hexagon, maps, feature images, industry icons; Products payout map and Embedded Banking icons). | Design | Open: needs exports |

## Raised during Stage 5 (About Us page, docs/ABOUT-IMPLEMENTATION.md)
| # | Decision | Owner | Status |
|---|---|---|---|
| D47 | About Us source is Final > "About Us" (1296:5370). Built as seven section patterns, the global CTA (Get Started, no link) and a reusable newsletter band, plus an overview starter pattern. No stats strip (not in the design). Values are estimates from the view-only render (as D20/D29). | Client | Approved |
| D48 | Newsletter band is display-only: no form, input, submission handler or plugin. Built as the reusable pattern `buckzy/newsletter-band` with its own stylesheet for the future Blogs page. | Client | Approved |
| D49 | Leadership carousel arrows stay visible but disabled (no script, both drawn inactive). LinkedIn icons are not links until profile URLs are supplied (D7). | Client | Approved (URLs open) |
| D50 | Recruiting email is a `mailto:recruiting@buckzy.net` link; the visible text keeps the Figma "recruiting@Buckzy.net". "Get Started" stays unlinked (D7). | Client | Approved |
| D51 | Suspected Figma text issues kept as designed until confirmed: "Powering Modern Financial Ser Infrastructure", "Buckzy payments i nc", Join Buckzy intro mentions roles but the cards list products, "APIs end points", "Head Quarters", "Unified fiat + c rypto treasury management" (FX & Treasury page). | Client | Open |
| D52 | About Us exports needed (all placeholders now): 4 Powering icons, Vision and Mission photos, 4 leadership portraits, 6 round flags, 4 Join icons. File names in docs/ABOUT-IMPLEMENTATION.md. | Design | Open: needs exports |
| D53 | Theme setup creates the "About Us" page (slug about-us, About Us template) and links the header "About Us" item only when the header menu was created by the setup and the item has no link. Sites set up earlier get this on the next admin screen after updating to 0.7.0. | Client | Approved |
| D54 | About Us responsive proposal: the two four-card grids go to two columns below 1280px (four columns are too narrow at 1024-1279px); other grids follow the 1023/767 steps. | Design | Proposal |

## SEO titles and meta descriptions (2026-11-30, docs/SEO-METADATA.md)
| # | Decision | Owner | Status |
|---|---|---|---|
| D55 | Standard SEO titles and meta descriptions are now in scope for Home, Products, Industry Solutions and About Us. Supersedes D41 (no meta descriptions) and D42 (no custom description fields). Still no SEO plugin (D43); canonical, robots, robots.txt and sitemap stay core (D44). | Client | Approved |
| D56 | Implemented in the theme with post meta, an edit-screen box, core `title-tag` and one description tag; switched off automatically when an SEO plugin is active; fields marked "translate" for WPML (`wpml-config.xml`). | Client | Approved |
| D57 | Final titles and descriptions as listed in docs/SEO-METADATA.md, written only from existing page wording; filled into empty fields only. | Client | Approved (edit per page) |
| D58 | Every button, link and link icon shows the hand cursor and its hover state, also while it has no destination yet. Supersedes the "no hover / default cursor without a link" part of D7 (destinations themselves stay open). | Client | Approved (2026-11-30) |
| D59 | Leadership slider works: the arrows move the row by one card and loop (also when all cards fit), swipe on touch. Supersedes D49. | Client | Approved (2026-11-30) |
| D60 | Team members are managed in the dashboard (post type "Team Members": name, photo, role, LinkedIn URL, order) and shown through the dynamic block buckzy/team-members. The LinkedIn icon links only when a URL is filled in. | Client | Approved (2026-11-30) |
| D61 | The newsletter band is a working sign-up form (email input + Subscribe). Sign-ups are stored in the dashboard (Subscribers); nothing is emailed and no mailing service is connected yet (hook `buckzy_newsletter_subscribed` for that). Replaces the display-only newsletter decision. | Client | Approved (2026-11-30) |
| D62 | Blog uses native WordPress Posts and the Posts page ("Our Blogs", `/blogs/`): `home.php` listing, `archive.php` archives, `single.php` posts; no custom post type or custom dashboard. | Client | Approved (2026-11-30) |
| D63 | Listing: featured post = newest sticky post, else newest post (page 1 only); 9 posts per page in a 3 x 3 grid; numbered pagination as in Figma. Category pills link to category archives; "Uncategorized" is not shown. | Client | Approved (2026-11-30) |
| D64 | Post page: share links (Facebook, X, LinkedIn) are plain share URLs; author photo/role from the profile's Team member link or Job title; related posts by category. No newsletter on blog pages (not in the Figma blog frames). | Client | Approved (2026-11-30) |
| D65 | PROPOSALS (not in Figma, to confirm): fallback panel with the logo when a post has no image; styles for lists, quotes, tables, H3-H6; tablet/mobile layouts; Facebook/X icons drawn in CSS until Figma exports are supplied. | Client | Open |
| D66 | Header "Blogs" link: the local header menu was made by hand, so the setup did not link it; point it at `/blogs/` in Appearance → Menus. | Client | Open |
| D67 | Figma article added as a real post (sticky, credited to Team Member Carlos Garcia via the new per-post "Show as author" box). Featured image waits for the Figma export; Figma wording kept as designed. | Client | Open (image) |
| D68 | Stats strip identical on every page, as on the homepage: same component, count-up animation on all pages (moved from home.js to `assets/js/stats.js`, loaded site-wide), and the homepage gap above it (85px desktop, 64px tablet, 48px phone) via one rule in components.css; the Products (86px), Industry (102px) and Blog (92px) gaps were removed. About Us has no strip (not in its Figma frame). | Client | Approved (2026-11-30) |
| D69 | Contact Us page built from the Figma "Contact Us" frame (template, patterns, form block); the "Contact Us for sales" frame is not built yet (to confirm). | Client | Approved (2026-11-30) |
| D70 | Contact form: native WordPress (admin-post, wp_mail), no plugin or third-party service; spam protection by nonce, honeypot, signed minimum fill time and rate limit; messages saved under Contact Messages; recipients in Settings → Contact form (default: site admin email). | Client | Approved (2026-11-30) |
| D71 | PROPOSALS to confirm: dropdown option lists, preselected Area/volume (as Figma), success/error message styling, email/location icons drawn in CSS, stacked layout below 1280px. | Client | Open |
| D72 | Site-wide hover audit: pointer and hover on every interactive element; hover only on the clickable element (blog card image link, not the whole card); dropdown chevrons follow their menu item. | Client | Approved (2026-11-30) |
| D73 | Contact Sales page (`/contact-sales/`) built from the Figma "Contact Us for sales" frame (its copy and fields, not the brief's suggestions); same template and form block (variant "sales"); own recipients setting; not linked in any menu until the client says where. | Client | Approved (2026-11-30) / link Open |
| D74 | Clearing and Settlement page (`/clearing-and-settlement/`) built from the Figma frame with a new "Product detail page" template and `clearing-*` patterns; Get Started → Contact Sales, Talk to Us → Contact Us (assumed, no Figma links); 9 missing exports shown as placeholders; tablet/mobile layout is a proposal; header and footer "Global Clearing & Settlement" menu items repointed to it (2026-12-01). | Client | Open (links, images) / menu Approved |
| D75 | Card Issuing Solutions page (`/card-issuing-solutions/`, local ID 2233) built from the Figma frame (1024:4367). Local development proceeded under explicit project-team instruction while client-owned decision D3 remains open. This does not constitute client approval or confirmation of final project scope. The same applies to the Global Accounts, Stablecoins & Digital Assets and FX & Treasury Services pages, also built while D3 is open. D3 itself is unchanged (owner Client, Open). | Client | Open (D3) |
| D76 | Developer Information popup (Figma "Developers page", node 2095:8619) built locally as a reusable block, popup only (not the Developers page). Trigger not in Figma; by project-team instruction (2026-12-01) it opens on a click of the header "Developers" menu item (the footer link is not wired). Escape / overlay click closing, result messages and tablet/mobile layout are proposals. Submissions are saved in WordPress (Developer Requests) only; no email or third-party service until the client says where they go. | Client | Open (trigger, destination) |
| D77 | Language switcher is now dynamic: the header list is read from WPML at render time (`wpml_active_languages` filter, `buckzy_get_languages()` in `inc/template-tags.php`, `template-parts/global/language-switcher.php`); no language names, flags or URLs are stored in the theme, and WPML's own "missing translation" setting decides the link for untranslated pages. The closed state stays the Figma indicator (globe, code, chevron, no flags); the open list reuses the header dropdown look and is a PROPOSAL (D12 design is still open, so this is not design or client approval). Without WPML, or with one language, the plain indicator is shown. Supersedes the "display-only" part of D12. | Design | Built (list design open, D12) |
| D78 | Multilingual layout rule: text containers use `min-height` (never a fixed `height`) and grid/flex children may shrink (`minmax(0, …)`, `min-width: 0`), so Portuguese, Spanish and French copy (often 20-40% longer) wraps inside its box. Figma geometry is kept as the minimum, so the English layout is unchanged. Body text wraps with `overflow-wrap`; hyphenation is on for `lang` pt/es/fr only. No font-size reductions, no hidden text. Details: docs/MULTILINGUAL-LAYOUT.md. | Design | Built (2026-12-03) |
| D79 | FAQs page (`/faqs/`, local ID 2264) built locally 2026-12-03 from https://buckzy.net/faqs/ (13 questions, 5 categories, source wording) with a new "FAQ page" template, accessible accordion and the source's three-office contact block. No Figma frame: layout, category list, accordion and contact block are PROPOSALS (project team only, not client approval). Currency of the source content, conflicting emails/addresses and source typos are open; see content.md 4.14. | Client | Open |
| D80 | In the News built locally 2026-12-03 from https://buckzy.net/news/ (27 items, source wording and images): listing page (`/news/`, local ID 2268) and a page per item (`/news/item-name/`, with the source article text, date and image). No Figma frame, so both reuse the Blog listing / article look; Blog pages unchanged. News items are a new admin post type (`buckzy_news`) separate from Blog posts; cards open the local item page; dates come from the source article pages; 2:1 image boxes (source images are 2:1 with baked-in text); 15 per page; no author or share links (not on the source). Menu item "Buckzy in the News" not linked. Whether News should instead be the Blogs page is not decided. | Project team (task brief) | Pending: no client approval |
| D81 | Footer social links now match https://buckzy.net/: LinkedIn (https://www.linkedin.com/company/buckzypayments/), Facebook (https://www.facebook.com/BuckzyPaymentsInc/) and Twitter (https://twitter.com/BuckzyPayments), shown as navy icons in a row in the existing footer style (menu "Footer social", icons `assets/img/icons/`). Menu items are database content: on dev/live add Facebook and Twitter and set the LinkedIn URL in Appearance > Menus > Footer social (fresh installs get all three from the theme setup). Twitter kept as on the source site; whether to rebrand to X is open. | Project team (request) | Pending: no client approval |
