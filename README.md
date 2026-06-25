# gallery-laravel

Artist portfolio website (gallery, products, exhibitions, miscellany and artist
profiles), **ported from Django to Laravel**, containerized with **Podman Compose**
and **PostgreSQL**.

## Stack

- Laravel 11 (PHP 8.3) · PostgreSQL 16
- Blade templates · Eloquent ORM
- php-fpm + nginx for production

## Development

```bash
podman compose up -d        # app on http://localhost:8092
podman logs -f gallery-laravel-web
```

On first `up`, the container runs `composer install`, applies migrations and starts
`php artisan serve`. Create an admin user and the singleton settings row:

```bash
podman exec -it gallery-laravel-web php artisan db:seed          # admin@example.com / admin1234
# or a custom admin:
podman exec -it gallery-laravel-web php artisan app:create-admin <username> <email> <password>
```

Common artisan commands inside the container:

```bash
podman exec -it gallery-laravel-web php artisan migrate
podman exec -it gallery-laravel-web php artisan tinker
```

## Production

See **[DEPLOY.md](DEPLOY.md)** for the full guide (php-fpm + nginx, environment
variables, HTTPS and backups).

## Structure

- `app/Models/` — Eloquent models (User, GalleryImage, Product, Miscellany, HeroPhoto,
  SiteSettings, Exhibition, BioPhoto, Follow, categories).
- `app/Http/Controllers/` — one controller per feature area.
- `routes/web.php` — all routes (named to mirror the old Django `app:name` scheme as `app.name`).
- `resources/views/` — Blade templates (`layouts/app.blade.php` is the base; `partials/`,
  `components/`).
- `public/` — front controller + static assets (css, js, vendor, dessign, images) and
  uploaded `media/`.
- `app/Providers/AppServiceProvider.php` — shares `site_settings`, `gallery_images`,
  `gallery_categories`, `hero_photos` with every view (the old Django context processors).
