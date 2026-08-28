# Local Setup

## 1. Create a fresh Laravel app

```bash
composer create-project laravel/laravel spendwise
cd spendwise
```

## 2. Install Laravel Breeze

```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
npm install
npm run build
```

## 3. Copy this package into the fresh app

Copy/replace:

```text
app/
database/
public/css/
resources/views/
routes/web.php
```

## 4. Configure database

For MySQL in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=spendwise
DB_USERNAME=root
DB_PASSWORD=
```

Create the database `spendwise`.

Or use SQLite:

```env
DB_CONNECTION=sqlite
```

Then:

```bash
touch database/database.sqlite
```

## 5. Run migrations

```bash
php artisan migrate
```

## 6. Start Laravel

```bash
php artisan serve
```

Open the local URL shown in Terminal.

## Notes

- Routes are protected with `auth` middleware.
- Expenses belong to the authenticated user.
- GitHub Pages cannot run Laravel/PHP.
