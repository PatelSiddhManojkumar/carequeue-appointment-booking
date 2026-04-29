# CareQueue Appointment Booking

CareQueue is a small PHP appointment booking system made for an internship-level backend project. It follows a simple MVC structure, uses MySQL through PDO, and covers customer appointment requests plus admin status management.

## Features

- Separate customer and admin login pages
- Role-based access control
- Customer appointment request form with server-side validation
- Customer "My Appointments" history
- Admin dashboard with total, today, pending, approved, rejected, and rescheduled counts
- Search, status filter, and pagination on the admin appointment list
- Appointment detail page with status update, admin note, and suggested reschedule time
- CSV export for admin records
- CSRF protection and password hashing

## Tech Stack

- PHP 8+
- MySQL or MariaDB
- PDO
- HTML/CSS

## Setup

1. Copy `.env.example` to `.env` and update database credentials.
2. Create a MySQL database named `carequeue_appointments`.
3. Run the SQL in `database/migrations/001_create_tables.sql`.
4. Run the SQL in `database/seeders/demo_users.sql`.
5. Start the app from the project folder:

```bash
php -S localhost:8000 -t public
```

6. Open `http://localhost:8000`.

## Demo Accounts

| Role | Email | Password |
| --- | --- | --- |
| Admin | admin@carequeue.test | Admin@123 |
| Customer | customer@carequeue.test | Customer@123 |

## Project Structure

```text
app/                 Controllers, core classes, models, helpers
config/              Application configuration
database/            SQL migrations and seeders
public/              Web root and assets
resources/views/     PHP templates
docs/                Internship report
```

## Notes

This project is intentionally framework-light so it can run on a basic PHP/XAMPP installation. The folder layout, controllers, views, models, validation, and database flow mirror the Laravel concepts listed in the assignment PDF.
