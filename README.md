# Laravel Starter Kit

A Laravel 13 starter with Breeze authentication, profile management and a protected dashboard. Spatie Permission is included as a dependency for role-based access development.

## Stack

PHP 8.3+, Laravel 13, Blade, Tailwind CSS, Vite, Breeze, Spatie Permission and Pest.

## Setup

```bash
git clone https://github.com/parth10498/basic-Laravel-setup.git
cd basic-Laravel-setup
composer install
cp .env.example .env
php artisan key:generate
```

Configure your database in `.env`, then run:

```bash
php artisan migrate
npm install
npm run build
php artisan serve
```

## Quality checks

```bash
php artisan test
./vendor/bin/pint --test
```

This is a starter, not a complete SaaS application. Review the code before assuming specific permissions are configured. Never commit credentials.

## Author

[Parth Chaudhari](https://github.com/parth10498) | [Portfolio](https://parth-portfolio-gilt-delta.vercel.app/)

## Project overview

This repository demonstrates a reusable Laravel application foundation with authentication, a protected dashboard and profile management. It is intended as a starting point for business applications rather than a finished product.
