# Testing plan

## MySQL / MariaDB compatibility test (before final QA)

The local development site runs on SQLite through a development-only drop-in. That drop-in is not part of the theme, is not in the ZIP (`bin/package.sh` fails if it is found) and must never be deployed. Because the production database is MySQL or MariaDB, the theme and WPML setup must be tested on one of them before final QA.

**When:** after Stage 5 (WPML) and before the Stage 6 acceptance pass, so WPML's database tables are included.

**Where:** a staging WordPress with MySQL or MariaDB matching the live host (versions to be confirmed, D8), or a disposable local container.

**Test matrix:**
| Database | Minimum cases |
|---|---|
| MySQL 8.0 or 8.4 (or the live host's version) | Full pass below |
| MariaDB 10.11 or 11.4 (or the live host's version) | Full pass below |

**Full pass:**
1. Install a clean WordPress, activate the theme from the ZIP, and import the demo content.
2. Create the menus, widgets and pages again from scratch (nothing depends on SQLite data).
3. Check the theme: no PHP notices or warnings with `WP_DEBUG` on, templates selectable, patterns insertable.
4. Install WPML (licence required, D6), add the four languages, switch language on every template.
5. Save and reload a page with each custom pattern to confirm block content round-trips.
6. Check the database character set is `utf8mb4` so Portuguese, Spanish and French accents store correctly.
7. Confirm no theme code uses SQLite-specific behavior (the theme runs no custom queries).

## Stage acceptance checks
Defined in the implementation plan, section 8. Stage 1 adds: header, footer, CTA band and stats strip each compared with Figma at 1440px, menus editable from Appearance > Menus, and widget areas editable from Appearance > Widgets.
