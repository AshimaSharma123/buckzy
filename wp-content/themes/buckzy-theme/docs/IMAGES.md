# Images: delivery and optimization (2026-11-27)

Applies to Home, Products and Industry Solutions (and the footer award badges). The original exports in
`assets/img/` are unchanged, and page content, patterns and the block editor still reference them.

## What happens on the front end

`inc/images.php` rewrites each `<img>` that points at a theme image, just before WordPress's own image handling:

1. **Optimized copy.** If `assets/img/optimized/` has a copy, it is served instead of the original
   (WebP, at most 2x the size shown at 1440px).
2. **width / height.** Added from the manifest (1440px display width, the image's own proportions), unless the tag
   already has them. The browser reserves the space before the image loads, so nothing jumps; CSS still sets the
   shown size (`img { max-width: 100%; height: auto }`).
3. **Lazy loading.** With width/height present, WordPress core adds `loading="lazy"` to images below the first
   screen and keeps the first ones eager (the first large one gets `fetchpriority="high"`).

Images that are not in the manifest (for example a new image an editor uploads to the Media Library) are left as they
are; WordPress handles Media Library images itself.

## Result (measured locally)

| | Before | After |
|---|---|---|
| Image files on the three pages | 19.3 MB (PNG) | 2.1 MB (27 WebP copies + small originals) |
| `<img>` with width/height | 4 of 107 | 107 of 107 |
| Lazy-loaded | 0 | 89 (Home 21, Products 15, Industry 53) |

- Layout unchanged: every image box within 0.1px and identical page heights at 1440, 1024 and 375px; no overflow,
  no broken images; `<head>` (titles, canonicals, robots) unchanged.
- Quality: copies shown at their own size are lossless WebP (or quality 95); downscaled copies are quality 88. Lowest
  measured PSNR against the original 40.3 dB (visually identical), median lossless.
- Kept as originals: `industries/whyBuckzy-map.png` (WebP was not smaller) and images under 20 KB (icons, badges'
  2x icons are already small).

## Regenerating after an export changes

1. Replace the original in `assets/img/` (same name).
2. If its displayed size changed, update its entry in `DISPLAY` in `tools/optimize-images.py`
   (size at 1440px, as measured in the browser). New images must be added there, or they stay unoptimized.
3. From the theme folder: `python tools/optimize-images.py .` (Python 3 with Pillow). It rewrites
   `assets/img/optimized/` and `manifest.json`.
4. Check the page in the browser. `tools/` is not loaded by WordPress.

## Not done (needs new exports from Figma)

These are exported at 1x (the size shown), so they look soft on high-density screens. 2x exports would fix it:

- Home: product tiles (Global Clearing, Embedded Banking, FX & Treasury, Card Issuing), hero hexagon graphic,
  payments world map, the two feature images, the blue background map, the nine industry icons.
- Products: payout world map; the four Embedded Banking row icons (21-25px in a 26px box).
- CSS background `home/hero-background.png` (0.42 MB) is not covered by this filter (CSS, not an `<img>`); it already
  switches to a 2x file when one exists (inc/enqueue.php).

## About Us page (2026-11-30)
Exports in `assets/img/about-us/` are listed in `tools/optimize-images.py`. The Vision, Mission
and four portrait photos are served as WebP (9.4 MB of PNG to 0.45 MB); icons and flags keep their PNG. Re-running the script left every existing copy
byte-identical. The Join Buckzy cards reuse `product/frontier-icon1-4.png` (already in the manifest).

## Originals shrunk in place (2026-12-01, agreed in chat with the project team)

To save disk space, 17 originals that already had an optimized WebP copy were resized to 2x their 1440px display
size (same file names, still PNG): `about-us/` our-vision, our-mission and the 4 leadership photos; `industries/`
borders-img, bridge-img, buckzy, global-workforce, infra-img, payin-payout, real-time-remit, student-land, treasury;
`product/` FX-right-img, embedded-section-rightimg. `assets/img` went from 31 MB to 18 MB. The full-size files are
backed up in `C:/xampp1/buckzy-backups/img-originals-20261201/` (same sub-paths).

- The optimized copies and `manifest.json` were not regenerated and are unchanged.
- If `tools/optimize-images.py` is run again, these 17 files are now at their 2x size, so the script makes lossless
  copies and may keep the PNG (when the WebP is not 15% smaller). Restore the backups first if you need the
  previous WebP copies to be regenerated exactly.
- New Figma exports should still be added at full size; shrink them only after their optimized copy exists.

## Product detail pages: images to be exported and uploaded by the team (2026-12-01)
Global Accounts, Stablecoins & Digital Assets, FX & Treasury Services and Card Issuing Solutions show labelled
placeholders (as when they were built). Figma exports made during the build were removed on the team's request
(backup: `C:/xampp1/buckzy-backups/figma-exports-removed-20261201-160833/`); their manifest entries and
`tools/optimize-images.py` entries were removed too, and `NATIVE` in that script is empty.

The file names each placeholder expects are listed in the page's implementation doc and in the placeholder text.
After uploading into `assets/img/<page folder>/`:
1. New pages pick the files up through the patterns. On the existing pages (2226, 2227, 2232, 2233) replace each
   placeholder with an Image block in the editor (Global Accounts card icons, flags and coins are inside Custom HTML
   blocks: regenerate that page's content or edit the HTML).
2. Add each raster file to `DISPLAY` in `tools/optimize-images.py` (size at 1440) and re-run it; large screenshots
   can be added to `NATIVE` to keep them at full resolution.

## Clearing and Settlement page (2026-12-01)
The team's exports in `assets/img/clearing-settlement/` (10 files) are used on the page and listed in `DISPLAY`;
the 6 large ones are in `NATIVE` (lossless WebP at full resolution: 4.1 MB of PNG -> 2.4 MB), the 4 small ones keep
their PNG. Only these 10 entries were added to `manifest.json` (106 -> 116). Details: `PRODUCT-DETAIL-IMPLEMENTATION.md`.
