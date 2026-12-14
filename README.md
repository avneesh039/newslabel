# Newz Label / ABP News Hindi CMS (CodeIgniter 4 + MySQL)

A full-featured Hindi News Portal & Master CMS built with **CodeIgniter 4** and **MySQL**, featuring:

- **Dynamic Homepage (`/`)**: Auto-sliding hero news carousel, continuous running breaking-news marquee ticker, category filter pills, dark video news carousel with YouTube embeds & HTML5 video playback, separated category sections, daily Word Guess game, live poll, live updates timeline, and newsletter subscription.
- **Dedicated SEO Pages**:
  - Article detail pages at `/news/{slug}` with **Puter.js v2 Text-to-Speech** below the headline, rich HTML formatting, likes, and related stories.
  - CMS-managed footer pages at `/page/about`, `/page/contact`, `/page/privacy-policy`, `/page/terms`, and `/page/live-tv`.
- **Master Admin CMS (`/admin`)**:
  - **Master Panel (`/admin/master`)**: Upload Logo & Favicon (with live preview), adjust Logo Height, customize Primary/Secondary/Header/Topbar/Footer colors, copyright, Live TV, Breaking badge, Newsletter copy, and Daily Word Guess settings.
  - **Homepage Sections & Shuffle (`/admin/sections`)**: Add/edit/delete separated category sections, move up/down, or shuffle section order.
  - **Header & Footer Menus (`/admin/menus`)**: Manage primary, dropdown (`more`), and footer menu items.
  - **Articles (`/admin/articles`)**: Full CRUD with **Quill v2.0.3** rich-text editor, featured image upload, and Lead/Breaking/Published toggles.
  - **Categories (`/admin/categories`)**: Full CRUD with sequence ordering & shuffle.
  - **Videos (`/admin/videos`)**: Fetch videos directly from any YouTube channel (`@handle` or Channel ID) + manual MP4/thumbnail upload.
  - **Pages (`/admin/pages`)**, **Engagement (`/admin/engagement`)**, and **Admin Users (`/admin/users`)** CRUD.

## Quick Setup

1. **Install PHP dependencies**:
   ```bash
   cd cms
   composer install
   ```
2. **Import MySQL Database**:
   Create a database named `abp_cms` (`utf8mb4_unicode_ci`) and import `cms/database/abp_cms_complete_backup.sql`.
3. **Configure Environment**:
   Update `cms/.env` with your MySQL credentials (`database.default.database = abp_cms`).
4. **Run Development Server**:
   ```bash
   cd cms
   php spark serve --port 8080
   ```
5. **Admin Login**:
   Visit `http://localhost:8080/admin/login` (default: `admin@abplive.com` / `admin123`).
