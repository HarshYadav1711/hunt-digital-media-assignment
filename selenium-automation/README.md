# Selenium Automation – Login Flow

This directory contains a Python Selenium script that automates the login process for the Laravel application.

---

## Setup Instructions

1. Install Python 3.10+
1. Install dependencies:

pip install -r requirements.txt

1. Ensure Google Chrome is installed
1. Download ChromeDriver matching your Chrome version
1. Update the driver path inside `login\_automation.py`

---

## Script Functionality

The script performs the following steps:

- Opens the login page
- Waits for email and password fields
- Enters credentials
- Submits the login form

Explicit waits are used to handle dynamic elements.

---

## Notes

- The script is intentionally kept simple and readable
- Designed for reliability rather than speed
