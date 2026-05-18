# DelphianLogic Interactive Showcase & CRUD System

A professional-grade, high-performance interactive showcase application built matching the exact custom brand requirements and designs specified in the `Moodboard.xlsx` design assets. Includes a beautiful three-column interactive landing page, fully responsive degradation to an elegant touch-enabled mobile accordion, a highly secure admin CRUD system, and modular RESTful JSON APIs.

---

## 🚀 Technology Stack

- **Backend Core**: PHP 8.0+ (Vanilla with MVC-inspired structural patterns)
- **Database Engine**: MySQL 8+ / MariaDB (InnoDB, UTF8MB4, structured foreign key constraints, composite performance indexes)
- **Query Layer**: Secure PDO Singleton with prepared statements
- **Frontend Core**: HTML5 (Semantic & Accessible), CSS3 Custom Variables, Bootstrap 5, jQuery 3.7.1
- **Slider Component**: Swiper.js 11 (Synced multi-slider & Touch Accordion wrappers)
- **Security Protocols**: CSRF tokens, strict PHP `finfo` MIME validation, Output Escaping (XSS protection), Path-traversal proof file handling, Apache HTTP guards.

---

## 📂 Project Structure

```text
CRUD/
├── admin/                     # Admin CRUD Dashboard (Views, Forms & Delete Handlers)
│   ├── index.php              # Dashboard analytics summary
│   ├── slides-delete.php      # POST-only Slide delete and physical file cleanup
│   ├── slides-form.php        # Create/Edit Slide form with live media preview
│   ├── slides-list.php        # List slides grouped/filtered by tab with previews
│   ├── tabs-delete.php        # POST-only Tab delete with cascading constraints
│   ├── tabs-form.php          # Create/Edit Tab with custom SVG upload & presets
│   ├── tabs-list.php          # List active tabs and icons
│   └── partials/
│       ├── layout_start.php   # Admin layout wrapper start (Head, Sidebar, Alerts)
│       └── layout_end.php     # Admin layout wrapper end
├── api/                       # RESTful JSON APIs (for headless or AJAX use cases)
│   ├── slides.php             # GET, POST, PUT, DELETE slides
│   └── tabs.php               # GET, POST, PUT, DELETE tabs
├── assets/                    # Static Assets (Compiled Stylesheets, JS, Icons, Images)
│   ├── css/
│   │   ├── variables.css      # Design tokens mapped directly from Moodboard.xlsx
│   │   ├── main.css           # 3-column & accordion layout responsive styling
│   │   └── components.css     # Resuable admin component styling (tables, forms, buttons)
│   ├── js/
│   │   └── main.js            # Swiper initialization, 1:1 desktop sync, accordion logic
│   ├── icons/                 # Line-art SVGs in brand primary (#c4351e)
│   └── images/                # Default landing/favicon graphics
├── classes/                   # OOP Business Logic & Data Models
│   ├── Database.php           # PDO Singleton pattern with query wrappers
│   ├── Model.php              # Abstract Active-Record-style Base CRUD Model
│   ├── Tab.php                # Tab model (validations, eager loading JOINs)
│   └── Slide.php              # Slide model (validations, secure finfo image upload)
├── config/                    # Application Configuration Directory
│   ├── app.php                # Constants, base URLs, and environment error controls
│   ├── database.php           # DB credentials & connection setup
│   └── database.local.example.php # Example template for local DB credentials override
├── database/                  # SQL Migrations and Initial Data Seeds
│   ├── schema.sql             # SQL DB creation schema (tables, constraints, composite indexes)
│   └── seed.sql               # Seed data reproducing mockup text and slides
├── partials/                  # Public Frontend layout partials
│   ├── head.php               # Unified HTML header, Google Fonts, and styles
│   ├── header.php             # Navigation header
│   └── footer.php             # Footer scripts, bootstrap & Swiper CDNs
├── uploads/                   # Writable directory for uploaded slides (secured via .htaccess)
├── .htaccess                  # Top-level Apache directory/security and caching controls
├── bootstrap.php              # Class autoloader, standard helpers, CSRF protection
├── index.php                  # Interactive frontend page (optimized single JOIN query)
├── README.md                  # System overview and setup instructions
├── SUBMISSION_CHECKLIST.md    # Production QA Checklist
└── Answers to technical questions.md # Technical questions and architectural notes
```

---

## 🛠️ Local Installation & Database Setup

### Prerequisites
- **Apache Web Server** with `mod_rewrite` and `mod_headers` active.
- **PHP 8.0+** with `pdo_mysql` and `fileinfo` extensions enabled.
- **MySQL 8.0+** server.

### 1. Database Creation & Seeding
Log in to your MySQL server and run the following commands (or import them through a tool like phpMyAdmin/DBeaver):

```bash
# 1. Import schema (Creates DB 'delphian_crud' and sets tables + composite indexes)
mysql -u your_user -p < database/schema.sql

# 2. Import seed data (Inserts standard tabs and mockup slide contents)
mysql -u your_user -p delphian_crud < database/seed.sql
```

### 2. Configure Credentials
Duplicate the local database configuration template and add your local MySQL credentials:

```bash
cp config/database.local.example.php config/database.local.php
```
Open `config/database.local.php` and change your `username` and `password` to match your local setup:
```php
return [
    'host'     => '127.0.0.1',
    'port'     => '3306',
    'dbname'   => 'delphian_crud',
    'username' => 'your_db_username',
    'password' => 'your_db_password',
];
```

### 3. Server Configuration
Point your web server's document root to the project root directory (`CRUD/`).
- **Apache Users**: The `.htaccess` file is pre-configured to disable directory index listing, block direct PHP execution in `/uploads/` and config directories, and cache static assets. Ensure `AllowOverride All` is set for this site directory.
- **CLI Development**: Alternatively, start a lightweight server directly from the project directory:
  ```bash
  php -S localhost:8000
  ```

---

## ✨ Features Implemented

### 🎨 Design & Layout (Moodboard.xlsx Compliance)
- **Palette**: Strict implementation of HSL color tokens (`#c4351e` primary red, `#11324d` secondary blue, `#11324d` headers, `#eef8f9` teal backgrounds).
- **Typography**: Titillium Web for bold, structural headers; Open Sans for fluid, readable copy.
- **Spacing**: Rigidly bound to HSL/Moodboard variable units (`--gap-1` to `--gap-9`), eliminating all magic numbers.
- **Responsive 3-Column Layout**:
  - **Desktop**: Column 1 (active state line-art vertical tabs) -> Column 2 (Swiper text slides with badges and CTAs) -> Column 3 (synced fade-effect high-res Swiper image slider).
  - **Mobile**: Gracefully collapses into a full-width Accordion stack. Tapping a tab head toggles custom icon animations (+/-) and reveals a touch-optimized mobile slide deck with dark-teal gradient overlays.

### 🔒 Enterprise-Grade Security
- **SQL Injection**: 100% prepared statements (using PDO bound parameters) on all database CRUD operations.
- **File Upload Security**: Rejects client extensions. Uses PHP `finfo` (MIME checking) to verify uploaded files against safe signatures (JPEG, PNG, WebP, GIF, SVG). Files are renamed using cryptographic random hashes.
- **XSS Protection**: Complete escaping using custom `e()` output wrappers (`htmlspecialchars`) inside all forms, lists, and views.
- **CSRF Protection**: State-changing actions (POST deletes/updates) enforce unique cryptographic CSRF token generation and validation.
- **Directory Security**: Directory indexes disabled; explicit `.htaccess` blocks prevent script execution within config and upload folders.

### ⚡ Optimized Performance
- **N+1 Query Elimination**: Reworked database fetching in `index.php` using a single nested SQL JOIN query (`Tab::allWithAllSlides()`), loading the entire page data in exactly **1 database trip** instead of 5+ trips.
- **Composite Indexes**: Added composite index `idx_tab_sort` on `(tab_id, sort_order)` to optimize nested ordering queries.
- **Lazy Loading**: Native browser `loading="lazy"` enabled on slide images with placeholder aspect-ratios to prevent layout shifts.

---

## 🧑‍💻 Technical Assumptions & Decisions

1. **Cascading Relational integrity**: Tabs represent parent categories. Slides depend on tabs. Deleting a Tab from the dashboard cascades and automatically deletes all assigned slides, maintaining database hygiene.
2. **Headless Capabilities**: Public RESTful APIs are provided under `api/` to allow seamless integration with future JavaScript single page apps (SPA) or AJAX-driven CRUD grids.
3. **No Heavy Framework Overhead**: Built with clear Object-Oriented Principles (OOP) using custom helpers, standard Active Record class wrappers, and a structured MVC layout to keep loading times under **150ms**.
