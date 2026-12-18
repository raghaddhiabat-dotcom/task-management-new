# Task Management System

A role-based Task Management System built with Laravel 11, PHP, MySQL, Laravel Breeze (Blade), and Tailwind CSS.

Developed as part of the Ionbit training assignments.

## Project Overview

The application manages companies, departments, users, and tasks, with authentication and role-based authorization.

## Task 2 — Database Design and Eloquent

- Database migrations for companies, departments, users, and tasks.
- Eloquent model relationships.
- Database seeders with sample data.
- Entity Relationship Diagram (ERD) available at `docs/erd.png`.
- Task fields include title, description, status, priority, due date, department, creator, and assignee.

## Task 3 — Authentication and Authorization

### Authentication

- Laravel Breeze authentication using Blade.
- Login and logout functionality.
- Public registration disabled (`GET /register` and `POST /register` return 404).
- Inactive users cannot log in.
- Users deactivated during an active session are logged out.

### User Roles

| Role | Permissions |
|------|-------------|
| Admin | Full access to tasks and administrative pages |
| Manager | View and manage tasks within their department |
| Employee | View assigned or self-created tasks; update status of assigned tasks; comment on visible tasks |

Authorization is enforced using middleware, Laravel Gates, and `TaskPolicy`.

### Dashboards

- **Admin:** Company, department, user, and task statistics.
- **Manager:** Department task statistics, including overdue tasks.
- **Employee:** Personal task statistics and nearest upcoming due date.

### Protected Pages

| URL | Access |
|-----|--------|
| `/dashboard` | Authenticated, active users |
| `/tasks` | Tasks visible to the authenticated user |
| `/tasks/{task}` | Users authorized to view the task |
| `/admin/companies` | Admin only |
| `/admin/departments` | Admin only |
| `/admin/users` | Admin only |

The admin pages currently display placeholder views. Task creation, editing, deletion, assignment, status updates, and comments are defined in the authorization policy but do not yet have complete management interfaces.

## Demo Accounts

All demo accounts use the password: `password`

| Role | Email | Status |
|------|-------|--------|
| Admin | admin@ionbit.test | Active |
| Manager — Department 1 | manager1@ionbit.test | Active |
| Manager — Department 2 | manager2@ionbit.test | Active |
| Employee | employee1@ionbit.test | Active |
| Employee | employee2@ionbit.test | Active |
| Inactive Employee | inactive@ionbit.test | Inactive |

Additional employee accounts are available from `employee3@ionbit.test` through `employee10@ionbit.test`.

These accounts are for local demonstration only. Do not use the demo credentials in a production environment.

## Local Installation

### Requirements

- PHP 8.2 or later
- Composer
- MySQL
- Node.js and npm

### Setup

1. Clone the repository:

   ```bash
   git clone https://github.com/raghaddhiabat-dotcom/task-management-new.git
   cd task-management-new
   ```

2. Install PHP dependencies:

   ```bash
   composer install
   ```

3. Create the environment configuration:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   On Windows PowerShell, use `Copy-Item .env.example .env` instead of `cp` if needed.

4. Create an empty MySQL database named `task_management` and configure the database credentials in `.env`.

5. Run migrations:

   ```bash
   php artisan migrate
   ```

6. Populate demo data:

   ```bash
   php artisan db:seed --class=TaskManagementSeeder
   ```

7. Install and build frontend assets:

   ```bash
   npm install
   npm run build
   ```

8. Start the application:

   ```bash
   php artisan serve
   ```

9. Open `http://127.0.0.1:8000` and log in with a demo account.

**Important:** Do not use `php artisan migrate:fresh` on a database containing valuable data. It drops existing tables.

## Testing

Run the automated test suite:

```bash
php artisan test
```

Latest local test result:

- 25 tests passed
- 61 assertions
- 0 failed tests

Additional manual checks were performed for role-based navigation, unauthorized access (403), disabled registration (404), and inactive-user login rejection.

## Screenshots

Application screenshots will be added under `docs/screenshots/`.

## Technologies

- Laravel 11
- PHP
- MySQL
- Laravel Breeze
- Blade
- Tailwind CSS
- Git and GitHub

## Project Status

Task 2 database implementation and Task 3 authentication/authorization implementation are available in this repository.
