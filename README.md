# LGU Management System

A simple **Local Government Unit (LGU)** management system built with **PHP**
and **MySQL/MariaDB**. It provides a small admin back office for managing
residents, officials, document requests, and complaints — all linked together
through a shared MySQL database.

## Features

- **Authentication** — session-based login (`users` table).
- **Residents** — full CRUD with search.
- **Officials** — full CRUD with terms and status.
- **Document Requests** — clearance/certificate requests, each **linked to a
  resident** (foreign key). Status workflow: pending → processing → released /
  rejected.
- **Complaints (blotter)** — optionally **linked to a resident**, with status
  tracking.
- **Dashboard** — live counts and recent activity.

## How the pieces link together

```
config/config.php        loads .env + Composer autoloader, defines DB_* constants
        │
src/Database.php         single shared PDO connection (uses DB_* constants)
        │
src/Auth.php             login/logout/session, backed by `users`
src/Resident.php         ─┐
src/Official.php          ├─ data-access classes (App\ namespace, PSR-4 autoloaded)
src/DocumentRequest.php   │   • document_requests.resident_id → residents.id
src/Complaint.php        ─┘   • complaints.resident_id        → residents.id
        │
includes/helpers.php     e(), redirect(), flash(), post(), etc.
includes/header.php      shared nav (links every page together)
includes/footer.php
        │
index.php   login.php   residents.php   officials.php   requests.php   complaints.php
```

## Requirements

- PHP 8.0+ with `pdo_mysql`
- MySQL 5.7+ / MariaDB 10.3+
- [Composer](https://getcomposer.org/)

## Setup

```bash
# 1. Install PHP dependencies (phpdotenv)
composer install

# 2. Configure the database connection
cp .env.example .env
#   then edit .env with your MySQL host/user/password

# 3. Create the database and load the schema + seed data
mysql -u root -p -e "CREATE DATABASE lgu_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -p lgu_db < database/schema.sql

# 4. Run the app (PHP built-in server)
php -S localhost:8000
```

Open <http://localhost:8000> and log in.

### Default login

| Username | Password   |
|----------|------------|
| `admin`  | `admin123` |

> Change this password after first login (or update the seed in
> `database/schema.sql`).

## Project layout

| Path | Purpose |
|------|---------|
| `config/` | App bootstrap & configuration |
| `src/` | Backend classes (DB, Auth, models) — `App\` namespace |
| `includes/` | Shared helpers + layout (header/footer) |
| `database/schema.sql` | MySQL schema + seed data |
| `assets/css/` | Stylesheet |
| `*.php` (root) | Page controllers/views |
