# Library Management API - Usage Guide

## Base URL
```
http://localhost:8000/api
```

## Authentication

The API uses Laravel Sanctum for token-based authentication. All endpoints except login require authentication.

### 1. Login (Get Authentication Token)
```http
POST /api/login
Content-Type: application/json

{
    "email": "librarian@example.com",
    "password": "password123"
}
```

**Success Response:**
```json
{
    "token": "1|abc123...",
    "librarian": {
        "id": 1,
        "name": "Admin Librarian",
        "email": "librarian@example.com"
    }
}
```

**Use the token in Authorization header for all subsequent requests:**
```
Authorization: Bearer 1|abc123...
```

### 2. Logout
```http
POST /api/logout
Authorization: Bearer {your-token}
```

**Success Response:**
```json
{
    "message": "Logged out successfully"
}
```

## Books Management

### 1. Get All Books
```http
GET /api/books
Authorization: Bearer {your-token}
```

### 2. Add New Book
```http
POST /api/books
Authorization: Bearer {your-token}
Content-Type: application/json

{
    "title": "The Great Gatsby",
    "author": "F. Scott Fitzgerald",
    "isbn": "978-0-7432-7356-5",
    "published_year": 1925,
    "available_copies": 5
}
```

### 3. Update Book
```http
PUT /api/books/{id}
Authorization: Bearer {your-token}
Content-Type: application/json

{
    "title": "The Great Gatsby - Updated",
    "author": "F. Scott Fitzgerald",
    "isbn": "978-0-7432-7356-5",
    "published_year": 1925,
    "available_copies": 3
}
```

### 4. Delete Book
```http
DELETE /api/books/{id}
Authorization: Bearer {your-token}
```

## Students Management

### Add New Student
```http
POST /api/students
Authorization: Bearer {your-token}
Content-Type: application/json

{
    "name": "John Doe",
    "email": "john.doe@example.com",
    "student_id": "STU001",
    "phone": "1234567890"
}
```

## Book Assignment & Return System

### 1. Assign Book to Student
```http
POST /api/assign-book
Authorization: Bearer {your-token}
Content-Type: application/json

{
    "book_id": 1,
    "student_id": 1,
    "assigned_date": "2025-09-03",
    "due_date": "2025-09-17"
}
```

**Success Response:**
```json
{
    "id": 1,
    "book_id": 1,
    "student_id": 1,
    "assigned_date": "2025-09-03",
    "due_date": "2025-09-17",
    "returned_date": null,
    "created_at": "2025-09-03T10:00:00.000000Z",
    "updated_at": "2025-09-03T10:00:00.000000Z"
}
```

### 2. Return Book from Student
```http
POST /api/return-book
Authorization: Bearer {your-token}
Content-Type: application/json

{
    "book_id": 1,
    "student_id": 1
}
```

**Success Response:**
```json
{
    "id": 1,
    "book_id": 1,
    "student_id": 1,
    "assigned_date": "2025-09-03",
    "due_date": "2025-09-17",
    "returned_date": "2025-09-05T14:30:00.000000Z",
    "created_at": "2025-09-03T10:00:00.000000Z",
    "updated_at": "2025-09-05T14:30:00.000000Z"
}
```

## Default Credentials
- **Email:** librarian@example.com
- **Password:** password123

## Testing with cURL

### 1. Login and get token:
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"librarian@example.com","password":"password123"}'
```

### 2. Add a book:
```bash
curl -X POST http://localhost:8000/api/books \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "To Kill a Mockingbird",
    "author": "Harper Lee",
    "isbn": "978-0-06-112008-4",
    "published_year": 1960,
    "available_copies": 3
  }'
```

### 3. Add a student:
```bash
curl -X POST http://localhost:8000/api/students \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Jane Smith",
    "email": "jane.smith@example.com",
    "student_id": "STU002",
    "phone": "0987654321"
  }'
```

## Error Responses

### Validation Error (422):
```json
{
    "message": "The given data was invalid.",
    "errors": {
        "email": ["The email field is required."]
    }
}
```

### Unauthorized (401):
```json
{
    "message": "Unauthenticated."
}
```

### Not Found (404):
```json
{
    "message": "Book not found"
}
```

## Features Implemented

✅ **Authentication System**
- Token-based authentication using Laravel Sanctum
- Login/Logout endpoints
- Secure API access for librarians only

✅ **Books Management**
- Full CRUD operations (Create, Read, Update, Delete)
- Validation for all book fields
- ISBN uniqueness check
- Available copies tracking

✅ **Students Management**
- Add new students with validation
- Unique email and student_id constraints

✅ **Book Assignment System**
- Assign books to students with due dates
- Automatic inventory management (decreases available copies)
- Return books functionality
- Automatic inventory restoration (increases available copies)
- Prevents assignment when no copies available

✅ **Data Validation**
- Comprehensive validation on all endpoints
- Proper error messages and HTTP status codes
- Business logic enforcement