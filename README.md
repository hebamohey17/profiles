# Profiles

Laravel application for managing user profiles and resumes. Includes an admin panel (Filament) and a public API for resumes.

## Requirements

- **PHP** 8.2 or higher
- **Composer**
- **Node.js** and **npm** (optional, for frontend assets)
- **Database**: SQLite (default), MySQL, or PostgreSQL

**Using Sail (Docker):**  
If you use [Laravel Sail](https://laravel.com/docs/sail), you only need **Docker** and **Docker Compose**. Sail provides PHP, Composer, and a database in containers—no local PHP or database required. Replace `php artisan` and `composer` with `./vendor/bin/sail artisan` and `./vendor/bin/sail composer` (or create an alias: `alias sail='./vendor/bin/sail'`).

## Getting Started

### 1. Clone and install dependencies

```bash
git clone <repository-url>
cd profiles
composer install
```

**With Sail:**

```bash
./vendor/bin/sail up -d
# Then use sail for artisan and composer, e.g.:
./vendor/bin/sail artisan migrate --seed
```

### 2. Environment setup

```bash
cp .env.example .env
php artisan key:generate
```

With Sail: `./vendor/bin/sail artisan key:generate`

### 3. Configure the database

By default `.env.example` uses SQLite. To use SQLite:

```bash
touch database/database.sqlite
```

Or edit `.env` for MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=sail
DB_PASSWORD=password
```

### 4. Run migrations and seed data

```bash
php artisan migrate --seed
```

With Sail: `./vendor/bin/sail artisan migrate --seed`

This will:

- Run all migrations
- Seed sections (Education, Experience, Gallery)
- Create roles and permissions
- Create admin user: **admin@profile.com** / **123456**
- Create fake users, resumes, educations, experiences, and gallery images (via factories)

### 5. Start the development server

```bash
php artisan serve
```

With Sail: the app is served by the container; open **http://localhost** (or the URL shown by `./vendor/bin/sail up`).

---


## Running Tests

Tests use **PHPUnit** with an in-memory SQLite database (no extra DB setup).

### Run all tests

```bash
php artisan test
```

With Sail: `./vendor/bin/sail artisan test`

### Run only unit tests

```bash
php artisan test --testsuite=Unit
```

### Run only feature tests

```bash
php artisan test --testsuite=Feature
```

### Run a specific test file

```bash
php artisan test tests/Unit/ResumeServiceTest.php
php artisan test tests/Feature/ResumeApiTest.php
```

### Run with PHPUnit directly

```bash
./vendor/bin/phpunit
./vendor/bin/phpunit --testsuite=Unit
./vendor/bin/phpunit --testsuite=Feature
```

---

## Test Structure

- **Unit tests** (`tests/Unit/`): ApiResponse, ResumeService, ResumeQueryBuilder, Section model.
- **Feature tests** (`tests/Feature/`): API endpoints for user resumes and single resume (using factories for data).

Factories are used to generate test data (users, resumes, educations, experiences). The test database is reset between tests via `RefreshDatabase`.

---

## Quick Reference

| Task              | Command |
|-------------------|---------|
| Fresh migrate + seed | `php artisan migrate:fresh --seed` |
| Clear config cache   | `php artisan config:clear` |
| Clear all caches     | `php artisan optimize:clear` |
