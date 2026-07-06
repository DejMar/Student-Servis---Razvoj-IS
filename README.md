# Student Servis

**Student Obligation Management System** — a web application for tracking subjects, homework assignments, and deadlines.

Built for the course *Analiza i razvoj informacionog sistema* (Analysis and Development of Information Systems).

## Features

- **User Registration & Authentication** — register, login, and logout
- **Subject Records** — create, edit, and delete course/subject entries
- **Assignment Management** — add homework with descriptions, due dates, and status
- **Obligations by Date** — view all assignments for a selected date with a calendar sidebar

## Tech Stack

| Layer      | Technology              |
|------------|-------------------------|
| Frontend   | HTML, CSS, JavaScript   |
| Backend    | PHP / Laravel 13        |
| Database   | MySQL                   |
| Templating | Blade                   |

## Database Design (3rd Normal Form)

The schema follows **3NF** to eliminate redundancy and update anomalies:

```
users (1) ──< subjects (1) ──< assignments
```

| Table        | Purpose                                      | 3NF Rationale                                      |
|--------------|----------------------------------------------|----------------------------------------------------|
| `users`      | Student accounts                             | Each attribute depends only on `id`                  |
| `subjects`   | Course records owned by a user               | Subject data depends on `id`, not transitively on `user_id` |
| `assignments`| Homework/deadlines linked to a subject       | No duplicated subject name; only `subject_id` FK   |

See [`database/schema.sql`](database/schema.sql) for the full MySQL schema.

## Requirements

- PHP 8.2+
- Composer
- MySQL 8.0+
- Node.js (optional, for Vite assets)

## Installation

### 1. Clone and install dependencies

```bash
composer install
```

### 2. Configure environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` and set your MySQL credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=student_servis
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 3. Create the database

```bash
mysql -u root -p -e "CREATE DATABASE student_servis CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Or import the full schema:

```bash
mysql -u root -p < database/schema.sql
```

### 4. Run migrations

```bash
php artisan migrate
```

### 5. Start the development server

```bash
php artisan serve
```

Open [http://localhost:8000](http://localhost:8000) in your browser.

## Project Structure

```
app/
├── Http/Controllers/
│   ├── AuthController.php        # Registration, login, logout
│   ├── DashboardController.php   # Dashboard overview
│   ├── SubjectController.php     # Subject CRUD
│   ├── AssignmentController.php  # Assignment CRUD
│   └── ObligationController.php  # View obligations by date
├── Models/
│   ├── User.php
│   ├── Subject.php
│   └── Assignment.php
database/
├── migrations/                   # Laravel migrations
└── schema.sql                    # MySQL schema (3NF)
public/
├── css/app.css                   # Application styles
└── js/app.js                     # Client-side JavaScript
resources/views/                  # Blade templates
routes/web.php                    # Application routes
```

## Routes

| Method | URI              | Description              |
|--------|------------------|--------------------------|
| GET    | `/`              | Landing page             |
| GET    | `/register`      | Registration form        |
| POST   | `/register`      | Create account           |
| GET    | `/login`         | Login form               |
| POST   | `/login`         | Authenticate             |
| POST   | `/logout`        | Log out                  |
| GET    | `/dashboard`     | Dashboard (auth)         |
| GET    | `/subjects`      | List subjects (auth)     |
| GET    | `/assignments`   | List assignments (auth)  |
| GET    | `/obligations`   | View by date (auth)      |

## License

Academic project — free to use for educational purposes.
