# SpendWise — Laravel Expense Tracker

A portfolio-ready Laravel expense tracker with authentication-ready structure, user-owned expenses, categories, dashboard statistics, monthly summaries and CRUD operations.

## Features

- User authentication integration point
- Dashboard with total spending and monthly summary
- Create, edit and delete expenses
- Expense categories
- Date and amount tracking
- Search and filter expenses
- User-owned records
- Server-side validation
- Eloquent relationships
- Responsive Blade interface

## Technologies

- Laravel
- PHP
- Blade
- Eloquent ORM
- MySQL / SQLite
- HTML5
- CSS3

## Laravel Concepts Demonstrated

- MVC architecture
- Authentication middleware
- Resource controllers
- Route model binding
- Form validation
- Eloquent relationships
- Query scopes / filtering
- Database migrations
- Blade templates
- User ownership / authorization pattern

## Important

This package contains the custom application layer. Create a fresh Laravel application first, then copy these files into it.

For authentication, install Laravel Breeze in the fresh app:

```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
npm install
npm run build
php artisan migrate
```

Then copy this package into the project.

See [SETUP.md](SETUP.md) for full steps.

## Author

Dinis Chorney
