# Deployment: keeping the development site in step with local

Local (`http://localhost/buckzy/`) is the source of truth. The development site
(`https://development.brstdev.com/buckzy/`) is a separate WordPress install with **its own database**. A release has two
independent parts, and most "works locally, not on dev" problems come from doing only the first:

| Part | What it contains | How it reaches dev |
|---|---|---|
| **1. Theme files** | PHP, templates, patterns (the *starting* layouts), CSS, JS, theme images and `assets/img/optimized/`, docs | Upload the theme folder (zip). Overwrites theme files only. |
| **2. WordPress content and settings** | Page content (blocks), posts, Team Members, Media Library uploads, menus, widgets, Settings (Reading, Permalinks, Contact form recipients, SEO fields) | Never travels with a theme upload. Created by the one-time setup (new items only) or migrated by hand/tool (changes to existing items). |

**Why:** a pattern is copied into a page when the page is created. Editing the pattern later does not change pages that
already exist, on any site. Example (2026-11-30): the homepage card links were added locally, but dev's homepage (page 16)
was created earlier, so dev kept the old content even after the theme upload.

## What the theme does by itself after an upload

On the first admin screen an administrator opens after uploading a new theme version, the setup parts in `inc/*-setup.php`
run **once** (see `docs/THEME-SETUP.md`). They only **create what is missing** and never overwrite:

- Creates a page (Products, Industry Solutions, About Us, Our Blogs + Posts page, Contact Us, Contact Sales) only if no page
  with that title/slug exists. An existing page is reused only if it already uses the right template, otherwise reported.
- Fills SEO title/description only into **empty** fields.
- Links a menu item only in menus the theme created, and only if the item has no link yet. Hand-made menus are untouched.
- Seeds Team Members only if none exist.

So a theme upload can **add** pages and fields but will never silently replace edited content. The flip side: **changes to
an existing page must be migrated deliberately** (below).

## Classify every change before releasing

| Change made locally | Needs theme upload | Needs content migration |
|---|---|---|
| CSS, JS, PHP, templates, block styles, dynamic blocks (team, newsletter, contact form, blog templates) | yes | no |
| New page that the setup creates | yes | no (setup creates it) |
| New/changed **pattern** for a page that already exists on dev | yes | **yes**: the page content |
| Text, links, images or blocks edited in an existing page | no | **yes** |
| New theme image or optimized copy | yes | no |
| Media Library upload (featured images, team photos) | no | **yes** (upload on dev) |
| Posts (blogs), categories, Team Members, Subscribers | no | **yes** (WordPress Tools → Export/Import, or recreate) |
| Menus, widgets | no | **yes** (by hand: menus are site-specific) |
| Settings (Reading → Posts page, Permalinks, Contact form recipients, Site title) | no | **yes** (by hand) |
| Server config (`.htaccess`, PHP extensions such as GD) | no | server admin |

## Release checklist

**Before (local)**
1. Bump `Version:` in `style.css` (the setup parts and cache-busting use it; asset URLs also use file times).
2. List the content changes for this release with page IDs (see "Classify"). Note which existing pages changed.
3. For each changed page, export its content for dev:
   `C:\xampp1\php\php.exe deploy\export-page.php <page-id|slug|front> https://development.brstdev.com/buckzy/ --index-php`
   (writes `deploy/out/<slug>.html`, rewrites every local address, reports any leftover `localhost` and the dev pages it
   links to). Drop `--index-php` once dev has working pretty permalinks.
4. Zip the theme folder `wp-content/themes/buckzy-theme` (exclude `.git`, `tools/` is optional).

**On dev**
5. **Back up** first: a database backup, or at minimum copy each page you will replace (Page → ⋮ → Code editor → copy, or
   rely on Revisions). Never replace a page without a backup and the client's approval.
6. Upload the theme zip (Appearance → Themes → Add New → Upload, "Replace current with uploaded").
7. Open any admin screen once and read the setup notice (pages created, menus linked or left alone).
8. Apply each exported page: edit the page → ⋮ → **Code editor** → replace all → **Update**.
9. Media: upload any new featured images/photos and set them on the posts/members.
10. Settings that differ: Reading (front page, Posts page), Permalinks, Settings → Contact form, menus.

**After (verify on dev)**
11. Pages to check: Home, Products, Industries, About Us, Blogs (+ one post), Contact Us, Contact Sales:
    HTTP 200, links go to the right dev pages and anchors, images load, hover + pointer on cards/buttons, sliders, forms
    (one test message, then delete it), 1440 / 768 / 375 widths, no console errors.
12. Record the release (version, date, pages migrated) in `docs/DECISIONS.md` or a release note.

## Known dev-server differences (2026-12-01)

- **Pretty permalinks do not work on dev** (`/buckzy/products/` is 404, `/buckzy/index.php/products/` works): Apache
  `mod_rewrite`/`AllowOverride` or the `/buckzy/.htaccess` rewrite block is missing on the server. Fix on the server, then
  Settings → Permalinks → Save. Until then exports use `--index-php`.
- Posts (blogs) and their categories/images exist only locally; migrate with Tools → Export (Posts) / Import.
- Email delivery and recipients (Settings → Contact form) are per site.
