# AGENTS.md

Laravel 13 (PHP 8.3) personal finance app with an Indonesian UI. Blade + Alpine.js, Tailwind CSS 3 via PostCSS, Vite 7, MySQL dev DB, Pest 4 tests.

## Source of truth

- Edit the root Laravel app only (`app/`, `routes/`, `resources/`, `database/`, `config/`). `public/` contains a tracked, stale duplicate of the whole app (`public/app`, `public/resources`, etc.) plus deploy artifacts; `public/index.php` boots the root app, so edits under those `public/` copies have no effect.
- `README.md`, `SETUP.md`, `PANDUAN_MENJALANKAN.md`, `PDF_EXPORT_FILTER.md`, `EMAIL_SETUP.md` are Indonesian docs and partly stale (old `finance-app2` path, claims that conflict with current code). Verify against code/config.
- `public/hot` is gitignored but may exist with a stale `http://[::1]:5173` URL. `@vite` uses it and pages lose CSS/JS unless Vite dev server is running; remove it or run `npm run dev`.

## Commands

- Setup: `composer install`, `npm install`, copy `.env.example` to `.env`, `php artisan key:generate`, `php artisan migrate --seed`, `npm run build`. `composer run setup` does everything except seeding. `db:seed` is not idempotent (fixed unique user emails); use `migrate:fresh --seed` to reseed.
- Dev: `composer run dev` runs server + queue + pail + Vite together; or `php artisan serve` and `npm run dev` separately. `npm run build` builds production assets.
- Tests: `phpunit.xml` forces `DB_CONNECTION=sqlite` / `:memory:`, but local PHP 8.3 does not load `pdo_sqlite`, so `php artisan test` and `composer test` fail with `could not find driver`. Either enable `extension=pdo_sqlite` in `C:\laragon\bin\php\php-8.3.36-Win32-vs16-x64\php.ini`, or run Pest directly (artisan spawns child PHP and drops `-d`):
  - All: `php -d extension=pdo_sqlite vendor/bin/pest`
  - Single: `php -d extension=pdo_sqlite vendor/bin/pest tests/Feature/TransactionFormTest.php` (add `--filter=...`)
- Formatter: `php vendor/bin/pint`. No CI workflows, lint script, or typecheck step.
- Frontend: Tailwind 3 is wired through `postcss.config.js` and `@tailwind` directives in `resources/css/app.css`. `@tailwindcss/vite` is installed but unused; don't switch to Tailwind 4 imports or add that plugin to `vite.config.js`.

## Architecture / gotchas

- Auth is Laravel Breeze (`routes/auth.php`, `app/Http/Controllers/Auth`). Every app route requires `auth` + `verified`; `User` implements `MustVerifyEmail`. Both login and register require an arithmetic captcha validated against session key `captcha_result` (tests use `withSession(['captcha_result' => 10])` and submit `captcha => 10`).
- Local `MAIL_MAILER=log`: verification/reset emails land in `storage/logs/laravel.log`, not an inbox.
- Admin routes (`/admin/*` in `routes/web.php`) use `App\Http\Middleware\IsAdmin` directly (no alias in `bootstrap/app.php`); `DashboardController@index` redirects admins to `admin.dashboard`. Admin user-management routes only affect `role=user` accounts (`AdminController::ensureIsManagedUser` aborts 403 for admin targets), and admin listings filter `role=user`.
- Ownership is enforced manually in controllers (queries filter `user_id = auth()->id()`, edit/update/destroy compare ownership and `abort(403)`). There are no policies or gates; follow this pattern for new resources. `Transaction` uses `SoftDeletes` (undo delete posts to `transactions.restore`); use `withTrashed()` when querying deleted rows.
- Flash messages are rendered globally as toasts by `layouts/partials/toasts.blade.php` from `success`/`error`/`warning`; add `->with('undo_url', ...)` to show an inline undo action. Don't add per-view flash banners.
- `User` uses Laravel 13 attributes `#[Fillable(['name', 'email', 'password'])]` and `#[Hidden(...)]`, not `$fillable`/`$hidden` properties. `role` is not fillable, so `User::create([... 'role' => 'admin'])` silently drops it — `DatabaseSeeder` currently does this, leaving `admin@finance.test` with the default `user` role. Use `forceFill([...])->save()` (or add `role` to `#[Fillable]` if intended) instead.
- All app pages use `<x-app-layout>` → `layouts/app.blade.php`, a responsive sidebar shell (`layouts/partials/sidebar.blade.php` + `components/sidebar-link.blade.php`) with a topbar user menu. `layouts/navigation.blade.php` and `layouts/main.blade.php` are older unused layouts — editing them has no UI effect.
- Dark mode uses Tailwind `darkMode: 'class'` (`tailwind.config.js`) with `.dark` toggled on `<html>`. `layouts/partials/theme-init.blade.php` runs in `<head>` (included in `layouts/app.blade.php`, `layouts/guest.blade.php`, and `welcome.blade.php`) to apply `localStorage.theme` (`dark`/`light`) or OS preference before paint. Alpine's global `theme` store (`resources/js/app.js`: `toggle()`, `set(isDark)`, `dark`) powers the reusable `<x-theme-toggle />` button. Views use `dark:bg-gray-900/950`, `dark:text-gray-*`, `dark:border-gray-700/800`, badge variants like `dark:bg-*-500/15 dark:text-*-300`, and cards add `dark:ring-1 dark:ring-gray-800`; generic form controls get dark background/text/border from `@layer base` in `resources/css/app.css`, so inputs inside `.border-red-500` or group/color/range/file types are excluded. `resources/views/reports/pdf.blade.php` stays light-only.
- Report and admin date filters read `start_date`/`end_date` (`Y-m-d`) and default to the current month. PDF export (`GET /reports/export-pdf`, dompdf, `resources/views/reports/pdf.blade.php`) only includes the logged-in user's transactions.
- Transaction search (`transactions.index?search=`) matches description, category name, and type labels (`pemasukan`/`masuk`/`income`, `pengeluaran`/`keluar`/`expense`), and preserves the query string while paginating.
- `.env` points at MySQL (`db_keuanganpilopamyid`), while `.env.example` and tests use SQLite. Be careful with destructive DB commands against `.env`; test runs only touch in-memory SQLite.
