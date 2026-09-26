# نقطة ويب | Nuqtah Web — Laravel

Laravel 13 + Blade + Livewire 4 + Alpine + Tailwind CSS v4 + MySQL. Arabic (RTL) at `/`, English (LTR) at `/en`. Every piece of site content is managed from `/admin`.

## Local setup

```bash
composer install
npm install
cp .env.example .env && php artisan key:generate   # set DB_* (MySQL), APP_URL
php artisan migrate --seed                          # seeds the real site content + admin user
npm run build
php artisan serve --port=8010                       # needs PHP 8.3+ (use C:\php84, not XAMPP's PHP 8.0)
```

Admin login: `admin@nuqtahweb.com` / `password` locally. Set `ADMIN_EMAIL` / `ADMIN_PASSWORD` before seeding in production. If you don't, a random password is printed once.

Tests: `php artisan test` (uses the `nuqtah_web_test` MySQL database, see `phpunit.xml`).

## Structure

| Area | Where |
|---|---|
| Public pages | `app/Http/Controllers/*`, `resources/views/site/*` |
| Section components | `resources/views/components/site/*` (hero, stats, about, services, process, portfolio-card, testimonials, cta, contact, header, footer…) |
| Public Livewire | `app/Livewire/Site` (contact form, portfolio filter) |
| Dashboard | `app/Livewire/Admin/*`, views in `resources/views/livewire/admin`, UI kit in `components/admin` |
| Validation | `app/Http/Requests` (shared by Livewire forms) |
| Permissions | `app/Policies` (admin = everything, editor = content + messages) |
| SEO | `App\Support\Seo` + `<x-seo>`; `/sitemap.xml` and `/robots.txt` are generated |
| Media | `App\Support\MediaService` — uploads become WebP + 480/960/1600px variants in `public/uploads` |
| Translations | UI strings in `lang/{ar,en}/site.php`; content is stored as `*_ar` / `*_en` columns (empty English falls back to Arabic) |

## Blog

The blog is built in: `/blog`, `/blog/category/{slug}` and `/blog/{slug}` (plus `/en/…`), managed in *Dashboard → المدونة*.
- Posts support a cover image, Markdown body, excerpt, category, featured flag, scheduled publishing (a future date keeps the post hidden until then) and per-post SEO.
- The 3 latest published posts appear on the homepage. Posts are included in `sitemap.xml` with `BlogPosting` structured data.
- Posts from an old WordPress blog can be imported later (WordPress REST API or WXR export) if needed.

## Production checklist

- `APP_ENV=production`, `APP_DEBUG=false`. `robots.txt` only allows indexing when `APP_ENV=production`.
- Configure `MAIL_*` so contact-form notifications are delivered. Messages are always saved in the dashboard either way.
- `php artisan optimize` after deploy. Upload limit: raise PHP `upload_max_filesize` / `post_max_size` to at least 12M.
