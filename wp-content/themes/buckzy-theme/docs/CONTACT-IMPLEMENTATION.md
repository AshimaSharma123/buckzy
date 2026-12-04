# Contact Us page and site-wide hover states (theme 0.10.0, 2026-11-30)

Local build only. Source: Figma "Buckzy (Copy)" (file `J2navklBOM3YY6FjqbBgS6`) > Final > **Contact Us** (1440px).
The Figma connector still has no access ("no edit access"), so values come from the view-only render at ~92% zoom and are
marked **ESTIMATE** in `assets/css/contact.css` (about +/-4px). Type sizes were checked by measuring Figma line widths
against the real font in the browser.

## 1. Figma inspection

Two Contact frames exist on the Final page:

| Frame | Content |
|---|---|
| **Contact Us** (built) | Header; left: "CONTACT US" pill, H "How can we help **you?**", intro, EMAIL customersupport@Buckzy.net, LOCATION 100 King St W, Toronto, Ontario, Canada M5K2A1 (navy icon squares, thin dividers); right: form card; stats strip; footer. No CTA band, no newsletter. |
| **Contact Us for sales** (not built) | Same layout and form, with pill "LET'S TALK", H "Let's Build Something Great **Together**", intro "Please share a bit more information about your company to help make our chat more productive.", only an email row (partnerships@Buckzy.net), no "Area of Interest" field, and the last field "Please share anything else you think will make our call more productive.*". Can be built from the same form block if the client wants a separate sales page (to confirm where it is linked from). |

Measured (Contact Us, 1440): section y 89-1248; pill and card top y 178; heading 56px / 67px lines (first line 445px); intro
16px / 28px (breaks after "with us?"); detail rows 89px and 111px between dividers, column 360px; card x 679-1363 (684px),
padding ~40px, radius 12px; two field columns 293 + 17 + 291; labels 13px, 100px apart; fields 48px tall, radius 6px;
volume options 35px pills; message 87px; button 50px full width at y ~1068; stats strip y 1248.

## 2. Built

- **Template** `templates/template-contact.php` ("Contact Us page"), **patterns** `buckzy/contact-hero` (intro + form block)
  and `buckzy/contact-overview` (hero + global stats strip). All text is editable in the block editor.
- **Page** "Contact Us" (`/contact-us/`, ID 2204) created by `inc/contact-setup.php` (same safeguards as the other pages),
  SEO title "Contact Buckzy | Sales, Support and Partnerships" and a description from the page text.
- **Form block** `buckzy/contact-form` (`inc/contact.php`), fields exactly as Figma:

| Field | Type | Required | Notes |
|---|---|---|---|
| First Name / Last Name | text | yes | autocomplete given/family name |
| Company Name | text | yes | |
| Country | text | no | Figma shows a text field, no asterisk |
| Email Id | email | yes | format checked in the browser and on the server |
| Area of Interest? | select | yes | first option preselected, as in Figma ("Sales/Partnership") |
| What Best Describes your Company? | select | yes | placeholder "Select Company Type" |
| Current Total Monthly Processing Volume? | 3 radio pills | yes | middle option preselected, as in Figma |
| Which Currencies are you Interested in Exploring? | select | yes | placeholder "Select Currencies" |
| Please Describe your Question or Concern | textarea | yes | max 5,000 characters |
| Submit Message | button | | theme primary button, full width |

- **Dropdown options** are edited in **Settings → Contact form**. Figma shows only one value or a placeholder, so the lists are
  PROPOSALS to confirm: Area (Sales/Partnership, Customer Support, General Question — from the page intro), company types (the
  site's industries), currencies (USD, CAD, EUR, GBP, INR, BRL, AED, Other — the licensed countries plus the euro).
- **Icons** (email, location) are simple inline SVG glyphs in CSS because the Figma icons cannot be exported; replace them
  if exports are supplied.

## 3. Submission

- Posts to `admin-post.php?action=buckzy_contact`; works for visitors and without JavaScript. Post/Redirect/Get: the page
  reloads at `#bz-contact` with `?bz_contact=sent|invalid-<token>|error|expired|limit`.
- **Server-side:** nonce; honeypot field; minimum fill time of 3s with an HMAC-signed timestamp (forged or too-fast sends are
  silently dropped); rate limit 5 messages per visitor per 10 minutes (hashed IP, the IP is never stored); required fields,
  email format, allowed option values and length limits; `sanitize_text_field` / `sanitize_textarea_field` /
  `sanitize_email`; values and errors returned through a 10-minute transient.
- **Errors** appear under each field (with `aria-invalid`, `aria-describedby`) and as a linked summary above the form
  (`role="alert"`); entered values are kept. **Success** replaces the form with a thank-you message (`role="status"`).
- **Delivery:** every valid message is saved first (dashboard **Contact Messages**, private, read-only details, "Email sent"
  column) and then emailed with `wp_mail()` (plain text, the visitor only as `Reply-To`, subject without line breaks).
  Recipients: **Settings → Contact form → Send messages to** (one or more addresses); empty = the site's Administration
  Email Address. Shown as success if it was saved or emailed; the error message only when both fail. Hook
  `buckzy_contact_received` for CRM/mailing integrations.
- `assets/js/contact.js` (Contact template only, deferred, no libraries): shows the same messages before sending, focuses
  the first problem, clears a message when the field is corrected, prevents double submits.

## 4. Site-wide hover and pointer audit

Audited every link, button, form control and clickable icon on Home, Products, Industries, About Us, Blogs, a single post,
a category archive and Contact Us (desktop, in the browser, against the loaded stylesheets):

- **Pointer cursor:** every interactive element shows `cursor: pointer` (none missing); no decorative element shows it
  (the language indicator, a disabled slider arrow and an unlinked LinkedIn icon keep the default cursor).
- **Hover:** all buttons, text links, menu items, footer links/social icon, slider arrows, LinkedIn links, pills, share
  icons, pagination, cards with stretched links and form controls have a hover state (from earlier work and this audit).
  Fixed in this round:
  - Header dropdown chevrons now turn navy with their menu item (`components.css`).
  - Blog cards: the image zoom now reacts only to the image link, not the whole card (title and pills are separate links);
    posts without an image get a hover on the logo placeholder (`blog.css`).
- **Focus:** `:focus-visible` ring site-wide (`base.css`), plus white rings on dark sections and field rings on the form.
  Keyboard tested on the Contact form: logical order, ring on every stop, radio group as one stop.
- **Touch:** all hover styles sit inside `@media (hover: hover) and (pointer: fine)`, so taps do not leave stuck states.
- **Reduced motion:** `prefers-reduced-motion` already shortens every transition and animation site-wide (`base.css`).

## 5. Tests (local, 2026-11-30)

| Test | Result |
|---|---|
| Figma comparison at 1440 | Heading 444px (Figma 445), intro wraps as Figma, card x 680 / y 178 / 684 wide (679/178/684), labels 100px apart, button y 1071 (1068), stats strip y 1252 (1248) |
| Responsive 1440, 1280, 1024, 768, 375, 360 | No horizontal overflow; two columns at 1280+, stacked below (form max 760px), one field per row below 768, content on the gutter at every width |
| Empty submit (browser) | 7 inline messages, focus on First Name |
| Invalid email (browser) | "Please enter a valid email address…" |
| Valid submit (browser) | Thank-you message; message saved with every field |
| No-JS invalid submit (HTTP) | Errors next to each field, summary, typed values kept |
| Bad nonce / honeypot / too fast / forged time | "form expired" / silently dropped (nothing saved) x3 |
| HTML in message | Stripped |
| Rate limit | 6th message within 10 minutes refused with a message |
| Save + email both failing (forced) | Error message |
| Email locally | **Not delivered**: XAMPP has no mail server, so messages are saved with "Email sent: No". Not testable here. |
| Regression | All pages 200, one title/description/canonical/H1 each; contact.css/js only on Contact; no PHP notices since |

All test messages and rate-limit data were deleted afterwards.

## 6. Still needed from the client

1. **Recipient address(es)** for Settings → Contact form (until then: the site admin email).
2. **Email delivery** on the live server: confirm WordPress can send mail (or approve an SMTP setup/plugin).
3. **Dropdown options** (Area of Interest, company types, currencies).
4. Confirm the preselected Area of Interest and volume (Figma shows them selected).
5. Email icon / location icon exports (optional) and the Figma spelling "customersupport@Buckzy.net".
6. Whether the **"Contact Us for sales"** frame should become its own page, and which link opens it.
7. Header "Contact" and footer "Contact Us" links: the local menus are hand-made, so the setup did not link them; point them
   at `/contact-us/` in Appearance → Menus (the setup links them automatically on a site whose menus the theme created).

## Files

New: `templates/template-contact.php`, `patterns/contact-hero.php`, `patterns/contact-overview.php`, `inc/contact.php`,
`inc/contact-setup.php`, `assets/css/contact.css`, `assets/js/contact.js`, `docs/CONTACT-IMPLEMENTATION.md`.
Changed: `functions.php`, `inc/enqueue.php`, `inc/setup.php` (editor style), `inc/theme-setup.php`, `inc/seo-setup.php`,
`inc/setup-content.php`, `assets/js/server-blocks-editor.js`, `assets/css/components.css` (chevron hover),
`assets/css/blog.css` (image hover), `style.css` (0.10.0), docs (DECISIONS).

## Contact Sales page (theme 0.11.0, 2026-11-30)

Built from the Figma frame **"Contact Us for sales"** (Final page), which is the approved design for this page. The brief's
suggested copy and fields were checked against it; Figma's wording and fields are used.

| | Figma (used) | Brief suggestion (not used) |
|---|---|---|
| Pill / heading | LET'S TALK / "Let's Build Something Great **Together**" | "Let's Talk About Your Business" |
| Intro | "Please share a bit more information about your company to help make our chat more productive." | sales paragraph |
| Contact row | EMAIL partnerships@Buckzy.net (no location row) | – |
| Fields | First/Last Name*, Company Name*, Country, Email Id*, company type*, monthly volume*, currencies*, "Please share anything else you think will make our call more productive."* | Full name, work email, job title, phone, solution, consent checkbox |
| Button | Submit Message | Contact Sales |

- **Page:** "Contact Sales", `/contact-sales/`, **ID 2213**, template "Contact Us page", SEO title "Contact Buckzy Sales | Let's
  Build Something Great". Created by `inc/contact-setup.php` (Contact Sales step; never edits an existing page; reuses one only
  if it already uses the template). Not added to any menu (no menu item for it exists in Figma or the theme menus).
- **Reuse:** same template, same `contact.css`, same `contact.js`, same form block `buckzy/contact-form` with the attribute
  `variant: "sales"` (editor: block sidebar → Form type). New patterns `buckzy/contact-sales-hero` and
  `buckzy/contact-sales-overview`. No sales-only CSS was needed.
- **Form differences (sales):** no Area of Interest; last question in the sales wording, with its own empty-field message
  ("Please tell us a little about your requirements."). Unknown/tampered variants fall back to the Contact Us rules.
- **Recipients:** Settings → Contact form → **Send sales enquiries to** (empty: the Contact Us addresses; none set: the site
  admin email). Saved messages show **Form: Contact Sales** (list column and detail box); email subject
  "New sales enquiry from {name} ({company}) – {site}".
- **Tests:** layout matches the Figma sales frame at 1440 (3-line heading, intro break, email row, 9 fields); no overflow at
  1440/1280/1024/768/375/360; empty submit (inline messages, focus), valid submit (saved as Contact Sales), recipient routing
  (sales / fallback / admin), no-JS errors with typed values kept, bad nonce, honeypot, too fast, forged time, rate limit,
  tampered variant, error state. Contact Us unchanged (10 fields, same measurements). All test data deleted.
- **Still needed:** sales recipient address(es); confirm Figma's "partnerships@Buckzy.net" and the dropdown options; where the
  page should be linked from (e.g. the header "Contact" button or a "Contact Sales" CTA) — not linked anywhere yet.
