# Task Management System

A role-based Task Management System developed using Laravel 11, PHP, MySQL, Laravel Breeze (Blade), and Tailwind CSS.

Developed as part of the Ionbit training assignments.

## Project Overview

The system provides a centralized platform for managing companies, departments, employees, and tasks.

It includes authentication, role-based authorization, task tracking, comments, activity history, and database notifications.

## Technologies

- Laravel 11
- PHP
- MySQL / MariaDB
- Laravel Breeze
- Blade Templates
- Tailwind CSS
- Git and GitHub

## Main Features

### Authentication and Security

- Secure login and logout.
- Public registration disabled.
- Inactive accounts cannot access the system.
- Role-based access control using middleware and Laravel policies.
- Unauthorized operations are blocked.

### User Roles

| Role | Permissions |
|------|-------------|
| Admin | Manage companies, departments, users, and tasks |
| Manager | Manage authorized tasks within their department |
| Employee | View authorized tasks, update assigned task status, and add comments |

### Administrative Management

- Company management.
- Department management.
- User management.
- Account activation and deactivation.
- Password reset by administrators.

### Task Management

- Create, view, edit, and delete authorized tasks.
- Assign tasks to employees.
- Track status and priority.
- Set task due dates.
- Filter and search tasks.
- Restore soft-deleted tasks.
- Permanently delete tasks through the authorized trash workflow.

### Task Collaboration

- Add and delete authorized comments.
- Record task activity history.
- Track task status changes.
- Automatically update completion timestamps.

### Notifications

Database notifications are implemented for:

1. Task assignment.
2. Task status changes.
3. New task comments.

The notification system includes:

- Unread notification count.
- Notification dropdown.
- All notifications page.
- Mark all notifications as read.
- Open a task from its notification.
- Automatically mark opened notifications as read.

### Dashboards

Role-specific dashboards provide relevant task and management statistics.

## Project Structure

Important application directories:

- `app/Http/Controllers/` — Application controllers.
- `app/Models/` — Eloquent models.
- `app/Policies/` — Authorization policies.
- `app/Notifications/` — Database notification classes.
- `app/Observers/` — Model event observers.
- `resources/views/` — Blade templates.
- `routes/web.php` — Web routes.
- `database/migrations/` — Database schema.
- `database/seeders/` — Demo data.

## Local Installation

### Requirements

- PHP 8.2 or later
- Composer
- MySQL or MariaDB
- Node.js and npm

### Installation Steps

1. Clone the repository:

   ```bash
   git clone https://github.com/raghaddhiabat-dotcom/task-management-new.git
   cd task-management-new
   ```

2. Install dependencies:

   ```bash
   composer install
   npm install
   ```

3. Create the environment file:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Create an empty database and configure the database connection in `.env`.

5. Run migrations:

   ```bash
   php artisan migrate
   ```

6. Seed demo data if required:

   ```bash
   php artisan db:seed --class=TaskManagementSeeder
   ```

7. Build frontend assets:

   ```bash
   npm run build
   ```

8. Start the application:

   ```bash
   php artisan serve
   ```

9. Open:

   http://127.0.0.1:8000

**Warning:** Do not run `migrate:fresh` against a database containing important data.

## Demo Accounts

The project includes sample accounts for demonstrating the three user roles.

| Role | Email |
|------|-------|
| Admin | admin@ionbit.test |
| Manager | manager1@ionbit.test |
| Manager | manager2@ionbit.test |
| Employee | employee1@ionbit.test |
| Employee | employee2@ionbit.test |

Demo passwords depend on the local database setup. Demo accounts must not be used in production.

## Testing

Run:

```bash
php artisan test
```

Latest automated test result:

- 25 tests passed.
- 61 assertions.
- No failed tests.

Manual checks include:

- Role-based access restrictions.
- Unauthorized task access.
- Task comments and notifications.
- Task status changes.
- Completion timestamps.
- Task activity history.
- Notification read status.

The automated suite does not yet provide complete coverage of all Task 4 workflows.

## Database Design

The database includes companies, departments, users, tasks, comments, activities, and notifications.

ERD: `docs/erd.png` (if included in the repository).

## Screenshots

Application screenshots can be stored under `docs/screenshots/`.

Recommended screenshots:

- Admin dashboard.
- Manager dashboard.
- Employee dashboard.
- Task details.
- Task activity history.
- Notification dropdown.
- Notifications page.

## Demonstration Video

A demonstration video should cover:

- Administrator operations.
- Manager operations.
- Employee operations.
- Task management.
- Comments and activity history.
- Notifications.
- Authorization restrictions.

Video link: To be added.

## Repository

https://github.com/raghaddhiabat-dotcom/task-management-new

## Project Status

Core Task Management System features have been implemented, including role-based management, task collaboration, activity history, and database notifications.

Final requirement verification and release preparation remain in progress.
