# Project Changelog — Shree Interior (shreeinterior.in)

All notable changes to this project are documented here. Each entry records the date, description of work, and files affected.

---

## [2026-12-06] - Enforce Always-On Landscape Loading via `GEMINI.md` & Frontmatter
- **Auto-Load Fix**: Added `trigger: always_on` frontmatter to `.agents/rules/PROJECT_LANDSCAPE.md` and created root `GEMINI.md` so every new chat automatically loads the project landscape and summary card rules on Turn 1.
- **Files Modified/Added**: `.agents/rules/PROJECT_LANDSCAPE.md`, `GEMINI.md`.

## [2026-12-05] - Initialize Project Landscape, Changelog & Token Exclusions
- **Optimization**: Created `.agents/rules/PROJECT_LANDSCAPE.md`, `.agents/CHANGELOG.md`, and `.geminiignore` to map `index.html`, `transformations.html`, `css/`, and `js/` line ranges, exclude heavy/archive folders, and standardize the post-execution `🛡️ Safety & Execution Summary` card.
- **Files Added**: `.agents/rules/PROJECT_LANDSCAPE.md`, `.agents/CHANGELOG.md`, `.geminiignore`.

## 2026-12-06
- Pulled `shree-interior-ag` theme from `shree-hostinger` (`~/domains/shreeinterior.org/public_html/wp-content/themes/shree-interior-ag`) after backing up local copy to `Archive/`.
- Updated `support@shreeinterior.net` → `support@shreeinterior.org` in `shree-interior-ag/header.php` and `shree-interior-ag/footer.php`.
- Updated `.agents/rules/PROJECT_LANDSCAPE.md` and `GEMINI.md` to reflect `https://shreeinterior.org/` on Hostinger WordPress (`shree-interior-ag`).
- Deployed `header.php` and `footer.php` to `shree-hostinger` (`shreeinterior.org`) and updated `PROJECT_LANDSCAPE.md` to include live deployment in the execution workflow.
- Added `scripts/backup-live-rolling.js` (Online Rolling 30 FIFO backup in `/home/u594566318/backups/`) and `scripts/deploy-file.js` (single-file deploy + remote `php -l` / local `node --check`).
- Updated `GEMINI.md` to enforce rolling live backup before any modification or deployment.
- Fixed Claude's items in `shree-interior-ag`:
  - `#1`: Updated `transformations.html#option5` links in `template-parts/success-stories.php` to `home_url( '/#transformations' )`.
  - `#3`: Fixed swapped `Before_` / `After_` image paths in `template-parts/hero.php` and `template-parts/transformations.php`.
  - `#5`: Replaced `href="#"` product links in `footer.php` with `/portfolio/?category=<cat>` and pointed Privacy Policy, Terms & Conditions, and Disclaimer to `home_url( '/' )`.
  - `#13`: Made `<title>`, `<meta name="description">`, `<link rel="canonical">`, `og:url`, and `twitter:url` dynamic per page in `header.php`.
- Deployed all 5 modified PHP files via `scripts/deploy-file.js` with remote `php -l` verification.
- Audited and verified live `https://shreeinterior.org/` after LiteSpeed Cache purge:
  - Restored correct Before/After layer order in `hero.php` and `transformations.php` (CSS `--after` wrapper clips left "Before" side; `--before` base shows right "After" side) and aligned `hero.php` `alt` text.
  - Updated `blog-preview.php` "Read More →" links from `#contact` to `#`.
  - Added server-side category filtering in `page-portfolio.php` for `?category=` and `/portfolio/<cat>/` and fixed `Decorative Units` footer link to `?category=others`.
  - Removed duplicate `<title>` / canonical / OG tags from `header.php` and added Yoast SEO filters in `functions.php` so `/` canonicalizes to `https://shreeinterior.org/` (not `/home/`) and portfolio category pages have unique titles & canonicals.
  - Fixed JSON-LD `logo.svg` URLs in `header.php` to use `get_theme_file_uri( '/assets/images/logo.svg' )`.
- Deployed approved mobile 375px layout fixes (`shree-interior-ag/css/style.css` and `shree-interior-ag/css/style.min.css` only; `main.min.js` kept unmodified) to `shree-hostinger` after taking backup `live_backup_2026-12-05_pre_mobile_375_deploy_v03.zip` (`172` files), and ran `wp litespeed-purge all`.
- **Open follow-up items**:
  1. **Google Maps embeds (`template-parts/contact.php`)**: Two `140×140px` `maps.google.com/maps?...&output=embed` iframes return HTTP `200` but render as dark navy squares in headless browser; needs real-browser check and larger iframe or static map fallback.
  2. **Footer copyright contrast (`css/style.css`)**: `.footer__bottom` uses `rgba(255, 255, 255, 0.4)` (`3.24:1`–`3.73:1` against `#0e1b3d`/`#1c3272`), below WCAG AA `4.5:1`.
  3. **CSS browser cache (`functions.php`)**: `style.min.css?ver=1.0.4` is served with `Cache-Control: public, max-age=604800` (7 days); returning browsers (including headless browser cache) keep old CSS until hard-refresh unless `$theme_version` is bumped to `1.0.5`.
- Bumped `$theme_version` from `'1.0.4'` to `'1.0.5'` in `shree-interior-ag/functions.php`, deployed `functions.php` to `shree-hostinger`, purged LiteSpeed Cache, and verified `style.min.css?ver=1.0.5` + all mobile 375px layout fixes live on `https://shreeinterior.org/`.
- Removed `Decorative Units` from `shree-interior-ag/footer.php` and updated the 5 footer Products links to clean `/portfolio/<category>/` URLs matching `header.php`; deployed `footer.php` and purged LiteSpeed Cache.
