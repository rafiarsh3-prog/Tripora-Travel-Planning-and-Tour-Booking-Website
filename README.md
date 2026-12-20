# Tripora — Travel Planning and Tour Booking Website

Tripora is a travel planning and tour booking portal. Travelers explore destinations and packages, build itineraries, estimate budgets and send tour booking requests. Administrators, guides, hotel managers and transport providers each get their own workspace to keep the information up to date.

## Tech stack

- PHP (XAMPP / Apache)
- MySQL
- HTML, CSS, JavaScript

## Project structure

```text
config/       Database connection
controllers/  Request handling for each portal
css/          Stylesheets
database/     tripora.sql — database schema and starting data
includes/     Shared header, footer, helpers and profile handling
js/           Client-side scripts
models/       Database access for bookings, hotels, packages, users, etc.
views/        Portal pages (home, login, register, dashboards)
index.php     Entry point
```

## Run locally with XAMPP

1. Copy this project folder into `C:\xampp\htdocs\` and name it `tripora`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open phpMyAdmin and import `database/tripora.sql` — it creates the `tripora_db` database and its tables.
4. Check `config/db.php` matches your local MySQL settings (XAMPP default: user `root`, empty password).
5. Open <http://localhost/tripora> in your browser.
