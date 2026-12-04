# News page ("In the News") (built locally 2026-12-03)

Local only: not committed, uploaded or deployed. Source and content reference: https://buckzy.net/news/.
Design reference: the redesigned Blog listing (no Figma frame exists for News). Local URLs: http://localhost/buckzy/news/ (listing) and http://localhost/buckzy/news/item-name/ (each item).

## Source audit (https://buckzy.net/news/, checked 2026-12-03)
- 2 pages (`/news/`, `/news/page/2/`), numbered pagination, 20 + 7 = **27 items**. No load-more.
- Heading "In the news"; banner "Innovation, Insights and Ideas Worth Sharing" + a paragraph; intro "Catch up on the latest news ...".
- Per item the listing shows: image, title, link; items 9-27 also a truncated excerpt ("[Read more]"). **No dates, no categories** on the listing.
  All links are internal to buckzy.net.
- Each article page (27 fetched) shows: H1, publication date (`<time>`), featured image, article text (paragraphs, a few H3 headings,
  one bulleted and one numbered list, inline bold/italic/links). No other images, no author, no share links.
- Titles, excerpts, links, alt texts, dates, article headings and article text are in `inc/news-data.json` (verbatim, in source order).

## What was built
| Piece | File |
|---|---|
| Post type "News" (admin menu), meta box "Original article URL", query, card, pagination, one-time page + item import | `inc/news.php` |
| Page template "News page" (listing) | `templates/template-news.php` |
| Single item page | `single-buckzy_news.php` |
| News-only styles (loads after `blog.css`) | `assets/css/news.css` |
| Source data / bundled images (1200 x 600 JPEG, resized from the source files) | `inc/news-data.json`, `assets/img/news/` |
| WPML: post type translatable, URL field copied | `wpml-config.xml` |
| Require line | `functions.php` |

Reuse: the page gets body class `bz-blog-screen`, so `blog.css` styles the hero, grid, card, "Read More" and pagination
unchanged. `blog.css`, `home.php`, `listing.php` and the Blog helpers are untouched (the News pagination calls the Blog
helper and only swaps the aria label).

## Behaviour (listing)
- Hero: page title (H1) + page excerpt. Then the page content (editable heading + paragraph), the grid, pagination.
- Grid: 3 columns, 2 at 768-1023, 1 below 768 (same breakpoints as the Blog). 15 per page (5 rows of 3, 2 pages); `/news/page/N/`; a page past the end is a 404.
- Card: 2:1 image box (`object-fit: cover`), title, date, excerpt (when set), "Read More". Image, title and link open the
  item's own page. An item with no article text falls back to its original URL in a new tab; with neither, the card has no links.
  No fixed heights: text grows the card.
- Order: Page Attributes > Order (lowest first); new items have order 0 and so appear first.
- Image missing: the Blog's logo fallback panel.
- Editing: Dashboard > News (title, article text in the block editor, excerpt, featured image, date, order, optional article heading and original URL, trash/draft) and the "In the News" page.
- Import: runs once on the first admin load by an administrator (page "In the News", slug `news`, News page template, plus the
  27 items with images in the Media Library). It never edits an existing page or items, and is recorded in the options
  `buckzy_news_page` and `buckzy_news_seeded`. The page is not added to any menu.

## Behaviour (item page)
- URL `/news/item-name/` (the post type's rewrite slug is `news`; `/news/page/N/` is routed to the listing first so it never reads as an item).
  Rewrite rules are flushed once automatically (`buckzy_news_rewrite` option); no manual step needed.
- Layout = Blog article: H1, date, image (920 wide, 2:1, only when the item has a featured image), article text (Blog content
  styles), "Related News" (the next 3 items in list order, wrapping around), stats strip. Responsive rules are the Blog's
  (title 40 / 32 / 26 px, 3 / 2 / 1 related columns).
- H1 = the item's "Article heading" when set (items 2 and 4, whose article heading differs from the listing title), else the title.
- Article text was converted to editable blocks (paragraph, heading, list, separator). All 27 rendered texts were compared with the
  source article text (letters and digits only): 0 differences.
- Imported once by the same admin-only setup; items imported earlier were filled afterwards by a one-time backfill that only fills
  items whose text is still empty, so editor changes are never overwritten.
- Not added (not on the source): author, share links, categories, reading time, SEO fields (no extra SEO work).

## WPML
- `buckzy_news` is declared translatable in `wpml-config.xml` (WPML reads it from the theme); the original-URL field is copied.
- The listing query is a normal WP_Query, so WPML limits it to the current language; the page is translated like any page.
- Translations are manual. Nothing in the theme triggers automatic translation or uses credits.
- **Not tested with WPML**: the plugin is not installed in this local site. Only checked that the config file is well formed and that the code uses
  standard WordPress calls. Test on a site with WPML before relying on it.

## Responsive test (headless Chromium, local, pages 1 and 3)
Listing:

| Width | Columns | Overflow | Broken images | Image ratio | Text outside card | Pagination |
|---|---|---|---|---|---|---|
| 1440 | 3 | none | 0 | 2:1 | 0 | inside viewport |
| 1280 | 3 | none | 0 | 2:1 | 0 | inside viewport |
| 1024 | 3 | none | 0 | 2:1 | 0 | inside viewport |
| 768 | 2 | none | 0 | 2:1 | 0 | inside viewport |
| 375 | 1 | none | 0 | 2:1 | 0 | inside viewport |
| 360 | 1 | none | 0 | 2:1 | 0 | inside viewport |

Item pages (long article #9, short #11, no image #24, own heading #2) at the same six widths: no overflow, no broken images, no
text outside the viewport, title 40 / 40 / 32 / 32 / 26 / 26 px, "Related News" 3 / 3 / 3 / 2 / 1 / 1 columns, top image absent only for #24.
All 27 item URLs return 200 with one H1.

Also checked: `/news/page/4/` returns 404; `/blogs/` still returns 200. Screens were reviewed visually at 1440, 768 and 375.

## Open points
- The 2 missing images (items 24, 25) are 404 on the source site (listing and article pages); supply them if they should show.
- Three article headings differ from their listing titles (see content.md 4.15).
- Excerpts are the source's own truncated text.
- News vs Blogs and the menu target: see D80 and content.md 4.15.
- Local GD is disabled (see BLOG-IMPLEMENTATION.md section 5), so WordPress does not generate smaller sizes locally; the bundled
  images are pre-sized to 1200 px wide to keep pages light.
