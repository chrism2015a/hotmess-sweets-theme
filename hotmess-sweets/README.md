# Hotmess Sweets — WordPress Theme

A sweet, playful custom WordPress theme for **Hotmess Sweets** — candy shops, sweet studios and dessert brands.

![Theme Version](https://img.shields.io/badge/version-1.0.0-ff4d8d)

## Features

- 🍬 Bright, candy-inspired design system (pink / yellow / mint / purple on cream)
- Animated hero section on the front page with floating candy emojis
- Feature strip, latest-posts grid and CTA band on the front page
- Sticky header with custom logo support and mobile menu
- Card-based blog index, archives, search and 404 templates
- Single post/page templates with comment support
- Two footer widget areas plus a blog sidebar
- Customizer settings for the front-page hero (kicker, subtitle, button)
- Google Fonts (Fredoka + Nunito), responsive, reduced-motion friendly
- Translation-ready with a `hotmess-sweets` text domain

## Installation

1. Download the latest release zip from the [Releases](../../releases) page.
2. In wp-admin go to **Appearance → Themes → Add New → Upload Theme**.
3. Choose the zip file and click **Install Now**, then **Activate**.

Or upload the `hotmess-sweets` folder to `wp-content/themes/` via FTP/SFTP.

## Setup

1. **Set a front page (optional):** Settings → Reading → a static page, or keep the default blog listing.
2. **Menus:** Appearance → Menus — assign a menu to *Primary Menu* (and optionally *Footer Menu*).
3. **Logo:** Appearance → Customize → Site Identity → upload a logo (or keep the 🍬 + site title fallback).
4. **Hero:** Appearance → Customize → *Front Page Hero* to change the subtitle and button.
5. **Widgets:** Appearance → Widgets — *Blog Sidebar*, *Footer Column 1/2*.

## Versioning

This project follows strict semantic versioning, where each release bumps exactly one segment:

| Change type | Version bump | Example |
|---|---|---|
| Bug fixes / minor tweaks | patch (`x.x.+1`) | `1.0.0 → 1.0.1` |
| New features | minor (`x.+1.0`) | `1.0.1 → 1.1.0` |
| Breaking changes | major (`+1.0.0`) | `1.1.0 → 2.0.0` |

The version is declared in two places and must be updated together on every release:

- `style.css` header — `Version:`
- `functions.php` — `HOTMESS_SWEETS_VERSION`

Each release is published on GitHub with a zip asset built from the `hotmess-sweets` folder.

## Development

- No build step required — plain PHP/CSS/JS, drop-in ready.
- Edit files directly and activate the theme on a development site.
- Template hierarchy: `front-page.php` → `home.php`/`index.php` → `single.php` / `page.php` / `archive.php` / `search.php` / `404.php`.

## License

GPL v2 or later.