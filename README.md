# School Hub Management System

School administration web app built with **Laravel 12**, **MySQL**, **Blade** and **plain Tailwind CSS**.

## Features

- Login / logout with role based access (admin, teacher, student) - Spatie Laravel Permission
- Dashboard: statistics, 7-day attendance chart, announcements, upcoming events
- Students and teachers (account + profile), classes, subjects
- Weekly schedules with clash detection
- Attendance per lesson and date
- Grades, and PDF report cards (DomPDF)
- Excel import and export of students (Maatwebsite Excel)
- Announcements and events

## Requirements

PHP 8.2+ (`mbstring`, `pdo_mysql`, `gd`, `zip`, `bcmath`, `xml`, `fileinfo`), Composer 2, Node.js 20+, MySQL 8 / MariaDB 10.6+

## Installation

```bash
git clone <your-repo-url> school-hub && cd school-hub
composer install
npm install
cp .env.example .env
php artisan key:generate
# create an empty database called school_hub, then check DB_* in .env
php artisan migrate --seed
npm run dev          # terminal 1
php artisan serve    # terminal 2 -> http://127.0.0.1:8000
```

Demo accounts (local only, password `password`):

| Role | Email |
|------|-------|
| Admin | admin@schoolhub.test |
| Teacher | alice.johnson@schoolhub.test |
| Student | emma.wilson@schoolhub.test |

## Tests

```bash
php artisan test
```

## Documentation

- [Architecture](docs/ARCHITECTURE.md)
- [ERD](docs/ERD.md)
- [Git workflow](docs/GIT_WORKFLOW.md)

## Screenshots

Add images to `docs/screenshots/` and link them here.

## License

MIT
