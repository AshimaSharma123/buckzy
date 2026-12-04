# SEO titles and meta descriptions (theme 0.8.0, 2026-11-30)

Scope: standard meta titles and meta descriptions only. No schema, Open Graph, content, heading, URL or design
changes, and no plugin. This supersedes decisions D41 and D42 (see docs/DECISIONS.md, D55).

## Final metadata

Written only from wording already on each page (no new services or claims). Lengths in characters.

| Page | SEO title | Len | Meta description | Len |
|---|---|---|---|---|
| Home (`/`, page 25) | Buckzy \| Global Banking, Payments & Digital Assets | 50 | Enterprise-grade banking and faster payments from Buckzy: named accounts, 150+ payout corridors, 50+ collection markets and digital assets via API or portal. | 157 |
| Products (`/products/`, page 53) | Buckzy Products: Global Clearing, Embedded Banking & FX | 55 | Explore Buckzy's global clearing and settlement network, embedded banking, stablecoins and digital assets, FX and treasury services and card issuing platform. | 158 |
| Industry Solutions (`/industries/`, page 472) | Industry Solutions: Financial Infrastructure \| Buckzy | 53 | Buckzy's white-label financial infrastructure for banks, marketplaces, fintechs, crypto platforms, corporates, remittances, global trade and student payments. | 158 |
| About Us (`/about-us/`, page 2049) | About Buckzy \| Real-Time Payments & Embedded Finance | 52 | Founded in 2019, Buckzy is a regulated financial services institution for real-time cross-border payments, embedded finance and digital asset infrastructure. | 157 |
| Blog listing (`/blogs/`, Posts page 2079, theme 0.9.0) | Our Blogs \| Buckzy Insights and Industry Updates | 48 | Stay informed with expert insights, industry updates, and perspectives on the evolving world of payments from Buckzy. | 115 |
| Contact Us (`/contact-us/`, page 2204, theme 0.10.0) | Contact Buckzy \| Sales, Support and Partnerships | 48 | Have a question, need support, or interested in partnering with Buckzy? Send us a message or email customersupport@buckzy.net. We'd love to hear from you. | 156 |
| Contact Sales (`/contact-sales/`, page 2213, theme 0.11.0) | Contact Buckzy Sales \| Let's Build Something Great | 50 | Talk to the Buckzy team about your company, payment volume and the currencies you want to explore. Share your details and we'll make our chat productive. | 152 |
| Global Accounts (`/global-accounts/`, page 2226) | Global Named and Virtual Accounts \| Buckzy | 42 | Named accounts for non-resident regulated entities, corporates and individuals, supporting first and third-party payments in 20+ supported currencies. | 150 |
| Stablecoins & Digital Assets (`/stablecoins-digital-assets/`, page 2227) | Stablecoins & Digital Assets Infrastructure \| Buckzy | 52 | Enterprise-grade integrated banking, payments and digital asset wallet infrastructure with high security, scalability and reliability for banks and fintechs. | 157 |

Sources on the pages: Home hero ("Enterprise grade banking and faster payments", "Global Banking, Payments & Digital Assets
Infrastructure"), stats (150+ Payout Corridors, 50+ Collections Markets), "API or Portal"; Products section titles; Industry hero
("white-label financial infrastructure") and the industry list; About Us hero, "FOUNDED IN 2019" and "regulated financial
services institution" (Licensed section).

## Other published pages (local site)

| Page | Metadata? |
|---|---|
| Stage 1 test (temporary), Sample Page, "Hello world!" post | No. Test/default content to remove before launch (D38). They keep core output: "Title – Site title", no description. |
| Privacy Policy | Draft, not public. Add a title and description in its SEO box if it is published. |
| Future Blogs page and posts | The same box is available on pages and posts; fill it when they are created. |

## How it works

| Part | Implementation |
|---|---|
| Storage | Post meta `_buckzy_seo_title` and `_buckzy_seo_description` on pages and posts (registered with `register_post_meta`, REST-enabled, only users who can edit the post may change them). |
| Editing | Page/post edit screen → box "SEO title and description" (below the content in the block editor), with recommended lengths and the current character count. Emptying a field removes it. No code change needed for text updates. |
| Title | Core keeps `title-tag` support and prints the only `<title>`. The theme supplies the text through `pre_get_document_title` (priority 20), escaped as core does. If the field is empty, core's "Page – Site title" applies. If an earlier filter already returned a title, it is left alone. |
| Description | One `<meta name="description">` in `wp_head` (priority 1), only on a single page or post whose field is filled. |
| SEO plugins | If Yoast SEO, Rank Math, All in One SEO, SEOPress, The SEO Framework, Squirrly SEO or Slim SEO is active, the theme outputs no title text and no description and hides its box; the plugin is in charge. The stored values stay in the database (they can be copied into the plugin). Filter `buckzy_seo_enabled` switches the feature off for any other tool. |
| WPML | `wpml-config.xml` (theme root) marks both fields as **translate**: each language version (English, Portuguese, Spanish, French) gets its own title and description, translated in the WPML translation editor. The default texts are also translatable strings (`buckzy` text domain). `<html lang>`, canonicals and hreflang stay with core/WPML. |
| Defaults | `inc/seo-setup.php` writes the table above into the four pages, **only into empty fields**, once: on theme activation (with the other setup parts) and once after updating to 0.8.0 (next admin screen). Pages are identified by Settings → Reading (Home) and the Products, Industry and About Us setup records, never by title. Record: option `buckzy_seo_setup`. Texts: `buckzy_setup_seo_defaults()` in `inc/setup-content.php`. |
| Not touched | Canonical, robots meta, robots.txt, XML sitemap, Open Graph, schema, page content, headings, URLs. |

Files: `inc/seo.php`, `inc/seo-setup.php`, `wpml-config.xml` (new); `inc/setup-content.php`, `inc/theme-setup.php`,
`functions.php`, `style.css` (0.8.0) (changed).

## Editing a title or description

Pages → edit the page → "SEO title and description" → change the text → Update. Titles include "Buckzy" because the field is
the full title (the site title is not appended). Aim for 50-60 characters (titles) and 140-160 (descriptions).

With WPML: edit the translation of the page (WPML translation editor) to change the Portuguese, Spanish or French values; the
English values are not copied over a translation that already has its own.

## Verification (local, 2026-11-30)

- Home, Products, Industry Solutions, About Us: exactly one `<title>` with the value above and exactly one meta description;
  one canonical and one robots meta each.
- Everything else in `<head>` and the whole `<body>` byte-identical to the output before the change (asset version strings
  ignored); pages without values (Stage 1 test, Hello world) unchanged: core title, no description.
- Canonical, robots meta (`noindex, nofollow` locally by D36; `max-image-preview:large` with indexing allowed), robots.txt
  and sitemap URL list (checked with indexing allowed for one request only) are WordPress core output, unchanged by the theme.
- Defaults: all four pages filled once; a second run changed nothing; a value set by an editor was kept; page content,
  title and modified date unchanged.
- Box: renders both fields; saves cleaned plain text; empty field deleted; bad nonce and logged-out requests ignored.
  REST: admin can update the meta (200), logged-out cannot (401).
- SEO plugin present (simulated with `WPSEO_VERSION`): no title text and no description from the theme.
- `wpml-config.xml` is well-formed. WPML itself is not installed (D6), so translated output could not be tested.
- PHP lint: no errors. No theme notices in the debug log.
- Not tested: the box inside the signed-in block editor (the test browser is not signed in; no credentials were entered).

Note from testing: a REST update test moved the Products page's "last modified" date; it was restored to its previous value
(2026-11-27 07:47:18, from the 2026-11-27 backup and the latest revision).

## After WPML is installed

1. WPML → Settings → Custom Fields Translation: `_buckzy_seo_title` and `_buckzy_seo_description` show as "Translate"
   (from `wpml-config.xml`); keep that setting.
2. Translate each page's title and description with the page (PT, ES, FR).
3. Check per language: one `<title>`, one description, in that language.

## Blog (theme 0.9.0)

The blog listing (Posts page) uses the Posts page's own SEO box on every page of the listing; blog posts without a description use their excerpt (≤155 characters). The theme prints a canonical on the Posts page (core prints none there). Details: docs/BLOG-IMPLEMENTATION.md.
