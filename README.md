# Student Registry

A modular PHP student management system for maintaining academic records indexed by roll number. Supports creating, searching, sorting, editing, and removing student entries with persistent SQL storage.

**Live Demo:** [https://student-registry-ariful.azurewebsites.net](https://student-registry-ariful.azurewebsites.net)

## Features

- **Full CRUD operations**: Add, update, and remove student records (`roll`, `name`, `gender`, `age`, `city`) with server-side validation and input preservation on error.
- **Search and sorting**: Filter records across all fields or by a specific column, and sort ascending/descending by any column.
- **Roster overview**: Live metrics for enrolled count, average age, distinct cities, and gender distribution.
- **Security**: PDO prepared statements, allow-listed sort/search columns, output escaping, CSRF token verification, and Post-Redirect-Get (PRG) form handling.
- **Keyboard-friendly**: Press `/` to jump to search, `N` to start a new entry, and `Esc` to close dialogs or unfocus inputs.
- **Dual database support**: Works out of the box with persistent SQLite (including Azure App Service Free tier) and supports MySQL via environment variables.

## Project Structure

```text
CRUD-Operation/
├── index.php                       # Front controller and page assembly
├── config/
│   └── database.php                # PDO connection factory (MySQL / SQLite) and schema bootstrap
├── includes/
│   ├── helpers.php                 # Output escaping, session, CSRF, flash, and URL helpers
│   └── student_repository.php      # Prepared-statement queries, search, sorting, and roster stats
├── actions/
│   └── handle_student.php          # POST handler for create, update, and delete with validation
├── views/
│   ├── layout/
│   │   ├── header.php              # Document head and application top bar
│   │   └── footer.php              # Confirmation dialog, footer, and script loader
│   └── partials/
│       ├── stats_strip.php         # Summary cards and gender distribution bar
│       ├── search_toolbar.php      # Search input and field selector
│       ├── student_table.php       # Sortable roster table with edit and delete actions
│       └── student_form.php        # Side panel form for adding and editing records
├── assets/
│   ├── css/
│   │   ├── tokens.css              # Color, spacing, typography, and radius tokens
│   │   ├── layout.css              # Responsive grid and application shell
│   │   └── components.css          # Controls, table states, form errors, and dialog
│   └── js/
│       └── app.js                  # Delete modal handling and keyboard shortcuts
├── database/
│   └── setup.sql                   # Standalone MySQL schema and seed data
└── .env.example                    # Environment configuration reference
```

## Running Locally

### Option 1: Built-in PHP server (SQLite, zero setup)

Requires PHP 8.0+ with `pdo_sqlite`.

```bash
php -S localhost:8000
```

Open `http://localhost:8000` in your browser. The SQLite database is created and seeded automatically on first request.

### Option 2: MySQL / XAMPP

1. Import `database/setup.sql` into MySQL (via phpMyAdmin or CLI):
   ```bash
   mysql -u root -p < database/setup.sql
   ```
2. Set the database environment variables (see `.env.example`):
   ```bash
   DB_DRIVER=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_NAME=student_db
   DB_USER=root
   DB_PASS=
   ```
3. Serve the project root from XAMPP/Apache or `php -S localhost:8000`.

## Deployment

Hosted on **Azure App Service (Linux, F1 Free tier)** running PHP 8.3 with persistent SQLite storage under `/home/site/data/students.db`.

## Author

**Ariful Islam** — [@Ariful-Islam010](https://github.com/Ariful-Islam010)
