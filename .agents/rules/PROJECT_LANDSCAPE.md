---
trigger: always_on
description: Project Landscape & Blueprint for Shree Interior (shreeinterior.in) — file routes, line bookmarks, exclusions, and mandatory Safety & Execution Summary card.
---

# Project Landscape & Blueprint — Shree Interior (shreeinterior.org)

> **Antigravity Fast-Pass**: This document maps the entire codebase, file routes, and execution protocol.
> Whenever an update is requested, consult this map to jump directly to the target file and line range without performing broad exploratory searches.

---

## 1. Quick Reference & System Summary

| Parameter | Value |
|---|---|
| **Project / Brand** | Shree Interior (`https://shreeinterior.org/`) |
| **Stack** | WordPress Custom Theme (`shree-interior-ag`) — PHP, HTML5, CSS3, Vanilla JavaScript |
| **Primary Entry** | `shree-interior-ag/front-page.php` (`header.php`, `footer.php`, `functions.php`) & static `index.html` (2,089 lines) |
| **Secondary Page** | `shree-interior-ag/page-portfolio.php` & `transformations.html` (1,352 lines — listed in `sitemap.xml`, currently in `.gitignore`) |
| **Active Stylesheet** | `css/style.min.css` (keep synced with `css/style.css` — 4,412 lines) |
| **Active Script** | `js/main.min.js` (keep synced with `js/main.js` — 1,256 lines); theme also uses `shree-interior-ag/js/form-handler.js` |
| **SEO / Crawl Files** | `sitemap.xml`, `robots.txt` |
| **Backup Policy** | Local backup snapshot in `Archive/` or `backup_*/` + local Git commit before edits |
| **Remote / Deploy** | Hostinger via SSH alias `shree-hostinger` (`~/domains/shreeinterior.org/public_html/wp-content/themes/shree-interior-ag`) |

---

## 2. Page & Asset Route Map

### 2.1 HTML Pages
- **Homepage**: [`index.html`](file:///C:/My%20Files/Websites/1.%20AG/1.%20Clients/2.%20Shree%20Int/32.%20shree-int-3/index.html)
  - `L1 – L192`: Head, SEO meta, OpenGraph, Twitter cards, JSON-LD schemas (`HomeAndConstructionBusiness` Vellore & Chennai, `Organization`, `BreadcrumbList`, `FAQPage`), LCP preload, Google Fonts (`DM Sans`, `DM Serif Display`), `css/style.min.css`.
  - `L194 – L250+`: Preloader, Custom Cursor, Header & Navigation (`Products` dropdown, `Get Free Estimate` / `Contact` modal triggers).
  - `L1950 – L1997`: Footer (Vellore/Chennai contact, social links, copyright, policy links).
  - `L1999 – L2066`: Enquiry Modal (`#enquiryModal` / `#enquiryForm`).
  - `L2068 – L2088`: Scroll-to-Top (`#scrollTop`), Promotional Bottom Popup (`#promoPopup`), `js/main.min.js`.
- **Transformations Showcase**: [`transformations.html`](file:///C:/My%20Files/Websites/1.%20AG/1.%20Clients/2.%20Shree%20Int/32.%20shree-int-3/transformations.html) — Before/after interior transformation sliders.

### 2.2 Stylesheets (`css/`)
- [`css/style.min.css`](file:///C:/My%20Files/Websites/1.%20AG/1.%20Clients/2.%20Shree%20Int/32.%20shree-int-3/css/style.min.css): Production stylesheet linked in `index.html`.
- [`css/style.css`](file:///C:/My%20Files/Websites/1.%20AG/1.%20Clients/2.%20Shree%20Int/32.%20shree-int-3/css/style.css): Unminified source stylesheet (`L1–L30` CSS variables & reset: `--primary-orange: #F26522`, `--accent-red: #ED1C24`, `--brand-blue: #214099`).
> **Note**: Both files are currently 4,412 lines. Always update both `css/style.css` and `css/style.min.css` (or minify `style.css` -> `style.min.css`) so changes take effect live.

### 2.3 Scripts (`js/`)
- [`js/main.min.js`](file:///C:/My%20Files/Websites/1.%20AG/1.%20Clients/2.%20Shree%20Int/32.%20shree-int-3/js/main.min.js): Production script linked in `index.html`.
- [`js/main.js`](file:///C:/My%20Files/Websites/1.%20AG/1.%20Clients/2.%20Shree%20Int/32.%20shree-int-3/js/main.js): Source script (`L5–L27` `DOMContentLoaded` initializers):
  - `initPreloader()`, `initRevealOnScroll()`, `initStickyHeader()`, `initMobileMenu()`, `initCustomCursor()`
  - `initHeroCinematic()`, `initProcessFlow()`, `initAccordion()`, `initGalleryDrag()`, `initScrollToTop()`
  - `initModal()`, `initFaqAccordion()`, `initSideRailMobile()`, `initPromoPopup()`, `initStatsCounter()`
  - `initTestimonialsSlider()`, `initPartnerTrail()`, `initStackingCards()`, `initServicesStacking()`
  - `initSuccessStoriesAccordion()`, `initTransformationShowcase()`
> **Note**: Both files are currently 1,256 lines. Always update both `js/main.js` and `js/main.min.js` (or minify `main.js` -> `main.min.js`).

### 2.4 SEO & Config
- [`sitemap.xml`](file:///C:/My%20Files/Websites/1.%20AG/1.%20Clients/2.%20Shree%20Int/32.%20shree-int-3/sitemap.xml)
- [`robots.txt`](file:///C:/My%20Files/Websites/1.%20AG/1.%20Clients/2.%20Shree%20Int/32.%20shree-int-3/robots.txt)
- [`.gitignore`](file:///C:/My%20Files/Websites/1.%20AG/1.%20Clients/2.%20Shree%20Int/32.%20shree-int-3/.gitignore)

---

## 3. Strict Token-Saving & Search Exclusions

When analyzing or locating code, Antigravity MUST NEVER search inside:
- `Archive/`
- `backup_*/`
- `Hero_section_images/`
- `tools/`
- `can be deleted/`
- `node_modules/`
- `*.bak`, `*.zip`, `*.png`, `*.jpg`, `*.jpeg`, `*.webp`, `*.mp4`

Scope all searches strictly to `shree-interior-ag/`, `index.html`, `transformations.html`, `css/`, and `js/`.

---

## 4. Execution Workflow & Mandatory Completion Card

### Execution Protocol:
1. **Backup / Git Snapshot**: Ensure a local backup in `Archive/` or `backup_*/` (never staged/pushed) or a clean local `git commit` before modifying HTML/CSS/JS.
2. **Targeted Edit**: Consult this map and read only the required line range. Keep `style.css` ↔ `style.min.css` and `main.js` ↔ `main.min.js` in sync.
3. **Syntax & Responsive Verification**: Run `node --check js/main.js` (and `js/main.min.js`) after JS edits; verify mobile-first responsiveness (`360px`, `390px`, `768px`) and zero horizontal overflow when editing layout/CSS.
4. **Deploy to Live (`shree-hostinger`)**: When `shree-interior-ag/` files are modified, deploy via `scp` to `shree-hostinger:domains/shreeinterior.org/public_html/wp-content/themes/shree-interior-ag/` and verify live HTTP 200 OK.
5. **Log Update**: Append a concise entry to `.agents/CHANGELOG.md`.
6. **Output Safety Summary Card**: Print the mandatory completion card below after every execution:

```markdown
🛡️ Safety & Execution Summary
| Metric | Status / Details |
|---|---|
| 📦 Online / Local Backup | *(Backup zip/snapshot path or "N/A — Local Only")* |
| 💻 Local Changes | *(Clickable file links of modified files)* |
| 🚀 Deployment & Payload | *(File sizes & deploy method, or "Local only")* |
| 🔍 Syntax Verification | *(e.g., `node --check` passed / HTML/CSS verified)* |
| 🌿 Git Snapshot | *(Committed locally `[Hash: xxxxxxx]` or status)* |
| 🗺️ Project Map | `.agents/rules/PROJECT_LANDSCAPE.md` (Followed) |
| 📝 Changelog | `.agents/CHANGELOG.md` (Updated) |
| 🚦 Live Health | *(HTTP 200 OK on live URLs, or "Local preview")* |
| 💬 Session Turn | Turn X (Tip: use `/compact` if turn count reaches 10+) |
| ⏱️ True Elapsed Time | *(Xm Ys — Started: HH:MM:SS → Completed: HH:MM:SS)* |
```
