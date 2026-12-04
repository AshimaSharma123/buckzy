# About Us page implementation (Stage 5, v0.7.0)

Local build only. Source: Figma "Buckzy (Copy)" (file `J2navklBOM3YY6FjqbBgS6`) > Final > **About Us** (`1296:5370`, 1440 x 5736).

**Measurement method.** Neither Figma connection could inspect the file (both return "no edit access"; no Dev Mode). Every value
comes from the view-only render at 50% and 100% zoom, with colours sampled from the captures. Values in `assets/css/about.css`
and `assets/css/newsletter.css` are marked **ESTIMATE** (about +/-4px, same basis as D20/D29). Font sizes and column widths were
tuned until the rendered line widths and line breaks matched the Figma render, then the built page was measured in the browser
(element boxes and per-line text widths) against the Figma positions.

## What was built

| Pattern (slug) | Section | Background | Figma y | WordPress y at 1440 |
|---|---|---|---|---|
| `buckzy/about-hero` | "FOUNDED IN 2019" pill, h1 "Real-Time Payments. Embedded Finance. Global Scale.", intro | #f3f6ff | 89-526 | 89-526 |
| `buckzy/about-powering` | "Powering Modern Financial Ser Infrastructure", intro, 4 pale-blue cards | white | 526-1126 | 526-1126 |
| `buckzy/about-vision` | OUR VISION: text left, globe photo right | #f3f6ff | 1126-1752 | 1126-1752 |
| `buckzy/about-mission` | OUR MISSION: photo left, text right (same band as Vision) | #f3f6ff | 1752-2376 | 1752-2377 |
| `buckzy/about-leadership` | "Our Leadership Team", slider arrows, team member cards from Team Members (block `buckzy/team-members`) | white | 2376-2952 | 2377-2950 |
| `buckzy/about-licensed` | "Licensed for Global Payments", intro, 6 countries (Canada "Head Quarters" badge) | white, top divider | 2952-3626 | 2950-3621 |
| `buckzy/about-join` | "Join Buckzy…", recruiting text with mailto link, 4 white cards | #f3f6ff | 3626-4363 | 3621-4359 |
| CTA band (global `bz-cta`) | "Ready to Expand your Global Reach?" + Get Started (no link) | navy card | 4448-4821 | 4444-4820 |
| `buckzy/newsletter-band` (reusable) | "Get insights delivered directly to your inbox", field + Subscribe (display-only) | lavender-pink gradient | 4913-5131 | 4912-5130 |
| `buckzy/about-overview` | Starter layout: every section above, in Figma order | | - | - |

Header and footer are the global components, unchanged. Page height 5746px vs Figma 5736px: the global footer renders ~10px
taller, as on the Product and Industry pages. There is no stats strip in the About Us design, so none was added.

## How it is built

- **Patterns.** Ordinary core blocks (groups, headings, paragraphs, buttons, images). Shared builders in `inc/about-patterns.php`:
  `buckzy_about_image_block()` (Image block when the export exists in `assets/img/about/`, labelled placeholder otherwise),
  `buckzy_about_card_block()` (Powering and Join cards) and `buckzy_about_story_block()` (Vision and Mission).
- **Template.** `templates/template-about.php` ("About Us page") only outputs the page content between the global header and footer.
- **CSS.** `assets/css/about.css`, loaded only when `is_page_template( 'templates/template-about.php' )` (and in the editor). Every
  selector starts with `:is(.page-template-template-about, .editor-styles-wrapper)` and every class is prefixed `bz-about-`.
  The global CTA is reused without changing it; on this page only, it gets its Figma spacing and the wider "Get Started" padding.
- **Newsletter band (reusable).** Its own pattern and stylesheet (`assets/css/newsletter.css`, classes `bz-newsletter…`), loaded on the
  About Us template and on any other single page/post whose content contains `bz-newsletter`, so a future Blogs page only needs the
  pattern inserted. No existing page contains it, so Home, Product and Industry are unaffected.
- **Setup.** `inc/about-setup.php`, same rules as the Products and Industry parts (docs/THEME-SETUP.md, section 2c).

## Approved decisions applied (2026-11-30)

| Item | Implementation |
|---|---|
| Newsletter | Working sign-up form since 2026-11-30 (D61, see "Newsletter sign-up form" below). |
| Leadership arrows | Working slider (D59, replaces the earlier disabled arrows): next / previous move one card and loop; swipe on touch. |
| Recruiting email | `mailto:recruiting@buckzy.net`; the visible text keeps the Figma spelling "recruiting@Buckzy.net". |
| Get Started | Unlinked (D7). |
| Missing images | Labelled, hatched placeholders at the Figma size. |
| Responsive | Proposal below (also in docs/RESPONSIVE-PROPOSALS.md). |
| Text | Copied word for word from Figma, including the suspected issues below. |

## Suspected Figma content issues (kept as designed, to confirm)

1. Powering heading: "Powering Modern Financial **Ser** Infrastructure" (probably a truncated "Services").
2. Hero intro: "Buckzy payments **i nc** was created…" (probably "Buckzy Payments Inc."); also "…related financial services company."
3. Join Buckzy intro: "Below are some of the roles we are actively recruiting for…", but the four cards below describe products
   (Instant on/off-ramp, Wallet-as-a-Service, Global Liquidity, Institutional Digital Asset), not job roles.
4. Email capitalisation "recruiting@Buckzy.net" (link target uses lower case, approved).
5. Powering card 3: "Access 100+ APIs end points" ("API endpoints"?). Licensed: "Head Quarters" ("Headquarters"?).

## Images and icons (2026-11-30)

Exports are in `assets/img/about-us/`; paths in the patterns are relative to `assets/img/`. The page (ID 2049, unedited apart
from the editor's CTA normalisation) was regenerated from the patterns; the previous content was backed up first.

| Slot | File | Notes |
|---|---|---|
| Powering cards | `about-us/cross-border-img.png`, `banking-service.png`, `API-first.png`, `digital-asset.png` | Fitted in the 38px slot |
| Our Vision / Our Mission | `about-us/our-vision.png`, `our-mission.png` | Served as WebP (6.1 MB / 1.3 MB to 246 KB / 101 KB); portraits likewise |
| Leadership | `about-us/abdul-k-naushad.png`, `marcelo.png`, `carlos.png`, `sha-kader.png` | Served as WebP |
| Licensed flags | `about-us/canada-img.png`, `united-states.png`, `united-kindom.png`, `brazil.png`, `india.png`, `united-arab.png` | See export issues below |
| Join Buckzy cards | `product/frontier-icon1.png` … `4.png` | Same four cards as the Product page Frontier section, so its icons are reused |

The large exports are listed in `tools/optimize-images.py` and served from `assets/img/optimized/about-us/` (docs/IMAGES.md);
icons and flags (under 20 KB) keep their PNG and only get width/height.

**Export issue to fix in Figma** (replace the file with the same name; nothing else changes):
`canada-img.png` is 60 x 72 with the flag offset below the ring; it should be a 60 x 60 round flag like the others.
(`brazil.png`, `united-arab.png` and `sha-kader.png` were re-exported on 2026-11-30 and are correct.)

Reused theme assets: `icons/left-arrow.png` / `right-arrow.png` (leadership arrows) and `icons/linkedin.svg`.

## Remaining deviations (known)

1. All values are estimates (see above); confirm with Dev Mode when access is available.
2. Line breaks that one shared text width cannot match (Figma text boxes differ per item): Powering card 4 (Digital Assets),
   Join card 3 (Global Liquidity), Licensed India and United Arab Emirates each break one word differently.
3. Leadership arrows: both drawn in the same (active) state; Figma shows the left one lighter.
4. CTA band is ~3px taller than Figma (wider "Get Started" padding at 56px height); global CTA unchanged elsewhere.
5. Footer ~10px taller (global component).
6. Body grey uses the Product/Industry value #62686d (D25); the About render samples slightly lighter.

## Verification (local, 2026-11-30)

- PHP lint (XAMPP PHP): all new and changed PHP files, no syntax errors.
- Patterns: all 9 registered. Block validation with WordPress's own `wp.blocks` parser and core block library (temporary local test
  page, removed afterwards): every pattern and the created page (171 blocks) parse as valid; after serialize + re-parse, 0 invalid
  blocks and a stable round trip. Differences only from editor normalisation (`&#039;` to `'`, whitespace, and the CTA heading's
  `textAlign` migrating to the current format, same as the existing Product/Industry overview patterns).
- Setup: the after-update run created "About Us" (ID 2049, slug `about-us`, About Us page template, marked
  `_buckzy_generated_about`); a second run did nothing. The local header menu was made by hand, so the link step recorded
  `kept-manual-menu` and changed nothing. Link safeguards tested with a temporary menu (deleted, record restored): unlinked
  "About Us" item linked to the page with position and siblings unchanged; an item already linked (`#`) was kept.
- Visual comparison at 1440: section positions within ~5px of Figma, heading and paragraph line widths within ~1%.
- Responsive: 1440, 1280, 1024, 768, 375, 360: no horizontal overflow, no broken images, layouts as proposed.
- Stylesheets: About page loads tokens, base, components, about, newsletter. Home loads home.css only, Products product.css only,
  Industries industry.css only; no `bz-about`/`bz-newsletter` elements or CSS on those pages.
- Browser console: no errors on About, Home, Products and Industries (fresh tab). No PHP notices in the debug log.
- Not done: editing and saving in the block editor while logged in (the test browser is not signed in; no credentials were
  entered), WPCS/PHPCS and stylelint (not installed).

## Team Members and leadership slider (2026-11-30)

- **Dashboard:** Team Members (post type `buckzy_team`, `inc/team.php`). Each member: name (title), photo (Set photo; shown
  306 x 248, cropped to fill, upload at least 612 x 496), role, LinkedIn URL (Member details box), order (Page Attributes >
  Order, lowest first). Only published members show; drafts and trashed members are hidden. The list shows photo, role,
  LinkedIn and order.
- **Page:** the leadership pattern contains the dynamic block `buckzy/team-members` (editor preview through ServerSideRender),
  so the page never needs editing when people change. Page 2049 was regenerated from the patterns (content backed up first).
- **Seed:** the four leaders were created once (orders 10-40) with their photos imported into the Media Library from the
  optimized WebP copies (option `buckzy_team_seeded`; runs on the first admin page load when no member exists).
- **Slider:** `assets/js/about.js` (About Us template only). Arrows become buttons (keyboard: Enter / Space); next / previous
  move one card and loop; swipe on touch; disabled with fewer than two members; no animation with reduced motion. Four cards per
  view at desktop, two below 1280px, one on phones. Without JavaScript the cards wrap onto rows.
- **LinkedIn icons:** a link (new tab, hover lightens) when the member has a URL; no URLs are filled in yet, so they show as icons.
- **Hover:** every button on the About, Products and Industry pages (and header / footer links) now has the hand cursor and hover
  state, also without a destination (D58).
- `sha-kader.png` had a 40px transparent strip on the right (the photo looked narrower); it was trimmed to 1220 x 984.

## Newsletter sign-up form (2026-11-30)

- The band's field and button are a real form: block `buckzy/newsletter-form` (`inc/newsletter.php`), used by the
  `buckzy/newsletter-band` pattern, so it works on any page the band is placed on. About Us page 2049 was regenerated.
- Email input (type email, required, placeholder "Enter Your Email", hidden label for screen readers) and a Subscribe submit
  button with the same look and hover as before (438 x 54 field, 134 x 42 button).
- Submits to `admin-post.php?action=buckzy_subscribe` (also for logged-out visitors), then returns to the same page at
  `#bz-newsletter` with a message under the field: thank you / already subscribed / invalid email / form expired.
- Protection: nonce, hidden honeypot field, email validation, one entry per address (case-insensitive).
- Stored as private post type `buckzy_subscriber`: dashboard **Subscribers** (email, page signed up on, date). Nothing is
  emailed; to send addresses to a mailing service, hook `buckzy_newsletter_subscribed` ($email, $post_id).
- Tested locally: new address stored and thanked; repeat (different case) reported as already subscribed; invalid address,
  bad nonce and honeypot handled; the test entry was deleted afterwards. Desktop and 375px layouts checked.
- Note: if a full-page cache is added later, exclude pages with this form or the nonce can expire ("form expired").

