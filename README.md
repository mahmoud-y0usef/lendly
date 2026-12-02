# Lendly

A small lending log for a shop that lends or rents out tools and equipment. Track what is out, who has it, when it is due, and the late fee when it comes back. Built with Laravel.

> There is no hosted demo: this is a server-side Laravel app, so run it locally (steps below, about a minute).

![Items](screenshots/desktop-items.png)

## Features

- Items with a deposit and a late fee per day
- Lend an item to a borrower with a due date. An item that is out can't be lent again, and a due date can't be before the lend date
- Mark it returned: the late fee is whole days late times the item's daily fee (nothing if on time). Returns can't be dated before the lend
- Dashboard: items, out now, overdue, late fees charged, with filters (All, Available, Out, Overdue)
- Loan history per item
- Money is stored as integer cents

| Return with a late fee | Phone |
|---|---|
| ![Returned](screenshots/desktop-returned.png) | ![Phone](screenshots/mobile-items.png) |

## Stack

Laravel 13, PHP 8.4, SQLite, Blade, PHPUnit. No JavaScript build step.

## Run it

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Open http://127.0.0.1:8000. The seeder adds five items, two of them out (one overdue).

## Tests

```bash
php artisan test
```

15 tests (37 assertions): lending and availability rules, late-fee maths, overdue detection, form validation and error messages, dashboard filters and seed data.

Currency lives in `config/lendly.php` (`LENDLY_CURRENCY` in `.env`). There is no login, so keep it on your own machine or behind your own auth.
