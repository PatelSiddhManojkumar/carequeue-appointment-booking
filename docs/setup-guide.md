# CareQueue Setup Guide

## Database

Create the database:

```sql
CREATE DATABASE carequeue_appointments CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Then run these files in order:

1. `database/migrations/001_create_tables.sql`
2. `database/seeders/demo_users.sql`

## Environment

Copy `.env.example` to `.env` and update values if your MySQL username or password is different. Set a strong `JWT_SECRET` before testing API login.

## Run

From the project folder:

```bash
php -S localhost:8000 -t public
```

Open `http://localhost:8000`.

## Demo Login

Admin:

- Email: `admin@carequeue.test`
- Password: `Admin@123`

Customer:

- Email: `customer@carequeue.test`
- Password: `Customer@123`
