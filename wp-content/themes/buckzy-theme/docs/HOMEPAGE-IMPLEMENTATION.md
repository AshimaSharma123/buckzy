# Homepage implementation (Stage 2, v0.3.0)

Local build only. Source: Figma "Buckzy (Copy)" > Final > Home Page (1020:425). The Figma tool-call limit was still active, so
geometry comes from the cached Figma layer data and renders. Original images are not yet available: every image is a labelled placeholder.

## What was built

| Pattern (slug) | Section | Figma y-range |
|---|---|---|
| `buckzy/home-hero` | Hero | 89-653 |
| `buckzy/home-payments-network` | Tinted band start: heading + Global Payments Network card | 654-1482 |
| `buckzy/home-product-tiles` | Five product tiles (tinted band end) | 1502-2369 |
| `buckzy/home-api-portal` | "One platform. Your choice: API or Portal." + 2 feature cards | 2369-3108 |
| `buckzy/home-industries` | Dark industries band, 9 items, Corporates highlighted | 3108-4001 |
| `buckzy/cta-band`, `buckzy/stats-strip` | Existing Stage 1 patterns, unchanged | 4086 / 4544 |

Files: `patterns/home-*.php` (5), `assets/css/home.css`, `inc/enqueue.php` (front-page-only enqueue), `inc/setup.php` (home.css added to editor styles),
`style.css` / `functions.php` (version 0.3.0 so WordPress re-reads the patterns). Header, footer, `components.css` and the CTA/stats patterns are untouched.

The local page "Home" (set as static front page) was created from the patterns with `tools/make-home.php` (dev-only, not in the theme).
In production, insert the patterns in this order: hero, payments-network, product-tiles, api-portal, industries, cta-band, stats-strip.

## Image placeholders and the assets that replace them

To replace a placeholder: select the group `bz-slot`, delete the "PLACEHOLDER" paragraph, add an **Image** block inside the same group. No CSS change is needed.
The slot keeps its Figma size; the image is fitted with `object-fit: contain`. Export at 2x for PNG so it stays sharp.

| Slot class | Section | Replace with (Figma layer) | Size |
|---|---|---|---|
| `bz-slot--hero-hex` | Hero | Hex graphic group (1020:626) | 463x474 |
| *(CSS gradient on `.bz-hero`)* | Hero background | `image 8` (1020:623), `Untitled design (7) 1` (1020:625), mask (1020:621). Not a slot: the gradient is a stand-in, replace with a background image on the Group block. | 1440x564 |
| `bz-slot--net-icon-1..4` | Payments network rows | Row icons (inside 1415:445 / 453 / 461 / 1612:2370) | ~35x35 (ESTIMATE) |
| `bz-slot--net-map` | Payments network | `image 178797943` (1463:7843) | 738x442 |
| `bz-slot--tile-clearing` | Tile | `image 178797941` (1440:7795) | 312x312 |
| `bz-slot--tile-embedded` | Tile | `Gemini_Generated_Image…` (1563:897) | 294x288 |
| `bz-slot--tile-stable` | Tile | Group (1832:1401) | 307x250 |
| `bz-slot--tile-fx` | Tile | `image 178797994` (1923:777) | 274x242 |
| `bz-slot--tile-card` | Tile | Group (1415:305) | 294x261 |
| `bz-slot--feature-api` / `--feature-portal` | Feature cards | `image 178797986` (1876:241) / `image 178797988` (1876:256) | 571x279 / 575x282 |
| `bz-slot--ind-icon-{banks, marketplaces, gig, corporates, fintechs, crypto, trade, remittances, students}` | Industries | Nine industry icons (inside 1415:687) | 33-39px (slot is 40x40, ESTIMATE) |
| `bz-slot--ind-vector` | Industries | `Vector` (1020:462) | 806x507 |

Not placeholders but still stand-ins: arrow glyphs in the chips and buttons (Figma arrow icons), the Stage 1 items from `docs/DECISIONS.md` D17 (logo, nav icons, LinkedIn, award badges, stats bitmap).

## Verified vs estimated values

Every value in `home.css` is tagged `VERIFIED` or `ESTIMATE` in a comment.

**Verified (Figma layer boxes):** section positions and heights; payments card 1296x621 and row positions/sizes; tile sizes, gaps and text offsets;
feature card 637x487 and text/slot offsets; industries band 893px, grid columns (x 88/544/1000), description box widths, Corporates card 358x184; sampled colours
(#f7fcff, #f5f5f7, #e1e8fc, #e5eaef, #eff2f5, #f9f1f7); 48px hero heading; line counts of every description match the Figma boxes.

**Estimated (must be replaced with exact Figma values):**
- Letter-spacing -0.05em on 40px headings (width of the API/Portal heading matches within 1%).
- Font sizes/weights for: payments card title (28px), row titles (20px/600), tile titles (26px), feature titles (28px), descriptions (13/14/16px).
- Gradients: hero background, industries band, tile and card glows. Corporates card fill/stroke. 1px divider line colour under the hero.
- Card radii (15px), feature image radius (12px), row shadow, chip positions on cards, tile text line heights, industry icon slot size, row 2 text box width tweak.

## Open items (not decided, per your instructions)
- Hero is static. Arrow chips are decorative `div`s (no links, no slider code). Hidden layer `image 6` is not shown.
- Corporates is permanently highlighted (default state in Figma). No hover/active behaviour.
- All buttons and arrow chips have no destination (`#` on the Learn More button, as in Stage 1 CTA).
- The "Powering the Future…" heading has no accent colour because the dark-band render is not cached; confirm whether part of it is accent-coloured.
- 1px hairlines (Figma Line 1/2/3) and the exact shadow of the payment rows are not verified.

## Copy conflicts to review (Figma text was implemented; nothing silently changed)
1. Hero. Figma: eyebrow "Global Banking, Payments & Digital Assets Infrastructure", heading "Super charge your business with Enterprise grade banking and faster payments", button "Learn More".
   Docx: "Supercharge your business with our unified financial services platform", sub-line "AI powered Enterprise grade Embedded Finance infrastructure", three bullets, and "Secure, Reliable and Compliant Platform designed for every stack".
2. Industries. Figma has nine items: Banks, Digital Marketplaces, Gig Economy, Corporates, Fintechs, Crypto Platforms, Global Trade Payment Platforms, Remittances Companies, International Student Payments.
   Docx lists seven: Banks, Digital Marketplaces, Gig Economy, Corporates, Fintech, Crypto Platforms, Media & Entertainment. (Also "Fintechs" vs "Fintech".)
3. Possible typos copied verbatim from Figma: "and and a dozen other markets" (Banks), "SWFT" (Collections), "Realtime", "Global Clearing, and Settlement", "payins".
4. Docx mentions four languages and "mobile friendly". Language switching and responsive layouts are handled separately (WPML, responsive proposal).

## Test results (local, WordPress 7.1.5 on SQLite, php -S)
- Homepage returns 200; no PHP errors/warnings/notices in the server log; `home.css` loads on the front page only (checked against a post URL).
- Geometry at 1440px matches the Figma positions within 1px for hero, payments card and rows, all five tiles and their text, both feature cards, industries band, CTA (y4086) and stats (y4544). Total page height 5371px vs Figma frame 5370 (the extra 1px is the hero divider line).
- Every description (payments rows, tiles, feature cards, industries) matches the Figma line count. No horizontal overflow at 1920, 1440, 1280, 1024 and 390px widths (below 1440 the layout is a non-final overflow guard, not a design).
- Gutenberg: the Home page opens in the block editor with 162 blocks, 0 invalid. All text, buttons and image slots are editable blocks. Editor-only quirk: the empty arrow-chip groups show a block appender.
- PHPCS (WordPress standard) is clean on the changed PHP files.
- Unchanged files confirmed by diff against the 0.2.0 ZIP: header/footer templates, `components.css`, `tokens.css`, `base.css`, CTA and stats patterns.
