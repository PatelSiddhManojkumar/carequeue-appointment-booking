# Internship Project Report

## CareQueue Appointment Booking System

### Submitted By

Name: Patel Siddh Manojkumar  
Project: CareQueue Appointment Booking System  
Domain: Web Development / Backend Development  
Technology Stack: PHP, MySQL, PDO, HTML, CSS  

---

## 1. Introduction

Healthcare appointment management is an important operational activity for clinics, hospitals, and service-based medical centers. Manual appointment handling often causes delays, missing records, unclear appointment status, and difficulty in tracking requests. CareQueue Appointment Booking System is a web-based application developed to simplify appointment request handling between customers and administrators.

The project provides a structured online flow where customers can log in, submit appointment requests, and track their appointment status. Administrators can log in separately, view appointment statistics, search and filter requests, update appointment decisions, suggest alternate timings, and export appointment data. The application is intentionally lightweight and framework-free so that the core backend concepts are visible and easy to understand during internship evaluation.

---

## 2. Project Abstract

CareQueue is a PHP and MySQL based appointment booking system designed for managing customer appointment requests. It follows a simple MVC-inspired structure with separate controllers, models, views, configuration files, and database scripts.

The system supports two user roles: customer and admin. Customers can request appointments by entering personal details, preferred date and time, and appointment reason. Each request is saved with a default Pending status. Admin users can review submitted requests and update them as Pending, Approved, Rejected, or Rescheduled. For rescheduling, the admin can provide a suggested date and time along with a note.

The project also includes backend security features such as password hashing, session-based authentication, CSRF protection for forms, PDO prepared statements, role-based access control, JWT-secured API endpoints, strict CORS handling, and rate limiting for API requests.

---

## 3. Objectives

The main objectives of the project are:

- To develop a simple and functional appointment booking web application.
- To provide separate login access for customers and administrators.
- To allow customers to submit appointment requests through a validated form.
- To allow customers to view their submitted appointment history and status.
- To provide administrators with a dashboard showing appointment counts.
- To allow administrators to search, filter, view, update, and export appointment records.
- To implement secure database operations using PDO prepared statements.
- To demonstrate authentication, authorization, validation, and basic API security concepts.
- To keep the code structure clear and suitable for internship-level project review.

---

## 4. Scope of the Project

The scope of CareQueue includes the complete appointment request lifecycle:

- Customer login and session handling.
- Customer appointment request submission.
- Server-side validation of appointment form data.
- Customer appointment history page.
- Admin login and protected admin area.
- Admin dashboard with appointment statistics.
- Admin appointment listing with search, status filter, and pagination.
- Appointment detail view for admin users.
- Admin decision update with status, note, and suggested reschedule time.
- CSV export of appointment records.
- API prototype secured with JWT bearer tokens.
- API rate limiting and CORS origin restriction.

The project focuses mainly on backend functionality and practical CRUD-style workflows. Advanced production features such as online payment, email notifications, real-time queue display, and doctor-wise scheduling are kept as future enhancements.

---

## 5. Technologies Used

| Technology | Purpose |
| --- | --- |
| PHP 8+ | Server-side application logic |
| MySQL / MariaDB | Relational database storage |
| PDO | Secure database access layer |
| HTML | Web page structure |
| CSS | User interface styling |
| SQL | Database schema and seed data |
| Git / GitHub | Version control and repository hosting |
| JWT | Token-based API authentication |
| Sessions | Browser-based user login state |

---

## 6. System Requirements

### Hardware Requirements

- Processor: Intel i3 or above
- RAM: 4 GB minimum
- Storage: 500 MB free disk space for project and database
- Network: Required only for repository hosting or deployment

### Software Requirements

- PHP 8 or above
- MySQL or MariaDB
- XAMPP, WAMP, Laragon, or standalone PHP server
- Web browser such as Chrome, Edge, or Firefox
- Code editor such as VS Code

---

## 7. Project Architecture

The project follows a simple MVC-inspired architecture.

```text
app/
  Controllers/       Request handling and page/API flow
  Core/              Router, database, auth, CSRF, CORS, JWT, validation helpers
  Models/            Database operations for users and appointments
  Support/           Common helper functions

config/              Application, database, and security configuration
database/            SQL migration and demo user seed files
public/              Web root, front controller, and CSS assets
resources/views/     PHP templates for UI pages
docs/                Documentation, setup guide, report, and security notes
```

The `public/index.php` file acts as the front controller. It starts the session, loads classes through a basic autoloader, registers web and API routes, and dispatches requests to the correct controller action.

---

## 8. Main Modules

### 8.1 Authentication Module

The authentication module provides separate login pages for customers and administrators. A user must log in with the correct email, password, and role. Passwords are verified using hash verification instead of plain text comparison. After successful login, the user details are stored in the session.

Role-based checks are used before protected pages are displayed. Customers cannot access admin pages, and admins cannot use customer-only appointment submission pages.

### 8.2 Customer Appointment Module

The customer appointment module allows logged-in customers to create appointment requests. The form collects:

- Name
- Email
- Phone number
- Preferred appointment date and time
- Reason for appointment

Server-side validation checks that the name is valid, the email has a valid format, the phone number follows the accepted pattern, the preferred time is at least one hour in the future, and the reason contains enough detail. Valid requests are stored with the default status `Pending`.

### 8.3 Customer History Module

Customers can view their own appointments in the "My Appointments" page. The system only fetches records belonging to the logged-in customer, preventing access to other users' appointment data.

### 8.4 Admin Dashboard Module

The admin dashboard displays important appointment statistics:

- Total appointments
- Today's appointments
- Pending appointments
- Approved appointments
- Rejected appointments
- Rescheduled appointments

This helps the administrator quickly understand the current workload and appointment status distribution.

### 8.5 Admin Appointment Management Module

The admin can view all appointment requests in a paginated list. The list supports search and status filtering. Admin users can open a detailed appointment page and update:

- Appointment status
- Admin note
- Suggested reschedule date and time

Supported statuses are:

- Pending
- Approved
- Rejected
- Rescheduled

### 8.6 CSV Export Module

The CSV export module allows admin users to download appointment records for offline use, reporting, or record keeping. The exported file includes appointment ID, customer name, email, phone, preferred time, status, suggested time, reason, admin note, and created date.

### 8.7 API Security Prototype

The project includes API endpoints for login, profile retrieval, customer appointment creation, customer appointment history, admin appointment listing, admin appointment detail, and admin appointment updates.

API security includes:

- JWT bearer-token authentication
- Admin/customer role guards
- Login rate limiting
- General API rate limiting
- Strict CORS allow-list
- JSON error responses for unauthorized, forbidden, validation, and not-found cases

---

## 9. Database Design

The application uses three main database tables.

### 9.1 users Table

The `users` table stores login account information.

| Field | Description |
| --- | --- |
| id | Primary key |
| name | User full name |
| email | Unique login email |
| password | Hashed password |
| role | User role, either admin or customer |
| created_at | Account creation timestamp |

### 9.2 appointments Table

The `appointments` table stores customer appointment requests and admin decisions.

| Field | Description |
| --- | --- |
| id | Primary key |
| user_id | Customer ID from users table |
| name | Appointment contact name |
| email | Appointment contact email |
| phone | Appointment contact number |
| preferred_datetime | Customer preferred date and time |
| reason | Reason for appointment |
| status | Pending, Approved, Rejected, or Rescheduled |
| admin_note | Optional note from admin |
| suggested_datetime | Optional alternate time suggested by admin |
| created_at | Appointment creation timestamp |

### 9.3 rate_limits Table

The `rate_limits` table stores API request counters for rate limiting.

| Field | Description |
| --- | --- |
| id | Primary key |
| rate_key | Unique rate-limit identifier |
| requests | Number of requests in the active window |
| window_start | Start time of rate-limit window |
| expires_at | Expiry time of the rate-limit record |
| updated_at | Last update timestamp |

---

## 10. Data Flow

### Customer Appointment Flow

1. Customer opens the customer login page.
2. Customer logs in with valid credentials.
3. System creates a session for the customer.
4. Customer opens the appointment request form.
5. Customer submits appointment details.
6. Server validates the submitted data.
7. Valid data is inserted into the appointments table with Pending status.
8. Customer is redirected to the appointment history page.
9. Customer can track admin updates from the history page.

### Admin Appointment Flow

1. Admin opens the admin login page.
2. Admin logs in with valid credentials.
3. System creates an admin session.
4. Admin dashboard displays appointment counts.
5. Admin opens the appointment list.
6. Admin searches, filters, or opens a specific appointment.
7. Admin updates appointment status and optional note.
8. Updated status becomes visible to the customer.
9. Admin may export appointment data as CSV.

---

## 11. Security Features

The project includes the following security measures:

- Passwords are stored as hashes.
- Session authentication is used for browser pages.
- Role-based authorization protects customer and admin routes.
- CSRF tokens protect POST form submissions.
- PDO prepared statements reduce SQL injection risk.
- Server-side validation prevents invalid appointment data.
- JWT bearer tokens secure API requests.
- API endpoints check user roles before returning protected data.
- Rate limiting helps reduce brute-force login attempts and excessive API calls.
- Strict CORS allows only configured frontend origins.
- Environment variables are used for sensitive configuration such as database credentials and JWT secret.

---

## 12. Testing

Manual testing was used to verify the main workflows.

| Test Case | Expected Result |
| --- | --- |
| Open home page | Login options are displayed |
| Customer login with valid credentials | Customer is redirected to appointment area |
| Customer login with invalid credentials | Error message is shown |
| Submit empty appointment form | Validation errors are displayed |
| Submit appointment with past date/time | Validation error is displayed |
| Submit valid appointment request | Appointment is saved with Pending status |
| Customer opens My Appointments | Only customer's appointments are shown |
| Admin login with valid credentials | Admin dashboard is displayed |
| Customer attempts admin page access | Access is blocked or redirected |
| Admin filters by Pending status | Pending appointments are shown |
| Admin searches by name/email/phone/reason | Matching appointment records are shown |
| Admin updates appointment as Approved | Status is updated successfully |
| Admin updates appointment as Rescheduled | Suggested time is saved |
| Admin exports CSV | CSV file downloads with appointment records |
| API login with valid credentials | JWT bearer token is returned |
| API call without token | 401 Unauthorized is returned |
| API call with wrong role | 403 Forbidden is returned |
| API request from untrusted origin | Request is blocked by CORS |

---

## 13. Advantages

- Simple and easy-to-understand project structure.
- Separate customer and admin workflows.
- Clear appointment status tracking.
- Server-side validation for reliable data entry.
- Secure database operations using PDO.
- Useful admin dashboard and CSV export.
- Includes both browser-based pages and API prototype.
- Suitable for running locally on a basic PHP/MySQL setup.

---

## 14. Limitations

- Customer self-registration is not implemented.
- Email or SMS notifications are not included.
- No doctor-wise scheduling is available.
- No calendar-based admin view is included.
- Payment integration is not part of the project.
- The system is designed as an internship-level prototype, not a complete production hospital management system.

---

## 15. Future Enhancements

The following improvements can be added in future versions:

- Customer registration and profile management.
- Forgot password and password reset workflow.
- Email/SMS notifications for appointment updates.
- Doctor and department management.
- Calendar view for admins.
- Real-time queue number and estimated waiting time.
- Audit logs for admin actions.
- File upload for prescriptions or medical reports.
- Deployment on a production server with HTTPS.
- Automated unit and integration testing.

---

## 16. Learning Outcomes

During this project, the following concepts were practiced:

- Structuring a PHP project using MVC-like separation.
- Creating routes and dispatching requests to controllers.
- Working with MySQL tables and relationships.
- Using PDO for prepared database queries.
- Implementing login and session-based authentication.
- Applying role-based access control.
- Validating form data on the server.
- Protecting forms with CSRF tokens.
- Creating admin dashboards and listing pages.
- Exporting database records as CSV.
- Building JWT-secured API endpoints.
- Applying rate limiting and CORS security controls.
- Writing setup and security documentation.

---

## 17. Conclusion

CareQueue Appointment Booking System successfully meets the requirements of an internship-level backend web development project. It provides a working appointment request and management flow for customers and administrators. The system demonstrates important backend concepts such as routing, controllers, models, views, authentication, authorization, validation, database persistence, admin status management, CSV export, and API security.

The project is intentionally lightweight but practical. It can be run on a local PHP/MySQL environment and can be extended into a more advanced healthcare appointment platform by adding registration, notifications, doctor management, calendar scheduling, and real-time queue features.
