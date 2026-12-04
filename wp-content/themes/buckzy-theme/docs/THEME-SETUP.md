# Theme setup on activation

When Buckzy is activated, it sets up the parts of a site that the theme owns and
that are still missing: the homepage, the Products page, the Industry Solutions
page, the About Us page, the six menus and the
three footer widget areas. Everything else already works from the theme files alone (see "Works
without setup" below). Nothing that already exists is changed.

Code:

| File | Role |
|---|---|
| `inc/theme-setup.php` | Runner (activation hook, admin check, lock, notice), menus, footer widgets |
| `inc/home-setup.php` | Homepage part |
| `inc/product-setup.php` | Products page part: the page, its header menu link, and the run after a theme update |
| `inc/industry-setup.php` | Industry Solutions page part: the page, its header menu link, and the run after a theme update (same rules as Products) |
| `inc/about-setup.php` | About Us page part: the page, its header menu link, and the run after a theme update (same rules as Products) |
| `inc/setup-content.php` | The content a fresh site receives: menu names, labels and order, footer text and badges. Edit this file to change it |

## When it runs

WordPress runs the setup on the first request after the theme is activated.
Only an administrator may create content. If that request has no
administrator (a visitor, or `wp theme activate` from WP-CLI), the setup is
marked pending (option `buckzy_setup_pending`) and runs when an administrator
next opens any admin screen.

After it runs, the administrator sees one notice listing what was set up, what
was kept because it already existed, and any problem.

Each part (the homepage, the Products page, the Industry Solutions page, the
About Us page, each menu location, the three header links, each widget area) is
handled on its own: one part being kept or failing never stops another. Order:
homepage, Products page, Industry Solutions page, About Us page, menus, Products
link, Industries link, About Us link, footer widgets.

## 1. Homepage

Rules, in order. The first that applies wins:

| # | Situation | What happens |
|---|---|---|
| 1 | The setup already created a Home page and it still exists | Nothing |
| 2 | Settings → Reading already shows a static homepage (a published page) | Nothing (notice: kept) |
| 3 | A page with slug `home` or title "Home" exists (any status except Trash), even if empty | Nothing (notice: kept, with how to use it) |
| 4 | One of the seven homepage patterns is not registered | Nothing (notice: error naming the pattern) |
| 5 | None of the above | A published page "Home" (slug `home`) is created and set as the static homepage |

The page contains the seven theme patterns in this order:

1. `buckzy/home-hero`: Hero
2. `buckzy/home-payments-network`: "Everything you need…" heading and Global Payments Network card
3. `buckzy/home-product-tiles`: Product tiles
4. `buckzy/home-api-portal`: API / Web Portal
5. `buckzy/home-industries`: Industries
6. `buckzy/cta-band`: CTA band
7. `buckzy/stats-strip`: Stats strip

The content is the patterns' own block markup, so it matches the designed
homepage. Image URLs are built with `get_theme_file_uri()` and point at the
site where the theme is activated.

Records: option `buckzy_home_setup` (page ID) and post meta
`_buckzy_generated_home` on the page.

## 2. Products page

Two steps: the page, then (after the menus) the link from the header menu.

**Page.** Rules, in order. The first that applies wins:

| # | Situation | What happens |
|---|---|---|
| 1 | The setup already created or chose a Products page and it still exists | Nothing |
| 2 | A page with slug `products` or title "Products" exists (any status except Trash), is published and uses the **Product page** template | Reused as it is (content, template and status unchanged) and used as the menu destination (notice: kept) |
| 3 | Such a page exists but is not published or uses another template | Nothing is created or linked; the page is left unchanged (notice: explains how to use it) |
| 4 | One of the Product page patterns is not registered | Nothing (notice: error naming the pattern) |
| 5 | None of the above | A published page "Products" (slug `products`) is created with the template "Product page" |

The page content is the "Product page: overview" pattern (`buckzy/product-overview`)
with each section expanded into its blocks, so every section is editable, in
the Figma order:

1. `buckzy/product-hero`: Hero with IBAN Currency Selector and stats
2. `buckzy/product-network`: Payout & Payin Network card and map
3. `buckzy/product-feature-dark`: Embedded Banking
4. `buckzy/product-feature-cards`: The Frontier between Traditional Finance and Digital Assets
5. `buckzy/product-split`: FX and Treasury
6. `buckzy/product-split-reverse`: Unified Expense & Card Issuing Platform
7. CTA band "Ready to Expand your Global Reach?" with "Contact Us" (no link, D7)
8. `buckzy/stats-strip`: Stats strip

The template loads `assets/css/product.css`. Image URLs are built with
`get_theme_file_uri()` and point at the site where the theme is activated.

**Link.** The top-level "Products" item of the header menu (location "Primary
menu (header)") is pointed at the page, keeping its label, position and other
settings, only when all of these hold:

| Condition | Otherwise |
|---|---|
| The page step created or reused a published page | Nothing is linked |
| The header location has a menu | Nothing (notice) |
| That menu was created by this setup (term meta `_buckzy_setup_location` = `primary`) | Nothing: a menu made by hand is never changed (notice) |
| It has a top-level item labelled "Products" | Nothing (notice) |
| The item still has no link (custom item, empty URL) | Nothing: an item that already links somewhere is never changed (notice) |

No other menu item, dropdown item or URL is added or changed. The footer
"Products" column is not touched.

**After a theme update.** WordPress runs the setup only on activation. A site
that was set up by an earlier theme version (without this part) gets the two
Products steps, and only those, on the next admin screen an administrator opens
after the update. The homepage, menus and footer widgets are not run again.
This happens once: when the steps are complete (linked, or deliberately left
alone) it never runs again; when they could not complete (for example a
conflicting page or a missing pattern), it waits for the next theme version or
a re-activation instead of retrying on every screen.

Records: option `buckzy_product_setup` (`page` outcome, `page_id`, `link`
outcome, theme `version`) and post meta `_buckzy_generated_products` on the
created page.

## 2b. Industry Solutions page

Same two steps and the same rules as the Products page (section 2), with these
values. Code: `inc/industry-setup.php` (the Products code is not changed).

| | Value |
|---|---|
| Page | "Industry Solutions", slug `industries`, template "Industry Solutions page" |
| Existing page check | slug `industries` or title "Industry Solutions" |
| Content | "Industry Solutions page: overview" (`buckzy/industry-overview`), each section expanded into its blocks |
| Header item linked | top-level "Industries", only in a header menu created by this setup and only while it has no link |
| Records | option `buckzy_industry_setup`, post meta `_buckzy_generated_industries` |

Page content, in the Figma order: `buckzy/industry-hero`, the nine industry
sections (`industry-banks`, `-marketplaces`, `-gig`, `-corporates`, `-fintechs`,
`-crypto`, `-trade`, `-remittances`, `-students`, with anchors such as
`#banks`), `buckzy/industry-why`, the CTA band "Ready to Expand your Global
Reach?" with "Schedule a Demo" (no link, D7), and `buckzy/stats-strip`.

Not created: individual industry pages (the Figma has none), footer links
(the footer "Industry Solutions" items stay unlinked), dropdown items or URLs.

**After a theme update.** Sites set up before 0.6.0 get the two Industry steps,
and only those, on the next admin screen an administrator opens after the
update, once, exactly as described for Products.

## 2c. About Us page

Same two steps and the same rules as the Products page (section 2), with these
values. Code: `inc/about-setup.php` (the Products and Industry code is not changed).

| | Value |
|---|---|
| Page | "About Us", slug `about-us`, template "About Us page" |
| Existing page check | slug `about-us` or title "About Us" |
| Content | "About Us page: overview" (`buckzy/about-overview`), each section expanded into its blocks |
| Header item linked | top-level "About Us", only in a header menu created by this setup and only while it has no link (a custom item with an empty URL; `#` counts as a link and is kept) |
| Records | option `buckzy_about_setup`, post meta `_buckzy_generated_about` |

Page content, in the Figma order: `buckzy/about-hero`, `about-powering`,
`about-vision`, `about-mission`, `about-leadership`, `about-licensed`,
`about-join`, the CTA band "Ready to Expand your Global Reach?" with "Get
Started" (no link, D7), and the reusable `buckzy/newsletter-band`
(display-only). No stats strip (not in the design). Images are labelled
placeholders until the exports exist (docs/ABOUT-IMPLEMENTATION.md).

Not created: other pages, footer links, dropdown items or URLs. The LinkedIn
icons and the newsletter are not links or forms.

**After a theme update.** Sites set up before 0.7.0 get the two About Us steps,
and only those, on the next admin screen an administrator opens after the
update, once, exactly as described for Products (hook priority 22, after the
Products and Industry parts).

**Local site (2026-11-30).** The after-update run created "About Us" (ID 2049).
The local header menu was made by hand, so the link step recorded
`kept-manual-menu` and changed nothing. The "About Us" item was afterwards
pointed at the page through Appearance → Customize (a Customizer save at
07:22 UTC), not by the setup.

## 2c-2. Blog page (added with theme 0.9.0)

`inc/blog-setup.php`. Runs with the full setup and once after updating to 0.9.0 (next admin screen), at most once.

1. **Page.** If a Posts page is already set (Settings → Reading), it is kept and used. Otherwise, when the site has a static
   front page, a published page **"Our Blogs"** (slug `blogs`) is created and set as the Posts page: excerpt = hero
   subtitle, content = CTA band ("Get Started") + stats strip, SEO title and description filled in. Marker `_buckzy_generated_blog`.
   Never edits an existing page: an existing "Our Blogs" / "Blogs" page or `blogs` slug that is not the Posts page is reported
   and nothing is created. If the front page shows latest posts, nothing is set (reported).
2. **Link.** The top-level **Blogs** item of the header menu is pointed at the page only when the theme setup created that menu
   and the item has no link. Otherwise reported and left alone.

Record: option `buckzy_blog_setup`. Local result (2026-11-30): page "Our Blogs" (ID 2079) created and set as the Posts
page; link `kept-manual-menu` (the local header menu was made by hand, so point its "Blogs" item at the page in Appearance →
Menus). Recovery: to create it again, delete the page permanently, clear Settings → Reading → Posts page, delete option
`buckzy_blog_setup`, then re-activate the theme.

## 2c-3. Contact Us page (added with theme 0.10.0)

`inc/contact-setup.php`. Same rules as the About Us part: creates a published "Contact Us" page (slug `contact-us`, template
"Contact Us page", the Contact Us patterns, SEO title and description), marker `_buckzy_generated_contact`; reuses an existing
page only if it already uses the template, otherwise reports and creates nothing. Links the header button **Contact**
(Header buttons menu) and the footer item **Contact Us** (Resources menu) only in theme-created menus and only when unlinked.
Record: option `buckzy_contact_setup`. Local result: page 2204 created; both links `kept-manual-menu` (hand-made menus).

**Contact Sales (theme 0.11.0):** same file, separate step. Creates "Contact Sales" (slug `contact-sales`, template "Contact Us
page", the Contact Sales patterns, SEO fields), marker `_buckzy_generated_contact_sales`, record `buckzy_contact_sales_setup`.
No menu changes. Local result: page 2213 created.

## 2d. SEO titles and descriptions (added with theme 0.8.0)

Code: `inc/seo-setup.php`; texts: `buckzy_setup_seo_defaults()` in `inc/setup-content.php`;
details: docs/SEO-METADATA.md. Runs after the page parts, and once after updating to 0.8.0.

- Pages: the static front page (Settings → Reading) and the Products, Industry
  Solutions and About Us pages from their setup records. Never looked up by title.
- Writes the approved SEO title and meta description **only into empty fields**;
  a value set by an editor or translator is never changed. Page content is not touched.
- Does nothing while an SEO plugin is active. Record: option `buckzy_seo_setup`.

## 3. Menus

| Location | Menu name | Items, in order |
|---|---|---|
| Primary menu (header) | Primary navigation | Products, Industries, Developers, About Us, Blogs, Resources, with dropdown items (below) |
| Header buttons (Sign in, Contact) | Header buttons | Sign in, Contact |
| Footer: Products column | Products | Global Clearing & Settlement, Embedded Banking, Stablecoins & Digital Assets, FX and Treasury Management, Card Issuing Solutions |
| Footer: Industry Solutions column | Industry Solutions | Banks, Digital Marketplaces, Gig Economy, Corporates, Fintechs, Crypto Platforms, Global Trade Payment Platforms, Remittances Companies, International Student Payments |
| Footer: Resources column | Resources | Company, Developers, Platform Login, Risk Appetite Statement, Contact Us |
| Footer: Social links | Footer social | LinkedIn |

Labels and order are those of the approved development site, which follows the
Figma header and footer. The footer column heading is the menu name. The last
header button (Contact) is shown as the navy button with arrow. A social item
whose label or URL contains "linkedin" is shown as the theme's LinkedIn icon.

**Items have no link.** Link destinations are an open client decision (D7), so
no URL is invented and `#` is not used. An item without a URL is output as a
label (`<a>` without `href`): it looks as designed but is not clickable until a
URL is added in Appearance → Menus.

Rules per location:

| Situation | What happens |
|---|---|
| This location was already handled by the setup (record exists) | Nothing, even if the menu was later removed on purpose |
| The location already has a menu | Nothing (notice: kept). The location is recorded as handled |
| A menu created by an earlier run exists but lost its assignment | That menu is assigned again; no new menu |
| A menu with the same name exists that the setup did not create | Nothing is created or assigned (notice: assign a menu by hand) |
| Otherwise | The menu is created with its items and assigned |

Records: option `buckzy_setup` (`menus` → location → menu ID) and term meta
`_buckzy_setup_location` on each created menu.

## 4. Footer widgets

| Widget area | Content |
|---|---|
| Footer: Legal text | Paragraph: "Buckzy Payments Inc. is a cross-border payments network and embedded finance platform, registered with FINTRAC (No. M18404307). Buckzy Payments Limited is authorized by the FCA in the UK (No. 925620)." |
| Footer: Award badges | Four Image widgets, one per badge (the Widgets screen and Customizer only edit the first block of a widget): `assets/img/global/footer-image-1.png` (169px), `-2.png` (164px), `-3.png` (164px), `-4.png` (155px), with the alt texts in `inc/setup-content.php` |
| Footer: Copyright bar | Paragraph: "© 2026 Buckzy Payments, Inc. All rights reserved." |

Text and alt texts are copied word for word from the approved development site.
The copyright year is fixed text; update it in Appearance → Widgets when needed.

Rules per area:

| Situation | What happens |
|---|---|
| This area was already handled by the setup (record exists) | Its content is not added again, even if the widget was later removed on purpose |
| The area has any widget other than WordPress's starter widgets | Nothing (notice: kept) |
| The area holds only WordPress's starter widgets (Search, Recent Posts, Recent Comments, Archives, Categories, exactly as WordPress installs them) | Those are moved to Inactive widgets (not deleted), then the content is added |
| The area is empty | The content is added as one block widget |

**WordPress starter widgets on theme switches.** When a site switches to
another theme and back, WordPress itself copies its starter widgets into the
theme's widget areas, where they would appear in the footer. On every
activation, if a footer area holds only WordPress's starter widgets plus,
at most, the widget this setup created, the starter widgets are moved back to
Inactive widgets (never deleted). An area that contains any other widget is
left exactly as it is.

Records: option `buckzy_setup` (`widgets` → area → widget ID, or `kept`).

## Duplicate protection

- Records per part (above): a part that has run is never run again.
- The Products steps after a theme update run only when they have not
  completed, at most once per theme version, and never re-run the other parts.
- Markers on the created page and menus: if a record is lost, the marker still
  stops a second page or menu.
- A one-minute lock (option `buckzy_setup_lock`) stops two simultaneous
  requests from both running the setup.
- Activating the theme again, or switching away and back, never creates
  duplicates.

## What the setup never does

- Edit, replace or delete an existing page, menu, menu item or widget
  (WordPress's own starter widgets are only moved to Inactive widgets). The one
  exception: in the header menu that this setup created, the "Products" item,
  while it still has no link, is linked to the Products page; and the
  "Industries" item, under the same conditions, to the Industry Solutions page;
  and the "About Us" item, under the same conditions, to the About Us page.
- Change Settings → Reading when a static homepage is set.
- Change the site title, tagline, permalinks, site icon, logo setting or any
  other site setting.
- Create pages other than Home, Products, Industry Solutions and About Us (no product
  or industry detail pages), demo
  content, links, dropdown items, legal text or other business content that
  the theme does not already contain.

## Works without setup

These come from the theme files and need no database setting:

- **Logo:** `assets/img/global/logo.svg` is shown when no logo is set in
  Customizer → Site Identity. A logo set there takes priority.
- **Typography:** DM Sans is bundled (`assets/fonts/`) and loaded by `theme.json`.
- **Colours and sizes:** `theme.json` and `assets/css/tokens.css`.
- **CSS and scripts:** loaded by `inc/enqueue.php`; homepage styles only on the
  front page, Product, Industry and About Us styles only with their page
  templates; the newsletter band styles on the About Us template and on any
  page or post that contains the band.
- **Patterns:** the files in `patterns/` (homepage, Product page, Industry
  Solutions and About Us sections, newsletter band) are registered by WordPress, in
  the "Buckzy sections" category of the block inserter.
- **Page templates:** "Product page", "Industry Solutions page" and "About Us
  page" are available in the page editor (Template).
- **Button styles:** "Buckzy primary", "Buckzy white" and "Buckzy outline" for
  the Button block.
- **Header language switcher:** lists the languages configured in WPML (current one highlighted) and links to the translated page; without WPML it shows the site language code (for example EN). Nothing to set up in the theme (D77).

## Still to do by hand

These have no source content yet, so the setup leaves them as they are:

| Item | Where | Open decision |
|---|---|---|
| URLs for the other 25 menu items (the header "Products" item is linked by the setup) | Appearance → Menus | D7 |
| URLs for the homepage buttons (Learn More, Schedule a Demo) | Edit page Home | D7 |
| URLs for the header dropdown items that have none (product features, Developers, Resources, Pricing tiers) | Appearance → Menus | D7, D34 |
| Languages shown in the switcher: add, remove or reorder them in WPML > Languages (and the missing-translation behaviour under Language switcher options) | WPML | D6, D77 |
| The five product detail pages (not built yet) | Pages | D3 |
| About Us images (placeholders until exported), Get Started URL, LinkedIn profile URLs | Edit page About Us | D7, D49 |
| Site title, tagline, site icon, permalinks | Settings | Site settings, not theme content |
| Copyright year when it changes | Appearance → Widgets | |

## Checking the result

- Settings → Reading: "A static page", Homepage = Home.
- Pages: exactly one page "Home", one page "Products" (Template: Product page) and
  one page "Industry Solutions" (slug `industries`, Template: Industry Solutions page)
  and one page "About Us" (slug `about-us`, Template: About Us page).
- Header: "Products", "Industries" and "About Us" open their pages; the other items have no link yet.
- Appearance → Menus → Manage Locations: all six locations have a menu.
- Appearance → Widgets: the three footer areas have content.
- Front page: header menu and buttons, the seven sections, the three footer
  columns, the LinkedIn icon, legal text, four badges and the copyright bar.

## Recovery

Each part can be run again on its own. In every case, finish by re-activating
the theme (switch to another theme and back); only missing parts are set up.

**Homepage was not created because a homepage or "Home" page existed.** This
is intended. Insert the seven patterns (block inserter → Patterns → Buckzy
sections, in the order above) into a page, publish it, and select it in
Settings → Reading.

**An error said a pattern was missing.** Make sure the theme folder is complete
(`patterns/` has all seven files), then re-activate. No record is saved after a
failure, so the homepage part runs again.

**Create the Home page again.** Delete the old page permanently (a trashed page
still blocks a new one by slug), delete option `buckzy_home_setup`, set
Settings → Reading back to "Your latest posts" if it pointed at the deleted
page, then re-activate.

**Products page was not created because a "Products" page existed.** This is
intended when that page does not use the Product page template. Either set its
Template to "Product page", insert the "Product page: overview" pattern (Patterns
→ Buckzy sections), publish it, and re-activate the theme (it is then reused and
linked); or rename or delete that page and re-activate (a new one is created).

**Create the Products page again.** Delete the old page permanently (a trashed
page still blocks a new one by slug), delete option `buckzy_product_setup`,
then re-activate. WordPress removes menu items that point at a deleted page, so
if the header "Products" item disappeared, add it back (Appearance → Menus,
custom link with no URL, label "Products", first position) before
re-activating so it is linked again.

**Create the Industry Solutions or About Us page again.** Same as for Products,
with option `buckzy_industry_setup` or `buckzy_about_setup` and the header
"Industries" or "About Us" item. A page the setup created and nobody edited can
also be regenerated this way after new image exports are added, so its
placeholders become Image blocks.

**Create one menu again.** Delete that menu in Appearance → Menus, then remove
its location from option `buckzy_setup` → `menus` (or delete the whole option
to re-check every menu and widget area), then re-activate. With WP-CLI:
`wp option delete buckzy_setup`.

**Fill one widget area again.** Empty the area in Appearance → Widgets, remove
the area from option `buckzy_setup` → `widgets` (or delete the whole option),
then re-activate.

**A notice said a menu with the same name already exists.** Either assign that
menu to the location in Appearance → Menus → Manage Locations, or rename it and
re-activate so the setup creates its own.

**Setup never ran (no notice after activation).** If the theme was activated
without an administrator present (for example by WP-CLI), it runs on the next
admin screen an administrator opens. Otherwise check that option
`buckzy_setup_lock` is not stuck (it expires after a minute) and re-activate.

**The site moved to a new domain.** Image URLs saved in the Home page and the
badge widget are absolute. Run a search-and-replace of the old site URL as for
any WordPress content (`wp search-replace https://old.example https://new.example`).

## Header dropdowns (added with theme 0.6.0)

A fresh install's header menu also gets the dropdown items from the client menu
document (`buckzy_setup_menu_children()` in `inc/setup-content.php`):

| Top-level item | Dropdown items | Links |
|---|---|---|
| Products (class `bz-mega`: wide panel) | Global Clearing & Settlement Network (Local Pay-out, Local Pay-in, SWIFT Wires); Embedded Banking (Multi-currency Accounts, FX & Treasury Management); Stablecoins (on/off-ramp services, Custodial services, Staking, Swaps); Card Issuing Solutions (Prepaid Debit, Secured Credit) | The four product titles open the Products page; the features have no link |
| Industries | The nine Industry Solutions sections | Each opens its section of the Industry Solutions page (`/industries/#banks` …) |
| Developers | Payment APIs, Embedded Banking APIs, Stablecoin API's | None yet (D7) |
| Resources | Company, Pricing (Startup, Enterprise, Custom), Buckzy in the News, Become a partner, Contact Sales | None yet (D7) |

Links are only made to pages the setup created or chose; otherwise the item is
an unlinked label. Sites whose header menu already exists are not changed:
add or edit dropdown items in Appearance → Menus (drag an item under another to
make it a child; add `bz-mega` under CSS Classes for a wide panel).
