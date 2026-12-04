# Core SEO compatibility report (2026-11-27, local site)

Scope: maintenance and compatibility of core and technical SEO in the Buckzy theme. No content, keyword, heading,
schema, metadata or layout changes were made for SEO, and no plugin was installed (see "Not in scope").

Environment inspected: local XAMPP site `http://localhost/buckzy`, WordPress 7.1.5, theme Buckzy 0.6.0.

## 1. Existing SEO configuration

| Item | Found |
|---|---|
| SEO plugin | None (no plugins active; only Akismet and Hello Dolly installed, both inactive) |
| WPML | Not installed (decision D6) |
| Titles | WordPress core (`title-tag` theme support): "Page – Site title"; homepage = site title |
| Meta descriptions | None configured anywhere (core has no description field). **Since 0.8.0:** theme SEO title and description per page, see docs/SEO-METADATA.md |
| Canonical | WordPress core `rel="canonical"` on singular pages |
| Robots meta | WordPress core (`wp_robots`) |
| robots.txt | WordPress core virtual robots.txt |
| XML sitemap | WordPress core sitemaps (`/wp-sitemap.xml`) |
| Structured data / Open Graph | None |
| "Discourage search engines" (Settings → Reading) | **On** on this local site (`blog_public = 0`) |
| Permalinks | `/index.php/%year%/%monthnum%/%day%/%postname%/` (PATHINFO style; no `.htaccess`, Apache `AllowOverride none`) |

The theme adds only `<meta name="viewport">` and calls `wp_head()`; it outputs no title, description, canonical,
robots, hreflang or schema of its own, so nothing duplicates WordPress core or a future SEO plugin.

## 2. What was already working

Checked on Home, Products and Industry Solutions, as rendered now and with indexing allowed (a temporary,
request-only switch; no database change).

- One `<title>`, one canonical, one robots meta per page; canonical points to the clean page URL
  (also for `?utm=` parameters and mixed-case URLs).
- With indexing allowed the robots meta is `max-image-preview:large` (indexable, followable). Search results get
  core's `noindex, follow`; unknown URLs return HTTP 404.
- Redirects: `/home/` → homepage, missing trailing slash → slash, `?page_id=` → page URL (all 301, core).
- robots.txt content: blocks only `/wp-admin/` (allows `admin-ajax.php`) and lists the sitemap.
- Sitemap content: Home, Products and Industry Solutions with their canonical URLs.
- HTML: `<html lang="en-US">`; landmarks `header`, `nav`, `main` (one), `footer`; exactly one H1 per page, no skipped
  heading levels (Home 1/7/17, Products 1/10/8, Industry Solutions 1/14/36 for H1/H2/H3).
- Images: every `<img>` has an `alt` attribute (decorative ones empty; logo and award badges described); editors
  set alt text in the Image block as usual.
- Responsive: viewport meta present; no horizontal overflow at 1440/1280/1024/900/375px.
- Internal links: theme links use `home_url()` and menus; items without a destination are output without `href`
  (not crawled, not broken).

## 3. What required correction (theme) and what was changed

| Issue | Change |
|---|---|
| Archives, blog index and search results showed every post in full, each with its own H1 and no link to the post | `index.php`: lists now have one H1 (the archive / search / blog title); each entry is a linked H2 with its excerpt; pagination links added. Single posts unchanged. |
| The 404 page had an empty `<main>` (no H1, no way back) | New `404.php`: H1 "Page not found", one sentence and a homepage link. Core still sends the 404 status. |

Home, Products and Industry Solutions HTML is byte-identical before and after these changes.
Backups: `C:\xampp1\buckzy-backups\backup-seo-2026-11-27\` (theme and database), kept outside the web root so they
cannot be downloaded. Never place backups or database dumps under `htdocs`.

## 4. Site configuration to fix before launch (not theme code; needs approval)

| # | Item | Why | Action |
|---|---|---|---|
| 1 | "Discourage search engines" is on | Adds `noindex, nofollow` to every page and disables the sitemap | Decided (D36): stays on for the local development site; turn off manually on production at launch (Settings → Reading). |
| 2 | PATHINFO permalinks (`/index.php/...`), no rewrite | URLs contain `index.php`; `/robots.txt` and `/wp-sitemap.xml` return 404 here (the robots.txt sitemap line points to a 404) | Use the production URL structure (D8), e.g. `/%postname%/` with mod_rewrite / `.htaccess`. Existing production URLs must be kept or redirected. |
| 3 | WordPress default and test content is published | Listed in the sitemap: "Hello world!" post, "Sample Page", "Stage 1 test (temporary)", Uncategorized category, author archive | Delete or unpublish before launch (content decision). |
| 4 | Local menus contain 27 `href="#"` links | Placeholder links (About Us, Blogs, Resources and footer items on this local site) | Replace with real URLs or leave the URL empty (unlinked) (D7). |
| 5 | Site title "Buckzy (local)" | Appears in every page title | Set the production site title in Settings → General. |

## 5. WPML (English default, Portuguese, Spanish, French)

WPML is not installed (D6), so language URLs, translated canonicals, hreflang, language sitemaps and per-language
indexing **could not be tested**. Theme readiness, checked:

- `<html lang>` comes from `language_attributes()`, so WPML sets it per language.
- `wp_head()` is present: WPML outputs `hreflang` and adjusts canonicals there; the theme outputs neither, so no duplicates.
- All theme strings use the `buckzy` text domain, loaded with `load_theme_textdomain()`; no hard-coded site URLs.
- Page content is core blocks (headings, paragraphs, images, buttons); WPML translates these, including image alt text.
- Industry section anchors (`#banks` …) are HTML anchors in the page content, so translated pages keep them.

Needs attention when WPML is installed:

- Menus are per language: the header and footer menus (including the custom links to `/industries/#…`) must be
  translated in WPML so each language links to its own pages.
- The header language switcher is dynamic (D77): it lists WPML's active languages and links to each translated URL
  (hreflang alone serves search engines).
- Portuguese variant (pt-PT or pt-BR) is still an open decision (D6); nothing was assumed.

Verification to run after WPML is configured, per language and page: URL format; `<html lang>`; one canonical pointing
to that language's URL; `hreflang` for en, pt, es, fr plus `x-default`; each language's URLs in the sitemap; no
`noindex`; no duplicate canonical across languages.

## 6. Not in scope (not done)

No content rewrites, keywords, heading changes for keywords, landing pages, FAQs, schema, Open Graph or other metadata,
SEO plugins, or layout changes. Core-generated tags (shortlink, RSD, oEmbed discovery, REST link) were left as they are.

## 7. Decisions on the SEO audit findings (2026-11-27)

Scope confirmed by the client: core SEO maintenance only. Additional on-page SEO and metadata optimization are out
of scope. Findings from SEO browser tools are handled as follows:

| Tool finding | Decision |
|---|---|
| `robots: noindex, nofollow` | Expected locally. "Discourage search engines" stays on for the local development site and is turned off manually on production at launch (D36). |
| H1 longer than 70 characters (homepage, 71) | **Resolved 2026-11-30:** "Super charge" joined to "Supercharge" on the Home page, now 70 characters (D40). Earlier decision: accepted. The homepage H1 stays exactly as approved in Figma; not shortened or rewritten for SEO (D40). The Home page text and the `buckzy/home-hero` pattern text currently differ; which one matches Figma is to be confirmed (see D40). |
| Missing meta description | Accepted at the time (D41, D42). **Superseded 2026-11-30 (D55):** titles and descriptions added for the main pages, see docs/SEO-METADATA.md. |
| (Any suggestion to add an SEO plugin) | No Yoast, Rank Math or other SEO plugin without separate approval (D43). |

The core SEO implementation described in sections 1-5 stays unchanged (D44).

## 8. Update 2026-11-30: SEO titles and meta descriptions

Added in theme 0.8.0 (D55-D57): one SEO title (through core `title-tag`) and one meta description per page, editable per
page, translatable with WPML, and switched off when an SEO plugin is active. Canonical, robots, robots.txt and sitemap behaviour
are unchanged (re-verified). Details, final texts and tests: docs/SEO-METADATA.md.
