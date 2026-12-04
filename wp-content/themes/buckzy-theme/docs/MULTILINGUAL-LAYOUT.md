# Multilingual layout and language switcher (D77, D78)

Portuguese, Spanish and French copy is often 20-40% longer than English. The layouts were Figma-pixel boxes with fixed
heights, so longer text ran out of cards or was clipped. The fix is in the layout rules, not per page, so it applies to
every current and future translation.

## Rules (keep following them in new CSS)

1. A box that holds translatable text gets `min-height` (the Figma height), never `height`. Figma geometry stays the
   minimum, so the English layout is unchanged; a longer translation makes the box taller.
2. Grid and flex children that hold text may shrink: `minmax(0, 1fr)` columns, `min-width: 0`, `flex: 0 1 auto` instead of
   `flex: none`.
3. Pictures that Figma places at a fixed offset below text follow the text in the flow instead (home tiles, feature cards):
   a variable holds the Figma offset as the text block's minimum height.
4. `base.css`: `body { overflow-wrap: break-word }`, hyphenation for `:lang(pt|es|fr)` body copy (WPML sets `<html lang>`),
   buttons wrap their label and stay inside their parent.
5. No font-size reductions and no hidden or clipped text.

## Changed (files)

- `assets/css/base.css`: global wrapping rules above.
- `assets/css/components.css`: header bar `min-height`, nav may wrap, dropdown panels capped to the screen (the Products
  mega-panel columns shrink), header buttons, stat cards, footer columns and bar, language switcher styles.
- `assets/css/home.css`: hero, payments-network card and rows, tile rows, API/Portal cards, industries grid (heights are
  minimums; three-up tile illustrations and feature screenshots sit in the flow at the Figma offset).
- `assets/css/product.css`, `developers-popup.css`, `global-accounts.css`, `about.css`, `newsletter.css`,
  `contact.css`: selector field, popup button, chips, badge, newsletter button, select ellipsis.

## Language switcher

`template-parts/global/language-switcher.php` calls `buckzy_get_languages()` (`inc/template-tags.php`), which uses the WPML
filter `wpml_active_languages`. Name, order, URL and current language all come from WPML; nothing is stored in the theme.
`skip_missing` is not passed, so WPML's "Language switcher options" decide what a page without a translation links to.
Closed state = Figma indicator (globe, code, chevron). Open list = proposal that reuses the header dropdown look.
`assets/js/header.js` opens it by click, touch and keyboard (hover on desktop); Escape or an outside click closes it.
Without WPML, or with a single language, the plain indicator is shown as before.

## Testing notes

WPML is not installed on the local site, so real PT/ES/FR pages could not be opened. Layouts were tested with the
rendered text of every template expanded by 45-60% (extra words plus long compound words, `lang="pt-PT"`) at 1440, 1280,
1024, 768, 375 and 360px, and the switcher with a temporary filter that returned WPML's documented array. On the
WPML site, re-check each language and each template (see the checklist in the task report).
