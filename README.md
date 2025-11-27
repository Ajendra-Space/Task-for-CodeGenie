# Assessment Implementation

This code base converts the supplied Minimal Admin theme into a functional PHP application that satisfies the three technical assessment tasks.

## Getting started

1. Import `sql/assessment_database.sql` into MySQL and create a database named `assessment` (or update the constants inside `config.php` to match your database name and credentials).
2. Place the project inside your web root (e.g. `C:\wamp64\www\web`) and ensure PHP has write access to the session directory.
3. Browse to `/web/login.php` and authenticate with any user contained in `assdt_users`. Passwords are stored as MD5 hashes (see the dump for sample values).

## Features

- **Q1:** `login.php` uses the provided theme plus jQuery AJAX submission to `api/login.php`. Dashboard and all question pages require an authenticated session and redirect appropriately.
- **Q2:** Sidebar items on every authenticated page come directly from the `assdt_sidebar` table (see `includes/sidebar.php`). Changing records in the database instantly updates the UI.
- **Q3:** `Assessment/qthree.php` renders a pivot-style report using DataTables. Users can select any date range which triggers `api/service-report.php` to aggregate `transamt` values per user and service type.



## User Login details

- **Email** `admin@gmail.com`
- **Password** `admin@123`



