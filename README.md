# advanced-full-stack

## Coursecraft — Week 1

A Laravel 12 application for the first workshop: managing student and course records with HTML forms, HTTP routes, server-side validation, database migrations, and Blade views.

Week 1 deliberately treats students and courses as **independent resources**. There is no enrollment table, foreign key, or many-to-many relationship yet; that is left for a later workshop.

## Data captured

- **Student:** name, email, phone, address, date of birth, creation time, and last update time.
- **Course:** name, description, category, duration, difficulty (Easy, Medium, Hard), availability, creation time, and last update time.

## Requirements

- PHP 8.2 or newer with the PDO MySQL extension
- Composer
- MySQL 8 or a compatible MariaDB server

## Run locally

1. Create the MySQL database:

   ```sql
   CREATE DATABASE coursecraft CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. Install PHP dependencies and configure the local environment:

   ```sh
   composer install
   cp .env.example .env
   php artisan key:generate
   ```

   On Windows PowerShell, copy the environment file with `Copy-Item .env.example .env`.

3. Set `DB_USERNAME` and `DB_PASSWORD` in `.env` to match your MySQL account, then create the tables and sample records:

   ```sh
   php artisan migrate --seed
   ```

4. Start the development server:

   ```sh
   php artisan serve
   ```

5. Visit <http://127.0.0.1:8000>.

## Week 1 features

- Separate student and course create, list, detail, edit, and delete flows
- Required-field, email uniqueness, date, and course-difficulty validation
- Search, course status/difficulty filters, and paginated lists
- Responsive Blade interface with feedback messages and delete confirmation
- MySQL migrations and repeatable example seed data

Authentication, REST API endpoints, device APIs, asynchronous UI updates, and student-course relationships are later-workshop topics and are intentionally not included in this Week 1 foundation.
