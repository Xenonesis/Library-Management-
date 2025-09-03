# Library Management API

A RESTful API built with Laravel for managing a library system. This API allows librarians to manage students, books, and track book assignments and returns.

## Features

- **Authentication**: Login/logout functionality using Laravel Sanctum
- **Books Management**: CRUD operations for books
- **Students Management**: Create students
- **Book Assignment System**: Assign books to students and track returns

## Prerequisites

- PHP 8.0 or higher
- Composer
- MySQL or MariaDB
- XAMPP (recommended for Windows)

## Installation

1. Clone the repository:
   ```bash
   git clone <repository-url>
   cd library-management-api
   ```

2. Install PHP dependencies:
   ```bash
   composer install
   ```

3. Create a database named `library_management` in MySQL.

4. Update the `.env` file with your database credentials:
   ```env
   DB_DATABASE=library_management
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

5. Run database migrations and seeders:
   ```bash
   php artisan migrate:fresh --seed
   ```

6. Start the development server:
   ```bash
   php artisan serve
   ```

## API Endpoints

All API endpoints are prefixed with `/api`.

### Authentication
- `POST /login` - Login
- `POST /logout` - Logout

### Books Management
- `GET /books` - List all books
- `POST /books` - Add a new book
- `PUT /books/{id}` - Update a book
- `DELETE /books/{id}` - Delete a book

### Students Management
- `POST /students` - Add a new student

### Book Assignment & Return
- `POST /assign-book` - Assign a book to a student
- `POST /return-book` - Return a book from a student

## Default Librarian Account

Email: `librarian@example.com`
Password: `password123`

## Testing the API

Refer to the [API_TESTING.md](API_TESTING.md) file for detailed instructions on how to test the API endpoints using curl commands.

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
