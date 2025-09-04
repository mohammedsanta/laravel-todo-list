# Back to Code with simple laravel app
# Task List Application

A simple task management application built with Laravel, allowing users to create, update, delete, and toggle completion status of tasks.

## Technologies Used

- PHP (Laravel Framework)
- MySQL
- Blade Templating
- Tailwind CSS (for styling)
- Composer & Artisan CLI

## Features

- List all tasks
- Create a new task
- Edit existing tasks
- Delete tasks
- Toggle task completion status

## API Endpoints / Routes

| Method | URI                     | Action                    | Route Name           |
|--------|-------------------------|---------------------------|----------------------|
| GET    | /tasks                  | Display all tasks         | tasks                |
| GET    | /tasks/all              | Get all tasks (API)       |                      |
| PUT    | /tasks/{task}/toggle-complete | Toggle completion status | tasks.toggle-complete |
| GET    | /task/{id}              | Show single task          | task.show            |
| GET    | /task/{id}/edit         | Edit task form            | task.edit            |
| GET    | /tasks/create           | Create task form          | task.create          |
| POST   | /task/store             | Store new task            | tasks.store          |
| PUT    | /task/update/{id}       | Update existing task      | task.update          |
| DELETE | /task/delete/{id}       | Delete task               | task.delete          |

## 🗄️ Database Seeding

This project uses Laravel factories to seed the database with dummy data for development and testing.

### Factories

- **UserFactory** generates users with:
  - `name`
  - `email` (unique & safe)
  - `email_verified_at` timestamp
  - `password` (hashed)
  - `remember_token`

- **TaskFactory** generates tasks with:
  - `title`
  - `description`
  - `long_description`
  - `completed` (boolean)

### Seeder Example

In `DatabaseSeeder.php`, the following seeds the database with sample users and tasks:

```php
public function run(): void
{
    User::factory(10)->create();
    User::factory(2)->unverified()->create();
    Task::factory(20)->create();
}
Run the seeder with:

php artisan db:seed