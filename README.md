# 📖 Folio — Library Book Borrowing Log

A Laravel app for a school librarian to manage books and track borrowing, returns, and overdue items.

**Group members:** _(your names here)_

## Features
- Books CRUD with search + category filter and a live stats dashboard
- Borrow / return with automatic copy counting
- Borrowing log with status filter (All / Borrowed / Overdue / Returned), overdue rows in red, "days late / days left"
- Overdue counter badge in the navbar, colour-coded category chips, quick due-date buttons
- Flash messages and per-field validation errors

## Setup
```bash
git clone <your-repo-url> library-log
cd library-log
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite   # if using SQLite (set DB_CONNECTION=sqlite in .env)
php artisan migrate:fresh --seed
php artisan serve
```

## Screenshots
_(add: Books list, Add/Edit book, Book details, Borrow form, Borrowing log, Overdue filter)_
