# Backend – Laravel Application

This directory contains the Laravel backend used for the internship assignment.

---

## Setup Instructions

1. Start Apache and MySQL using XAMPP
2. Place the project inside `htdocs`
3. Install dependencies:
composer install
4. Configure environment:
cp .env.example .env
php artisan key:generate
5. Import the database from the `database/` folder
6. Start the Laravel server:
php artisan serve --host=da.adlynk.in --port=8000

---

## Routes Implemented

- `/login` → Login page
- `/calendar` → Calendar UI
- Domain-based routing using `Route::domain()`

---

## Notes

- The default Vuexy placeholder page was replaced with a functional calendar UI
- The project avoids unnecessary abstractions and focuses on clarity and correctness