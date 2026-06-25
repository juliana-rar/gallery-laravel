# CLAUDE.md — gallery-laravel

Artist portfolio website (gallery + products + exhibitions + miscellany + profiles),
**ported from Django to Laravel**. Orchestrated with **Podman Compose**. The project is
**autonomous**: its own git repo, containers, volumes and ports.

All internal names (compose `name:`, containers, volumes, database) are
`gallery-laravel` / `gallerylaravel`.

## Stack

- **Laravel 11** (PHP 8.3), **PostgreSQL 16**.
- **Blade** templates, **Eloquent** ORM.
- **php-fpm + nginx** in production; `php artisan serve` in development.

## Structure

- `app/Models/` — Eloquent models: `User` (custom, email login), `SiteSettings`
  (singleton, `SiteSettings::load()`), `GalleryImage`, `GalleryCategory`, `HeroPhoto`,
  `Miscellany`, `MiscellanyCategory`, `Product`, `Exhibition`, `BioPhoto`, `Follow`.
- `app/Http/Controllers/` — `HomeController`, `AuthController`, `ProfileController`,
  `BioController`, `ExhibitionController`, `GalleryController`, `HeroPhotoController`,
  `MiscellanyController`, `ProductController`.
- `routes/web.php` — all routes. Named to mirror the old Django `app:name` scheme as
  **`app.name`** (e.g. `gallery:gallery_list` → `route('gallery.gallery_list')`).
- `resources/views/` — Blade. `layouts/app.blade.php` is the base layout; `partials/`
  (header, footer, scripts, lang, pagination); `components/`.
- `app/Providers/AppServiceProvider.php` — a `View::composer('*')` shares
  `$site_settings`, `$gallery_images`, `$gallery_categories`, `$hero_photos` with every
  view (replaces Django's three context processors).
- `public/` — front controller + static assets (`css/`, `js/`, `vendor/`, `dessign/`,
  `images/`) and uploaded `media/`.
- `app/Support/GeneratesUniqueSlug.php` — trait porting Django's `generate_unique_slug`.

## Conventions ported from Django

- **Uploads**: stored on the `public` filesystem disk whose root is `public/media`,
  served at `/media/...` (old Django `MEDIA_URL`). Models expose `*_url` accessors
  (`image_url`, `video_url`, `profile_picture_url`); `SiteSettings::url('field')` for its
  file columns.
- **Auth**: email-based login. The login form field is named `username` but holds an
  email; `AuthController` calls `Auth::attempt(['email' => ..., 'password' => ...])`.
- **Combined GET/POST views**: add/edit/profile/login etc. use `Route::match(['get','post'])`
  and branch on `$request->isMethod('post')`, mirroring the original Django views.
- **i18n**: unchanged — client-side ES/EN swap driven by `data-es`/`data-en` attributes
  and `.lang-es`/`.lang-en` blocks (see `partials/lang.blade.php`).

## Configuration

`.env` (Laravel). Key vars: `APP_KEY`, `APP_URL`, `DB_CONNECTION=pgsql`, `DB_HOST` (forced
to `db` in compose), `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
`composer.json` sets `config.policy.advisories.block=false` so installs aren't blocked by
upstream advisories (review before relying on in a hardened deployment).

## Commands

**Development** (`compose.yaml`, host **8092** → 8000, code mounted, `artisan serve`):
```powershell
podman compose up -d
podman compose down
podman logs -f gallery-laravel-web
```
On first `up`, the container runs `composer install`, `php artisan migrate`, then serves.

```powershell
podman exec -it gallery-laravel-web php artisan migrate
podman exec -it gallery-laravel-web php artisan db:seed        # admin@example.com / admin1234
podman exec -it gallery-laravel-web php artisan app:create-admin <username> <email> <password>
podman exec -it gallery-laravel-web php artisan tinker
```

**Production** (`compose.prod.yaml`, needs `.env.prod`, nginx on host **8093**, php-fpm):
```powershell
podman compose -f compose.prod.yaml --env-file .env.prod up -d --build
```

## Identifiers (so it never clashes with other projects)

- Compose project: `gallery-laravel` (dev) / `gallery-laravel-prod` (prod).
- Containers dev: `gallery-laravel-db`, `gallery-laravel-web`.
- Containers prod: `gallery-laravel-db-prod`, `gallery-laravel-web-prod`, `gallery-laravel-nginx-prod`.
- Volumes: `gallerylaravel_dbdata`, `gallerylaravel_vendor` (+ `_prod`).
- Database: `gallerylaravel`. Host ports: dev web **8092**, dev DB **5434**, prod nginx **8093**.

## Notes / gotchas

- The DB starts **empty** (fresh volume); migrations build the schema. Seed an admin to log in.
- Drag-to-reorder endpoints (`gallery/reorder`, `miscellany/reorder`, `products/reorder`)
  are CSRF-exempt (see `bootstrap/app.php`) because they're called via `fetch()`.
- Unauthenticated users are redirected to `route('user_profile.login')` (set in
  `bootstrap/app.php`).
- On Windows, prefer **PowerShell** for `podman exec ... ls /app/...` (the Bash tool
  mangles `/app/...` paths).
