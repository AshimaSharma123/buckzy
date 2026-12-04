# Developer Information popup (local build, 2026-12-01)

Local build only (not committed, not on the development server). Only the popup was built; the Developers page itself
(hero, cards, sections around it in the Figma frame) was **not** built.

## 1. Figma

| | |
|---|---|
| File | "Buckzy (Copy)", file key `9lr0RzDvnWeaLdpOuD2KEv` (a second copy; `J2navklBOM3YY6FjqbBgS6` was not readable by the connector account) |
| Page frame | **Developers page**, node `2095:8006`, 1440 x 5369 (the Home page layout with the popup on top) |
| Popup frame | **Frame 1116607469**, node `2095:8619`, 669 x 500, at x 386, y 178 of the page frame |
| Overlay | **Rectangle 308**, node `2095:8557`, covers the whole page frame including the header |

Read from the node tree (`get_metadata`) and the popup and page renders. `get_design_context` was blocked by the
connector's plan limit, so colours were sampled from the render, and radius is an **ESTIMATE**.

| Item | Value |
|---|---|
| Popup | 669 x 500, fill `#FAFCFF`, 1px outline `#C5CED9`, radius ~12px, no visible shadow |
| Overlay | navy `#00224A` at 60% (a white page renders `#667A92` under it; all three channels agree) |
| Heading | "Developer" `#00224A` + "Information" `#5C8AC0`, centred, 46px line at y 40; 36px (measured from the render width) |
| Close | 22px "x" (iconoir:xmark) at x 624, y 22 |
| Fields | Company Name\* and Your Name\* (287 each, 15px apart), Email Address\* (589), Your Buckzy Contact\* (589); each 24px label + 46px field, radius ~6px, 20px padding, placeholder `#647790`, outline `#E5E8EC`; rows 94px apart; form at x 40, y 112 |
| Asterisk | `#EE404D` |
| Button | "Submit Details" + arrow, 589 x 50 at y 298, `#003069`, radius ~6px |
| Interaction | Not shown in the file: no trigger, no hover/focus/error/success states, no prototype flow was readable |

## 2. Behaviour

- **Trigger: a click on the header "Developers" menu item** (project team instruction, 2026-12-01; Figma itself shows no
  trigger). On every page the item's link becomes `#developer-information`; the popup is printed in the footer only when
  that menu item is present, and not twice when the block is also on the page. The item is matched by the CSS class
  `bz-developers-popup-trigger` (Appearance > Menus > CSS Classes; works in every language) or, without the class, by the
  label "Developers". An item that already has a real URL keeps it. The chevron button next to the label still opens the
  dropdown (Payment APIs etc., unlinked). The popup also opens from any link or button with `href="#developer-information"`
  or `data-bz-developers-popup-open`. The footer "Developers" link (`#`) is **not** wired. Nothing opens automatically.
- On small screens the open header menu is folded away when the popup opens.
- Closes with the (x), a click on the overlay, or Escape. These three are standard modal behaviour, **not** shown in Figma
  (`[PENDING APPROVAL]`).
- Native `<dialog>`: focus moves into the popup, the page behind is inert, focus returns to the trigger on close; page
  scrolling is locked while open.
- After submitting, the page reloads and the popup reopens with the result.

## 3. Form

Exactly the four Figma fields, all required. Submits to `admin-post.php?action=buckzy_developer_info` (works without
JavaScript). Server side: WordPress nonce, honeypot, signed minimum fill time (3s), rate limit (5 per 10 minutes per
visitor, hashed IP), required fields, email format, length limits, sanitizing. Inline messages in `developers-popup.js`
(the server always validates again).

Every valid submission is saved as a private **Developer Requests** entry in the dashboard (Company, Name, Email, Buckzy
Contact, page). **Nothing is emailed and no third-party service is connected**; where the details should go, and what the
form unlocks (API docs, sandbox), is a client decision (`content.md` 4.12). The success message appears only after the
entry was saved; failure, expired and rate-limit messages exist too (wording and styling are **proposals**, not in Figma).
Hook for later: `do_action( 'buckzy_developer_info_received', $values, $post_id )`.

## 4. Files

| File | Purpose |
|---|---|
| `inc/developers-popup.php` (new) | menu trigger, footer output, block `buckzy/developers-popup`, fields, validation, handler, Developer Requests post type; enqueues its CSS/JS only when the block renders |
| `assets/css/developers-popup.css` (new) | styles, prefix `bz-developers-popup-` |
| `assets/js/developers-popup.js` (new) | open/close, focus, scroll lock, inline validation |
| `patterns/developers-popup.php` (new) | pattern "Developers: Developer Information popup" (Buckzy sections) |
| `functions.php` | `require_once` of the new include |
| `assets/js/server-blocks-editor.js` | editor entry with text controls (heading, lighter-blue heading part, button label) |

Editable in the block sidebar: heading, accent part of the heading, button label. Field labels and placeholders are
fixed in code (as in the Contact form). The popup is not placed on any page.

## 5. Assets

None. The popup has no images or illustrations; the close icon and button arrow are CSS masks (the arrow reuses the
existing `right-arrow-vector.png`). Nothing missing.

## 6. Testing (local, Chrome via Playwright, temporary test page since deleted)

| Check | Result |
|---|---|
| Size 1440 / 1280 / 1024 / 768 | 669 x 500 (as Figma), centred, no horizontal overflow |
| 375 / 360 | 343 / 328 wide, fields stacked, fits the viewport (scrolls inside if shorter), no horizontal overflow |
| Open, close (x), overlay click, Escape | all work; click inside the card does not close; focus returns to the trigger; scroll lock removed |
| Empty submit | four messages, first field focused, no request sent |
| Invalid email | message under the field (browser and server paths) |
| Valid submit | saved, popup reopened with the success message, form replaced |
| No nonce / honeypot / too fast / rate limit | expired message / silently dropped, nothing saved |
| JS and PHP errors | none (console, page errors, PHP lint) |
| Menu trigger | click and Enter on "Developers" open it on Home, Contact Us and About Us (one popup each); Escape returns focus to the item; chevron still opens the dropdown; mobile menu folds away; submit from Home shows the success message |
| Other pages | pages without the menu item do not load the popup CSS/JS; header and other forms untouched |

Figma comparison: popup crop from the browser against the Figma render at 1440 (same 669 x 500): layout, heading, field
positions, colours, button match to within about 1px; mean pixel difference 1.6 / 255. The rest is the estimated
radius, a faint field shadow and font anti-aliasing. This is a render comparison, **not** a claim of pixel-perfect
accuracy. Tablet and mobile layouts are **proposals** (Figma has desktop only).

## 7. Pending

- Client confirmation of the trigger (Developers menu item, by team instruction), and what the Developers dropdown items should do.
- Whether Escape and overlay click should close it; success, error and focus styling.
- Where submissions go (emails, CRM), what the visitor receives after submitting, and the success wording.
- Exact radius, shadow and font size (need inspect access to the file).
- Developers page and the three Developers menu pages (Payment APIs, Embedded Banking APIs, Stablecoin API's).
