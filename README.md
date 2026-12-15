# TW Notice Board (Technology Wisdom)

Digital notice board for the Technology Wisdom office — a full-screen TV display plus an admin panel to manage announcements.

## Features (Phase 1)

- Public full-screen board at `/board`
- Auto-rotating notices with priority timing
- Admin login, dashboard, notice CRUD
- Categories with brand colors
- Schedule start/end dates
- Optional notice images
- Board settings (company name, tagline, rotation)

## Requirements

- Laragon (PHP 8.3+, MySQL, Composer)
- PHP `zip` extension enabled

## Setup

1. Create DB (already done if you followed agent setup):

```sql
CREATE DATABASE digital_dashboard CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. `.env` should point to MySQL database `digital_dashboard`.

3. Install & migrate:

```bash
composer install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
```

4. Run the app:

- Laragon: open `http://digital-dashboard.test`
- Or: `php artisan serve` → `http://127.0.0.1:8000`

## Default login

- Email: `admin@technologywisdom.com`
- Password: `password`

## Useful URLs

| URL | Purpose |
|-----|---------|
| `/board` | TV / kiosk display |
| `/login` | Admin login |
| `/admin` | Dashboard |
| `/admin/notices` | Manage notices |

## Brand colors

- Primary: `#0156D1`
- Deep blue: `#002587`
- Sky accent: `#0693E3`
- Urgent: `#F24A4A`
- Font: Poppins
