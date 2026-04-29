# Internship Project Report: CareQueue Appointment Booking

## 1. Project Title

CareQueue Appointment Booking System

## 2. Objective

The objective of this project is to build a simple web application where customers can request appointments and an administrator can manage those requests. The project demonstrates backend fundamentals such as routing, controllers, views, authentication, validation, database operations, and CRUD-style status updates.

## 3. Scope

The system supports two roles:

- Customer: logs in, submits an appointment request, and views appointment status.
- Admin: logs in, views all appointment requests, filters records, opens details, updates status, adds notes, suggests a new time, and exports CSV data.

## 4. Technologies Used

- PHP 8
- MySQL or MariaDB
- PDO for database access
- HTML and CSS
- Git and GitHub

## 5. Database Design

The database contains two main tables.

### users

Stores login users with role information.

Fields: `id`, `name`, `email`, `password`, `role`, `created_at`

### appointments

Stores appointment requests and admin decisions.

Fields: `id`, `user_id`, `name`, `email`, `phone`, `preferred_datetime`, `reason`, `status`, `admin_note`, `suggested_datetime`, `created_at`

## 6. Main Modules

### Authentication Module

This module separates customer login and admin login. Passwords are stored as hashes, and sessions are used to maintain the logged-in user.

### Customer Appointment Module

Customers can submit appointment details including name, email, phone, preferred date/time, and reason. Server-side validation checks all required fields before saving data.

### Admin Management Module

Admins can view dashboard counts, review appointment requests, filter/search the list, open a detail page, and update the status to Pending, Approved, Rejected, or Rescheduled.

### Export Module

Admins can export appointment records to CSV for reporting or offline review.

## 7. Validation and Security

- Required input validation is applied on the server.
- Passwords use hash verification.
- CSRF tokens protect POST forms.
- Role checks prevent customers from accessing admin pages.
- PDO prepared statements protect database queries from SQL injection.

## 8. Testing Summary

Recommended manual test cases:

| Test Case | Expected Result |
| --- | --- |
| Customer logs in with valid credentials | Redirects to appointment form |
| Customer submits empty form | Validation errors are shown |
| Customer submits valid request | Record is saved with Pending status |
| Admin logs in | Redirects to dashboard |
| Admin filters by Pending | Pending appointments are displayed |
| Admin updates status | New status appears in admin and customer views |
| Admin exports CSV | CSV file downloads |

## 9. Future Improvements

- Email notification when admin changes status
- Customer registration
- Forgot password workflow
- Calendar view for admins
- Audit log for admin changes

## 10. Conclusion

CareQueue fulfills the appointment booking requirements from the assignment. It includes separate customer and admin access, appointment validation, database persistence, status management, customer tracking, search/filtering, pagination, rescheduling support, and CSV export. The project is intentionally clear and structured for internship-level review while still including practical backend features.
