# Buckzy theme

Lightweight custom WordPress theme for the Buckzy website revamp. Gutenberg blocks and patterns for editable content, PHP template parts for global structure, no page builder, no required plugins.

Status: **Stage 0 (foundation).** No visual components yet.

## Structure
```
style.css, theme.json     Theme header; design tokens (colors, font, sizes, layout)
functions.php, inc/       Bootstrap, setup, asset loading, pattern category
front-page.php            Homepage template (root, as WordPress requires)
index.php, page.php       Fallback and default page templates
header.php, footer.php    Document shell (global components arrive in Stage 1)
templates/                Page templates: Product page, Industry Solutions page, About Us page
template-parts/           global/, home/, product/, industry/ (filled stage by stage)
patterns/                 Block patterns for editable sections (filled stage by stage)
assets/css, js, fonts, img   Styles, scripts, self-hosted DM Sans, exported Figma assets
languages/                Theme translation template
docs/                     TOKENS.md, DECISIONS.md
```

## Installing on a new site
Activating the theme sets up, once and only where missing, the Home page (static front page), the six menus and the three footer widget areas. Menu items have no links until URLs are decided. See [docs/THEME-SETUP.md](docs/THEME-SETUP.md).

## Principles
- Page content, images and links are editable in WordPress. Templates contain structure only.
- Every user-facing theme string uses the `buckzy` text domain.
- Tokens are defined once (theme.json and assets/css/tokens.css).
- Figma is the source of truth; unclear details are logged in docs/DECISIONS.md, not guessed.

## Local development
The local site used for development runs on SQLite via the SQLite Database Integration drop-in. That drop-in is a local development tool only and is not part of this theme or its deployment.
