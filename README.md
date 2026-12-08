# 📖 Folio — Library Book Borrowing Log

A Laravel app for a school librarian to manage books and track borrowing, returns, and overdue items.

**Group members:** Joem S. Mendez, Axl Jayne Monteroso

# Features
- Books CRUD with search + category filter and a live stats dashboard
- Borrow / return with automatic copy counting
- Borrowing log with status filter (All / Borrowed / Overdue / Returned), overdue rows in red, "days late / days left"
- Overdue counter badge in the navbar, colour-coded category chips, quick due-date buttons
- Flash messages and per-field validation errors

# Setup
```bash
git clone <repo-url> library-log
cd library-log
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite   # if using SQLite (set DB_CONNECTION=sqlite in .env)
php artisan migrate:fresh --seed
php artisan serve
```


# Screenshots
Day 2
Screenshots/Day_2/Day_2-1.png
Screenshots/Day_2/Day_2-2.png

Day 3
Screenshots/Day_3/Day_3.png
