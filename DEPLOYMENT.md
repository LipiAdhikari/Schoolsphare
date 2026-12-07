# SchoolSphere — Railway Deployment Guide

This guide prepares SchoolSphere for deployment on [Railway](https://railway.com) without changing the application's routes, authentication, roles, database schema, or existing records.

## 1. Deployment shape

| Piece | Choice |
| :--- | :--- |
| Application server | Railway Railpack, which auto-detects Laravel and serves it with FrankenPHP + Caddy |
| Runtime | PHP 8.2+ (the application is tested on PHP 8.2) |
| Database | Railway MySQL 8 |
| Frontend | Vite 7; Railpack runs the `build` script from `package.json` |
| Node.js | 24 (pinned in `package.json` `engines.node` and `.nvmrc`; Railpack reads both) |
| Sessions/cache/queue | Database-backed tables already included in the migrations |
| Health check | `GET /up` |

**No Dockerfile, Procfile, Nixpacks file, or Railway config file is required.** Railpack recognizes `artisan` and `package.json`, installs Composer and npm dependencies, builds the Vite assets, optimizes Laravel caches, runs migrations, creates the storage link, and starts FrankenPHP on Railway's `$PORT`.

## 2. Before deploying

1. **Patch dependency advisories.** The lock file is on Laravel `12.75+` and the patched Symfony 7.4 releases, and `composer audit` must report no advisories before deployment. If a future advisory appears, update only the affected packages, then re-run the full checks:

   ```bash
   composer update <affected/package> --with-dependencies
   composer audit
   php artisan test
   npm run build
   ```

   Do not deploy with unresolved high/medium advisories, and do not jump to a new Laravel or PHP major version as part of a security patch.

2. **Back up the local database.** Do not commit the dump; `.gitignore` now excludes `*.sql`, `*.sql.gz`, and `*.dump`.

   ```powershell
   mysqldump -u root -p --single-transaction --quick --routines --triggers schoolsphere > schoolsphere-backup.sql
   ```

3. **Confirm the mail transport.** Password reset links require SMTP (or another real transport). `MAIL_MAILER=log` only writes the message to the log and cannot deliver reset links.

4. **Confirm locale/timezone.** The application defaults to UTC and English. If the school requires a local timezone or calendar, decide that policy before go-live.

5. **Run the local checks.**

   ```bash
   php artisan test
   npm run build
   ```

## 3. Required environment variables

Set these in the Railway **Variables** tab for the application service. See `.env.production.example` for a copy-ready template.

### Core

| Variable | Value / guidance |
| :--- | :--- |
| `APP_NAME` | `SchoolSphere` |
| `APP_ENV` | `production` |
| `APP_KEY` | Generate with `php artisan key:generate --show`; paste the `base64:...` value |
| `APP_DEBUG` | `false` |
| `APP_URL` | `https://` + the Railway public domain or your custom domain |
| `APP_LOCALE` | `en` (or the confirmed school locale) |
| `APP_FALLBACK_LOCALE` | `en` |
| `APP_FAKER_LOCALE` | `en_US` |
| `APP_MAINTENANCE_DRIVER` | `file` |
| `BCRYPT_ROUNDS` | `12` |

### Logging

| Variable | Value / guidance |
| :--- | :--- |
| `LOG_CHANNEL` | `stderr` so Railway captures application logs |
| `LOG_LEVEL` | `warning` (use `error` for quieter production logs) |
| `LOG_STDERR_FORMATTER` | `\Monolog\Formatter\JsonFormatter` |

### Database

| Variable | Value / guidance |
| :--- | :--- |
| `DB_CONNECTION` | `mysql` |
| `DB_URL` | `${{MySQL.MYSQL_URL}}` (Railway reference to the MySQL service) |

If your Railway MySQL service does not expose `MYSQL_URL`, use the individual values instead:

```text
DB_HOST=${{MySQL.MYSQLHOST}}
DB_PORT=${{MySQL.MYSQLPORT}}
DB_DATABASE=${{MySQL.MYSQLDATABASE}}
DB_USERNAME=${{MySQL.MYSQLUSER}}
DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}
```

### Sessions and cache

| Variable | Value / guidance |
| :--- | :--- |
| `SESSION_DRIVER` | `database` |
| `SESSION_LIFETIME` | `120` |
| `SESSION_ENCRYPT` | `false` (set `true` if required by policy) |
| `SESSION_PATH` | `/` |
| `SESSION_DOMAIN` | `null` |
| `SESSION_SECURE_COOKIE` | `true` (the app is served over HTTPS) |
| `SESSION_SAME_SITE` | `lax` |
| `CACHE_STORE` | `database` |
| `QUEUE_CONNECTION` | `database` |
| `BROADCAST_CONNECTION` | `log` |
| `FILESYSTEM_DISK` | `local` (ephemeral; use S3 when uploads are introduced) |

### Mail

Use your provider's SMTP values:

| Variable | Example |
| :--- | :--- |
| `MAIL_MAILER` | `smtp` |
| `MAIL_SCHEME` | `null` for STARTTLS on port `587`, or `smtps` for implicit TLS on port `465` (`tls` is not a valid scheme) |
| `MAIL_HOST` | `smtp.example.com` |
| `MAIL_PORT` | `587` |
| `MAIL_USERNAME` | SMTP username |
| `MAIL_PASSWORD` | SMTP password |
| `MAIL_FROM_ADDRESS` | `no-reply@your-domain` |
| `MAIL_FROM_NAME` | `SchoolSphere` |

### Build-time

| Variable | Value |
| :--- | :--- |
| `VITE_APP_NAME` | `SchoolSphere` |

Optional Railpack controls:

| Variable | When to use it |
| :--- | :--- |
| `RAILPACK_PHP_EXTENSIONS` | Fallback only: `composer.json` now requires `ext-pdo_mysql`, so Railpack should install it automatically |
| `RAILPACK_SKIP_MIGRATIONS` | Set to `true` only if you disable automatic startup migrations and run them another way |

## 4. Build and start commands

### Recommended: let Railpack handle both

Do **not** set a custom build or start command. Railpack's Laravel integration performs the equivalent of:

**Build**

```bash
composer install --optimize-autoloader --no-scripts --no-interaction
npm install
npm run build
php artisan config:cache
php artisan event:cache
php artisan route:cache
php artisan view:cache
```

Railpack installs development dependencies during the build so Vite and Tailwind are available, then prunes them from the final runtime image. It does not literally run `composer install --no-dev`. Because configuration is cached at build time, `APP_KEY` and other variables must already be set in Railway when the build runs.

**Start**

```bash
php artisan migrate --force        # skipped when RAILPACK_SKIP_MIGRATIONS=true
php artisan storage:link
php artisan optimize:clear
php artisan optimize
# FrankenPHP/Caddy starts on the Railway-provided $PORT
```

Railway injects `$PORT`; do not hard-code `8000`. The health endpoint is `GET /up`.

### Manual fallback (only if you disable Railpack auto-detection)

**Build command**

```bash
composer install --no-dev --optimize-autoloader && npm ci && npm run build && php artisan optimize
```

**Start command**

```bash
php artisan migrate --force && php artisan storage:link && php artisan optimize:clear && php artisan optimize && php artisan serve --host=0.0.0.0 --port=${PORT:-8080}
```

`php artisan serve` is PHP's development server. Prefer the Railpack FrankenPHP default for production. If you must use a custom container, use a FrankenPHP/Caddy image and keep the database migration step in a pre-deploy command.

## 5. Railway setup steps

1. Create a new Railway project.
2. Add a **MySQL** service from the project canvas.
3. Add a new service and connect the GitHub repository for SchoolSphere.
4. Open the application service's **Variables** tab and add the variables from section 3. Add them before the first deploy so the build and startup use the correct environment.
5. In **Settings → Networking**, generate a public domain.
6. Set `APP_URL` to `https://<generated-domain>` and redeploy if the domain was not available when the first deploy ran.
7. In **Settings → Deploy**, set the health check path to `/up`.
8. Keep the default Railpack build/start behavior. Do not add a custom build or start command.
9. Deploy and watch the build logs for Composer, npm, and `php artisan optimize` errors.
10. Open the public URL and verify the login page loads with CSS/JS assets.

### Manual Railway configuration checklist

- [ ] MySQL service created in the same project.
- [ ] Application service connected to the correct repository and branch.
- [ ] Root directory is the repository root (contains `artisan` and `composer.json`).
- [ ] Builder is Railpack (default).
- [ ] No custom build command.
- [ ] No custom start command.
- [ ] Health check path is `/up`.
- [ ] Public domain generated.
- [ ] `APP_URL` matches the public domain and uses `https://`.
- [ ] `APP_KEY` is a fresh production key, not the local key.
- [ ] `APP_ENV=production` and `APP_DEBUG=false`.
- [ ] `DB_URL` references the MySQL service.
- [ ] `SESSION_SECURE_COOKIE=true`.
- [ ] `LOG_CHANNEL=stderr`.
- [ ] Mail transport configured and a password-reset email tested.
- [ ] MySQL backups or point-in-time recovery enabled where required.
- [ ] MySQL public networking disabled after any data import is complete.

## 6. Migrating existing data

Railpack runs `php artisan migrate --force` on startup. That only applies pending migrations; it does not wipe tables and does not run seeders.

For existing SchoolSphere data:

1. Take a full local dump as shown in section 2.
2. Create the Railway MySQL service.
3. Enable temporary public networking (TCP proxy) on MySQL, or use `railway connect MySQL`.
4. Import the dump into the Railway database **before** the first application start, or after the first start if you use a data-only dump:

   ```bash
   mysql -h <host> -P <port> -u <user> -p <database> < schoolsphere-backup.sql
   ```

5. Remove the MySQL public TCP proxy after the import.
6. Start the application and verify row counts and a few known records.

Never run `migrate:fresh`, `db:wipe`, or `php artisan db:seed` against production. Every demo seeder is individually guarded: outside `local`/`testing` it throws before any database write, and the Artisan command exits with a non-zero status even when invoked with `db:seed --class=...`. Real records must be created through the admin portal.

## 7. Creating the first production administrator

The demo accounts (`admin@schoolsphere.test`, etc.) are local fixtures and must not exist in production. Create a real administrator with a one-off command, for example:

```bash
railway run php artisan tinker
```

```php
\App\Models\User::create([
    'name' => 'School Administrator',
    'email' => 'admin@your-domain',
    'password' => \Illuminate\Support\Facades\Hash::make('use-a-strong-unique-password'),
    'role' => 'admin',
    'status' => 'active',
    'email_verified_at' => now(),
]);
```

Change the password after the first login if the initial value was shared.

Public self-registration is disabled. After the first administrator exists, create student, teacher, and parent accounts from the admin **Students**, **Teachers**, and **Guardians** sections. There is no public `/register` route, and the login page tells users that accounts are provided by the school administrator.

## 8. Post-deploy verification

- [ ] `GET /up` returns `200`.
- [ ] Login page loads over HTTPS with CSS/JS assets.
- [ ] Public `/register` returns `404` and self-registration is impossible.
- [ ] Student, teacher, and parent accounts can be created from the admin portal.
- [ ] Login and logout work for each role.
- [ ] Inactive-account access is still denied.
- [ ] Password-reset email arrives and the reset link works.
- [ ] Session cookies are `Secure` and `HttpOnly`.
- [ ] Railway logs show application output and no stack traces.
- [ ] Migrations table contains all expected migrations.
- [ ] Existing records are present if data was imported.
- [ ] No demo accounts exist.
- [ ] A database backup/restore procedure has been tested.

## 9. Security and persistence notes

- `.env` files and SQL dumps are ignored by Git. Never commit real credentials, `APP_KEY`, or database backups.
- Railway's application filesystem is ephemeral. Logs go to `stderr`; sessions and cache use MySQL. There are no upload features today, so no persistent volume is required. If uploads are added, use S3 or a Railway volume.
- No queue worker or scheduler service is needed today. Add a separate worker service if queued jobs are introduced, and a cron service if `routes/console.php` gains scheduled tasks.
- If you run more than one application replica, disable Railpack's startup migrations and run `php artisan migrate --force` as a pre-deploy command to avoid concurrent migration attempts.
- The application forces HTTPS URL generation in production, pins absolute URLs to `APP_URL`, and trusts only Railway's forwarded client IP/proto headers. Do not trust `X-Forwarded-Host` unless your proxy guarantees it.

## 10. Troubleshooting

| Symptom | Check |
| :--- | :--- |
| `500` on every page | `APP_KEY`, `APP_DEBUG=false`, Railway logs |
| CSS/JS missing | Build logs show `npm run build`; `public/build` is generated at build time |
| Database connection error | `DB_CONNECTION=mysql`, `DB_URL` / `MYSQL_URL`, MySQL service health |
| `No application encryption key` | Set a fresh `APP_KEY` and redeploy |
| `419 Page Expired` | Session table exists, `SESSION_DRIVER=database`, cookies not blocked, `APP_URL` correct |
| Redirects or assets use `http://` | `APP_URL` uses `https://`, `SESSION_SECURE_COOKIE=true`, trusted proxy/forced HTTPS code is deployed |
| Password reset not delivered | Mail transport credentials, `MAIL_FROM_ADDRESS`, provider logs |
| Build cannot find `pdo_mysql` | Confirm `composer.json` still requires `ext-pdo_mysql`; if needed set `RAILPACK_PHP_EXTENSIONS=pdo_mysql` and redeploy |
| Migrations run twice on scale-out | Set `RAILPACK_SKIP_MIGRATIONS=true` and use a pre-deploy migration command |
