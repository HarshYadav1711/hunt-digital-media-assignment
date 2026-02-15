# Hunt Digital Media – Internship Assignment

# Software Development Engineering (Web)

This repository contains the completed internship assignment for the Software Development Engineering (Web) role at Hunt Digital Media.

The project demonstrates backend debugging and setup using Laravel, frontend UI rendering using Blade templates, database integration with MySQL, and browser automation using Selenium (Python).

The focus of this submission is correctness, clarity, and real-world debugging rather than unnecessary complexity.

---

## Tech Stack

- Backend: Laravel (PHP)
- Frontend: Blade, HTML, CSS, JavaScript
- UI Component: FullCalendar
- Database: MySQL
- Automation: Python + Selenium
- Environment: XAMPP (Apache & MySQL)

---

## Project Structure

hunt-digital-media-assignment/

│

├── backend-laravel/ # Laravel application

├── selenium-automation/ # Selenium login automation

├── database/ # SQL dump

├── screenshots/ # Execution proof

├── FINAL_REPORT.pdf # Final submission report

└── README.md


---

## Backend (Laravel)

The Laravel application handles:

- Domain-based routing
- Login page rendering
- Calendar UI rendering
- Database connectivity

A Vuexy template was initially provided and later replaced with a functional calendar UI to demonstrate proper view rendering.

---

## Calendar UI

The `/calendar` route displays an interactive monthly calendar implemented using FullCalendar.

This confirms:

- Correct Laravel routing
- Proper Blade view rendering
- Frontend JavaScript execution

---

## Selenium Automation

A Selenium script automates the login process by:

- Opening the login page
- Locating input fields
- Entering credentials
- Submitting the form

Explicit waits are used to ensure stability on dynamic content.

---

## Key Learnings

- Debugging Laravel environment and Composer issues
- Handling MySQL compatibility and collation errors
- Writing stable Selenium automation scripts
- Structuring a full-stack project professionally

---

### How to Run
1. Clone the repo
2. for Backend:
   cd backend-laravel
   composer install
   cp .env.example .env
   php artisan serve --host=da.adlynk.in --port=8000
3. for Selenium:
   cd selenium-automation
   pip install -r requirements.txt
   python login_automation.py