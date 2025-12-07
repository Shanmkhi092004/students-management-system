# Student Management System — Documentation

## Overview
A minimal Student Management System with a PHP REST API backed by MySQL (using `mysqli`) and a simple HTML+JS (Tailwind CSS via CDN) frontend. It demonstrates CRUD operations on `students`.

## Database Structure
- Table: `students`
  - `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY
  - `name` VARCHAR(100) NOT NULL
  - `email` VARCHAR(150) NOT NULL UNIQUE
  - `course` VARCHAR(100) NOT NULL
  - `phone` VARCHAR(30) NOT NULL
  - `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP

See `database.sql` for creation and sample rows.

## API Endpoints
- POST `/students` — Add a new student
  - Body (JSON): `{ name, email, course, phone }`
  - Returns: created student object or validation errors
- GET `/students` — List all students
  - Returns: array of students (sorted by `id` ascending)
- GET `/students/{id}` — Get a student by ID
  - Returns: student object or 404
- PUT `/students/{id}` — Update fields
  - Body (JSON): any subset of `{ name, email, course, phone }`
  - Returns: updated student object or validation errors
- DELETE `/students/{id}` — Delete a student
  - Returns: `{ deleted: id }` or 404

All responses are JSON. Use `Content-Type: application/json` for POST/PUT.

## Setup Instructions
1. Install MySQL and PHP (8+ recommended).
2. Import the schema:
   - `mysql -u root -p < database.sql`
3. Configure DB credentials in `php/config.php`.
4. Start the API:
  - From project root (serves frontend at `/`): `php -S 127.0.0.1:8000 router.php`
  - Or serve API only: `cd php && php -S 127.0.0.1:8000`
5. Open the frontend:
  - Open `http://127.0.0.1:8000/` (root router serves `/frontend/index.html`)
  - Assets are referenced via `/frontend/...` paths.

## How It Works
- The root `router.php` serves the frontend at `/` and forwards API routes to `php/index.php`.
- The API uses `mysqli` with prepared statements and `bind_param` for safe queries.
- Basic validation checks required fields, email format, and phone digits.
- Responses are JSON with appropriate status codes; CORS headers enabled for local dev.
- The frontend uses `fetch` to call the API, renders a responsive Tailwind table, and provides Edit/Delete actions.

## System Architecture

![System Architecture](architecture.png)
Explanation:
- The browser loads the Tailwind frontend from `/` and issues `fetch` calls.
- `router.php` serves the frontend and forwards `/students` requests to the API.
- The API uses `mysqli` prepared statements to read/write `students` in MySQL.
- All API responses are JSON; the UI updates the table accordingly.

## Sequence Diagram (CRUD Flow)
![Sequence Diagram](sequence_diagram.png)

## AI Usage & Prompts
AI tools were used for code generation snippets, documentation information. Example prompts:
1. "Build a minimal PHP REST API for CRUD on a `students` table using PDO and JSON responses, with validation and CORS enabled."
2. "Explain steps to connect mysqli with prepared statements and proper error handling."
3. "Create a simple HTML+JS frontend (Tailwind CSS) that lists, creates, edits, and deletes students via a REST API endpoint at `http://127.0.0.1:8000` as sample view page." 

How AI helped:
- Accelerated boilerplate creation (routing, validation, CRUD).
- Improved error handling and response consistency.
- Produced concise documentation and setup instructions.

## Troubleshooting
- `404 Not Found` for `/`: start server with `router.php` at project root.
- `404` for assets like `/script.js`: use `/frontend/script.js` paths, or ensure router serves frontend.
- `Email already exists` on create/update: change the email; the `email` field is `UNIQUE`.
- Frontend cannot reach API: confirm server on `127.0.0.1:8000` and that CORS headers exist.
- DB connection errors: verify credentials in `php/config.php` and that `student_management` DB exists.
