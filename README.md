# Rank Metric Media — Laravel Website & Super Admin Panel

The original static HTML/CSS site converted to a full **PHP / Laravel 13** application,
rebranded to **Rank Metric Media**, with a dynamic blog and a WordPress-style super admin panel.
The public site and the panel share one navy and orange design system.

---

## 1. Super admin credentials

| | |
|---|---|
| **Panel URL** | http://127.0.0.1:8000/admin |
| **Email** | `support@rankmetricmedia.com` |
| **Password** | `Rank@2026` |
| **Role** | Super Admin |

> Change this password after the first login: **Admin → Your profile → Change password**.

---

## 2. Requirements

* PHP **8.2+** (built and tested on 8.5)
* Composer 2
* Node.js 20+ / npm
* MySQL or MariaDB

---

## 3. Local setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Create the database, then set the connection in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307          # this XAMPP install runs MariaDB on 3307, not 3306
DB_DATABASE=rankmetricmedia
DB_USERNAME=root
DB_PASSWORD=
```

Then:

```bash
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

The site is at http://127.0.0.1:8000 and the panel at http://127.0.0.1:8000/admin.

During development run `npm run dev` in a second terminal for hot reloading.

### phpMyAdmin

The database `rankmetricmedia` is visible at http://localhost/phpmyadmin.
If the server list is empty, make sure XAMPP's MySQL is started — **it listens on port 3307 here**.

---

## 4. What the seeders create

* The super admin account above
* 4 blog categories — Performance Marketing, Influencer & Creator, SEO & Content, Brand & Media
* **3 marketing & media articles**, published with full SEO metadata (all score 100/100)
* SEO records for all 15 core pages (home, services, work, about, contact, influencer marketing, blog, 7 case studies, service details)
* Site settings — brand, contact details, socials, footer and homepage copy

Re-running `php artisan db:seed` is safe: seeders use `firstOrCreate`, so client edits are never overwritten.

---

## 5. Project structure

```
app/
  Http/Controllers/          PageController, BlogController, ContactController, SitemapController
  Http/Controllers/Admin/    Dashboard, Post, Category, Seo, Setting, Contact, Subscriber, User, Media, Auth
  Http/Middleware/           EnsureUserIsAdmin
  Models/                    Post, Category, Tag, SeoPage, Setting, Contact, Subscriber, PostView, User
  Support/                   Seo.php (meta builder), helpers.php (setting(), upload_url(), …)
resources/
  css/site.css               public site design system (tokens at the top, light + dark)
  css/admin.css              admin design system: Tailwind v4 + WordPress-style shell
  js/site.js                 GSAP / Lenis motion and all public interactions
  js/hero-scene.js           three.js hero, loaded on demand
  js/admin.js                shell, editor, live SEO scorer, dashboard chart
  views/layouts/site.blade   public layout (SEO head, nav, footer)
  views/components/          icon, mark, page-hero, project-card, service-card, chart, process ...
  views/pages/               public pages (case-study and project are shared templates)
  views/blog/                blog index, article, RSS feed
  views/admin/               the full super admin panel
app/Support/SiteContent.php  ALL marketing copy: services, projects, talent, testimonials, FAQs
app/Support/Icons.php        inline SVG icon set
public/assets/opt/           optimised WebP images used by the site
public/fonts/                self-hosted Archivo and Inter
```

### Editing content

* Services, client projects, testimonials, creators and FAQs: `app/Support/SiteContent.php`
* Contact details, socials, logo, footer, blog and form copy: **Admin → Settings**
* Adding an entry to `SiteContent::projects()` creates its `/work/{slug}` page, its card, its logo
  tile and its sitemap entry. Put its images in `public/assets/opt/work`.

---

## 6. Admin panel

| Section | What it does |
|---|---|
| **Dashboard** | Welcome panel, At a glance, Quick draft, foldable boxes, views / posts / leads / subscribers KPIs with month-on-month deltas, 7/30/90-day traffic chart, SEO health dial, prioritised SEO issue list, top & recent posts, latest leads, category mix |
| **Blog posts** | Full CRUD, rich-text editor, drag-free image upload, inline images, auto slug with live availability check, auto excerpt & reading time, tags, draft / published / scheduled, featured flag, trash & restore, bulk actions |
| **Categories** | CRUD with colour, sort order, visibility and its own SEO fields |
| **SEO manager** | Per-page meta title/description/keywords, focus keyword, canonical, Open Graph, JSON-LD, indexable toggle, sitemap priority & frequency, live Google preview |
| **Global SEO** | Default meta, title suffix, default share image, Search Console & Bing verification, GA4 / GTM / Meta Pixel, custom robots.txt, custom head & body scripts |
| **Leads** | Every contact-form submission, status workflow, CSV export |
| **Subscribers** | Newsletter list with CSV export |
| **Site settings** | Brand name, logo, favicon, contact details, socials, footer and homepage copy — all reflected on the live site |
| **Team** | User accounts with Super Admin / Admin / Editor roles |

### Per-post SEO

Every post carries its own slug, meta title, meta description, meta keywords, focus keyword,
canonical URL, OG title/description/image, Twitter card type, index/noindex toggle and
optional custom JSON-LD. The editor scores each post live against ten on-page checks and
renders a Google SERP preview as you type. The same rules run server-side
(`Post::seoChecks()`), so the dashboard and the editor always agree.

### Automatic SEO endpoints

* `/sitemap.xml` — every indexable page, category and published post, with priorities
* `/robots.txt` — generated, or fully overridable from Global SEO
* `/blog/feed` — RSS 2.0
* Organization JSON-LD on every page; BlogPosting JSON-LD on every article

---

## 7. Front-end animation

GSAP (ScrollTrigger, SplitText), Lenis and three.js are bundled by Vite, no CDN scripts.

| Attribute | Effect |
|---|---|
| `data-split` / `"hero"` / `"chars"` | headline rises line by line or letter by letter |
| `data-reveal="fade\|left\|right\|clip"` | scroll-triggered entrance |
| `data-stagger` | children enter in turn |
| `data-stat` + `data-count="120"` | animated counter |
| `data-marquee="left\|right"` | endless ticker that speeds up with scroll |
| `data-parallax`, `data-parallax-img` | scroll-linked parallax |
| `data-magnetic`, `data-tilt`, `data-cursor="View"` | pointer effects |

`prefers-reduced-motion` turns motion off, and all content stays visible if scripts fail.
After changing anything in `resources/css` or `resources/js` run `npm install` once, then `npm run build`.

---

## 8. Tests

```bash
php artisan test
```

35 tests / 221 assertions covering every public route, blog behaviour, SEO output,
sitemap, RSS, contact form and honeypot, the full admin panel, post publishing with image
upload, role permissions, and a guard that the retired brand name never reappears.

---

## 9. Deploying

1. Point the web server's document root at `public/`.
2. `composer install --no-dev --optimize-autoloader` and `npm run build`.
3. Set `APP_ENV=production`, `APP_DEBUG=false` and the real `APP_URL` in `.env`.
4. `php artisan migrate --force && php artisan storage:link`
5. `php artisan config:cache route:cache view:cache`
6. Make `storage/` and `bootstrap/cache/` writable.

## SEO

- Search titles, descriptions, service details and service FAQs start in `app/Support/SeoContent.php`. After install, titles and descriptions are edited in **Admin > SEO**.
- `php artisan migrate` moves an existing database to the new copy and leaves anything edited in the admin alone.
- Share images (1200 x 630) are in `public/assets/og`.
- Structured data is built in `app/Support/Seo.php`. Tag pages with fewer than three posts, blog searches, empty categories and `/service-details` are set to noindex.

### Before launch

1. In `.env` set `APP_ENV=production`, `APP_DEBUG=false` and `APP_URL=https://` + the real domain. Canonical, sitemap and share links then use that one address.
2. Verify the site in Google Search Console, paste the code in **Admin > SEO > Global settings**, then submit `/sitemap.xml`.
3. Add the GA4 ID and the social profile links in the admin.
4. Add the street address in **Admin > Site settings** if clients can visit. The site then describes itself to Google as a local business.
