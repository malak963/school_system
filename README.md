# School Management System

![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-8.x-646CFF?style=for-the-badge&logo=vite&logoColor=white)

A clean and practical school administration platform built with Laravel. The system helps manage students, teachers, classrooms, and school capacity through a secure dashboard and structured CRUD workflows.

## Overview

School Management System provides a focused web interface for daily academic administration. It includes authenticated access, student and teacher records, classroom management, capacity tracking, and a dashboard that summarizes important school activity in one place.

The project is designed with Laravel conventions, Eloquent relationships, Blade views, Tailwind CSS styling, and Vite-powered frontend assets.

## Features

- Secure authentication and user profile management.
- Dashboard with key school statistics:
  - Total students.
  - Total teachers.
  - Total classrooms.
  - Total available capacity.
- Student management:
  - Create, view, update, and delete student records.
  - Store contact information and birth date.
  - Assign students to classrooms.
  - Filter students by classroom.
- Teacher management:
  - Create, view, update, and delete teacher records.
  - Store contact information and specialization.
  - Assign teachers to classrooms.
  - Filter teachers by classroom.
- Classroom management:
  - Create, view, update, and delete classrooms.
  - Track classroom descriptions and capacity.
  - View assigned students and teachers.
- Recent student registrations on the dashboard.
- Classroom load overview with student counts and capacity usage.
- Development seed data for realistic testing.

## Tech Stack

- Backend: Laravel 13
- Language: PHP 8.3+
- Frontend: Blade, Tailwind CSS, Alpine.js
- Asset bundler: Vite
- Database: SQLite, MySQL, or any Laravel-supported database
- Authentication: Laravel Breeze
- Testing: Pest / PHPUnit

## Project Structure

```text
app/
  Http/Controllers/      Application controllers
  Models/                Eloquent models and relationships
database/
  migrations/            Database schema files
  seeders/               Development seed data
resources/
  views/                 Blade templates
routes/
  web.php                Web routes
public/                  Public assets
```

## Main Entities

- Classroom has many students and many teachers.
- Student belongs to one classroom.
- Teacher belongs to one classroom.

These relationships make it easy to track classroom capacity, teacher assignments, and student distribution.

## Installation

Clone the repository:

```bash
git clone https://github.com/malak963/school_system.git
cd school_system
```

Install PHP dependencies:

```bash
composer install
```

Install frontend dependencies:

```bash
npm install
```

Create the environment file:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

Configure your database in `.env`, then run migrations:

```bash
php artisan migrate
```

Optional: seed the database with demo school data:

```bash
php artisan db:seed --class=SchoolSeeder
```

Build frontend assets:

```bash
npm run build
```

Start the local server:

```bash
php artisan serve
```

For active development, run Vite in another terminal:

```bash
npm run dev
```

## Testing

Run the test suite:

```bash
php artisan test
```

Or use the Composer test script:

```bash
composer test
```

## Environment Notes

Do not commit local environment files such as `.env`. Use `.env.example` as the shared template and configure sensitive values locally.

Common local setup values:

```env
APP_NAME="School Management System"
APP_ENV=local
APP_DEBUG=true
```

## Repository

GitHub: [malak963/school_system](https://github.com/malak963/school_system)

## License

This project is open-sourced under the MIT license.
