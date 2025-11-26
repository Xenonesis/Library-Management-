# Test Credentials for Library Management System

## Overview
This document contains the test credentials available for the role-based authentication system in the Library Management API.

## Available Test Accounts

| Role | Email | Password | Access Level | Description |
|------|-------|----------|--------------|-------------|
| **Administrator** | `admin@library.com` | `admin123` | Full System Access | Complete access to all system features, user management, and administrative functions |
| **Librarian** | `librarian@library.com` | `librarian123` | Book Management | Can manage books, handle book assignments, and view library statistics |
| **Student** | `student@library.com` | `student123` | Basic Access | Can browse books, view assignments, and borrow/return books |
| **Staff Member** | `staff@library.com` | `staff123` | Reports & Support | Can view reports, manage basic library operations, and assist users |

## How to Use

1. **Start the Laravel server:**
   ```bash
   php artisan serve
   ```

2. **Access the application:**
   - Open your browser and go to: `http://127.0.0.1:8000`
   - Navigate to the login page: `http://127.0.0.1:8000/login`

3. **Login with test credentials:**
   - Use any of the email/password combinations from the table above
   - After successful login, you'll be redirected to your role-specific dashboard

## Role-Based Dashboards

After logging in, users will be redirected to their respective dashboards:

- **Admin Dashboard:** `/admin/dashboard`
- **Librarian Dashboard:** `/librarian/dashboard`
- **Student Dashboard:** `/student/dashboard`
- **Staff Dashboard:** `/staff/dashboard`

## System Features by Role

### Administrator
- ✅ Full system access
- ✅ User management
- ✅ Book management
- ✅ System configuration
- ✅ View all reports and statistics

### Librarian
- ✅ Book inventory management
- ✅ Book assignment handling
- ✅ Student management
- ✅ Library statistics
- ✅ Book borrowing/returning

### Student
- ✅ Browse available books
- ✅ View personal assignments
- ✅ Borrow books
- ✅ Return books
- ✅ View borrowing history

### Staff Member
- ✅ View library reports
- ✅ Assist with basic operations
- ✅ Handle book returns
- ✅ View system statistics
- ✅ Support user queries

## Database Information

The system uses the following database structure:
- **Users Table:** `librarians` (stores user accounts with roles)
- **Books Table:** `books` (book inventory with total_copies)
- **Students Table:** `students` (student information)
- **Assignments Table:** `book_assignments` (book borrowing records)

## API Endpoints

The system provides RESTful API endpoints for:
- User authentication (`/api/login`, `/api/logout`)
- Book management (`/api/books`)
- Student management (`/api/students`)
- Book assignments (`/api/assignments`)
- Statistics (`/api/statistics`)

## Notes

- All test accounts are pre-configured with appropriate permissions
- The system uses Laravel Sanctum for API authentication
- Role-based middleware protects sensitive routes
- Database relationships ensure data integrity
- Sample data includes 10 books, 8 students, and various assignments

## Troubleshooting

If you encounter login issues:
1. Ensure the Laravel server is running (`php artisan serve`)
2. Check that the database is properly seeded
3. Verify the credentials match exactly as shown above
4. Clear browser cache if experiencing session issues

---

*Last updated: September 3, 2025*