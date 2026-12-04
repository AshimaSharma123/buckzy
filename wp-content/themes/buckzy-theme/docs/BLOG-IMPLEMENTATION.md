# Blog: listing and single post (theme 0.9.0, 2026-11-30)

Local build only. Source: Figma "Buckzy (Copy)" (file `J2navklBOM3YY6FjqbBgS6`) > Final > the two **Our Blogs** frames
(listing, and the article "Buckzy Raises USD$14.5 Million in Series A Financing"), 1440px wide.

**Measurement method.** The Figma connector still has no access to the file ("no edit access"), so every value comes from the
view-only render at 50% and 100% zoom, as for the earlier pages. Values in `assets/css/blog.css` are marked **ESTIMATE**
(about +/-4px). Font sizes were checked by measuring the Figma line widths against the real font in the browser.
There are no tablet or mobile frames (D5); smaller screens follow the existing responsive system (**PROPOSAL** in the CSS).

## 1. Figma inspection findings

### Listing frame ("Our Blogs", ~3,950px tall)

| # | Section | Figma y | Details (1440 frame) |
|---|---|---|---|
| 1 | Header | 0-89 | Global header, "Blogs" in the menu |
| 2 | Hero | 89-347 | #f3f6ff band, centred H "Our Blogs" (40px, navy), subtitle 2 lines (~16px grey, 26px lines, first line ~704px) |
| 3 | Featured post | 347-925 | Image 654 x 410 at x 72 (rounded ~6px); text column from x 776, vertically centred: filled pill "Featured Blog" (blue, white 11px), date (13px grey), title 2 lines (36px, 52px lines, navy), excerpt 3 lines (15px, 30px lines, grey), "Read More →" (15px navy semibold) |
| 4 | Divider | 925 | 1px line, container width |
| 5 | "Browse The Latest **Blogs**" | 1017-2617 | 40px heading ("Blogs" blue accent); 3 x 3 grid of cards 422px wide, 14px apart, rows 474px apart. Card: image 422 x 254, 2 outlined category pills (11px, blue text, light blue border), title 2 lines (20px, 30px lines), date (13px). Numbered pagination "‹ 1 2 3 … 10 ›" (32px squares, active navy) at y 2501 |
| 6 | CTA band | 2617-2990 | Global CTA "Ready to Expand your Global Reach?" + **Get Started** |
| 7 | Stats strip | ~3082 | Global strip 150+ / 50+ / 20+ |
| 8 | Footer | | Global footer |

### Article frame

| # | Section | Figma y | Details |
|---|---|---|---|
| 1 | Header | 0-89 | Global |
| 2 | Head | 169-419 | 920px column (x 260-1180): 2 outlined pills, title 2 lines (40px, 52px lines; first line ~746px), "December 1, 2022 - 2 min read" (13px grey), author row: round photo 40px, name (14px navy), role (13px grey); share icons right: Facebook, X, LinkedIn (36px navy squares) |
| 3 | Featured image | 457-915 | 920 x 458, rounded ~8px |
| 4 | Content | 963-1939 | Lead line 22px navy (44px lines), paragraphs 15px grey (29px lines, 20px apart), bold phrases navy, quoted paragraph (no special styling) |
| 5 | "Related **Blogs**" | 2037-2695 | Divider, 40px heading, 3 cards (same card as the listing) |
| 6 | Stats strip | 2695 | Global strip |
| 7 | Footer | | Global |

**Not in the designs (so not built):** newsletter band (neither frame has it; the About Us band is unchanged), sidebar,
previous/next article links, comments, search, author archive design, tag display, Load More (the listing uses numbered
pagination).

## 2. Blog listing

- **Template:** `home.php` (WordPress's template for the Posts page) + `template-parts/blog/listing.php`.
  `archive.php` uses the same part for category, tag, author and date archives (no featured post).
- **Posts page:** "Our Blogs" (`/blogs/`), created by `inc/blog-setup.php` and set in Settings → Reading → Posts page.
  Its **title** is the H1, its **excerpt** the subtitle, and its **content** (CTA band + stats strip blocks) is shown after
  the listing, so all of it is edited on that page in the block editor. (Excerpts were enabled for pages for this.)
- **Featured post:** the newest published *sticky* post ("Stick to the top of the blog"), otherwise the newest post.
  Shown on page 1 only and never repeated in the grid.
- **Grid:** 9 posts per page (3 x 3), newest first; each card links to its post (image and title), pills link to the
  category archives. The default "Uncategorized" category is not shown as a pill; at most 2 pills.
- **Pagination:** numbered (`/blogs/page/2/`, `/page/3/`, …): page 1 = featured post + 9 posts, every later page the next 9.
  Numbers as in Figma: two pages either side of the current one, first and last always shown (page 1 of 10: "‹ 1 2 3 … 10 ›").
  Previous/next disabled on the first/last page; hidden when everything fits on one page; pages past the end return 404.
  Tested with 84 posts (10 pages), test posts removed afterwards.
- **Empty state:** "No blog posts have been published yet. Please check back soon." With only one post, it is shown as the
  featured post and the empty grid section is hidden.
- Everything is queried live: publishing, editing, unpublishing, scheduling or deleting a post updates the listing.

## 3. Single post

- **Template:** `single.php` (posts only; other post types fall back to `index.php`).
- Pills (categories), title (the only H1), date + reading time (200 words a minute, rounded), author, share links, featured image,
  content, "Related Blogs", stats strip.
- **Author:** a post can be credited to a Team Member in the **Show as author** box (post sidebar): that member's name,
  role and photo are shown, with no user account needed. Otherwise the WordPress author name. Photo and role: Users → Profile → "Blog author details": **Job title**, and optionally
  **Team member** (uses that Team Member's photo, and role when Job title is empty). Otherwise the WordPress avatar.
- **Share links:** plain share URLs (Facebook, X, LinkedIn), open in a new tab; no third-party scripts.
- **Related Blogs:** 3 posts from the same categories, topped up with the newest posts; never the post itself.
- **Missing featured image:** on the post page the top image area is left out (the text follows the author row), so the
  only images are the ones placed in the content. On the listing (featured block, cards, related posts) a light panel with
  the Buckzy logo keeps the grid even. PROPOSAL (not in Figma).
- **Top image = Featured image only.** Images added to the content appear where they are placed; they never fill the top slot.
- **Content:** any core block. Figma styles the lead heading (H2: 22px navy), paragraphs, bold and links; lists, quotes,
  pull quotes, H3-H6, images with captions, tables, code, separators and left/right alignment have matching PROPOSAL styles.

## 4. Backend blog management

Native WordPress **Posts** (no custom post type, no custom dashboard): add, edit, delete/trash, drafts, publish/unpublish,
schedule, categories, tags, featured image, title, slug, excerpt, block editor, preview, revisions, user roles and
capabilities all work as standard. Tested through WordPress's own post functions (see 7).

Optional admin extras: page excerpt (Posts page subtitle); profile fields Job title / Team member (author box).

## 5. Images

- Featured images come from the Media Library. Registered crops (1x and 2x, so the browser picks via `srcset`):
  card 422 x 254 / 844 x 508, featured 654 x 410 / 1308 x 820, article 920 x 458 / 1840 x 916. The boxes keep the Figma
  ratio with `aspect-ratio` + `object-fit: cover`, so any image shape fits without distortion or layout shift.
- Lazy loading: grid images below the first row and related posts are lazy; the featured image (listing and article) is
  eager with `fetchpriority="high"`. Inline images get WordPress's own `srcset`/lazy loading.
- `inc/images.php` (theme image WebP swap) is untouched; it only affects theme files, not uploads.
- **Local environment note:** the local XAMPP `php.ini` has `;extension=gd` (GD disabled) and no Imagick, so this local
  site cannot generate image sizes (uploads are served at full size). The sizes were verified by generating them with GD
  loaded for one command. Enable GD locally (uncomment `extension=gd`, restart Apache) and run "Regenerate thumbnails" for
  existing uploads; the client server should be checked for GD or Imagick (Tools → Site Health → Info → Media handling).

### Asset checklist

| Asset | Status |
|---|---|
| Blog featured images | Content: uploaded per post by editors (the Figma article images are example content, not theme assets) |
| Author photo | Content: Team Member photo or WordPress avatar |
| Share icons Facebook / X | Inline SVG glyphs in `blog.css` (standard brand marks, white on navy). Replace with Figma exports if supplied |
| LinkedIn icon | Existing `icons/linkedin.svg` |
| Featured image fallback | Existing `global/logo.svg` |
| Chevrons (pagination), arrow (Read More) | CSS / text, no files |
| `assets/img/blog/` | Not needed: the design has no theme-level blog artwork |

## 6. Responsive (PROPOSAL, D5)

| Width | Listing | Article |
|---|---|---|
| ≥1280 | As Figma: grid 3 columns (422px at 1440), featured side by side | 920px column |
| 1024-1279 | Grid 3 columns, titles 32px | Column 920 / full width, title 32px |
| 768-1023 | Grid 2 columns, featured stacked (image above text), headings 32px | Full width with gutter |
| <768 | Grid 1 column, headings 28px, titles 26px | Title 26px, byline wraps, aligned images unfloated |

Tested at 1440, 1280, 1024, 768, 375 and 360 (listing, category archive, post): no horizontal overflow, no broken images.

## 7. Verification (local, 2026-11-30)

- 12 temporary test posts (with and without images, 3 test categories, all block types) and a lifecycle test, all removed
  afterwards (posts, uploads and categories; 0 left).
- Lifecycle as a visitor over HTTP: draft not listed and 404; published → listed, own URL 200, featured; title/slug edit →
  new title shown, old URL redirects (core); unpublished → not listed; scheduled → not listed, 404; trashed → not listed,
  404; deleted permanently.
- Listing vs Figma at 1440: hero 259px (258), featured image y 432 (431) 654 x 410, cards 422 x 401 with rows 473px apart
  (474), headings within ~1%. Article: pills y 169, author row y 375 (379), image 920 x 458 at y 453 (457).
- SEO: one `<title>`, one description, one canonical, one H1 on `/blogs/`, `/blogs/page/2/` and posts (see SEO below).
- Regression: Home, Products, Industries, About Us: same stylesheets as before (no `blog.css`), no `bz-blog` markup, same
  title/description/canonical counts; PHP debug log clean since the change; no console errors on the blog pages.
- Rewrite rules on this local site still had an old `index.php/` prefix for category URLs (category archives returned 404).
  They were refreshed (same as Settings → Permalinks → Save, without touching `.htaccess`); all URLs are clean now.
- Not done: editing in the block editor while logged in (the test browser is not signed in; no credentials were entered),
  WPML tests (not installed), PHPCS/stylelint (not installed).

## SEO

- `/blogs/`: SEO title "Our Blogs | Buckzy Insights and Industry Updates", description from the Figma subtitle (filled into
  the Posts page's "SEO title and description" box by the setup; editable there). Paginated pages reuse them.
- Posts: SEO box values, otherwise core title and the post excerpt (≤155 characters) as description.
- Canonical: core on posts; the theme adds one for the Posts page (self-referencing per page; core prints none there).
  Skipped when an SEO plugin is active.
- Drafts, private, scheduled and trashed posts are not public (core). `noindex` is from "Discourage search engines" on this
  local site only (D36).
- Permalinks: `/%year%/%monthnum%/%day%/%postname%/` (site setting, unchanged), no `index.php`.
- Alt text: article image uses the Media Library alt, else the post title; card images use the Media Library alt or empty
  (the linked title follows).

## WPML

Not installed on this site (plugins: Akismet, Hello Dolly). Prepared: all strings in the `buckzy` text domain; queries use
WordPress's normal filters (WPML's language filter applies to the listing, featured and related posts); links use
`get_permalink()` / `get_category_link()` / `paginate_links()`, so translated posts keep their own slugs; the Posts page
can be translated (WPML maps translated Posts pages); SEO fields are already "translate" in `wpml-config.xml`.
Remaining after installing WPML: add the languages (EN default, PT, ES, FR), translate the Posts page and set it as the
Posts page per language, translate categories, and build the language switcher dropdown (the header indicator is still
display-only, D12).

## Files

New: `home.php`, `archive.php`, `single.php`, `template-parts/blog/listing.php`, `inc/blog.php`, `inc/blog-setup.php`,
`assets/css/blog.css`, `docs/BLOG-IMPLEMENTATION.md`.
Changed: `functions.php`, `inc/seo.php`, `inc/seo-setup.php`, `inc/setup-content.php`, `inc/theme-setup.php`, `style.css`
(0.9.0), docs (DECISIONS, THEME-SETUP, SEO-METADATA).

## Content added: Figma article (2026-11-30)

Post **"Buckzy Raises USD$14.5 Million in Series A Financing"** (ID 2100, `/2022/12/01/buckzy-raises-usd14-5-million-in-series-a-financing/`):

- Text copied word for word from the Figma article, with Figma's bold phrases; the lead line is an H2. Figma wording kept as
  designed (to confirm): "Banking-as-aService", "crossborder", the missing opening quote before "The cross-border payments
  market…", no full stop after "Uruguay". The Figma date line carried a stray link to an unrelated klarna.com page; it was
  not copied.
- Date December 1, 2022; categories **CrossBorderPayments** and **Fintech** (created); excerpt = the Figma featured excerpt;
  **sticky**, so it is the listing's "Featured Blog" as in Figma; shown author **Carlos Garcia** (Team Member, Chief Operating
  Officer) through "Show as author"; "2 min read" as in Figma.
- **Featured image: not added.** The Figma image ("Buckzy secures Series A funding to continue its global expansion" over
  coins and a city) cannot be exported from the view-only file, so the post shows the logo fallback. Upload the export in
  Posts → edit → Featured image (at least 1840 x 916 for a sharp 2x; it is cropped to 920 x 458 / 654 x 410 / 422 x 254).
- The other eight listing cards and the related posts in Figma are example content and were not added.
- Featured block text now limited to ~530px, so the title and excerpt wrap as in Figma (title line 1: 520px vs 524px).

