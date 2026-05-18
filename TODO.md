# TODO — DelphianLogic CRUD

Remaining tasks in priority order.
Legend: 🔴 Critical  🟡 Important  🟢 Nice-to-have

---

## 🔴 Before First Demo

- [ ] **Configure database credentials**
  - Copy `config/database.php` values or create `.env` equivalent
  - Set `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`

- [ ] **Run migrations**
  ```bash
  mysql -u root -p < database/schema.sql
  mysql -u root -p delphian_crud < database/seed.sql
  ```

- [ ] **Point a web server at the project root**
  - Apache: enable `mod_rewrite`, set `AllowOverride All`
  - Or use `php -S localhost:8000` for quick local preview

- [ ] **Add real slide images**
  - Drop JPEG/WebP files into `assets/images/` matching seed paths
  - Or upload via Admin → Slides → Edit each slide

---

## 🟡 Admin Improvements

- [ ] **Admin authentication** — login/logout with sessions (currently open)
- [ ] **Drag-and-drop sort ordering** — jQuery UI Sortable on tabs/slides list,
      AJAX POST to `api/tabs.php` / `api/slides.php` (sort_order field ready)
- [ ] **Image delete on tab icon change** — currently only slides clean up
- [ ] **Pagination on slides list** — for large datasets (> 50 slides)
- [ ] **Bulk delete** — checkbox selection + batch POST handler

---

## 🟡 Frontend Improvements

- [ ] **Prev/Next arrow buttons** on desktop content slider
  - Swiper `navigation:{ nextEl, prevEl }` — add hidden-on-mobile styled arrows
- [ ] **Transition animation between tabs** — fade or slide the column-2 panel
  swap (currently instant display toggle)
- [ ] **Swiper autoplay option** — configurable via DB (add `autoplay` column to tabs)
- [ ] **Touch support on desktop image panel** — currently `allowTouchMove: false`
- [ ] **SEO: Open Graph + JSON-LD** meta tags in `partials/head.php`

---

## 🟢 Architecture / Infra

- [ ] **Environment variable support** — use `$_ENV` or `vlucas/phpdotenv`-style
      `.env` file loader instead of `getenv()` for better portability
- [ ] **Admin session-based auth** — simple `admin_users` table + bcrypt passwords
- [ ] **Unit tests** — PHPUnit tests for `Model::create/update/delete` and
      `Slide::validate()` / `Tab::validate()`
- [ ] **CSP header** — add Content-Security-Policy to `.htaccess` once CDN
      hashes are pinned
- [ ] **WebP conversion on upload** — auto-convert JPEG/PNG to WebP using GD/Imagick
- [ ] **Image resizing** — enforce 1400×642 px max via `imagecopyresampled()`
- [ ] **Rate limiting on API** — simple counter in session or Redis
- [ ] **Error log** — route PHP errors to `logs/error.log` instead of screen

---

## ✅ Already Done

- [x] Database schema + seed data (`database/schema.sql`, `database/seed.sql`)
- [x] PDO singleton (`classes/Database.php`)
- [x] Abstract base model with full CRUD (`classes/Model.php`)
- [x] Tab model with `withSlides()` / `allWithFirstSlide()` / `validate()`
- [x] Slide model with `byTab()` / `handleImageUpload()` / `validate()`
- [x] Bootstrap (`bootstrap.php`) with `e()`, `redirect()`, `jsonResponse()`, CSRF helpers
- [x] Frontend: 3-column desktop layout (tabs ← content slider ← image panel)
- [x] Frontend: mobile accordion with bg-image slides + overlay text
- [x] Swiper content↔image sync (controller pattern)
- [x] Keyboard navigation (arrow keys, Enter/Space on tabs)
- [x] Admin dashboard with counts
- [x] Admin tabs list + create/edit/delete (CSRF + PRG)
- [x] Admin slides list + create/edit/delete (CSRF + PRG + image upload)
- [x] JSON API for tabs and slides (GET/POST/PUT/DELETE)
- [x] SVG icons: Learning, Technology, Communication, Default
- [x] `.htaccess` security (block PHP in uploads, deny config/classes/database)
- [x] Moodboard design tokens in `assets/css/variables.css`
