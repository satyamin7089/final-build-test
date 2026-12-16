# Build4U WordPress theme

Native WordPress theme for Build4U. The site’s PHP templates contain the page markup; there is no React build, hydration, or external image dependency for the homepage or industry gallery.

## Install and automatic setup

1. Install WordPress at the intended site root (for example `https://your-site.example/`). Upload `build4u-theme.zip` through **Appearance → Themes → Add New → Upload Theme**, then activate **Build4U**.
2. Activation automatically creates and publishes 16 pages, assigns their templates, and sets the Home page as the front page if no valid static front page already exists. The six service detail pages are children of Services. If permalinks are empty, the theme switches to **Post name** and flushes rewrite rules. Existing nonempty permalink settings are preserved. WordPress’s untouched default draft Privacy Policy is reused and published; a custom draft is never published automatically.
3. If updating an already-active installation, the next admin visit runs the same setup once; no manual creation or reactivation is required. It is safe to run again. Existing pages with matching slugs/templates or default templates are reused without overwriting content; a page already using another custom template or a custom unpublished status is left unchanged and an admin warning explains what to review. The 404 is a template, not a WordPress page.
4. Remove old static site files from the WordPress document root if present (`index.html`, `about/`, `services/`, `assets/`, etc.). Web servers can serve these ahead of WordPress. If changes are not visible, confirm that the correct theme folder is installed/active, then clear any host/CDN/page-cache and browser cache. No npm build is required.

| Page | URL | Template |
|---|---|---|
| Home | `/` | `page-templates/home.php` |
| Services | `/services/` | `page-templates/services.php` |
| CRM4U | `/services/crm4u/` | `page-templates/services-crm4u.php` |
| Website4U | `/services/website4u/` | `page-templates/services-website4u.php` |
| WhatsApp4U | `/services/whatsapp4u/` | `page-templates/services-whatsapp4u.php` |
| SEO4U | `/services/seo4u/` | `page-templates/services-seo4u.php` |
| SMO4U | `/services/smo4u/` | `page-templates/services-smo4u.php` |
| Marketing4U | `/services/marketing4u/` | `page-templates/services-marketing4u.php` |
| Solutions | `/solutions/` | `page-templates/solutions.php` |
| Case Studies | `/case-studies/` | `page-templates/case-studies.php` |
| Pricing | `/pricing/` | `page-templates/pricing.php` |
| Resources | `/resources/` | `page-templates/resources.php` |
| About | `/about/` | `page-templates/about.php` |
| Contact | `/contact/` | `page-templates/contact.php` |
| Privacy Policy | `/privacy-policy/` | `page-templates/privacy-policy.php` |
| Terms | `/terms/` | `page-templates/terms.php` |
| Not found | Automatic for unknown routes | `404.php` |

## Edit content and design

- `page-templates/<key>.php`: page content, sections and links. Text is in these PHP files rather than the WordPress editor. **Edit This Page Template** is also available in the admin bar for an administrator with file-edit access. The homepage’s `home-human-side` section sits directly below the digital-home split and uses a left photo/right copy layout on desktop.
- `template-parts/home-trust.php`: editable homepage partner/certification labels and six sample team profiles. Replace the placeholder names, LinkedIn URLs and logo marks with approved details before publication; email links currently use the existing Build4U support inbox. The team portraits are illustrative crops from the bundled stock photos in `assets/photos/`.
- `header.php` / `footer.php`: shared navigation shell, contact details, WhatsApp, three-action dock and enquiry modal. The dock appears after 100px of downward scrolling, hides on upward scrolling, and reappears when scrolling down again; it is centred on desktop and full-width at the bottom on mobile.
- `inc/menus.php`: built-in navigation and footer links, plus the WordPress menu locations described below.
- `inc/industries.php`: the 24 industry names, descriptions and categories. The same gallery appears on Home, Services, six service detail pages and Solutions. Industry links carry a sector (and service on detail pages) to the Contact enquiry form.
- `assets/industries/`: 24 distinct local photographs; the theme uses WebP with a PNG fallback. Sources are listed in `assets/industries/README.md`. Validate the bundled images with `python tools/generate_industry_art.py --check`. To regenerate from originals named by slug, install `Pillow` and run `python tools/generate_industry_art.py --source-dir /path/to/photos`.
- `assets/photos/`: locally bundled homepage photographs; source credits are in `assets/photos/README.md`.
- `inc/icons.php`: supplied WhatsApp SVG; the SVG itself responds to hover/focus using `currentColor`.
- `data/pages.json`: titles, descriptions, schema and asset lists. Use the SEO fields in WordPress to override title, description and schema per page.
- `js/eco-blocks.js`: optional native DOM sections (stack builder, lead-flow demo, comparison and estimator); data and layout live in that file. `css/eco-blocks.css` styles them.

## Styling, caching and versions

- `css/common.css`: shared variables, base typography and components.
- `css/header.css` and `css/footer.css`: shared shell styles.
- `css/pages/<key>.css`: page-specific rules (some repeat legacy shell rules).
- `css/premium.css`: loaded after page CSS. It owns the light Industries treatment, restrained card hover, drawer alignment, dock, WhatsApp icon and shared typography safeguards.
- `js/theme.js`: native drawer, navigation, filters, dock and enquiry interactions; it respects reduced-motion preferences.
- CSS, JavaScript and local homepage/industry imagery are versioned by their SHA-256 contents plus the theme version. Edits change their URL even when timestamps are preserved. No manual version bump is needed for local asset edits. `style.css` is versioned too. WordPress/plugin/CDN HTML caches may still serve an old page, so purge those caches when deploying. PHP/template or `data/pages.json` edits are read by WordPress on the next uncached request.
- Light is the default and enforced for visual consistency. There is no framework or runtime compilation step.

## Menus

Menus are optional; built-in links are shown when no menu is assigned. Use **Appearance → Menus → Manage Locations** to assign custom menus:

| Location | Where it shows |
|---|---|
| Header menu (Build4U) | Desktop navigation and mobile drawer; a top-level item with children becomes the Services mega menu. |
| Footer: Services column (Build4U) | Footer Services links |
| Footer: Company column (Build4U) | Footer Company links |
| Footer: Resources column (Build4U) | Footer Resources links |
| Footer: bottom links (Build4U) | Privacy Policy, Terms and WhatsApp links |

Child descriptions in the Header menu appear under each service (enable **Description** under **Screen Options**). The service icons are derived from URLs in `build4u_service_icon()` in `inc/menus.php`. The Live demo button, free consultation button and contact details are edited in `header.php` / `footer.php`, not managed as menus.

## Other files

- `functions.php`: theme setup and includes for `inc/`.
- `inc/setup.php`: idempotent page provisioning and admin warnings.
- `inc/pages.php`: route data, compact markup output and asset URL/version helpers.
- `inc/seo.php`: per-page SEO meta box, saving and output.
- `inc/admin-bar.php`: shortcut to edit the current PHP template.
- `index.php`, `page.php`, `single.php`, `archive.php`, `search.php`: fallback templates for other WordPress content.
- `template-parts/content.php`: fallback post summary.
- `style.css`: WordPress metadata and fallback layout styles.
