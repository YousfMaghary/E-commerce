# Filament Admin Panel

This project includes a professional Filament admin panel at `/admin`
(Filament 5.12.7, Laravel 13.47.0, PHP 8.3+).

## Demo admin account (seeded)
- Email: admin@test.com
- Password: Admin123!

Change this password before any real deployment.

## Setup
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

## What was added
- `is_admin` flag on users + `FilamentUser::canAccessPanel()` so only
  administrators can open the panel.
- Filament Resources with full CRUD for Products, Categories and Users
  (forms with validation, searchable/sortable/filterable tables, image upload).
- Dashboard widgets: store statistics, products-by-category chart,
  low-stock products table.
- Seeders: `AdminUserSeeder` (demo admin) and `DemoStoreSeeder`
  (4 categories, 9 demo products). Both are safe to re-run.
- Feature tests in `tests/Feature/FilamentAdminPanelTest.php`
  (run with `php artisan test`).
