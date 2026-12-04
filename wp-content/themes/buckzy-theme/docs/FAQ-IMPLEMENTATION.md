# FAQ page implementation

Built locally 2026-12-03 (theme 0.17.0). **Not uploaded to the development server, not committed, not approved by the client.**

- Local URL: `http://localhost/buckzy/faqs/` (WordPress page ID 2264, slug `faqs`, template "FAQ page").
- Source URL for all content: **https://buckzy.net/faqs/** (the URL with `#1636624789066-f3f965b4-bf25` returns the same page). Read 2026-12-03.
- There is no Figma frame. The look reuses the implemented pages (Contact Us, About Us, Stablecoins, Industry).

## What was collected from the source
One FAQ page, five categories, **13 questions**, in source order. The source's Contact Us block (three offices) is also used. The old site has no other FAQ page in its navigation or footer (Resources > FAQs is the only link); its sitemap was not checked.

| Category | Questions |
|---|---|
| Registration | How can I sign up? / Can I send money internationally from my existing chequing account? |
| Sending & Receiving Money | Will I be charged a fee? / Has my payment been sent to the receiver? / Why have my funds been returned? / What happens if my money transfer failed? / I've realized that the beneficiary details are wrong. What do I do? / When will my funds arrive? / Why was my transaction rejected? And then what happens next? Will my transaction be delayed? / Are there limits on how much I can send? |
| Account Maintenance | How do I manage my Buckzy account? (includes the three "To change your password / address / phone number and email address" steps) |
| Errors | I can't log in? |
| Restricted Purpose of Transaction | Does Buckzy Payments have a non-permitted activities policy? (list of 28 prohibited types, asterisk footnote) |

Changes to the source wording are limited to: "etc," to "etc.,"; the two reasons after "such as:" in "Why have my funds been returned?" shown as a bullet list; the three "To change..." steps shown as small headings; the source's all-capital category names written in title case; a full stop added to the intro (banner text). No answer was rewritten.

## Page structure
1. Heading "FAQ's" and the source banner sentence as intro.
2. Category list (left column from 1280px, wrapping pills above the questions below that) with anchor links; the category being read is marked.
3. Five category sections of accordion questions.
4. "Contact Us" heading and the source's three offices (Canada, USA, India) each with a round flag (existing About Us exports `canada-img.png`, `united-states.png`, `india.png`, 60px, decorative). The "Contact Us" button was removed on request (2026-12-03); the heading stays. The Canada file has transparent padding, so its flag looks slightly smaller; a re-export would fix it.

Accordion behaviour: each question is an independent toggle (several can stay open); all start closed. The heading becomes a `button` with `aria-expanded`/`aria-controls`; the answer is a `region` labelled by it. Enter/Space toggle; Arrow Up/Down, Home and End move between questions; visible focus outline; `#faq-<category>-<n>` links open that question. Without JavaScript every answer is shown.

## Files
Created: `templates/template-faq.php`, `patterns/faq-overview.php`, `assets/css/faq.css`, `assets/js/faq.js`, `inc/faq-setup.php`, `docs/FAQ-IMPLEMENTATION.md`.
Modified (small additions): `functions.php` (require faq-setup), `inc/enqueue.php` (faq assets, only with the template), `inc/setup.php` (faq.css in editor styles), `inc/theme-setup.php` (faq part in the setup runner), `style.css` (version 0.17.0), `docs/content.md`, `docs/DECISIONS.md`.
Database: one new page (ID 2264) created by the theme's own setup part, plus the setup record option `buckzy_faq_setup`. No other page, menu or option was changed. Header and footer menus were not changed (no FAQ link yet).

## Reused
Global header and footer, theme tokens (`tokens.css`), the `bz-primary` button style with its hover/focus states, the Contact Us content column, spacing and heading sizes, card radius and outline, light-blue card fill, the "page template + pattern + scoped CSS + setup part" architecture, and `esc_html__` strings (WPML string translation).

## Testing (local, 2026-12-03, Chromium)
- 13/13 questions and answers present; accordion opens/closes; several can stay open; Enter, Space, Arrow keys, Home/End work; focus outline visible; `#faq-...` link opens its question; all answers visible without JavaScript.
- Widths 1440, 1280, 820, 390 and 320: no horizontal overflow, no clipped text; no JavaScript console errors or warnings; no new PHP errors.

## Missing information / for client confirmation
See `content.md` section 4.14 (kept in one place).
