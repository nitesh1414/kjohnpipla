# K John Public School — website & content studio

A complete rebuild of the public website for **K John Public School, Pipla (Besa Road, Nagpur)**
together with a modern content management system for the school office.

The public site keeps the original database and content, and adds a responsive design system,
image optimisation, a progressive-web-app shell and a rewritten set of pages. The old AdminLTE
panel has been replaced with a schema-driven CMS: news, events, slider, gallery, documents,
staff, committees, admissions and contact enquiries are all managed from one place.

---

## 1. What is in the box

### Public website
| Area | Files |
| --- | --- |
| Home page | `index.php` — hero slider, notices, campus highlights, testimonials, CTA |
| School pages | `our-founder.php`, `kjohn-aims.php`, `mes.php`, `principal.php`, `vice-principal.php`, `school-incharge.php`, `infrastructure.php` |
| Admissions | `admission.php`, `online-reg.php` (5-step form with CSRF, honeypot and throttling) |
| Information | `fees-structure.php`, `mandatory-disclosures.php`, `school-particulars.php`, `school-managing-committee.php`, `cash.php`, `transport.php`, `pta.php` |
| People | `staff-list.php` (searchable directory), `tc-leave-record.php` |
| Media | `gallery.php` (albums + lightbox), `recent_news.php`, `recent_events.php` |
| Contact | `contact.php` (validated form → `messages` table, Google Maps) |
| System | `404.php`, `sitemap.php`, `robots.txt`, `.htaccess` |

Shared building blocks live in `include/`:

* `include/db.php` — one database API (`db_row`, `db_all`, `db_value`, `db_query`, …) over
  MySQLi in production and SQLite in the local preview.
* `include/config.php` — bootstrap (session, error policy, database connection).
* `include/app.php` — helpers, menus, security utilities, page components.
* `include/media.php` — `img_variant()` / `bg_image()` generate WebP variants into `cache/img/`.
* `include/icons.php` — one inline SVG sprite, used as `icon('name')`.

### Design system
`assets/css/kjps.css` holds the tokens (colour, spacing, radius, elevation), layout, components
and responsive rules. `assets/js/kjps.js` contains every interaction: navigation, slider,
lightbox, accordions, form validation, table filtering, install banner, scroll progress,
staggered reveals and back-to-top. Fonts are self-hosted in `assets/fonts/` (no CDN requests).

The palette is data-driven: `include/theme.php` turns the row stored in `site_theme` into CSS
custom properties (`--brand-*`, `--accent-*`, text, lines, hero scrims) which `header.php` prints
in a small `<style id="theme-tokens">`. Choosing a theme in *Site settings → Colours & theme*
therefore re-skins every public page — header, buttons, links, hero and footer — with no rebuild.
Motion is CSS-only and honours `prefers-reduced-motion` (reveals, hero entrance, hover lifts).
From 1100px up the layout is full-bleed: the 100px logo and menu span the whole viewport, and every
section's content fills the available width (gutters only) instead of sitting in a fixed column;
long-form prose still uses a readable narrow measure.

The admissions session follows the same pattern: `include/admissions.php` reads
`admission_settings` (falling back to the session that starts this academic year) and exposes
`admission_year()` / `admission_registration_year()`, so every page and every application stores
one consistent year.

### Progressive web app
| File | Purpose |
| --- | --- |
| `manifest.webmanifest` | Standalone display, theme colour, four shortcuts (Apply, Fees, Gallery, Contact) |
| `sw.js` | Precaches the shell, network-first navigations with `offline.html` fallback, stale-while-revalidate for images/CSS/JS. Skips `/admin`. |
| `offline.html` | Friendly offline screen |
| `assets/icons/` | 96 / 192 / 512 px, maskable 512, Apple touch icon, favicon, social card |

Service workers require **HTTPS** (or `localhost`). The install banner appears once the browser
fires `beforeinstallprompt`; dismissal is remembered for the session.

### Content studio (`/admin`)
A single design system in `admin/assets/css/admin.css`, with no third-party admin framework.

| Screen | What it does |
| --- | --- |
| `dashboard.php` | Enquiry chart, unread counts, latest enquiries/inbox, readiness checklist |
| `content.php` / `edit.php` / `delete.php` | Schema-driven lists and forms for slider, news, events, testimonials, footer photos, staff, documents, committees, TC register, school particulars |
| `pages.php` / `page-edit.php` | Single-record pages (admission text, founder, aims, principal, PTA, infrastructure …) |
| `media.php` | Gallery albums, bulk upload, captions, deletion |
| `documents.php` | Hub for mandatory disclosures, fee documents and TC PDFs |
| `applications.php` | Admission enquiry inbox with filters, detail view, follow-up status/notes and CSV export |
| `messages.php` | Contact-form inbox with read/replied/archived states |
| `settings.php` | School details, contact information, logo, statistics, home page copy, “why choose us”, colours & theme, admissions session |
| `users.php` | Accounts and roles (administrator / editor), password change |
| `activity.php` | Audit trail of CMS actions |

`admin/include/modules.php` defines every content module (table, columns, fields, validation).
Adding a content type is a matter of adding one array entry.

---

## 2. Local development / preview

Requirements: Node 20+, Python 3 (for the database build), and the PHP preview runtime that ships
with the repository tooling (`@php-wasm/node`).

```bash
# 1. Build the SQLite mirror of the production database (creates preview/data/.sqlite-mode)
python3 preview/build-db.py

# 2. Install the preview dependencies (first run only)
cd preview && npm install

# 3. Serve the site on http://localhost:8080
node preview/server.mjs

# 4. Screenshot a page (optional; needs Chromium from @sparticuz/chromium)
node preview/shots.mjs http://localhost:8080/index.php /tmp/home 1440 900
```

The presence of `preview/data/.sqlite-mode` switches `include/db.php` to SQLite and enables
verbose PHP errors. Delete that file (or set `KJPS_DB_DRIVER=mysql`) to use MySQL.

### Preview limitations
* Multipart file uploads are not supported by the preview runtime — test uploads on a real PHP
  server.
* Service workers and the install prompt need HTTPS, so they are inactive in the preview.
* The preview keeps a single PHP session, so every browser sees the same signed-in state.

---

## 3. Deployment

1. **PHP 8.1+** with `mysqli`, `gd` (WebP support recommended), `mbstring` and `fileinfo`.
2. Upload the files, then make these folders writable by PHP:
   * `cache/img/` (generated image variants)
   * `uploads/gallery/` (new album photographs)
   * the media folders such as `home_slider/`, `news_image/`, `mandatory_disclosure_gallery/` if
     staff will replace files through the CMS.
3. Import `database/kjohnpipla.sql` into an empty database, then run the CMS migration once:

   ```bash
   mysql -u USER -p DATABASE < database/upgrade-cms-2026.sql
   ```

   The migration is idempotent where MySQL allows it and adds: slider visibility/order, publish
   flags, `messages`, `activity_log`, `site_theme` (the colour palette), `admission_settings`
   (the academic year admissions are open for), login roles/password hashes, indexes, and the
   friendly name for the legacy admin account. The site also creates `site_theme` and
   `admission_settings` automatically the first time they are saved from the admin panel.

   Upgrading a site that already ran an earlier version of this migration? Re-publish the slides
   that build hid, so every uploaded image shows again:

   ```sql
   UPDATE home_slider SET is_active = 1;
   ```

4. Set the database credentials with environment variables (`KJPS_DB_HOST`, `KJPS_DB_USER`,
   `KJPS_DB_PASS`, `KJPS_DB_NAME`, `KJPS_DB_PORT`) or edit `include/config.php`.
5. Sign in at `/admin/` with the existing account (`adminkjps`). The first successful sign-in
   upgrades the stored plain-text/legacy password to a `password_hash()` value. **Change the
   password immediately** in *Users → Change my password*, and create individual accounts for
   office staff.
6. Remove any leftover development files from the server (`preview/`, `add-staff.php` is already
   deleted in this branch).

`.htaccess` sends unknown routes to `404.php`, sets security headers, long-lived cache headers for
static assets, blocks PHP execution inside media folders, and rewrites `service-worker.js` /
`sitemap.xml`. `admin/include/` and `uploads/` are explicitly protected.

---

## 4. Editing content

* **News / events** — headline, date, optional cover image, rich text story, publish toggle.
  Unpublished items disappear from the home page, listing pages and sitemap immediately.
* **Home slider** — ideal slide size is **2000 × 1125 px (16:9)**, minimum 1200 × 675 px.
  Picking a photo opens a crop dialog (drag/zoom, exports exactly 1920 × 1080); "Use whole photo"
  keeps the original. Either way the public home page **never crops** the picture: desktops show it
  contained beside the headline, phones show it edge-to-edge at its natural ratio with the text below.
  **Every published slide is shown** (no cap on the number of slides); the order column sets the
  running order and the arrows/dots/counter sit in a bar underneath the photographs.
* **Gallery** — create an album, upload several photographs at once, add captions, delete shots.
  New uploads are stored under `uploads/gallery/<album-id>-<slug>/`.
* **Documents** — attach a PDF per row; the public page renders a download list with file size.
* **Pages** — one form per page; the rich-text editor supports headings, lists, links and quotes.
  Pasted content from Word/Google Docs is cleaned before saving.
* **Settings** — school name, address, phone numbers, email, map embed URL, logo, statistics and
  the home page copy. These values feed the header, footer, contact page and metadata.
* **Admissions session** — the academic year admissions are open for, e.g. **2026–27**. Saving it
  updates the home hero, quick links, admission and fee pages, footer and every call-to-action,
  and stamps that year (stored as `26-27`) on each new online application as its registration
  year. Older applications keep the year they were submitted with; the panel shows a live preview
  of the labels and the registration code before you save.
* **Colours & theme** — six ready-made palettes (Royal indigo, Forest & gold, Ocean blue,
  Maroon & marigold, Graphite & copper, Teal & coral) plus custom primary/accent hex colours, with
  a live preview of the header and hero. Saving repaints the whole public site instantly; the
  browser theme colour (`<meta name="theme-color">`) follows too.
* **Enquiries** — filter by status/class, open a record, add office notes, mark contacted/admitted,
  export the filtered list to CSV.
* **Users** — administrators manage accounts; editors can publish content and edit their own
  password but cannot manage users or settings.

---

## 5. Security notes

* All CMS forms use CSRF tokens; destructive actions are POST-only and logged.
* Passwords use `password_hash()`/`password_verify()` with automatic rehashing. Legacy plain-text
  values are migrated on first sign-in.
* Login is throttled (five failures → five-minute lockout) and sessions are regenerated on sign-in.
* Uploads are validated by extension, size, and `getimagesize()` for images; filenames are
  slugified. PHP execution inside upload/media directories is denied by `.htaccess`.
* Dynamic output is escaped with `e()`; rich text is sanitised (scripts, event handlers and
  `javascript:` URLs are stripped).
* `error_reporting(0)` and the old unsafe `add-staff.php` are gone. `admin/include/` is not
  web-accessible.

---

## 6. Verifying a change

```bash
# HTTP status + PHP notices for a page
curl -s http://127.0.0.1:8080/contact.php -o /tmp/page.html -w "%{http_code}\n"
grep -E "Fatal error|Uncaught|Warning" /tmp/page.html

# Screenshots at desktop and phone widths
node preview/shots.mjs http://127.0.0.1:8080/index.php /tmp/home 1440 900
node preview/shots.mjs http://127.0.0.1:8080/admin/dashboard.php /tmp/cms 390 844
```

After changing CSS or JS, bump `VERSION` in `sw.js` so returning visitors receive the new shell.
