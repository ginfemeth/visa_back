# Backend – Visa Dossier API

Laravel API used to manage visa dossier files.

This API allows:
- Uploading files
- Listing uploaded files (grouped by type)
- Deleting files

Files are stored using Laravel filesystem and metadata is persisted in a **SQLite** database.

---

## Tech Stack

- PHP 8.2+
- Laravel
- SQLite
- Laravel Scribe (API documentation)

---

## Prerequisites

- PHP >= 8.2
- Composer
- SQLite

---

## Installation

### 1. Install dependencies

```bash
composer install
```

### 2. Environment configuration
In .env, set the database connection:
 DB_CONNECTION=sqlite

### 3. Create the database file
touch database/database.sqlite

### 4. Run migrations
```bash
php artisan migrate
```

### 5. Storage configuration
Create the public storage symlink:
```bash
php artisan storage:link
```
Uploaded files are stored in:
storage/app/public

Running the API
Start the development server:
```bash
php artisan serve
```
The API will be available at:
http://localhost:8000

API Documentation
API documentation is generated using Laravel Scribe.
Access it here:
http://localhost:8000/docs
All endpoints are directly testable from the documentation interface.

Notes:
API only (no Blade views)
Routes are defined in routes/api.php
Designed to be consumed by a React frontend