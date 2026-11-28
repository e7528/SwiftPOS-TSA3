# SwiftPOS · TSA3 — Tasks for Today Management System

A Laravel implementation of TSA3 using the supplied SwiftPOS visual foundation.
Includes a today-only Welcome page, a complete date-ordered Task List, a single
user Profile, and a static About page identifying the developer.

The seeder creates **9 tasks across yesterday, today, and tomorrow**, including
**4 tasks for today**, plus **exactly 1 user** in a fresh database. Dates are
calculated at seed time in the configured application timezone, never hardcoded.

After several days, no sample task may be scheduled for the new current date.
That is expected: the home page always filters the actual current date. Run
`php artisan db:seed` to move the sample schedule around the new current day.
The task statuses are `pending`, `in_progress`, and `completed`; `pending` is
the database default when a task is inserted without a status.


## Requirements

- PHP **8.3 or newer** (Laravel 13), Composer 2.
- PHP extensions: Ctype, cURL, DOM, Fileinfo, Filter, Hash, Mbstring, OpenSSL,
  PCRE, PDO, Session, Tokenizer and XML; XMLWriter for the PHPUnit test suite.
- PDO SQLite (`pdo_sqlite`) for the default database, or PDO MySQL (`pdo_mysql`) for MySQL / MariaDB.
- No Node, npm, Vite, CSS CDN, or JavaScript build is needed. CSS and the icon
  are included in `public/` and work without a CDN.

## Quick start (Windows, macOS or Linux)

Extract this ZIP into its own directory. Open a terminal **inside the folder
containing `artisan` and `composer.json`** and run:

```bash
composer install
php setup.php
php artisan serve
```

Open **http://localhost:8000**. Stop the server with Ctrl+C. If port 8000 is in
use, run `php artisan serve --port=8001` and open http://localhost:8001.
Each assignment is an independent project; run them separately or use different
ports. Each uses its own database file and session cookie.

`setup.php` copies `.env.example` only when `.env` is missing, creates writable
folders and a local SQLite file, clears cached configuration, and generates a
fresh application key only if it is blank. It then runs migrations and the sample seeders on the configured database.
No shared application key or real credentials are included.

This is a source distribution: `vendor/` is installed with Composer and is not
bundled. No `composer.lock` was fabricated; the first successful install resolves
compatible dependencies. Commit the resulting lock file to your own repository
for repeatable deployments. The assignment pages are public and read-only;
there is no login required for these activities.

## Configuration

The developer defaults to **Adrien Russel Tan**, following the supplied SwiftPOS
project, whose About page credits A.C. Tan. To change the displayed developer,
edit `APP_DEVELOPER` in `.env`. Application date calculations use
`APP_TIMEZONE=Asia/Manila`; change it if your class requires a different timezone.
Then run `php artisan config:clear`.

### Optional MySQL / MariaDB setup

SQLite is the default for easy local setup. To use MySQL instead, create an
empty database dedicated to this project:

```sql
CREATE DATABASE swiftpos_tsa3 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

After `setup.php` has created `.env`, set:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=swiftpos_tsa3
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

Then run `php artisan config:clear` and `php artisan migrate --seed`.
Migrations and seeders are supplied instead of a database export, as allowed by
the submission instructions. Use one setup path per database; do not import the
old CodeIgniter SwiftPOS database, which has a different schema.

`php artisan db:seed` restores/updates the bundled sample records without
creating duplicate sample entries; it can overwrite edits to those samples.
For a complete reset on a **disposable local database only**, use
`php artisan migrate:fresh --seed`; that command deletes all existing tables.


## Inspect and verify

```bash
php artisan route:list --except-vendor
php artisan view:cache
composer test
```

`composer test` runs the included PHPUnit feature suite. Tests use an isolated, in-memory SQLite database and never the configured local or production database.
The four main routes below should return HTTP 200. Unknown routes return 404.
The `/up` endpoint is Laravel's additional health route.

| URL | Controller | View / behavior |
| --- | --- | --- |
| `/` | `TaskController::welcome` | Only today's tasks |
| `/tasks` | `TaskController::index` | Every task, date ascending then ID |
| `/profile` | `ProfileController::show` | Single seeded user |
| `/about` | `PageController::about` | Static developer and system information |

## Structure and assessment mapping

| Requirement | Implementation |
| --- | --- |
| Tasks: title, status default pending, task_date, timestamps | `database/migrations/2026_01_01_000002_create_tasks_table.php` |
| Users: unique username, full_name, email | `database/migrations/2026_01_01_000001_create_users_table.php` |
| At least 8 tasks, at least 3 dates, exactly 1 user | `database/seeders/TaskSeeder.php`, `UserSeeder.php`, `DatabaseSeeder.php` |
| Task and User Eloquent models | `app/Models/Task.php`, `app/Models/User.php` |
| Date filter using the configured current date | `Task::scopeForToday`, called by `TaskController::welcome` |
| All tasks ordered by date | `TaskController::index`, `resources/views/tasks/index.blade.php` |
| Distinct Welcome / List / Profile / About views | `resources/views/tasks/welcome.blade.php`, `tasks/index.blade.php`, `profile/show.blade.php`, `pages/about.blade.php` |
| Feature coverage | `tests/Feature/TaskManagementTest.php` |

Shared layout: `resources/views/layouts/app.blade.php`; local stylesheet:
`public/css/app.css`. Views escape dynamic content with Blade `{{ }}`. The
navigation works on desktop and mobile without a JavaScript dependency.

## Hosting and submission

1. Create a GitHub repository and commit these raw project files. Keep `.env`,
   `vendor/`, generated caches, logs and local database files out of Git.
2. Deploy to a PHP 8.3+ host with Composer support. The **document root must be
   `public/`**; do not expose the project root. Apache can use the included
   `.htaccess`; Nginx should send missing-file requests to `public/index.php`.
3. Set `APP_ENV=production`, `APP_DEBUG=false`, the correct HTTPS `APP_URL`,
   your own `APP_KEY`, and host database credentials. Ensure `storage/` and
   `bootstrap/cache/` are writable by the web process. Use
   `SESSION_SECURE_COOKIE=true` with HTTPS.
4. Run `composer install --no-dev --optimize-autoloader`, then
   `php artisan key:generate` once if the key is not already set.
   On the new dedicated database, run `php artisan migrate --seed --force` once; later migrations can use `php artisan migrate --force`.
5. Run `php artisan config:cache` and `php artisan view:cache`, visit every route,
   and submit the actual repository URL and hosted application URL required by
   the assignment.

**Repository and hosted URLs have not been created by this ZIP.** Those two
external submission items must be completed in your own accounts. This package
contains the implementation, setup instructions, migrations/seeders where needed,
and tests. See `VERIFICATION.md` for exactly what was checked during preparation.

## Troubleshooting

- `php` not found: install PHP and add it to PATH. Check `php -v` and
  `php --ini` to confirm the CLI version and active configuration.
- `could not find driver`: enable `pdo_sqlite` (or `pdo_mysql` for MySQL)
  in the active PHP configuration, then restart the server.
- `No application encryption key`: run `php artisan key:generate`.
- Missing table: run `php artisan migrate --seed` against this project's new database.
- Write permission error: allow the PHP process to write to `storage/`,
  `bootstrap/cache/`, and, for SQLite, the `database/` folder and database file.
- Changed `.env` but nothing changed: run `php artisan config:clear`.

Based on the supplied SwiftPOS-TFA4 project. See `THIRD_PARTY_NOTICES.md` and
`LICENSE` for origin and retained license information.
