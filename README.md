# 📚 Library Management System

<div align="center">

![Library Management System](https://img.shields.io/badge/Library-Management-blue?style=for-the-badge&logo=bookstack)
![Laravel](https://img.shields.io/badge/Laravel-9.x-red?style=for-the-badge&logo=laravel)
![PWA](https://img.shields.io/badge/PWA-Ready-green?style=for-the-badge&logo=pwa)
![Mobile](https://img.shields.io/badge/Mobile-Optimized-purple?style=for-the-badge&logo=mobile)

**A modern, feature-rich Progressive Web Application for comprehensive library management**

[🚀 Live Demo](#demo) • [📖 Documentation](#documentation) • [🛠️ Installation](#installation) • [🎯 Features](#features)

</div>

---

## 🌟 Overview

The **Library Management System** is a cutting-edge Progressive Web Application (PWA) built with Laravel 9, designed to revolutionize how libraries manage their operations. Combining the power of modern web technologies with intuitive design, it offers a seamless experience across all devices while providing robust offline capabilities.

### ✨ What Makes It Special

- 🎨 **Modern UI/UX**: Beautiful, responsive design with smooth animations
- 📱 **PWA Technology**: Install as a native app with offline functionality
- 🔄 **Real-time Sync**: Automatic data synchronization when back online
- 📲 **Push Notifications**: Smart alerts for due dates and overdue books
- 👆 **Touch Gestures**: Intuitive swipe actions and mobile interactions
- 🌙 **Dark Mode**: Eye-friendly theme switching
- 🔒 **Secure**: Laravel Sanctum authentication with role-based access

---

## 🎯 Features

### 📚 **Core Library Management**

<table>
<tr>
<td width="50%">

#### Book Management
- ✅ Complete CRUD operations
- 📖 ISBN validation & uniqueness
- 📊 Real-time inventory tracking
- 🔍 Advanced search & filtering
- 📈 Availability monitoring

</td>
<td width="50%">

#### Student Management
- 👥 Student registration system
- 🆔 Unique ID validation
- 📞 Contact information management
- 📚 Borrowing history tracking
- 📊 Student activity analytics

</td>
</tr>
<tr>
<td width="50%">

#### Assignment System
- 📋 Book assignment with due dates
- ⚠️ Overdue detection & alerts
- 🔄 Return processing automation
- 📊 Lending statistics & reports
- 📅 Calendar integration

</td>
<td width="50%">

#### Authentication & Security
- 🔐 Laravel Sanctum authentication
- 🎫 Token-based API access
- 👤 Role-based permissions
- 🔒 Secure password handling
- 🛡️ CSRF protection

</td>
</tr>
</table>

### 📱 **Progressive Web App Features**

#### 🚀 **Installation & Offline**
- **App Installation**: Install directly from browser to home screen
- **Offline Functionality**: Continue working without internet connection
- **Background Sync**: Automatic data sync when connection restored
- **Service Worker**: Advanced caching and offline strategies
- **App Shortcuts**: Quick access to main features from home screen

#### 📲 **Push Notifications**
- **Due Date Reminders**: Automatic notifications for books due tomorrow
- **Overdue Alerts**: Immediate alerts for overdue books
- **Custom Notifications**: Configurable notification preferences
- **In-App Notifications**: Fallback notifications for better UX
- **Notification History**: Track all notification activities

#### 💾 **Offline Data Persistence**
- **Form Drafts**: Auto-save form data as you type
- **Offline Submissions**: Queue forms for submission when back online
- **IndexedDB Storage**: Robust client-side data storage
- **Data Synchronization**: Smart conflict resolution
- **Cache Management**: Intelligent cache cleanup and optimization

### 🎨 **Modern User Interface**

#### 🖱️ **Desktop Experience**
- **Responsive Design**: Fluid layouts that adapt to any screen size
- **Smooth Animations**: CSS3 animations with hardware acceleration
- **Interactive Elements**: Hover effects, transitions, and micro-interactions
- **Professional Styling**: Modern design language with consistent branding
- **Accessibility**: WCAG compliant with keyboard navigation support

#### 📱 **Mobile Experience**
- **Touch Gestures**: Swipe actions for quick operations
- **Pull-to-Refresh**: Native-like refresh interactions
- **Long Press Menus**: Context menus for additional actions
- **Haptic Feedback**: Vibration feedback for touch interactions
- **Mobile Navigation**: Optimized navigation for touch devices

#### 🌙 **Theme System**
- **Dark/Light Mode**: Toggle between themes with smooth transitions
- **System Preference**: Automatic theme based on OS settings
- **Persistent Choice**: Remember user's theme preference
- **Multiple Toggles**: Theme switches in header and footer
- **CSS Variables**: Dynamic theming with CSS custom properties
- **Fixed Theme Toggle**: Resolved JavaScript ID mismatches and button structure issues
- **Consistent Styling**: All pages now properly inherit theme variables

### 🔗 **API & Integration**

#### 🛠️ **RESTful API**
- **Complete Coverage**: Full CRUD operations via API
- **JSON Responses**: Structured data format
- **Authentication**: Token-based security
- **Documentation**: Comprehensive API documentation
- **Rate Limiting**: Protection against abuse

#### 📊 **Real-time Features**
- **Live Statistics**: Real-time library metrics
- **Connection Status**: Online/offline indicators
- **Auto-refresh**: Periodic data updates
- **WebSocket Ready**: Prepared for real-time communications
- **Event Logging**: Comprehensive activity tracking

---

## 🛠️ Installation

### 📋 Prerequisites

- **PHP** >= 8.0
- **Composer** >= 2.0
- **Node.js** >= 16.0 (optional, for build tools)
- **SQLite** (default) or **MySQL**
- **Web Server** (Apache/Nginx)

### 🚀 Quick Start

1. **Clone the Repository**
   ```bash
   git clone https://github.com/your-username/library-management-system.git
   cd library-management-system
   ```

2. **Install Dependencies**
   ```bash
   # Install PHP dependencies
   composer install
   ```

3. **Environment Setup**
   ```bash
   # Copy environment file
   cp .env.example .env
   
   # Generate application key
   php artisan key:generate
   ```

4. **Database Setup**
   ```bash
   # Create database (SQLite is default)
   touch database/database.sqlite
   
   # Run migrations
   php artisan migrate
   
   # Seed with sample data
   php artisan db:seed
   ```

5. **Start the Application**
   ```bash
   # Start development server
   php artisan serve
   
   # Visit http://localhost:8000
   ```

### 🔧 Advanced Configuration

#### 📱 PWA Setup

1. **Generate PWA Icons**
   - Visit `/generate-icons.html` in your browser
   - Click "Generate All Icons" to download icon pack
   - Extract icons to `public/icons/` directory

2. **Configure Push Notifications**
   ```bash
   # For production, you'll need VAPID keys
   # Update VAPID key in layout.blade.php
   # Replace 'YOUR_VAPID_PUBLIC_KEY_HERE' with actual key
   ```

3. **SSL Certificate** (Required for PWA)
   ```bash
   # For development with HTTPS
   php artisan serve --host=0.0.0.0 --port=8000
   
   # Use ngrok for HTTPS tunnel
   ngrok http 8000
   ```

---

## 📖 Usage Guide

### 🔐 **Authentication**

#### Default Login Credentials
```
Email: librarian@example.com
Password: password123
```

#### API Authentication
```bash
# Login via API
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"librarian@example.com","password":"password123"}'

# Use token in subsequent requests
curl -X GET http://localhost:8000/api/books \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

### 📚 **Managing Books**

#### Adding Books
1. Navigate to **Books** section
2. Click **"+ Add New Book"** or use the floating action button
3. Fill in book details:
   - **Title**: Full book title including subtitles
   - **Author**: Author's full name
   - **ISBN**: Unique identifier (validated for format)
   - **Published Year**: Year of publication
   - **Available Copies**: Number of copies for lending

#### Book Operations
- **Edit**: Click edit button or swipe right on mobile
- **Delete**: Click delete button or swipe left on mobile
- **Search**: Use the search functionality to find books
- **Filter**: Filter by availability, author, or year

### 👥 **Managing Students**

#### Student Registration
1. Go to **Students** section
2. Click **"+ Register New Student"**
3. Enter student information:
   - **Name**: Student's full name
   - **Student ID**: Unique identifier
   - **Email**: Contact email address
   - **Phone**: Contact phone number (optional)

### 📋 **Book Assignments**

#### Assigning Books
1. Navigate to **Assignments** section
2. Click **"+ Assign Book"**
3. Select:
   - **Book**: Choose from available books
   - **Student**: Select registered student
   - **Assignment Date**: Date of assignment
   - **Due Date**: Return deadline

### 📱 **Mobile Features**

#### Touch Gestures
- **Swipe Right**: Edit item (books, students, assignments)
- **Swipe Left**: Delete item (with confirmation)
- **Long Press**: Show context menu with additional options
- **Double Tap**: Zoom/focus on cards and elements
- **Pull Down**: Refresh page content

#### PWA Installation
1. **Chrome/Edge**: Click install prompt or menu → "Install Library Management"
2. **Safari**: Share button → "Add to Home Screen"
3. **Firefox**: Menu → "Install" (if available)

#### Offline Usage
- **Forms**: Continue filling forms offline (auto-saved as drafts)
- **Data**: View cached data when offline
- **Sync**: Automatic synchronization when back online
- **Notifications**: Receive offline notifications for due dates

---

## 🔌 API Documentation

### 🔑 **Authentication Endpoints**

#### Login
```http
POST /api/login
Content-Type: application/json

{
  "email": "librarian@example.com",
  "password": "password123"
}
```

**Response:**
```json
{
  "success": true,
  "token": "1|abc123...",
  "librarian": {
    "id": 1,
    "name": "Library Admin",
    "email": "librarian@example.com"
  }
}
```

### 📚 **Book Management Endpoints**

#### Get All Books
```http
GET /api/books
Authorization: Bearer {token}
```

#### Create Book
```http
POST /api/books
Authorization: Bearer {token}
Content-Type: application/json

{
  "title": "The Great Gatsby",
  "author": "F. Scott Fitzgerald",
  "isbn": "978-0-7432-7356-5",
  "published_year": 1925,
  "available_copies": 3
}
```

#### Update Book
```http
PUT /api/books/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "title": "Updated Title",
  "available_copies": 5
}
```

#### Delete Book
```http
DELETE /api/books/{id}
Authorization: Bearer {token}
```

### 👥 **Student Management Endpoints**

#### Register Student
```http
POST /api/students
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "John Doe",
  "student_id": "STU001",
  "email": "john@example.com",
  "phone": "+1234567890"
}
```

### 📋 **Assignment Endpoints**

#### Assign Book
```http
POST /api/assign-book
Authorization: Bearer {token}
Content-Type: application/json

{
  "book_id": 1,
  "student_id": 1,
  "assigned_date": "2025-01-15",
  "due_date": "2025-01-29"
}
```

#### Return Book
```http
POST /api/return-book
Authorization: Bearer {token}
Content-Type: application/json

{
  "assignment_id": 1,
  "returned_date": "2025-01-28"
}
```

### 📲 **Notification Endpoints**

#### Subscribe to Push Notifications
```http
POST /api/notifications/subscribe
Authorization: Bearer {token}
Content-Type: application/json

{
  "endpoint": "https://fcm.googleapis.com/fcm/send/...",
  "keys": {
    "p256dh": "key_data...",
    "auth": "auth_data..."
  }
}
```

#### Check Due Books
```http
GET /api/notifications/due-books
Authorization: Bearer {token}
```

---

## 🏗️ Architecture

### 📁 **Project Structure**

```
library-management-system/
├── 📁 app/
│   ├── 📁 Http/
│   │   ├── 📁 Controllers/
│   │   │   ├── 📄 AuthController.php
│   │   │   ├── 📄 BookController.php
│   │   │   ├── 📄 StudentController.php
│   │   │   ├── 📄 BookAssignmentController.php
│   │   │   └── 📄 NotificationController.php
│   │   └── 📁 Middleware/
│   └── 📁 Models/
│       ├── 📄 Book.php
│       ├── 📄 Student.php
│       ├── 📄 BookAssignment.php
│       └── 📄 Librarian.php
├── 📁 database/
│   ├── 📁 migrations/
│   └── 📁 seeders/
├── 📁 public/
│   ├── 📄 manifest.json
│   ├── 📄 sw.js
│   ├── 📁 icons/
│   └── 📁 js/
│       ├── 📄 offline-storage.js
│       └── 📄 mobile-gestures.js
├── 📁 resources/
│   └── 📁 views/
│       ├── 📄 layout.blade.php
│       ├── 📄 welcome.blade.php
│       ├── 📄 dashboard.blade.php
│       └── 📁 books/
└── 📁 routes/
    ├── 📄 web.php
    └── 📄 api.php
```

### 🔧 **Technology Stack**

#### Backend
- **Framework**: Laravel 9.x
- **Authentication**: Laravel Sanctum
- **Database**: SQLite (default), MySQL, PostgreSQL
- **API**: RESTful with JSON responses
- **Validation**: Laravel Form Requests

#### Frontend
- **Templating**: Blade Templates
- **Styling**: Modern CSS with CSS Variables
- **JavaScript**: Vanilla JS with ES6+
- **PWA**: Service Workers, Web App Manifest
- **Storage**: IndexedDB, LocalStorage

#### Mobile & PWA
- **Service Worker**: Advanced caching strategies
- **Push Notifications**: Web Push API
- **Offline Storage**: IndexedDB with custom wrapper
- **Touch Gestures**: Custom gesture recognition
- **Responsive Design**: Mobile-first approach

---

## 🧪 Testing

### 🔍 **Manual Testing**

#### PWA Features
1. **Installation Test**
   - Open in Chrome/Edge
   - Look for install prompt
   - Install and verify home screen icon

2. **Offline Test**
   - Disconnect internet
   - Navigate through cached pages
   - Fill forms and verify offline storage
   - Reconnect and verify sync

3. **Notification Test**
   - Grant notification permission
   - Create book assignment with due date
   - Wait for notification or trigger manually

#### Mobile Gestures
1. **Swipe Actions**
   - Swipe right on table rows (edit)
   - Swipe left on table rows (delete)
   - Verify action buttons appear

2. **Touch Interactions**
   - Long press on table rows
   - Double tap on cards
   - Pull to refresh

### 🤖 **Automated Testing**

```bash
# Run PHP tests
php artisan test

# Run specific test suite
php artisan test --testsuite=Feature

# Generate test coverage
php artisan test --coverage
```

---

## 🚀 Deployment

### 🌐 **Production Deployment**

#### 1. Server Requirements
- **PHP** >= 8.0 with extensions: BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML
- **Web Server**: Apache 2.4+ or Nginx 1.18+
- **Database**: MySQL 5.7+ or PostgreSQL 10+
- **SSL Certificate**: Required for PWA features

#### 2. Environment Configuration
```bash
# Production environment
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

# Database configuration
DB_CONNECTION=mysql
DB_HOST=your-db-host
DB_DATABASE=your-db-name
DB_USERNAME=your-db-user
DB_PASSWORD=your-secure-password
```

#### 3. Deployment Steps
```bash
# 1. Clone repository
git clone https://github.com/your-repo/library-management.git
cd library-management

# 2. Install dependencies
composer install --optimize-autoloader --no-dev

# 3. Configure environment
cp .env.example .env
php artisan key:generate

# 4. Database setup
php artisan migrate --force
php artisan db:seed --force

# 5. Optimize for production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 6. Set permissions
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

---

## 🔧 Customization

### 🎨 **Theming**

#### CSS Variables
```css
:root {
  --primary-color: #667eea;
  --secondary-color: #764ba2;
  --success-color: #28a745;
  --danger-color: #dc3545;
  --warning-color: #ffc107;
  
  /* Customize these for your brand */
  --brand-primary: #your-color;
  --brand-secondary: #your-color;
}
```

#### Dark Mode Customization
```css
.dark-mode {
  --bg-color: #1a1a1a;
  --text-color: #e0e0e0;
  --card-bg: #2d2d2d;
  /* Add your dark theme colors */
}
```

### 📱 **PWA Configuration**

#### Manifest Customization
```json
{
  "name": "Your Library Name",
  "short_name": "YourLib",
  "description": "Your library description",
  "theme_color": "#your-color",
  "background_color": "#your-color",
  "icons": [
    // Your custom icons
  ]
}
```

---

## 🤝 Contributing

We welcome contributions from the community! Here's how you can help:

### 🐛 **Bug Reports**
1. Check existing issues first
2. Use the bug report template
3. Include steps to reproduce
4. Add screenshots if applicable

### ✨ **Feature Requests**
1. Check if feature already exists
2. Use the feature request template
3. Explain the use case
4. Provide mockups if possible

### 💻 **Code Contributions**

#### Development Setup
```bash
# Fork the repository
git clone https://github.com/your-username/library-management.git

# Create feature branch
git checkout -b feature/amazing-feature

# Make changes and commit
git commit -m "Add amazing feature"

# Push to branch
git push origin feature/amazing-feature

# Create Pull Request
```

#### Coding Standards
- Follow PSR-12 coding standards
- Write meaningful commit messages
- Add tests for new features
- Update documentation
- Ensure backward compatibility

---

## 📄 License

This project is licensed under the **MIT License** - see the [LICENSE](LICENSE) file for details.

---

## 🙏 Acknowledgments

### 🛠️ **Built With**
- [Laravel](https://laravel.com/) - The PHP Framework for Web Artisans
- [Laravel Sanctum](https://laravel.com/docs/sanctum) - API Authentication
- [Blade Templates](https://laravel.com/docs/blade) - Templating Engine
- [SQLite](https://www.sqlite.org/) - Database Engine

### 🎨 **Design Inspiration**
- [Material Design](https://material.io/) - Design System
- [PWA Documentation](https://web.dev/progressive-web-apps/)
- [Service Worker API](https://developer.mozilla.org/en-US/docs/Web/API/Service_Worker_API)

---

## 📞 Support

### 🆘 **Getting Help**
- 📖 Check the [Documentation](#documentation)
- 🐛 Search [Issues](https://github.com/your-repo/issues)
- 📧 Email: support@yourlibrary.com

### 📊 **Project Status**
- ✅ **Stable**: Core features are production-ready
- 🚧 **Active Development**: Regular updates and improvements
- 🔄 **Maintained**: Bug fixes and security updates
- 📈 **Growing**: New features based on community feedback

### 🗺️ **Roadmap**
- [ ] **v2.0**: Advanced reporting and analytics
- [ ] **v2.1**: Multi-library support
- [ ] **v2.2**: Integration with external library systems
- [ ] **v2.3**: Advanced user roles and permissions
- [ ] **v3.0**: AI-powered recommendations

---

<div align="center">

**⭐ Star this repository if you find it helpful!**

**🔗 Share with your library community**

**💝 Consider sponsoring the project**

---

Made with ❤️ by the Library Management Team

[🔝 Back to Top](#-library-management-system)

</div>
