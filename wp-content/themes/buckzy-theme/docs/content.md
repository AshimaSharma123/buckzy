# Buckzy website: content and project requirements (central reference)

Created 2026-12-01 from an audit of the local WordPress site (`http://localhost/buckzy/`, theme 0.12.0), the
development server (`https://development.brstdev.com/buckzy/`, read only), the Figma working copy, the theme
templates and patterns, and the existing theme docs. Nothing on the site, database or theme was changed to write it.

**Read this file first before any page work** (see section 12). Markers used:
`[CONTENT REQUIRED FROM CLIENT]` = information missing; `[PENDING APPROVAL]` = present but not confirmed;
`[NOT VERIFIED]` = could not be checked in this audit.

**Last updated: 2026-12-03** (In the News page built locally; FAQs page built locally, theme 0.17.0; Developer Information popup built locally; accuracy pass: status stages, dev-server re-audit, blog inventory, approval evidence; Global Accounts built locally, theme 0.13.0; Stablecoins & Digital Assets built locally, theme 0.14.0; FX & Treasury Services built locally, theme 0.15.0; Card Issuing Solutions built locally, theme 0.16.0).

**Approval evidence.** No written client approval is on file for any page, copy or design adaptation. Items marked
"Approved" in `DECISIONS.md` were agreed in chat with the project team; they are not client sign-off. This document
therefore marks nothing as "Client approved".

**Status stages** (used in sections 2, 3 and 11; each is a separate fact, a later stage never implies an earlier one):

| Stage | Meaning | Evidence required |
|---|---|---|
| Built locally | Template/patterns and page exist on `localhost/buckzy` | Page renders locally |
| Uploaded to development | The theme version and the page exist on the dev server | Dev page returns 200 and matches local |
| Content populated | Final copy and final images in place, no PLACEHOLDER text or placeholder posts | Page content check |
| QA completed | Section 9 checks passed **on the development server** (local checks alone do not count) | QA record |
| Client approved | Client sign-off in writing | Message or document from the client |
| Ready for launch | All of the above plus launch checklist (section 10) | Launch checklist |

## Table of contents

1. [Original client requirements (verbatim)](#1-original-client-requirements-verbatim)
2. [Project milestones](#2-project-milestones)
3. [Pages: Figma, WordPress, template and milestone mapping](#3-pages-figma-wordpress-template-and-milestone-mapping)
4. [Page-by-page website content](#4-page-by-page-website-content)
5. [Design and implementation guidelines](#5-design-and-implementation-guidelines)
6. [Multilingual requirements (WPML)](#6-multilingual-requirements-wpml)
7. [Integration scope](#7-integration-scope)
8. [Basic SEO scope (restricted)](#8-basic-seo-scope-restricted)
9. [QA and testing](#9-qa-and-testing)
10. [Deployment and website launch](#10-deployment-and-website-launch)
11. [Project status and dependencies](#11-project-status-and-dependencies)
12. [Document maintenance rules](#12-document-maintenance-rules)
13. [Cross-check against the client brief](#13-cross-check-against-the-client-brief)

---

## 1. Original client requirements (verbatim)

> The client wants to revamp the existing WordPress website: https://buckzy.net/
>
> Business: Fintech – Cross-border payments and financial infrastructure.
>
> Figma design reference:
> https://www.figma.com/proto/FvW2IRvZ0gRahtK79Ndbwu/Buckzy?node-id=1020-425&t=4fbjBviz2bIBpK9J-1&scaling=scale-down-width&content-scaling=fixed&page-id=945%3A2631
>
> **UI Key Focus**
> - Clean, minimal, high-end design similar to Stripe.
> - Strong visual storytelling and custom graphics.
> - Better content structure and readability.
> - Fully responsive design.
> - Custom images and branded visuals that support the visual storytelling approach.
>
> **Important Client Notes**
> - The client is very specific about scope and approved designs.
> - Multilingual setup must use the WPML plugin: https://wpml.org/
> - Configure English as the default language, with Portuguese, Spanish, and French.
> - No third-party integrations for now.
> - Core SEO will be maintained. No extra/on-page SEO work is included.
> - QA and testing will be performed by our development team.
> - We are responsible for fixing issues identified during our QA and testing.

**Figma file used for the build.** The brief links the prototype of file `FvW2IRvZ0gRahtK79Ndbwu` (node 1020-425,
page 945:2631). The team works from the copy "Buckzy (Copy)", file `J2navklBOM3YY6FjqbBgS6`, page **Final**
(945:2631), where the Home Page frame is also 1020:425. Whether the copy still matches the original is
`[PENDING APPROVAL]` (decision D11). Pages "Page 1" and "Etxra" in the copy are treated as archive (D2). The
Figma connector has view-only access (no inspect), so text and measurements are read from renders.

**Client document.** An earlier client content document ("docx") differs from Figma in places (hero copy,
menu items Developers/Pricing/Industries, number of products and industries). Figma wins unless the client says
otherwise; the conflicts are open (D1).

---

## 2. Project milestones

Deliverables are listed exactly as in the brief. "Status" is the furthest stage reached (see the stage legend at the
top); per-page stages are in sections 3 and 11. Nothing is "Completed": no deliverable has reached "Client approved".

### Milestone 3 – WordPress Development: Core Setup & Homepage Implementation
Set up the development environment and begin implementation.

| Deliverable | Status | Notes |
|---|---|---|
| WordPress environment setup | Set up locally and on dev | Local XAMPP, WordPress 7.1.5. Dev: `development.brstdev.com/buckzy/`. Live: not started. |
| Theme setup and core structure implementation | Built locally; dev one version behind | Custom theme `buckzy-theme` 0.12.0 locally, 0.11.0 on dev (checked 2026-12-01). |
| Develop Home Page | Built locally; uploaded to dev; content not populated | Hero slides 2-4 are placeholders locally and repeat slide 1 on dev (D4); CTA "Schedule a Demo" links to `#` (D7); 2x image exports pending (D46). |
| Develop Product Page Template | Built locally (partly on dev) | Products overview page built and on dev ("Product page" template). Product detail template built locally only (Clearing and Settlement, theme 0.12.0, not on dev). Four other detail frames in Figma not built; scope open (D3). |
| Develop Industry Page Template | Built locally; uploaded to dev; content not final | Industry Solutions page (9 industries), same on dev; buttons have no destinations yet (D7). |
| Install and configure WPML multilingual plugin | Not started | Blocked on WPML licence/package (D6). Theme ships `wpml-config.xml`. |
| Configure language structure for English, Portuguese, Spanish, and French | Not started | Depends on WPML; Portuguese variant (pt-PT/pt-BR) open (D6). |
| Ensure responsiveness and layout consistency | Built locally (proposals) | No tablet/mobile frames in Figma; layouts below 1280px are proposals (D5); not QA'd on dev. |

### Milestone 4 – WordPress Development: Developer & Resource Pages
Develop remaining templates and informational pages.

| Deliverable | Status | Notes |
|---|---|---|
| Implement Developer pages using the developer template | Popup only built locally (block `buckzy/developers-popup`, opens from the header Developers menu item; trigger needs client confirmation); pages not started; needs clarification | Figma "Developers page" frame = the Home page with a "Developer Information" form pop-up (see 4.12). No developer content pages or developer template beyond this frame were found. |
| Develop Company pages | Built locally; uploaded to dev; requires clarification | About Us (Figma "About Us"), same on dev. Resources menu also has "Company" (no link). Whether "Company pages" = About Us only is `[PENDING APPROVAL]`. |
| Develop Pricing page | Not started; needs Figma design and content | No Pricing frame on the Final page. Menu has Pricing > Startup / Enterprise / Custom (no links). `[CONTENT REQUIRED FROM CLIENT]` |
| Develop News Listing page | Built locally; uploaded to dev; content not populated | "Our Blogs" (Figma "Our Blogs" frame); 9 of 10 posts are placeholders (4.8). Resources menu also has "Buckzy in the News" (no link). Whether News = Blogs is `[PENDING APPROVAL]`. |
| Develop News Details page | Built locally; uploaded to dev; content not populated | Single post template (second Figma "Our Blogs" frame); article texts missing for 9 posts. |
| Ensure responsiveness and layout consistency | Built locally (proposals) | As above (D5). |

### Milestone 5 – Final Implementation and Live, Testing & Website Launch
Complete remaining setup and prepare the website for launch.

| Deliverable | Status | Notes |
|---|---|---|
| Develop Become a Partner page | Not started; needs Figma design and content | No frame on the Final page; Resources menu item "Become a partner" (no link). `[CONTENT REQUIRED FROM CLIENT]` |
| Develop Contact Sales page | Built locally; uploaded to dev | Figma "Contact Us for sales". Same headings and buttons on dev (2026-12-01). Form option lists are proposals (D71); email delivery on dev not tested. |
| Implement lead capture forms: Request Callback | Not started; needs clarification | No "Request Callback" frame found. Existing forms: Contact Us, Contact Sales, Figma "Developer Information" pop-up. Which one (if any) is the Request Callback form is `[PENDING APPROVAL]`. |
| Implement lead capture forms: Partner Engagement | Not started; needs clarification | No frame found; may belong to Become a Partner. `[CONTENT REQUIRED FROM CLIENT]` |
| Ensure responsiveness and layout consistency | Built locally (proposals) | As above. |
| Make the website live | Not started | See section 10. |

---

## 3. Pages: Figma, WordPress, template and milestone mapping

Figma Final page frames (read 2026-12-01): Group 1116607525, Our Blogs (×2), Card Issuing Solutions,
FX and Treasury Services, Industry Solutions, Stablecoins & Digital Assets, Global Accounts, Clearing and
Settlement, Contact Us for sales, Contact Us, About Us, Product page, Developers page, Home Page.

Stage columns (last checked **2026-12-01**): L = built locally, D = uploaded to development (page on dev matches
local), C = content populated, Q = QA completed on dev, A = client approved, R = ready for launch.
✔ = yes, ✘ = no, ~ = partly, — = not applicable yet.

| Page | Figma frame | WordPress page (local) | Template / patterns | Milestone | L | D | C | Q | A | R |
|---|---|---|---|---|---|---|---|---|---|---|
| Homepage | Home Page (1020:425) | ID 25 "Home", `/` | default + `home-*`, `cta-band`, `stats-strip` | M3 Home | ✔ | ~ (slides differ) | ✘ | ✘ | ✘ | ✘ |
| Products (overview) | Product page | ID 53, `/products/` | Product page + `product-*` | M3 Product template | ✔ | ✔ | ~ (buttons unlinked, currency list missing) | ✘ | ✘ | ✘ |
| Clearing and Settlement | Clearing and Settlement | ID 2225, `/clearing-and-settlement/` | Product detail page + `clearing-*` | M3 Product template | ✔ | ✘ (404 on dev) | ~ (images in; 4th capability card missing) | ✘ | ✘ | ✘ |
| Global Accounts | Global Accounts (1020:2988) | ID 2226, `/global-accounts/` | Global Accounts page + `global-accounts-*`, `stats-strip` | M3 Product template (D3) | ✔ | ✘ | ✘ (18 image/icon placeholders; images to be exported and uploaded by the team) | ✘ | ✘ | ✘ |
| Stablecoins & Digital Assets | Stablecoins & Digital Assets (1555:233) | ID 2227, `/stablecoins-digital-assets/` | Stablecoins page + `stablecoins-*`, `stats-strip` | M3 Product template (D3) | ✔ | ✘ | ~ (3 image/icon placeholders, 2 unlinked buttons) | ✘ | ✘ | ✘ |
| FX and Treasury Services | FX and Treasury Services (1065:695) | ID 2232, `/fx-treasury-services/` | FX & Treasury page + `fx-treasury-*`, `stats-strip` | M3 Product template (D3) | ✔ | ✘ | ~ (4 graphics and 11 icons are placeholders) | ✘ | ✘ | ✘ |
| Card Issuing Solutions | Card Issuing Solutions (1024:4367) | ID 2233, `/card-issuing-solutions/` (dev has a separate empty page, ID 110) | Card Issuing page + `card-issuing-*`, `stats-strip` | M3 Product template (D3) | ✔ | ✘ | ~ (text complete; 4 graphics and 7 icons are placeholders) | ✘ | ✘ | ✘ |
| Industries | Industry Solutions | ID 472, `/industries/` | Industry Solutions page + `industry-*` | M3 Industry template | ✔ | ✔ | ~ (buttons unlinked) | ✘ | ✘ | ✘ |
| About Us / Company | About Us | ID 2049, `/about-us/` | About Us page + `about-*` | M4 Company pages | ✔ | ✔ | ~ (job roles, D51 copy) | ✘ | ✘ | ✘ |
| Blogs / News Listing | Our Blogs | ID 2079, `/blogs/` (Posts page) | `home.php` + `template-parts/blog/listing.php` | M4 News Listing | ✔ | ✔ | ✘ (9 placeholder posts) | ✘ | ✘ | ✘ |
| In the News (listing + item pages) | none (no Figma frame) | ID 2268, `/news/`; items `/news/item-name/` | News page template, `single-buckzy_news.php` + `inc/news.php` (post type `buckzy_news`) | M4 News Listing | ✔ | ✘ | ~ (27 of 27 items and article texts from buckzy.net; 2 images missing at source) | ✘ | ✘ | ✘ |
| Single Blog / News Details | Our Blogs (2nd frame) | each post | `single.php` | M4 News Details | ✔ | ✔ | ✘ | ✘ | ✘ | ✘ |
| Contact | Contact Us | ID 2204, `/contact-us/` | Contact page + `contact-*` | not a named deliverable | ✔ | ✔ | ~ (option lists proposed) | ✘ | ✘ | ✘ |
| Contact Sales | Contact Us for sales | ID 2213, `/contact-sales/` | Contact page + `contact-sales-*` | M5 Contact Sales | ✔ | ✔ | ~ (option lists proposed) | ✘ | ✘ | ✘ |
| FAQs | none (no Figma frame) | ID 2264, `/faqs/` | FAQ page + `faq-overview` | not a named deliverable | ✔ | ✘ | ~ (13 questions from buckzy.net/faqs, see 4.14) | ✘ | ✘ | ✘ |
| Developer pages | Developers page (pop-up form) | none | none | M4 Developer pages | ✘ | ✘ | ✘ | ✘ | ✘ | ✘ |
| Pricing | none found | none | none | M4 Pricing | ✘ | ✘ | ✘ | ✘ | ✘ | ✘ |
| Become a Partner | none found | none | none | M5 Become a Partner | ✘ | ✘ | ✘ | ✘ | ✘ | ✘ |
| Request Callback | none found | none | none | M5 lead forms | ✘ | ✘ | ✘ | ✘ | ✘ | ✘ |
| Partner Engagement | none found | none | none | M5 lead forms | ✘ | ✘ | ✘ | ✘ | ✘ | ✘ |
| Unknown | Group 1116607525 | — | — | — | `[NOT VERIFIED]` (not inspected) | | | | | |

"Q" is ✘ everywhere: local checks were done (section 9) but no QA pass has been run on the development server.

### Pages that need Figma designs or client content before development

| Page / item | Missing before development can start |
|---|---|
| Pricing (Startup / Enterprise / Custom) | Figma design and all content |
| Become a Partner | Figma design and all content |
| Request Callback form | Figma design, fields, recipients; or confirmation that an existing form covers it |
| Partner Engagement form | Figma design, fields, recipients |
| Developer pages (Payment APIs, Embedded Banking APIs, Stablecoin API's) | Content and design beyond the "Developer Information" pop-up; what the pop-up unlocks and where it submits |
| Global Accounts | Scope decision (D3); image and icon exports (18 placeholders, team to export and upload); menu placement |
| FX and Treasury Services | Scope decision (D3); 15 image/icon exports (team to export and upload); "c rypto" text (D51); menu placement |
| Card Issuing Solutions | Scope decision (D3; built locally under team instruction, D75); 11 image/icon exports (team to export and upload); what to do with the empty dev page ID 110; menu placement |
| Stablecoins & Digital Assets | Scope decision (D3); 3 image/icon exports (team to export and upload); destinations for "Explore Solutions" and "Learn More" (D7); menu placement |
| "Company", "Buckzy in the News", "Platform Login", "Risk Appetite Statement", "Sign in" menu targets | Destination or content for each |

### Pages that exist on the development server only

Found 2026-12-01 via the dev REST API (read only); not created by the local build and not present locally:
"Card Issuing Solutions" (`/card-issuing-solutions/`, ID 110), "Local Pay-out" (`/local-pay-out/`, ID 101) and
"Local Pay-out" (`/local-pay-out-2/`, ID 109), all created 2026-11-27 and **empty**. Who made them and whether to keep
them is `[PENDING APPROVAL]`; do not delete without approval. A local "Card Issuing Solutions" page (ID 2233,
same slug) now exists; on upload the theme setup will not overwrite dev ID 110 (see `CARD-ISSUING-IMPLEMENTATION.md`).

Other published/draft WordPress content to clean before launch (D38): "Sample Page" (2), "Stage 1 test
(temporary)" (5), draft "Privacy Policy" (3), draft post "Hello world!" (1), category "Uncategorized".

Menus (WordPress menus, edited by hand, not theme code):
- **Header primary:** Products (dropdown: Global Clearing & Settlement Network → `/clearing-and-settlement/` with
  Local Pay-out, Local Pay-in, SWIFT Wires; Embedded Banking with Multi-currency Accounts, FX & Treasury Management;
  Stablecoins with on/off-ramp services, Custodial services, Staking, Swaps; Card Issuing Solutions with Prepaid
  Debit, Secured Credit; group headings other than Clearing go to `/products/`, sub-items have no links), Industries
  (9 links to `/industries/#…`), Developers (Payment APIs, Embedded Banking APIs, Stablecoin API's; no links), About Us,
  Blogs, Resources (Company; Pricing > Startup, Enterprise, Custom; Buckzy in the News; Become a partner — no links;
  Contact Sales → `/contact-sales/`).
- **Header buttons:** Sign in (`#`), Contact → `/contact-us/`. Language indicator "EN" (display only, D12).
- **Footer:** Products (Global Clearing & Settlement → `/clearing-and-settlement/`, others → `/products/`),
  Industry Solutions (9 anchors), Resources (Company, Developers, Platform Login, Risk Appetite Statement, Contact Us
  — all `#`), LinkedIn (`#`).

---

## 4. Page-by-page website content

Copy below is what is on the local pages now (extracted from WordPress on 2026-12-01), in section order. Typos
that exist in Figma are kept on purpose until the client confirms them (D51). Button destinations "(none)" mean
the button has no link yet (D7). Image paths are relative to `wp-content/themes/buckzy-theme/assets/img/`.

### 4.0 Shared elements

**Header:** logo; menu as in section 3; Sign in; Contact →. Language indicator "EN".

**CTA band** (each page owns its copy, D16): heading "Ready to Expand your Global Reach?" with a white button
(label/destination per page, listed below).

**Stats strip** (same on all pages): 150+ / PAY-OUT Countries · 50+ / Collections · 20+ / IBAN Currencies.

**Footer:** column headings "Products", "Industry Solutions", "Resources" (links in section 3); LinkedIn icon; four
award badge images (`global/footer-image-1…4`, present locally and on dev);
legal text: "Buckzy Payments Inc. is a cross-border payments network and embedded finance platform, registered
with FINTRAC (No. M18404307). Buckzy Payments Limited is authorized by the FCA in the UK (No. 925620)."; copyright
"© 2026 Buckzy Payments, Inc. All rights reserved." What each badge is (for alt text) `[NOT VERIFIED]`.

**Newsletter band** (About Us): "Get insights delivered directly to your inbox" / "Join 10,000+ subscribers
receiving the latest updates." Field: Email address (placeholder "Enter Your Email", required); button "Subscribe".
Stored in WordPress (Subscribers), no external service. The "10,000+" figure comes from Figma `[PENDING APPROVAL]`.

### 4.1 Homepage (`/`)
SEO title: "Buckzy | Global Banking, Payments & Digital Assets". Description: "Enterprise-grade banking and faster
payments from Buckzy: named accounts, 150+ payout corridors, 50+ collection markets and digital assets via API or portal."

1. **Hero (slider)**
   - Slide 1: eyebrow "Global Banking, Payments & Digital Assets Infrastructure"; H1 "Supercharge your business with
     our unified financial services platform"; button "Learn More" → `/products/`; image `home/hero-hex-graphic.png`.
     Note: Figma reads "Super charge your business with Enterprise grade banking and faster payments"; the current
     text was agreed with the project team on 2026-11-30 (D40); client confirmation `[PENDING APPROVAL]`.
   - Slides 2-4: `[CONTENT REQUIRED FROM CLIENT]` (eyebrow, heading, CTA, image 463×474 each; D4). Locally they show
     PLACEHOLDER text; on the dev server (2026-12-01) all four slides repeat slide 1.
2. **Everything you need to power modern Financial transactions**
   - Card "Global Payments Network": "Real-time domestic rails, Named Accounts, SWIFT and Stablecoin access for global money movement."
   - "Realtime local payout rails into bank accounts and mobile wallets worldwide instantly and securely." — **150+ Payout Corridors**
   - "Collections via local rails, SWFT or Stablecoin on named or virtual accounts." — **50+ Collections Markets** (Figma spelling "SWFT", D51-type typo `[PENDING APPROVAL]`)
   - "Named fiat accounts for regulated entities, corporates and individuals." — **20+ IBAN Currencies**
   - "Wallet-as-a-service, instant on/off-ramp in all major markets, liquidity and custody." — **Digital Assets Infrastructure**
   - Icons `icons/global-section-icon.png`; map `home/payments-world-map.png`.
3. **Product tiles**
   - Global Clearing, and Settlement — "Cross-border and domestic clearing multi-currency settlement, and fast funds mobility." (`home/tile-global-clearing.png`)
   - Embedded Banking — "Named fiat accounts for non-resident regulated entities, corporates and individuals for first and third-party collections and payouts." (`home/tile-embedded-banking.png`)
   - Stablecoin Infrastructure — "Stablecoin on/off-ramps, custody, staking, and swaps. All in one place." (`home/tile-stablecoins.png`)
   - FX and Treasury — "Global treasury management dashboard and real-time live quotes for all major currency pairs." (`home/tile-fx-treasury.png`)
   - Card Issuing Solutions — "Prepaid & Secured credit, fiat and stablecoin-based cards." (`home/tile-card-issuing.png`)
   - Tile links: currently `/products/` `[PENDING APPROVAL]` (detail pages could be linked as they are built).
4. **One platform. Your choice: API or Portal.**
   - API Integration — "Build financial experiences into your own products with flexible APIs. Connect payments, accounts and money movement to the systems your clients already use." (`home/feature-api-integration.png`)
   - Web Portal — "Access and manage your financial operations through an intuitive portal. View accounts, track transactions and oversee payments in one place." (`home/feature-web-portal.png`)
5. **Powering the Future of Modern Money Movement** (9 industries; icons in `icons/`; background `home/blue-bg-map.png`)
   - Banks — "Named accounts for your non-resident clients in the US, Canada, Europe, the UK and and a dozen other markets." (duplicate "and and" as in content `[PENDING APPROVAL]`)
   - Digital Marketplaces — "FBO accounts and segregated sub-accounts for processing settlement with access to local rails, Swift and Stablecoin."
   - Gig Economy — "Named accounts and fast, flexible payouts for gig workers and digital platforms worldwide."
   - Corporates — "Real-time visibility, transaction and FX execution and control across global balances and markets"
   - Fintechs — "Named Accounts, FBO accounts and API-first solutions to build and scale financial products."
   - Crypto Platforms — "Named fiat accounts for regulated entities and their clients, with access to local rails and SWIFT for secure on/off-ramps and Stablecoin powered transactions."
   - Global Trade Payment Platforms — "API-first platform with access to named accounts, local rails, SWIFT and Stablecoin."
   - Remittances Companies — "Named account and sub-accounts infrastructure in major markets for payins, payouts and cross-border treasury movement."
   - International Student Payments — "Named accounts with access to Stablecoin, SWIFT, local rails and card for tuition, room & board and other expenses in 20+ currencies and markets."
6. **CTA band:** button "Schedule a Demo" → `#` `[CONTENT REQUIRED FROM CLIENT]` destination (D7).
7. **Stats strip.**

### 4.2 Products (`/products/`)
SEO title: "Buckzy Products: Global Clearing, Embedded Banking & FX". Description: "Explore Buckzy's global clearing
and settlement network, embedded banking, stablecoins and digital assets, FX and treasury services and card issuing platform."

1. **Hero:** H1 "Global Clearing & Settlement Network"; text "Buckzy proprietary network support payouts into 150+
   countries and collections in 50+ markets. Our global network is constantly expanding. If you don’t see your desired
   region today, get in touch so we can share what’s coming next!"; panel "IBAN Currency Selector" with field "Select
   Currency" and note "Local payment rails and SWIFT availability must be confirmed per currency with Buckzy";
   stats 150+ PAY-OUT Countries / 50+ Collections / 20+ IBAN Currencies. Currency list and behaviour
   `[CONTENT REQUIRED FROM CLIENT]` (D4).
2. **Payout & Payin Network:** "Buckzy’s API-first payment platform enables global pay-ins and payouts with real time
   payments, bank transfers, SWIFT, Stablecoin and push to card capabilities." 150+ Payouts · 50+ Collections. Images
   `product/payout-right.png`, `product/payout-handicon.png`, `product/payout-section-map.png`.
3. **Embedded Banking** (dark): "Named multi-currency Fiat accounts for non-resident regulated entities, corporates and
   individuals for first and third-party payouts and collections."
   - Named Bank Accounts / IBANs — "Issue dedicated accounts in major currencies."
   - Virtual Accounts — "Reconcile and segregate funds at scale."
   - Money Market Accounts — "Yield-bearing balances with daily liquidity."
   - FX & Treasury Solutions — "Mid-market FX with hedging and sweeps."
   - Images `product/embedded-Vector1.png`, `embedded-icon-2/3/4.png`, `embedded-section-rightimg.png`.
4. **The Frontier between Traditional Finance and Digital Assets:** "Enterprise-grade integrated banking, payments and
   digital asset wallet infrastructure with high security, scalability and reliability built for banks, fintechs and enterprises."
   - Instant on/off-ramp — "Integrated API-first platform enabling seamless conversions between fiat and crypto and between different coins."
   - Wallet-as-a-Service — "Wallets-as-a-Service for secure, scalable asset management enabling seamless wallet creation, fund segregation, and efficient operations from thousands to millions of users."
   - Global Liquidity — "Access competitive liquidity rates for major traded cryptocurrencies through APIs."
   - Institutional Digital Asset — "Operate your digital asset treasury with robust security, policy controls, automated workflows, and ecosystem connectivity."
   - Icons `product/frontier-icon1-4.png`.
5. **FX and Treasury:** "Manage multiple currencies, improve liquidity, and reduce financial risk with powerful FX and
   treasury infrastructure covering traditional and digital assets, built for the enterprise." List: Multi Currency
   Management; Liquidity Intelligence; Risk Management; Direct API integration for automated trading; Unified Fiat +
   Crypto treasury management; Intra company automated pooling; FX Forward Contracts — Plan Ahead with Fixed Exchange
   Rates. Image `product/FX-right-img.png`.
6. **Unified Expense & Card Issuing Platform:** "Using Buckzy’s card issuing platform, build an expense management
   program for businesses to spend using credit, earned funds, or Stablecoin balances. Customize virtual or physical
   cards, apply your branding, and control card usage." List: Instantly issue virtual and start using your cards;
   Implement granular spend controls; Configure cards with open APIs; Customize or brand your physical cards; Tokenize &
   integrate cards into digital wallets; Manage your card program from an integrated portal. Button "Get Started" (none).
   Image `product/unified-left-img.png`.
7. **CTA band:** button "Contact Us" (none) `[CONTENT REQUIRED FROM CLIENT]` destination.
8. **Stats strip.**

### 4.3 Clearing and Settlement (`/clearing-and-settlement/`)
SEO title: "Global Clearing and Settlement Network | Buckzy". Description: "Connect to Buckzy's secure, scalable payment
infrastructure for faster settlements, seamless cross border transactions and payouts in 150+ countries."

1. **Hero:** eyebrow "Global Clearing & Settlement Network"; H1 "Powering Global Payments Without Limits"; text
   "Connect to a secure, scalable payment infrastructure that enables faster settlements, seamless cross border
   transactions, and business growth worldwide."; button "Get Started" → `/contact-sales/` `[PENDING APPROVAL]`;
   image `clearing-settlement/banner-img.png` (team export, 2026-12-01).
2. **Buckzy Pay out Network:** "Buckzy's market leading global payment network infrastructure offers faster clearing
   and settlement infrastructure that is fully regulatory compliant, secure and modernized payment service, built using
   ISO20022 standards. Its own proprietary network is designed to enable global settlements in 150+ countries using
   local payment rails to deliver payments into bank accounts and mobile wallets around the world." Map
   `product/payout-section-map.png`; card **150+ Payout Markets**; `clearing-settlement/network-signal-img.png`,
   `clearing-settlement/payout-s-icon.png` (team exports, 2026-12-01).
3. **Everything You Need for Global Payouts**
   - Single & Mass Payouts — "Send individual or bulk payments seamlessly through Buckzy APIs or portal with fast and secure processing."
   - Real Time Settlement Rails — "Connect with 50+ domestic payment rails to enable faster global settlements and reliable fund transfers." (icon `clearing-settlement/real-time-icon.png`)
   - Real Time Payee Verification — "Instantly verify beneficiary account details to reduce payment errors, failures, and fraud risks."
   - Multi Channel Transfers — "Transfer funds effortlessly to bank accounts, digital wallets, and cards through one unified network."
   - SWIFT Network Integration — "Support traditional SWIFT wire transfers with seamless integration into Buckzy's global payment network."
   - Custom Payment Workflows — "Build flexible payment workflows with intelligent routing, compliance controls, and automated processes."
4. **Advanced Payment Capabilities** (carousel)
   - Tokenized & Stablecoin Payments — "Enable modern payment flows with pre built fiat, tokenized, and Stablecoin infrastructure."
   - Global Account Transfers — "Move funds globally through domestic and internal account to account transfers."
   - Intelligent Payment Routing — "Optimize settlement decisions based on customer preferences for lower cost or faster delivery."
   - Fourth card: `[CONTENT REQUIRED FROM CLIENT]` (cut off in Figma: "Self Se… Manag…" / "Allow bus… and upda…").
   - Card images: `clearing-settlement/tokenized-img.png`, `global-acc-img.png`, `payment-routing-img-1/2/3.png` (team exports, 2026-12-01); 4th card image `[CONTENT REQUIRED FROM CLIENT]`.
5. **Buckzy Pay-in Network** (globe `clearing-settlement/pay-in-network.png`): Pre-integrated access to 50+ alternate payment
   methods to collect worldwide; Collect in domestic currency with faster settlement options; lower the costs of cross
   currency conversions; Integrated Fraud Prevention to decrease fraud and improve authorization rates; Pre-built and
   hosted checkout page for quick integration; Manage your revenue in multiple currencies in virtual accounts; AI powered
   payment processing optimizations to increase revenue and reduce fraud. Button "Get Started" → `/contact-sales/`.
6. **CTA band:** "Talk to Us" → `/contact-us/` `[PENDING APPROVAL]`.
7. **Stats strip.**

### 4.4 Stablecoins & Digital Assets (`/stablecoins-digital-assets/`, built locally 2026-12-01)
Checked against Figma frame "Stablecoins & Digital Assets" (1555:233) on 2026-12-01: the text below matches. SEO title
"Stablecoins & Digital Assets Infrastructure | Buckzy" and a description from the page text were added 2026-12-01 (docs/SEO-METADATA.md; `[PENDING APPROVAL]`). Scope still depends on D3.
1. Hero: eyebrow "Digital Assets"; heading "The frontier between traditional finance and digital assets."; text
   "Enterprise-grade integrated banking, payments and digital asset wallet infrastructure with high security,
   scalability and reliability built for banks, fintechs and enterprises."; button "Explore Solutions →" (no destination, D7); portal screenshot
   `[IMAGE EXPORT REQUIRED]`.
2. "Digital Asset Infrastructure Built to Scale" ("Built to Scale" in light blue) — "Via API, our portal or the OTC desk, Buckzy can support all your fiat and crypto needs."
   - Instant on / off-ramp — "Offer customers crypto wallets for major cryptocurrencies and stablecoins, with instant on/off-ramp capabilities through Buckzy's APIs."
   - Wallet-as-a-Service — "Deliver a seamless crypto wallet experience integrated into Buckzy's embedded banking platform."
   - Global liquidity — "Access competitive liquidity rates for major traded cryptocurrencies through flexible APIs, or work directly with our OTC desk for larger transaction sizes."
   - Institutional digital asset — "Operate your digital asset treasury with robust security, policy controls, automated workflows and the ecosystem connectivity your institution needs."
3. "Traditional finance. Digital asset potential." — "Unify banking, payments and digital asset capabilities with
   infrastructure designed to support secure operations and evolving customer expectations." Button "Learn More →"
   (no destination, D7); "Asset overview" card graphic ($2,480,650.00, "Illustrative portfolio value")
   `[IMAGE EXPORT REQUIRED]`. Card icons: three reuse the Industry icon set; the map-pin icon `[IMAGE EXPORT REQUIRED]`.
4. CTA "Ready to Expand your Global Reach?" — "Talk to Us →" → `/contact-us/` `[PENDING APPROVAL]`. 5. Stats strip.

### 4.5a Global Accounts (`/global-accounts/`, built locally 2026-12-01)
Transcribed from Figma frame "Global Accounts" (1020:2988). SEO title "Global Named and Virtual Accounts | Buckzy" and a description from the page text were added 2026-12-01 (docs/SEO-METADATA.md); client confirmation `[PENDING APPROVAL]`.

1. **Hero:** eyebrow "Embedded Banking – Named Accounts"; H1 "Global Named and Virtual Accounts"; "Named accounts for
   non-resident regulated entities, corporates and individuals, supporting first and third-party payments."; button
   "Get Started" → `/contact-sales/`; account dashboard image `[IMAGE EXPORT REQUIRED]`.
2. **Fiat Named Accounts:** "Buckzy customers can offer fiat named accounts to their clients in strategic jurisdictions
   around the world, with access to local payment rails, SWIFT and Stablecoin on-ramp services for first and third-party
   payments." Checklist: Regulated Entities; Corporates; Individuals; 20+ Supported Currencies. Bank illustration
   `[IMAGE EXPORT REQUIRED]`.
3. **Powerful Financial Capabilities:** "A comprehensive suite of tools designed to handle complex financial operations
   with enterprise grade reliability." Cards: Customer Segregated Bank Accounts — "Ensure regulatory compliance and
   safety by maintaining segregated accounts for your clients across major global currencies." (USD 72 %, EUR 18 %,
   SGD 6 %, GBP 4 %); Multi-Currency Bank Account — "Unified visibility into global balances via a single IBAN
   interface. Streamline your treasury management without multiple bank relationships."; Operating Bank Accounts —
   "Manage operational funds and revenue collection with ease. Fully integrated with automated reconciliation and
   reporting tools."; Virtual IBAN (vIBAN) — "Instantly provision virtual IBANs linked to your master FBO account.
   Perfect for identifying inbound payments and automating reconciliation."; Stablecoin Wallets — "Bridge traditional
   finance with digital assets. High security MPC wallets with granular policy controls and multi chain support."
4. CTA "Ready to Expand your Global Reach?" — "Talk to Us" → `/contact-us/`. 5. Stats strip.

### 4.5b FX & Treasury Services (`/fx-treasury-services/`, built locally 2026-12-01)
Transcribed from Figma frame "FX and Treasury Services" (1065:695). Built on the team's instruction while D3 is open.
No SEO title/description written.

1. **Hero:** eyebrow "FX and Treasury"; H1 "One Platform for Global Liquidity and FX"; "Manage multiple currencies,
   improve liquidity, and reduce financial risk with powerful FX and treasury infrastructure built for the
   enterprise."; button "Get Started →" → `/contact-sales/`; dashboard graphic `[IMAGE EXPORT REQUIRED]`.
2. **Simplify Global Financial Operations** — "Seamlessly integrate complex financial workflows into a single, unified
   command center." Multi Currency Management — "Centralize your global balances across 20+ currencies with real time
   conversion and local settlement capabilities."; Liquidity Intelligence — "Harness AI driven insights to predict cash
   flow gaps and optimize capital allocation across global entities."; Risk Management — "Mitigate FX volatility with
   automated hedging strategies and enterprise grade compliance monitoring." Icons `[IMAGE EXPORT REQUIRED]`.
3. **FX Spot Contracts** — "Instant Currency Conversion For Global Businesses": Competitive real time market rates —
   "Access live FX pricing with transparent rates designed to optimize every currency conversion."; Instant, T+0 or
   T+1 settlement — "Complete transactions quickly with flexible settlement options for faster global payments.";
   Direct API integration for automated trading — "Connect directly through APIs to automate FX workflows, improve
   efficiency, and manage currency transactions at scale." "Live FX Rates" graphic `[IMAGE EXPORT REQUIRED]`.
4. **Liquidity Services** (tinted band) — "Maximize Working Capital Efficiency": Unified fiat + c rypto treasury
   management (Figma spacing, D51) — "Manage fiat and digital assets from a single treasury platform, improving
   visibility, liquidity, and operational efficiency."; Intra-company automated pooling — "Automatically consolidate
   and optimize funds across subsidiaries and business entities to maximize liquidity."; Enterprise grade reporting &
   audit logs — "Generate comprehensive reports with detailed audit trails, giving finance teams complete transparency,
   compliance." "Treasury Overview" dashboard `[IMAGE EXPORT REQUIRED]`.
5. **FX Forward Contracts** — "Plan Ahead with Fixed Exchange Rates": Lock rates for up to 5 year contracts — "Secure
   today exchange rates for future transactions with contracts extending up to five years, providing cost
   certainty."; Flexible draw down options — "Access your contracted funds when needed with flexible draw down options
   designed to support evolving payment schedules."; Zero hidden transaction fees — "Trade with complete transparency
   through straightforward pricing and zero hidden fees, ensuring predictable costs on every transaction." "Forward
   Contract" card `[IMAGE EXPORT REQUIRED]`.
6. CTA "Ready to Expand your Global Reach?" — "Talk to Us →" → `/contact-us/` `[PENDING APPROVAL]`. 7. Stats strip.

### 4.5 Card Issuing Solutions (`/card-issuing-solutions/`, built locally 2026-12-01)
Transcribed from Figma frame "Card Issuing Solutions" (1024:4367). Local development proceeded under explicit project-team instruction while client-owned decision D3 remains open. This does not constitute client approval or confirmation of final project scope. No SEO title/description written.

1. **Hero:** eyebrow "Card Issuing Solutions"; H1 "Powerful Card Built For Your Business"; "Create physical, virtual,
   and digital first card experiences with flexible controls, global payment capabilities, and embedded financial
   infrastructure."; button "Get Started →" → `/contact-sales/`; card dashboard graphic `[IMAGE EXPORT REQUIRED]`.
2. **A Card Issuing Platform Designed To Scale** ("Designed To Scale" in light blue) — "Flexible card solutions that
   help businesses deliver secure and seamless payment experiences at scale." Physical Cards — "Issue branded physical
   cards globally with complete control over design and distribution."; Virtual Cards — "Enable instant virtual cards
   with multi-currency support and tokenized security for mobile wallets."; Digital Payments — "Deliver seamless
   digital-first payment experiences that integrate with existing Apple and Google Pay ecosystems."
3. **Flexible Card Programs For Every Business Model** — "Build modern payment experiences with flexible card
   infrastructure designed for businesses of every size and industry." Secured Credit Card Programs — "Build modern
   credit experiences with real time underwriting and dynamic credit limits."; Prepaid Card Programs — "Launch
   flexible prepaid programs for corporate expenses, payroll, or customer rewards." Two graphics `[IMAGE EXPORT REQUIRED]`.
4. **Build. Launch. Grow.** ("Grow." in light blue) — "A complete card issuing infrastructure designed to help
   businesses create new revenue opportunities and deliver better financial products." Grow Revenue — "Create new
   revenue opportunities through interchange sharing and card issuing fees."; Enhancing your Offering — "Expand your
   financial products with seamlessly integrated white label card services."; API First Platform — "Launch scalable
   programs using developer friendly APIs and robust webhooks."; Stablecoin Enabled — "Enable modern spending by
   linking card balances to digital asset and Stablecoin wallets."
5. **Secure Transactions Built Into Every Payment:** PCI DSS Level 1 — "Adhering to the highest industry security
   standards for payment data protection."; Dynamic Tokenization — "Replacing sensitive card data with secure tokens
   for mobile and online use."; AI Fraud Protection — "Real time fraud monitoring and customizable transaction
   controls." Shield illustration `[IMAGE EXPORT REQUIRED]`.
6. CTA "Ready to Expand your Global Reach?" — "Get Started →" → `/contact-sales/` `[PENDING APPROVAL]`. 7. Stats strip.
`[NOT VERIFIED]`: these frames exist on the Final page but their text could not be read in this audit (view-only
render). Transcribe from Figma before building; do not reuse Products-page copy without checking.

### 4.6 Industry Solutions (`/industries/`)
SEO title: "Industry Solutions: Financial Infrastructure | Buckzy". Description: "Buckzy's white-label financial
infrastructure for banks, marketplaces, fintechs, crypto platforms, corporates, remittances, global trade and student payments."

1. **Hero:** eyebrow "Industry Solutions"; H1 "Financial Infrastructure Built for Your Industry"; "From banks and
   marketplaces to crypto platforms and remittance companies, Buckzy gives every business the white-label financial
   infrastructure they need to provide their clients with the ideal customer experience."; button "Schedule a Demo" (none).
2. **Banks** (`#banks`) — "Extend Your Global Reach Without Extending Your Infrastructure": "Offer named accounts to your
   non-resident clients in the US, Canada, Europe, the UK and a dozen other currencies, and settle cross-border payments
   through Buckzy's ISO20022 compliant network." Cards: Named Accounts for Non-Resident Clients — "Open fiat named
   accounts for regulated entities, corporates and individuals, with access to local payment rails, SWIFT and Stablecoin
   on-ramp services for first- and third-party payments."; Global Clearing & Settlement — "Faster clearing and settlement
   into 150+ countries using local payment rails, built on ISO20022 standards."; Compliance on a semi-reliance model —
   "We never contact your client. We work with your team on any RFIs so your solution remains white-label."; Digital
   Asset Readiness — "Offer clients wallets, secure custody and instant on/off-ramps through Buckzy's Wallet-as-a-Service
   and MPC security." Button "Get in Touch" (none). Images `industries/infra-*`.
3. **Digital Marketplaces** — "Pay In and Pay Out at Marketplace Scale": "Run buyer collections and seller payouts
   globally with FBO accounts, segregated sub-accounts and access to local rails, SWIFT and Stablecoin." Cards: FBO
   Accounts & Segregated Sub-Accounts — "Hold and segregate funds for every seller, and provision virtual IBANs linked to
   your master FBO account to identify inbound payments and automate reconciliation."; Mass Payouts to 150+ Countries —
   "Send individual or bulk payouts through Buckzy APIs or portal to bank accounts, digital wallets and cards."; Global
   Collections — "Collect in 150+ countries with pre integrated access to 50+ alternate payment methods and a pre built,
   hosted checkout page."; Fraud Prevention — "Integrated fraud prevention and AI powered payment processing optimizations
   to decrease fraud and improve authorization rates." Button "Schedule a Demo" (none).
4. **Gig Economy** — "Fast, Flexible Payouts for a Global Workforce": "Pay gig workers, creators and contractors wherever
   they are, with named accounts and real-time payouts to bank accounts, mobile wallets and cards." Cards: Real-Time
   Payouts — "Realtime local payout rails into bank accounts and mobile wallets in 150+ countries, instantly and
   securely."; Push to Card — "Pay workers directly to their cards through one unified network."; Self Service Payee
   Management — "Let your platform onboard, manage and update payees easily, with real time payee verification to reduce
   payment errors and failures."; Worker Cards — "Issue virtual or physical prepaid cards so workers can spend earned
   funds or stablecoin balances immediately." Button "Schedule a Demo" (none).
5. **Corporates** — "One Treasury View Across Every Market": "Get real-time visibility and control across global
   balances, payments, receipts and settlements from a single Global Treasury Management Dashboard." Cards: Multi
   Currency Bank Accounts — "Unified visibility into global balances via a single IBAN interface. Streamline treasury
   management without multiple bank relationships."; FX Spot & Forward Contracts — "Competitive real time rates with
   instant T+0 or T+1 settlement, plus forward contracts of up to five years with flexible draw down options and zero
   hidden fees."; Intra Company Automated Pooling — "Automatically consolidate and optimize funds across subsidiaries and
   business entities to maximize liquidity."; Corporate Expense Cards — "Launch prepaid or secured card programs for
   corporate expenses and payroll, with granular spend controls." Button "Get in Touch" (none).
6. **Fintechs** — "Build and Scale Financial Products on Buckzy": "Named accounts, FBO accounts and API-first
   infrastructure to launch payments, banking and card products, and scale them across markets." Cards: 100+ API
   Endpoints — "Designed to support diverse transaction banking use cases and customer journeys."; Collection and Payouts
   — "Buckzy's network expands over 150 countries for payouts and 50+ markets for collections. All markets can be accessed
   via local rails, SWIFT and Stablecoin."; Compliance-first Approach — "Buckzy's highly skilled compliance team is
   trained in understanding more complex use cases and allows us to frequently find solutions to some of the most
   interesting opportunities."; Semi-reliance model — "Buckzy works on a semi-reliance model. Our team works closely with
   our partners' compliance teams to ensure we meet our regulatory obligations, while preserving the white-label nature
   of our partnerships." Button "Get in Touch" (none).
7. **Crypto Platforms** — "The Bridge Between Fiat and Digital Assets": "Named fiat accounts for regulated entities and
   their clients, with access to local rails and SWIFT for secure on/off-ramps and stablecoin powered transactions."
   Cards: Instant On/Off-Ramp — "Seamless conversions between fiat and crypto, and between different coins, through an
   integrated API-first platform."; Global Liquidity & OTC — "Competitive liquidity rates for major traded
   cryptocurrencies through flexible APIs, or work directly with our OTC desk for larger transaction sizes.";
   Wallet-as-a-Service & Custody — "High security MPC wallets with granular policy controls and multi chain support, from
   thousands to millions of users."; Stablecoin Enabled Cards — "Enable modern spending by linking card balances to
   digital asset and stablecoin wallets." Button "Get in Touch" (none).
8. **Global Trade Platforms** — "Move Trade Payments Across Borders With Confidence": "An API-first platform with access
   to named accounts, local rails, SWIFT and Stablecoin, so trade platforms can collect, convert and settle in the
   currencies their customers use." Cards: Named Accounts in Major Markets — "Collect from buyers in their local currency
   into named or virtual accounts."; FX Forward Contracts — "Lock rates for up to five years for cost certainty on future
   settlements, with flexible draw down options."; Local Rails and SWIFT — "Settle into 150+ countries over local payment
   rails, with SWIFT integrated into the same network."; Custom Payment Workflows — "Build flexible payment workflows with
   intelligent routing, compliance controls and automated processes." Button "Schedule a Demo" (none).
9. **Remittances Companies** — "Real-Time Remittances, End to End": "Named account and sub-account infrastructure in
   major markets for payins, payouts and cross-border treasury movement." Cards: Collect in Local Currencies —
   "Collections in 50+ markets via local rails, SWIFT or Stablecoin on named or virtual accounts."; Deliver in Real Time —
   "Payouts into bank accounts and mobile wallets in 150+ countries, instantly and securely."; Treasury Across Corridors —
   "Manage balances across 40+ currencies with real time conversion and local settlement, and use Stablecoin rails for
   fast funds mobility."; Compliance & Payee Verification — "KYC verification, sanctions screening, transaction
   monitoring and real time payee verification on every transfer." Button "Get in Touch" (none).
10. **International Students** — "Banking Ready Before Students Land": "Give international students a local account and
   the payment tools they need from day one. Buckzy powers education payment platforms, student-focused fintechs and
   institutions with named accounts, tuition and living-expense payments, and cards for students in the US, UK,
   Eurozone, Canada and a dozen other markets. All white-label, all via Buckzy's API, on a semi-reliance compliance
   model." Cards: Named Accounts for Non-Resident Students — "Open a named account in local currency before a student
   arrives, so they can receive funds from home, pay tuition and rent, and expenses when they arrive. All with access to
   local payment rails, SWIFT and Stablecoin on-ramp services."; Tuition and Fee Payments — "Collect from students and
   their families in 50+ markets through local rails, SWIFT or Stablecoin, and settle to institutions in local currency
   with competitive real time FX rates and T+0 or T+1 settlement."; Money From Home — "Let families send support in their
   own currency, converted at competitive real time rates and delivered straight into the student's named account.";
   Student Cards — "Issue virtual cards instantly, ready for Apple Pay and Google Pay, with branded physical cards to
   follow and prepaid spend controls that help students manage their budget." Button "Get in Touch" (none).
11. **Why Buckzy — One Platform for Every Industry:** "Registered with FINTRAC in Canada and authorized by the FCA in the
   UK." Stats: 150+ Payout countries; 20+ IBAN currencies; 50+ Collection markets; 100+ API endpoints; ISO20022
   Compliant; PCI DSS Level 1 card security.
12. **CTA band:** "Schedule a Demo" (none). 13. **Stats strip.**

Note: the client document lists 7 industries versus 9 in Figma (D1); Figma's 9 are built.

### 4.7 About Us (`/about-us/`)
SEO title: "About Buckzy | Real-Time Payments & Embedded Finance". Description: "Founded in 2019, Buckzy is a regulated
financial services institution for real-time cross-border payments, embedded finance and digital asset infrastructure."

1. **Hero:** eyebrow "FOUNDED IN 2019"; H1 "Real-Time Payments. Embedded Finance. Global Scale."; "Buckzy payments i nc was
   created with a vision to transform cross-border payments into a real-time payment scheme network, supporting global
   business. Within a short span of time, Buckzy has grown to become a global leader in enabling cross-border payments
   and related financial services company." ("i nc" as in Figma, D51 `[PENDING APPROVAL]`)
2. **Powering Modern Financial Ser Infrastructure** ("Ser" as in Figma, D51): "Buckzy is powering leading global
   financial institutions and fintech platforms worldwide to deliver innovative, scalable, secure, and modernized
   financial solutions and services, helping businesses streamline payments and expand their reach across global markets."
   - Cross-Border Payments — "Enable fast, seamless cross-border transactions through a connected payment network."
   - Banking-as-a-Service — "Deliver embedded banking solutions through a secure and scalable platform."
   - API-First Infrastructure — "Access 100+ APIs end points designed to support diverse transaction banking use cases and customer journeys."
   - Digital Assets — "Seamlessly integrate instant on/off ramps, wallet-as-a-service, liquidity, and secure custody solutions."
3. **OUR VISION** — "Transform the global money movement experience." "Our vision is to transform the global money
   movement experience through the creation of a real-time payments ecosystem." (`about-us/our-vision.png`)
4. **OUR MISSION** — "Make sending money globally feel immediate and dependable." "Our mission is to enable customers to
   send money globally, in real time, and through a safe, secure and convenient payments ecosystem." (`about-us/our-mission.png`)
5. **Our Leadership Team** (slider; managed in WordPress → Team Members): Abdul K Naushad — President and CEO; Marcelo
   Bernal — President/CRO; Carlos Garcia — Chief Operating Officer; Sha Kader — Chief Product Officer.
6. **Licensed for Global Payments:** "We are a regulated financial services institution, with licenses across different
   jurisdictions, supporting global businesses with cross-border payments, banking services and digital assets
   infrastructure." Canada — Head Quarters — "Global headquarters and business operations"; United States — "Supporting
   clients and growth across North America"; United Kingdom — "Supporting broader European markets and partnerships";
   Brazil — "Supporting payments across Latin America"; India — "Full AD2 and AD1 infrastructure for domestic and
   cross-border payments"; United Arab Emirates — "Regional hub for key Middle East markets". Licence details per country
   are not stated on the page; do not add any `[CONTENT REQUIRED FROM CLIENT]`.
7. **Join Buckzy and help us transform the global money movement experience:** "Below are some of the roles we are
   actively recruiting for, but we are always looking for exceptional talent." "If you don't see a role for you here but
   you feel Buckzy is the right place for you, please send us your CV and a cover letter to recruiting@Buckzy.net."
   (mailto link). Cards (as in Figma; they repeat product cards, not roles — D51 `[PENDING APPROVAL]`): Instant
   on/off-ramp; Wallet-as-a-Service; Global Liquidity; Institutional Digital Asset (texts as in 4.2 section 4).
   Actual open roles `[CONTENT REQUIRED FROM CLIENT]`.
8. **CTA band:** "Get Started" (none). 9. **Newsletter band** (see 4.0).

### 4.8 Our Blogs / News listing (`/blogs/`)
SEO title: "Our Blogs | Buckzy Insights and Industry Updates". Description: "Stay informed with expert insights, industry
updates, and perspectives on the evolving world of payments from Buckzy."

1. Hero: H1 "Our Blogs"; "Stay informed with expert insights, industry updates, and perspectives on the evolving world of payments."
2. "Featured Blog" (sticky or newest post; first page only): image, categories, title, excerpt, "Read More".
3. "Browse The Latest Blogs": 9 posts per page, pagination.
4. CTA band "Get Started" (none). 5. Stats strip.

**Blog content inventory (local, 2026-12-01).** All existing WordPress blog content is listed here; article bodies stay
in the WordPress database and are not copied into this file.

| Date | Title | Categories | Body (local) | Featured image | On dev |
|---|---|---|---|---|---|
| 2022-12-01 (sticky) | Buckzy Raises USD$14.5 Million in Series A Financing | CrossBorderPayments, Fintech | Full article (≈400 words), excerpt set, author shown as a Team Member | Yes (ID 2102) | Yes (sticky, image set) |
| 2022-06-01 | Buckzy Expands Across Europe with New Amsterdam Office | Amsterdam Office, Fintech Innovation | Placeholder | No | Yes |
| 2022-06-01 | How Treasury-as-a-Service Is Transforming Finance | Corporate Treasury, Currency Conversion | Placeholder | No | Yes |
| 2022-06-01 | Buckzy Payments Secures $1.75M Seed Funding for Growth | Digital Payments, Seed Funding | Placeholder | No | Yes |
| 2022-01-13 | Buckzy Appoints Carlos Garcia as COO | Financial Technology, Global Payments | Placeholder | No | Yes |
| 2021-12-15 | What is driving cross-border payments? | Cross-Border Payments, Real-Time Payments | Placeholder | No | Yes |
| 2019-11-29 | Rebooting International Bill Payments | Embedded Finance, Real-Time Banking | Placeholder | No | Yes |
| 2019-04-29 | Real-World Challenges in Real-Time Cross-Border Payments | Digital Banking, Global Payments | Placeholder | No | Yes |
| 2019-01-24 | Buckzy Selected for Canada Trade Accelerator UK Mission | Global Expansion, TAP Toronto | Placeholder | No | Yes |
| 2019-01-04 | Next-Gen Real-Time Cross-Border Payments Network | Digital Banking, Global Payments | Placeholder | No | Yes |

"Placeholder" = the body is only: "Article text to be added. This post was created from the Figma blog listing (title,
date and categories). Replace this paragraph with the published article in the block editor, and add its image under
Post settings → Featured image." Titles, dates and categories come from the Figma blog listing.

Other blog-related records (local): draft post "Hello world!" (WordPress default, remove before launch, D38);
17 categories in use plus empty "Uncategorized"; two near-duplicate categories ("CrossBorderPayments" and
"Cross-Border Payments") `[PENDING APPROVAL]`; no tags; 7 media attachments in the library; 1 comment; 29 revisions.

Missing: article texts for the 9 placeholder posts and featured images for them `[CONTENT REQUIRED FROM CLIENT]`
(posts without an image show a proposed fallback panel, D65). Whether this list, its dates and the existing buckzy.net
news archive match is `[NOT VERIFIED]` (live site not audited, D8).

### 4.9 Single blog / News details (each post)
Category pills, H1 title, date and reading time, author (photo, name, role; the "Show as author" box can credit a
Team Member) with share links, featured image (only when set), body, "Related Blogs" (3 posts), CTA band, stats strip.

### 4.10 Contact Us (`/contact-us/`)
SEO title: "Contact Buckzy | Sales, Support and Partnerships". Description: "Have a question, need support, or interested
in partnering with Buckzy? Send us a message or email customersupport@buckzy.net. We'd love to hear from you."

- Eyebrow "CONTACT US"; H1 "How can we help you?"; "Have a question, need support, or interested in partnering with
  us? We'd love to hear from you."
- EMAIL: customersupport@Buckzy.net (mailto). LOCATION: 100 King St W, Toronto, Ontario, Canada M5K2A1.
- Form: First Name* ("Enter First Name"); Last Name* ("Enter Last Name"); Company Name* ("Enter Company Name"); Country
  ("Enter Country"); Email Id* ("Enter Email Id"); Area of Interest?* — Sales/Partnership | Customer Support | General
  Question; What Best Describes your Company?* — Select Company Type | Bank | Digital Marketplace | Gig Economy Platform
  | Corporate | Fintech | Crypto Platform | Global Trade Payment Platform | Remittance Company | International Student
  Payments | Other; monthly volume (radio): Up to $1 million/month | $1 million to $10 million/month | Over $10
  million/month; Which Currencies are you Interested in Exploring?* — Select Currencies | USD - US Dollar | CAD -
  Canadian Dollar | EUR - Euro | GBP - British Pound | INR - Indian Rupee | BRL - Brazilian Real | AED - UAE Dirham |
  Other; Please Describe your Question or Concern* ("Tell Us More About Your Requirements..."); button "Submit Message".
- Dropdown option lists are proposals (Figma shows closed dropdowns only) `[PENDING APPROVAL]` (D71).
- Stats strip.

### 4.11 Contact Sales (`/contact-sales/`)
SEO title: "Contact Buckzy Sales | Let's Build Something Great". Description: "Talk to the Buckzy team about your company,
payment volume and the currencies you want to explore. Share your details and we'll make our chat productive."

- Eyebrow "LET'S TALK"; H1 "Let's Build Something Great Together"; "Please share a bit more information about your
  company to help make our chat more productive." EMAIL: partnerships@Buckzy.net (mailto).
- Form: as Contact Us without "Area of Interest"; last field "Please share anything else you think will make our call
  more productive.*"; button "Submit Message". Own recipients setting (Settings → Contact form).
- Stats strip.

### 4.12 Developers page (popup built locally; page not built)
Figma frame "Developers page" (copy file `9lr0RzDvnWeaLdpOuD2KEv`, node 2095:8006) = Home page with a modal "Developer
Information" (node 2095:8619, 669 x 500): Company Name* ("Enter Company Name"), Your Name* ("Enter Name"), Email Address*
("Enter Email Address"), Your Buckzy Contact* ("Enter Contact"); button "Submit Details →"; close (×). **Only the popup is
built** (block `buckzy/developers-popup`, local 2026-12-01, see `DEVELOPERS-POPUP-IMPLEMENTATION.md`); it saves submissions
under Developer Requests in WordPress only (no email, no third-party service) and opens from the header "Developers" menu item on every page. That trigger is not in Figma (project-team instruction, `[PENDING APPROVAL]` by the client). What the form unlocks (API docs, sandbox) and where submissions go: `[CONTENT REQUIRED FROM CLIENT]`.
Developer menu items (Payment APIs, Embedded Banking APIs, Stablecoin API's) have no pages or content
`[CONTENT REQUIRED FROM CLIENT]`.

### 4.13 Pricing, Become a Partner, Request Callback, Partner Engagement
No Figma frames found on the Final page and no WordPress pages. All content, fields and destinations
`[CONTENT REQUIRED FROM CLIENT]`; design required before build.


### 4.14 FAQs (`/faqs/`, built locally 2026-12-03)
Status: **built locally only** (page ID 2264, theme 0.17.0; not uploaded to dev, no QA on dev, not client approved). No Figma frame exists; the design follows the implemented pages. Details: `FAQ-IMPLEMENTATION.md`.

**Source URL: https://buckzy.net/faqs/** (read 2026-12-03). **Implemented (source wording, `[PENDING APPROVAL]`):** 5 categories and 13 questions (Registration 2; Sending & Receiving Money 8; Account Maintenance 1; Errors 1; Restricted Purpose of Transaction 1, with 28 prohibited types), a page intro from the source banner, and the source's "Contact Us" heading with the three offices (Canada, USA, India, with round flags; the button was removed on request). No questions, answers or claims were added.

**Requires client confirmation / unresolved (source left unchanged):**
- Whether the live FAQs are still current. The answers describe a customer sign-up and money-transfer product (payment tracker, dashboard, Settings, "Change Password", "Profile Setting", ID-based registration, a "Buckzy Direct" login), while the redesigned site presents a B2B network and platform. Confirm which FAQs still apply.
- Two support addresses: answers use `customer.support@buckzy.net`; the source contact block uses `customersupport@buckzy.net` (the new Contact Us page uses `customersupport@Buckzy.net`). Both kept as on the source.
- Source offices (Toronto: 40 University Avenue, Suite 201) differ from the new Contact Us page (100 King St W, Toronto). Not reconciled.
- Source wording that looks wrong, kept as is: "cheque-in account" (probably "chequing account"); "senders' information"; "Supplier" in the footnote (undefined, probably Buckzy); "effect consolidated supervision" (probably "effective"); the question "I can't log in?" has no verb.
- Overlapping answers: "Why have my funds been returned?", "What happens if my money transfer failed?" and "Why was my transaction rejected?".
- The old site also has a "Restricted Industries" page (About Us menu), which is not on the new site; confirm whether the FAQ should link to it.
- "Crypto currencies & Digital stored value" is a prohibited category in the source, while the new site has a Stablecoins & Digital Assets page. The source footnote allows case-by-case exceptions. Confirm there is no conflict.
- The source footer's custodian / not-FDIC-insured note was not added to this page.
- Category names were capitalised in title case (source is all capitals).
- No FAQ menu item: menus are edited by hand and were not changed. Where to link the FAQs is `[CONTENT REQUIRED FROM CLIENT]` (D7).
- Translation: text uses the theme text domain and editable blocks, so it follows the existing WPML workflow; no translations exist (D6) and longer PT/ES/FR text was not tested.
- No SEO title or description set for this page (none agreed; D55 names four pages only).

---

### 4.15 In the News (`/news/` and `/news/item-name/`, built locally 2026-12-03)
Status: **built locally only** (listing page ID 2268; not uploaded to dev, no QA on dev, not client approved). Source and content reference: https://buckzy.net/news/ (2 pages, 27 items) and each item's article page on buckzy.net. Design reference: the redesigned Blog listing and article (no Figma frame). Details: `docs/NEWS-IMPLEMENTATION.md`.

**Listing (`/news/`)**
- Hero: H1 "In the News" (source heading "In the news"), subtitle "Catch up on the latest news and updates on all that Buckzy is bringing to market." (source intro). Section heading "Innovation, Insights and Ideas Worth Sharing" + paragraph, both from the source banner; they are the page content and editable.
- Grid: 27 items, 15 per page (2 pages, `/news/page/2/`), each card = image, title, date, source excerpt (items 9-27 only; the source listing shows none for items 1-8), "Read More". Each card opens the item's own page (below). The source's own pagination is numbered (20 per page, 2 pages).
- Items are a native admin list (News in the dashboard: title, article text, excerpt, featured image, date, Order, optional article heading and original URL). The 27 items were imported once from the source.

**Item page (`/news/item-name/`, template `single-buckzy_news.php`)**
- Layout follows the Blog article: H1, date, image (2:1, only when the item has one), article text, "Related News" (next 3 items), stats strip. No author or share links (the source articles show none).
- Article text is the source text of each article page, converted to editable blocks; the rendered text of all 27 was compared with the source and matches. The articles contain no images other than the featured image.
- Dates are the publication dates shown on the source article pages (the source listing itself shows none).
- Three source article headings differ from their listing titles. The card keeps the listing title; the article page shows the article's own heading: item 2 "Buckzy Payments Inc. Appoints Seema Rai Nair as Vice President of Customer Success and Network Expansion" (the listing title lacks the company name); item 4 "#TaaS is transforming the financial strategy of businesses" (listing: "Treasury-as-a-Service" is transforming how businesses manage their finances and transactions). Item 7's article heading only adds the site-name suffix " - Buckzy Payments Inc.", which is dropped.

**Source gaps**
- Items 24 and 25 ("Buckzy Payments At The 2019 Payments Canada Summit", "Buckzy Payments Speaks At The Rfi Group Global Business Banking Summit") reference images that return 404 on buckzy.net, also on their own article pages. The card shows the logo fallback panel; the article page shows no top image. `[CONTENT REQUIRED FROM CLIENT]`
- Items 21 and 27 share one image. Listing excerpts from the source are cut mid-sentence ("[Read more]"); shown as given. No categories exist on the source.
- Menu: "Buckzy in the News" (Resources) was not linked: its target is not defined (see section 2 open items). Link it by hand when confirmed.
- Whether News should instead be the Blogs page is `[PENDING APPROVAL]` (D80). Body links inside articles still point to buckzy.net where the source did.
- WPML: post type translatable via `wpml-config.xml`; no automatic translation; the page and items are translated manually. Not tested with the WPML plugin (not installed locally).

## 5. Design and implementation guidelines

- Figma (Final page) is the visual source of truth; follow the approved design closely. Do not create new designs
  or guess missing details: use a labelled placeholder and record it here.
- Keep the Buckzy design system: DM Sans (bundled), colours and sizes from `theme.json` / `assets/css/tokens.css`,
  shared components (`components.css`), button styles "Buckzy primary / white / outline", container ~1300px (D10).
- Branded custom graphics and approved Figma exports only. No unapproved stock or AI-generated imagery.
- Fully responsive (desktop, tablet, mobile). Figma has desktop (1440) only; tablet/mobile layouts are proposals to
  approve (D5). Check at 1440, 1280, 1024, 768, 375, 360 with no horizontal scroll.
- Consistent header, footer, CTA band, stats strip, buttons, links and cards across pages.
- Every clickable button, link and icon has a hover state and pointer cursor; hover only on the clickable element
  (D72); hover rules inside `@media (hover: hover) and (pointer: fine)`; visible `:focus-visible`; respect reduced motion.
- Reuse theme components and Gutenberg patterns; page-specific CSS is scoped to its template.
- Page content stays editable in the block editor (patterns expanded into blocks; team members as a post type; forms
  as blocks). Avoid hardcoded copy in PHP templates (exceptions: blog listing/single labels, footer legal text widget).
- Preserve approved layouts and existing content; theme setup never overwrites an existing page.

---

## 6. Multilingual requirements (WPML)

| Language | Role |
|---|---|
| English | Default |
| Portuguese | Secondary (`pt-PT` or `pt-BR` `[PENDING APPROVAL]`, D6) |
| Spanish | Secondary |
| French | Secondary |

- WPML is the only approved multilingual solution. Do not substitute Google Translate, machine-translation widgets,
  Polylang, TranslatePress or any other tool. Automatic/machine translation (including WPML's own) only with explicit
  client approval.
- Current state: **WPML not installed** (no plugins active). Theme is translation-ready (text domain `buckzy`,
  `languages/`), ships `wpml-config.xml` (SEO title/description fields set to translate). The header language
  switcher lists the languages WPML provides (`wpml_active_languages`; D77, open-state design still a proposal, D12),
  and layouts are built to hold longer PT/ES/FR text (D78, docs/MULTILINGUAL-LAYOUT.md).
- To do: install WPML (Multilingual CMS + String Translation; Media Translation if images differ per language);
  set English default and PT/ES/FR; choose the language URL format `[PENDING APPROVAL]`; translate pages,
  posts, categories, menus (each language menu), footer widgets, Team Members, form labels/messages (theme strings);
  connect translation relationships; language switcher in header (built, D77); hreflang, per-language sitemaps and canonicals (D39).
- Client inputs: WPML licence and plugin package `[CONTENT REQUIRED FROM CLIENT]`; translations for PT/ES/FR
  (who supplies them) `[CONTENT REQUIRED FROM CLIENT]`; switcher design `[PENDING APPROVAL]`.

---

## 7. Integration scope

**No third-party integrations are included at this stage.** WPML is a client requirement (section 6), not a third-party integration under this rule. Do not introduce external CRM, marketing automation,
payment, analytics, email marketing or other integrations without explicit approval.

Current implementation (all native WordPress, no external services): Contact Us / Contact Sales forms submit to
WordPress (`admin-post`), are saved as private "Contact Messages" and emailed with `wp_mail` to recipients set in
Settings → Contact form; spam protection by nonce, honeypot, minimum fill time and rate limit. Newsletter signups are
saved as "Subscribers" in WordPress only. Fonts are self-hosted. Lead capture forms still to build (Request Callback,
Partner Engagement, Developer Information) must follow the same rule. Email deliverability on dev/live (SMTP) needs
the hosting's mail setup; any SMTP plugin/service requires approval.

---

## 8. Basic SEO scope (restricted)

Client: **"Core SEO will be maintained – NO extra/on-page SEO."**

In scope (maintenance only):
- Keep existing SEO functionality working; preserve existing page URLs where possible (live URL list `[NOT VERIFIED]`,
  needs access to buckzy.net, D8); redirects for any changed URLs need approval.
- Appropriate page titles and existing metadata. Current state: no SEO plugin; the theme stores one title and one
  description per page (written 2026-11-30, agreed with the project team, see `SEO-METADATA.md`), so nothing is
  duplicated. Whether these per-page descriptions count as core SEO maintenance or as extra on-page work is a client
  decision `[PENDING APPROVAL]`; no further metadata writing, keyword work or content changes for SEO will be done.
- Do not break canonical URLs or robots directives (WordPress core); keep core sitemap and robots.txt.
- Sensible heading structure (one H1 per page) and alt text where the design/content requires it.
- No duplicate or conflicting SEO output.

Out of scope (do not do without written client approval): keyword research or targeting, rewriting copy or headings
for SEO, SEO campaigns, backlinks, advanced schema or structured data, Open Graph work, page-speed SEO projects, any SEO
plugin, separate on-page SEO audits or reports.

Issues found, recorded for approval only (not fixed automatically, not a scope expansion): local "Discourage search engines" is on (must be off
on live only); WordPress test content appears in the sitemap (D38); WPML SEO checks pending (D39); live URL mapping
unknown (D8); several images have empty alt text (decorative today) `[PENDING APPROVAL]`.

---

## 9. QA and testing

Run by the development team; we fix what we find.

Last updated 2026-12-01. "Local" = checks run on `localhost`; no QA pass has been run on the development server yet.

| Check | Local | Development server |
|---|---|---|
| Figma design comparison at 1440 | Done per page at build time (Home, Products, Industries, About, Blogs, Contact, Contact Sales, Clearing) | Not done |
| Desktop, tablet, mobile responsiveness | Done at 1440/1280/1024/768/375/360 for built pages; layouts below 1280 are proposals | Not done |
| Cross-browser layout and functionality | Only a Chromium-based browser used; Safari, Firefox, Edge not tested | Not done |
| Navigation and internal links | Done; many buttons have no destination yet (D7) | Not done |
| Buttons, hover effects, interactive elements | Done (site-wide hover audit, D72; sliders/carousels keyboard tested) | Hover CSS compared earlier; full pass not done |
| Form validation and submission | Done (contact forms, newsletter) | Not done; email delivery untested |
| Image loading and asset paths | Done (2026-12-01, 108 image URLs); placeholders listed per page | Not done |
| Gutenberg content editing | Done (patterns editable, editor styles loaded) | Not done |
| WPML language switching and translations | Not possible (WPML not installed) | Not possible |
| WordPress/PHP errors and console errors | Clean on 2026-12-01 regression | Not done |
| Regression of previous pages | Done 2026-12-01 (all pages HTTP 200, no console errors) | HTTP status only (2026-12-01) |
| Development-to-live deployment checks | — | Not started |
| MySQL/MariaDB compatibility | Planned after WPML (TESTING.md) | Planned |

Recent fixes: map overflow on Clearing page at 768px; blog featured image handling; hover pointer gaps; contact form
spacing. Full history in `DECISIONS.md` and the implementation docs.

---

## 10. Deployment and website launch

Keep two tracks separate:
- **Theme files** (code): upload the `buckzy-theme` folder. On first admin visit the theme creates any missing pages
  once and never overwrites existing ones (`THEME-SETUP.md`, `DEPLOYMENT.md`).
- **Database/content**: page edits, posts, menus, widgets, Team Members, settings, media and WPML data are not in the
  theme; migrate them by export/import or a full database migration with URL replacement, after a backup.

Launch checklist: final WordPress settings (site title, permalinks, Reading: allow indexing on live only, timezone,
contact recipients); WPML installed and all four languages translated; final copy and assets in place (no
placeholders); pages and menus verified (all links have destinations); permalinks and server rewrites working (dev:
pretty permalinks now work, 2026-12-01); hosting requirements (PHP version, MySQL/MariaDB, mod_rewrite, mail, SSL)
`[CONTENT REQUIRED FROM CLIENT]`; full backup of the current live site and database before go-live; final QA on dev;
migration to live and post-launch verification (URLs, redirects, sitemap, robots, forms, email).

### Development-server audit (last checked 2026-12-01, read only)

Method: public pages and the public REST API only; nothing was changed on the server.

| Item | Finding |
|---|---|
| Theme version | 0.11.0 (local 0.12.0) |
| Permalinks | Pretty URLs work (`/buckzy/products/` returns 200) |
| Products, Industries, About Us, Blogs, Contact Us, Contact Sales | 200; headings and buttons identical to local |
| Home | 200; content differs: hero slides 2-4 repeat slide 1 (local shows placeholders); rest identical |
| Clearing and Settlement | 404 (needs theme 0.12.0 upload; the page is created on first admin visit) |
| Blog posts | All 10 published posts present with the same titles and dates; Series A post sticky with a featured image |
| Extra pages (dev only) | Card Issuing Solutions, Local Pay-out, Local Pay-out (-2): empty, created 2026-11-27 |
| Sample Page | Present (remove before launch, D38) |
| Team Members, menus | `[NOT VERIFIED]` (not exposed publicly); 2026-12-01 menu changes were made locally only |
| Email delivery, forms | `[NOT VERIFIED]` |

---

## 11. Project status and dependencies

**Last updated: 2026-12-01.** "Furthest stage" uses the stage legend at the top of this file. No deliverable has
reached QA completed (on dev), Client approved or Ready for launch.

| Milestone | Deliverable | Figma reference | WordPress implementation | Furthest stage | Pending work | Client dependency | Internal dependency |
|---|---|---|---|---|---|---|---|
| M3 | Environment setup | — | Local + dev | Set up (local, dev) | Live environment | Hosting access | — |
| M3 | Theme and core structure | — | buckzy-theme 0.12.0 | Built locally; dev has 0.11.0 | Upload 0.12.0 to dev (needs approval) | — | Release step |
| M3 | Home Page | Home Page | Page 25 | Uploaded to dev (content differs) | Slides 2-4, CTA link, 2x images | Slide copy/images, links (D4, D7) | — |
| M3 | Product Page Template | Product page; Clearing; Global Accounts; Stablecoins; FX; Card Issuing | Pages 53, 2225, 2226, 2227, 2232, 2233 | Products: uploaded to dev; Clearing, Global Accounts, Stablecoins, FX & Treasury, Card Issuing: built locally | Detail-page images, upload, client scope (D3) | Scope of detail pages (D3), exports | Transcribe frames |
| M3 | Industry Page Template | Industry Solutions | Page 472 | Uploaded to dev | Button links | Destinations (D7) | — |
| M3 | WPML install/config | — | — | Not started | Install, configure | Licence, PT variant (D6) | — |
| M3 | Languages EN/PT/ES/FR | — | — | Not started | Translations | Translated content | WPML |
| M3/4/5 | Responsiveness | desktop only | Proposals built | Built locally | Approval, QA on dev | Approve proposals (D5) | — |
| M4 | Developer pages | Developers page (modal) | — | Not started (needs design/content) | Design/scope | What pages, form handling | — |
| M4 | Company pages | About Us | Page 2049 | Uploaded to dev | Real job roles, D51 copy | Confirm scope, roles | — |
| M4 | Pricing | none | — | Not started (needs design/content) | Design, content | Pricing content, design | — |
| M4 | News Listing | Our Blogs; In the News (no Figma) | Page 2079; Page 2268 `/news/` | Blog: uploaded to dev, content not populated. In the News: built locally 2026-12-03, not on dev | Blog: 9 article texts and images. News: 2 images missing at source, no dates | Confirm News vs Blogs (D80), menu target | — |
| M4 | News Details | Our Blogs | single.php | Uploaded to dev; content not populated | As above | As above | — |
| M5 | Become a Partner | none | — | Not started (needs design/content) | Design, content | Content, design | — |
| M5 | Contact Sales | Contact Us for sales | Page 2213 | Uploaded to dev | Option lists, recipients, email test | Where to link | — |
| M5 | Request Callback form | none | — | Not started (needs clarification) | Clarify | Form fields, recipients | — |
| M5 | Partner Engagement form | none | — | Not started (needs design/content) | Clarify | Form fields, recipients | — |
| M5 | Make website live | — | — | Not started | Section 10 | Hosting, launch approval | All above |

Client inputs still needed (only items genuinely missing):
- Approval of copy flagged `[PENDING APPROVAL]` (Figma typos D51, Home H1 D40, dropdown options D71, button destinations D7).
- Figma exports: Home hero slides, 2x images (D46), Clearing images (9) and 4th card text.
- Article texts and featured images for the 9 placeholder blog posts.
- Content and design for Pricing, Become a Partner, Developer pages, Request Callback, Partner Engagement.
- Content for the four product detail frames' scope decision (D3) and the currency selector data (D4).
- WPML licence/package and PT/ES/FR translations; Portuguese variant (D6).
- Open job roles (About Us), confirmation that "Company" = About Us and "News" = Blogs.
- Access to the live site (URLs, SEO setup, D8), hosting details and launch approval.

Already in place (not requested again): About Us images and leadership photos, product/industry images in use, footer
award badge images, the Series A article; contact emails and the Toronto address as shown in Figma.

---

## 12. Document maintenance rules

For any page work:
1. Read `docs/content.md` first.
2. Check the page's content and approved requirements here.
3. Check the Figma design (Final page).
4. Follow the milestones and scope restrictions (WPML only, no third-party integrations, core SEO only).
5. Use approved content; mark gaps `[CONTENT REQUIRED FROM CLIENT]` / `[PENDING APPROVAL]`.
6. Update this document when content or status changes (date the change).
7. Keep it consistent with the actual WordPress implementation.

Never overwrite existing WordPress content or database records automatically; back up first and get approval. Detailed
technical notes stay in the per-area docs (`HOMEPAGE-`, `PRODUCT-`, `PRODUCT-DETAIL-`, `INDUSTRY-`, `ABOUT-`, `BLOG-`,
`CONTACT-`, `GLOBAL-ACCOUNTS-`, `STABLECOINS-`, `FX-TREASURY-`, `CARD-ISSUING-IMPLEMENTATION.md`, `DECISIONS.md`, `DEPLOYMENT.md`, `SEO-*.md`, `THEME-SETUP.md`, `TESTING.md`).

---

## 13. Cross-check against the client brief

| Brief item | Captured in |
|---|---|
| Revamp existing WordPress site buckzy.net | 1, 10 (live not audited: D8) |
| Business: fintech, cross-border payments and financial infrastructure | 1 |
| Figma design reference link | 1 (working copy noted, D11) |
| Clean, minimal, high-end design similar to Stripe | 1, 5 |
| Strong visual storytelling and custom graphics | 1, 5 |
| Better content structure and readability | 1, 4, 5 |
| Fully responsive design | 1, 5, 9 |
| Custom images and branded visuals | 1, 5, 11 |
| Client specific about scope and approved designs | 1, 5, 12 |
| WPML required | 1, 6 |
| English default with Portuguese, Spanish, French | 1, 6 |
| No third-party integrations | 1, 7 |
| Core SEO only, no extra/on-page SEO | 1, 8 |
| QA and testing by our team | 1, 9 |
| We fix issues found in our QA | 1, 9 |
| Milestone 3 deliverables (8) | 2, 11 |
| Milestone 4 deliverables (6) | 2, 11 |
| Milestone 5 deliverables (6 incl. two forms) | 2, 11 |
| Status stages kept separate (built / dev / content / QA / approved / launch) | Stage legend (top), 3, 11 |
| No page marked complete on dev without evidence; no client approval claimed | Approval evidence note (top), 3, 10 |
| All existing blog content accounted for | 4.8 |
| Pages needing Figma design or client content | 3 |
