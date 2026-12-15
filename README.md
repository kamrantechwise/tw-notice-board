# TW Notice Board (Technology Wisdom)

Digital notice board for the Technology Wisdom office TV — all cards on one 16:9 screen, managed from a Laravel admin panel.

## Stack

- **Laravel + Blade + Bootstrap** (no React / Vue / Inertia / Vite)
- Plain CSS/JS in `public/`
- MySQL (Laragon)

## Scope (v2)

TV shows these cards together (no page scroll):

1. Company Announcements  
2. HR Notices  
3. Employee Recognition  
4. Events Calendar  
5. Safety Notice  
6. KPI Dashboard  
7. Client Reviews  
8. Welcome Board  
9. Birthdays  
10. Training Updates  
11. Office Updates  
12. Office Photo  

Also: urgent red banner, show/hide cards, admin-only edits, TV refresh within 1 minute, offline last-content cache.

## Setup

```bash
composer install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

## URLs

| URL | Purpose |
|-----|---------|
| `/board` | TV display |
| `/login` | Admin login |
| `/admin` | Dashboard |

## Default login

- Email: `admin@technologywisdom.com`
- Password: `password`

## Brand

- Primary `#0156D1` · Deep `#002587` · Sky `#0693E3` · Urgent `#F24A4A`
- Font: Poppins
