# Production deployment — gallery-laravel

Laravel app served by **php-fpm** behind **nginx**, with **PostgreSQL**, orchestrated by
**Podman Compose**. Everything runs in containers; nothing is installed on the host.

## 1. Requirements

- `podman` and `podman compose`.
- Ports: the stack exposes only **8093** (nginx). Map it to 80/443 with your reverse
  proxy/firewall, or change the port in `compose.prod.yaml`.

## 2. Configure environment

```bash
cp .env.prod.example .env.prod
# edit .env.prod with real values
```

Generate an `APP_KEY` (needs a PHP/Laravel container or local PHP):

```bash
podman run --rm -v "$PWD":/app -w /app php:8.3-cli php artisan key:generate --show
# paste the base64:... value into APP_KEY in .env.prod
```

Set at minimum: `APP_KEY`, `APP_URL`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
Keep `DB_HOST=db`.

> `.env.prod` contains secrets and is in `.gitignore`. Never commit it.

## 3. Bring up the stack

```bash
podman compose -f compose.prod.yaml --env-file .env.prod up -d --build
```

On start, the `web` container runs:

1. `composer install --no-dev --optimize-autoloader`
2. `php artisan migrate --force`
3. `php artisan config:cache && php artisan route:cache`
4. `php-fpm`

nginx serves `public/` (static + uploaded `media/`) and proxies PHP to php-fpm.

## 4. First run: admin user

```bash
podman exec -it gallery-laravel-web-prod php artisan app:create-admin <username> <email> <password>
```

## 5. Operations

```bash
# Logs
podman logs -f gallery-laravel-web-prod
podman logs -f gallery-laravel-nginx-prod

# Migrations after deploying model changes
podman exec -it gallery-laravel-web-prod php artisan migrate --force

# Redeploy a new version
git pull
podman compose -f compose.prod.yaml --env-file .env.prod up -d --build

# Stop
podman compose -f compose.prod.yaml --env-file .env.prod down
```

## 6. HTTPS (recommended)

nginx serves HTTP on 8093. For TLS, put a reverse proxy with a certificate (Caddy,
Traefik, or nginx + certbot on the host) in front, terminating HTTPS and forwarding to
`127.0.0.1:8093`. Once you have real HTTPS, set in `.env.prod`:

```
APP_URL=https://yourdomain.com
SESSION_SECURE_COOKIE=true
```

## 7. Backups

- **Database** (volume `gallerylaravel_dbdata_prod`):
  ```bash
  podman exec -t gallery-laravel-db-prod pg_dump -U $DB_USERNAME $DB_DATABASE > backup_$(date +%F).sql
  ```
- **Uploaded media**: lives in `public/media/` (bind-mounted from the project).

## Notes

- Uploaded files are stored on the `public` filesystem disk, whose root is `public/media`
  and which is served at `/media/...` (mirrors the old Django `MEDIA_URL`).
- Production (`gallery-laravel-*-prod`, port 8093) and development (`gallery-laravel-*`,
  port 8092) use distinct names and volumes, so they coexist without clashing.
