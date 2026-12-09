# 📖 Folio — Library Book Borrowing Log

A Laravel app for a school librarian to manage books and track borrowing, returns, and overdue items.

**Group members:** Mendez, Joem & Monteroso, Ax'l Jayne

## Features
- Books CRUD with search + category filter and a live stats dashboard
- Borrow / return with automatic copy counting
- Borrowing log with status filter (All / Borrowed / Overdue / Returned), overdue rows in red, "days late / days left"
- Overdue counter badge in the navbar, colour-coded category chips, quick due-date buttons
- Flash messages and per-field validation errors

## Setup

git clone <your-repo-url> library-log

cd library-log

composer install

cp .env.example .env

php artisan key:generate

touch database/database.sqlite   # if using SQLite (set DB_CONNECTION=sqlite in .env)

php artisan migrate:fresh --seed

php artisan serve

## Screenshots
All screenshots are saved in the `screenshots` folder.

**Books List**

![Book List Page 1](screenshots/Book_List_Page_1.png)

![Book List Page 2](screenshots/Book_List_Page_2.png)

**Add/Edit Book**

![Add Book Page](screenshots/Add_Book_Page.png)

![Edit Book Page](screenshots/Edit_Book_Page.png)

**Book Details**

![Book Details Page](screenshots/Book_Details_Page.png)

**Borrow Form**

![Borrow Book Page](screenshots/Borrow_Book_Page.png)

**Borrowing Log**

![Borrowing Log Page](screenshots/Borrowing_Log_Page.png)

![Returned Book Page](screenshots/Returned_Book_Page.png)

**Overdue Filter**

![Overdue Page](screenshots/Overdue_Page.png)
