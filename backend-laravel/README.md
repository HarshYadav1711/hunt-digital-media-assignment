# Backend – Laravel Application

This directory contains the Laravel backend used for the internship assignment.

---

## Setup Instructions

1. Start Apache and MySQL using XAMPP
1. Place the project inside `htdocs`
1. Install dependencies:

composer install

1. Configure environment:

cp .env.example .env

php artisan key:generate

1. Import the database from the `database/` folder
1. Start the Laravel server:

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
