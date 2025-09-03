# Library Management API Testing Guide

## Base URL
http://127.0.0.1:8000/api

## Authentication

### Login
```bash
curl -X POST http://127.0.0.1:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "librarian@example.com",
    "password": "password123"
  }'
```

Expected Response:
```json
{
  "token": "1|abcdefghijklmnopqrstuvwxyz...",
  "librarian": {
    "id": 1,
    "name": "Admin Librarian",
    "email": "librarian@example.com",
    "email_verified_at": null,
    "created_at": "2023-01-01T00:00:00.000000Z",
    "updated_at": "2023-01-01T00:00:00.000000Z"
  }
}
```

Save the token for subsequent requests.

### Logout
```bash
curl -X POST http://127.0.0.1:8000/api/logout \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

## Books Management

### List All Books
```bash
curl -X GET http://127.0.0.1:8000/api/books \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

### Add a New Book
```bash
curl -X POST http://127.0.0.1:8000/api/books \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "title": "The Great Gatsby",
    "author": "F. Scott Fitzgerald",
    "isbn": "9780743273565",
    "published_year": 1925,
    "available_copies": 5
  }'
```

### Update a Book
```bash
curl -X PUT http://127.0.0.1:8000/api/books/1 \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "title": "The Great Gatsby - Updated",
    "author": "F. Scott Fitzgerald",
    "isbn": "9780743273565",
    "published_year": 1925,
    "available_copies": 3
  }'
```

### Delete a Book
```bash
curl -X DELETE http://127.0.0.1:8000/api/books/1 \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

## Students Management

### Add a New Student
```bash
curl -X POST http://127.0.0.1:8000/api/students \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "name": "John Doe",
    "email": "john.doe@example.com",
    "student_id": "STU001",
    "phone": "+1234567890"
  }'
```

## Book Assignment & Return System

### Assign Book to Student
```bash
curl -X POST http://127.0.0.1:8000/api/assign-book \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "book_id": 1,
    "student_id": 1,
    "assigned_date": "2023-01-15",
    "due_date": "2023-02-15"
  }'
```

### Return Book from Student
```bash
curl -X POST http://127.0.0.1:8000/api/return-book \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "book_id": 1,
       "student_id": 1
  }'
