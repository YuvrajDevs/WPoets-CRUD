# Production & Submission QA Checklist

Ensure all items in this checklist are verified before presenting the project to the client or submission board.

---

## 📂 1. Core Codebase & Structure
- [ ] No temporary files (`.DS_Store`, `.tmp`, or scratch scripts) are present in the final package.
- [ ] `database.local.php` is explicitly added to `.gitignore` to protect environment-specific secrets.
- [ ] Class autoloader successfully registers class names in the `classes/` folder without manual `require` definitions in controllers.
- [ ] No hardcoded URLs exist; all paths are absolute URLs derived dynamically using `BASE_URL` and `ASSET_PATH`.

---

## 💾 2. Relational Database & Queries
- [ ] `database/schema.sql` imports cleanly into MySQL 8+ without throwing warnings or syntax errors.
- [ ] Database character set uses `utf8mb4` with collation `utf8mb4_unicode_ci` to support special characters and emojis.
- [ ] Foreign keys on the `slides` table include `ON DELETE CASCADE` and `ON UPDATE CASCADE` constraints so slide management is self-cleaning.
- [ ] High-performance composite indexes are present on the `slides` table (`tab_id`, `sort_order`) and single index is present on the `tabs` table (`sort_order`).
- [ ] Home landing page (`index.php`) loads all tabs and slide structures using exactly **one SQL query** (`Tab::allWithAllSlides()`), completely avoiding N+1 query traps.

---

## 🔒 3. Enterprise Security
- [ ] All database actions use parameterized bindings or secure prepared statements through the `Database::query()` helper.
- [ ] All inputs are strictly sanitized and trimmed. All screen prints are escaped using `e()` (`htmlspecialchars`) to block XSS attacks.
- [ ] CSRF verification helper (`verifyCsrf()`) is called on all POST request handlers inside the administration panel.
- [ ] File uploads use standard PHP `finfo` MIME validation instead of client-supplied browser extensions.
- [ ] Uploaded image names are hashed cryptographically (`random_bytes(12)`), preventing predictable file names.
- [ ] Apache rules are configured to reject direct HTTP index viewing and block script execution inside `/uploads/` and config directories.

---

## 🎨 4. UX & Frontend Pixel Accuracy
- [ ] Active and hover states are present on all tabs, links, and action buttons.
- [ ] All brand elements use specific HSL palette custom properties from the `variables.css` token file.
- [ ] Smooth transitions are present on tab shifts, CTA hovers, and accordion expansion toggles.
- [ ] Column 2 swiper (content) and Column 3 swiper (images) stay in lockstep synchronization. Moving one updates the other instantly.
- [ ] Layout degrades perfectly into an accordion format on viewports under `992px`.
- [ ] Mobile swiper supports touch gestures, drag actions, and has accessible pagination dots.
- [ ] HTML structure is semantic, using correct tags (`<main>`, `<aside>`, `<nav>`, `role="tablist"`, `aria-selected`).

---

## 🛠️ 5. Administrative Dashboard (CRUD)
- [ ] Admin index page shows an accurate statistical snapshot of active tabs and slides.
- [ ] Users can edit existing tabs and slides, and create new ones.
- [ ] Creating tabs allows uploading a custom line-art SVG icon or selecting one of the standard pre-installed icons.
- [ ] Form validations trigger proper validation banners indicating which field has failed criteria.
- [ ] Deleting a slide from the administrative table deletes the record from the database AND physically deletes the image from the `/uploads/` folder.
- [ ] Deleting a tab cascades successfully, automatically removing associated slides.
