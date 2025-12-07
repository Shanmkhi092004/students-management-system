# Student Management System (PHP + MySQL)

A minimal CRUD Student Management System with a PHP REST API and a simple HTML+JS frontend.

## Project Structure

- `php/` — PHP REST API (CRUD for `students`)
- `frontend/` — Static HTML + Tailwind CSS + JS frontend calling the API
- `docs/` — Documentation material (Markdown to export as PDF)
- `database.sql` — MySQL schema and sample data

## Quick Start

### 1) MySQL Setup

Create a MySQL database (e.g., `student_management`) and import `database.sql`.

```
mysql -u root -p < database.sql
```

Update `php/config.php` with your DB credentials.

### 2) Run PHP API (built-in server)

```
cd php
php -S 127.0.0.1:8000
```

The API will be available at `http://127.0.0.1:8000`.

### 3) Open Frontend

Open `frontend/index.html` in a browser. It expects the API at `http://127.0.0.1:8000` by default. Tailwind is loaded via CDN.

## API Endpoints

- `POST /students` — Add a new student
- `GET /students` — Fetch all students
- `GET /students/{id}` — Fetch a single student
- `PUT /students/{id}` — Update a student
- `DELETE /students/{id}` — Delete a student

All responses are JSON. Send `Content-Type: application/json` for POST/PUT.

## Environment

- PHP 8+
- MySQL 5.7+/8+
- macOS with zsh (tested locally)

## Notes

- This is a minimal, educational implementation focusing on clarity over frameworks.
- CORS is enabled to allow the static frontend to call the API.
