# How to Use the Library Management API on Windows

This guide will help you set up and run the Library Management API on your Windows system.

## Prerequisites

Before you can run this Laravel application, you need to install the following software on your Windows machine:

1. **PHP** (version 8.0 or higher)
2. **Composer** (PHP dependency manager)
3. **Database Server** (MySQL, MariaDB, or SQLite)
4. **Web Server** (Apache or Nginx) - Optional, as Laravel has a built-in development server

## Step-by-Step Installation

### 1. Install PHP

1. Download PHP from the official website: https://windows.php.net/download/
2. Choose the **Non-Thread Safe** version for your system architecture (x64 or x86)
3. Extract the ZIP file to a folder (e.g., `C:\\php`)
4. Add the PHP directory to your system PATH:
   - Press `Win + R`, type `sysdm.cpl`, and press Enter
   - Go to the "Advanced" tab and click "Environment Variables"
   - Under "System Variables", find and select "Path", then click "Edit"
   - Click "New" and add your PHP directory path (e.g., `C:\\php`)
   - Click "OK" to save

### 2. Install Composer

1. Download Composer from: https://getcomposer.org/download/
2. Run the Windows installer (`Composer-Setup.exe`)
3. Follow the installation wizard, making sure to select your PHP installation when prompted

### 3. Install a Database Server

You can use any of these options:

**Option A: MySQL**
1. Download MySQL Installer from: https://dev.mysql.com/downloads/installer/
2. Run the installer and follow the prompts
3. During installation, make sure to install MySQL Server

**Option B: XAMPP (includes MySQL, Apache, and PHP)**
1. Download XAMPP from: https://www.apachefriends.org/download.html
2. Run the installer and follow the prompts
3. Start the MySQL service from the XAMPP Control Panel

### 4. Set Up the Library Management API

1. **Extract the project files** to a directory of your choice (e.g., `C:\\xampp\\htdocs\\library-management-api`)

2. **Open Command Prompt as Administrator** and navigate to the project directory:
   ```cmd
   cd C:\\xampp\\htdocs\\library-management-api
   ```

3. **Install PHP dependencies** using Composer:
   ```cmd
   composer install
   ```

4. **Configure the database**:
   - Open the `.env` file in the project root
   - Update the database connection settings:
     ```
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=library_management
     DB_USERNAME=your_mysql_username
     DB_PASSWORD=your_mysql_password
     ```

5. **Create the database**:
   - Open MySQL command line or phpMyAdmin
   - Run: `CREATE DATABASE library_management;`

6. **Generate application key**:
   ```cmd
   php artisan key:generate
   ```

7. **Run database migrations and seeders**:
   ```cmd
   php artisan migrate --seed
   ```

### 5. Run the Application

You have two options to run the application:

**Option A: Using Laravel's built-in development server**
```cmd
php artisan serve
```
The application will be accessible at: http://127.0.0.1:8000

**Option B: Using XAMPP**
1. Place the project folder in `C:\\xampp\\htdocs\\`
2. Start Apache from the XAMPP Control Panel
3. Access the application at: http://localhost/library-management-api/public

## Testing the API

After starting the application, you can test the API endpoints:

1. **Login** with the default librarian account:
   - Email: `librarian@example.com`
   - Password: `password123`

2. **Use tools like Postman or cURL** to test the endpoints as described in `API_TESTING.md`

## Troubleshooting

### Common Issues

1. **"php is not recognized as an internal or external command"**
   - Make sure PHP is added to your system PATH
   - Restart your command prompt after adding PHP to PATH

2. **Database connection errors**
   - Double-check your `.env` database settings
   - Ensure your MySQL server is running
   - Make sure you've created the database

3. **Permission errors**
   - Make sure to run Command Prompt as Administrator
   - Ensure the project directory has write permissions for the web server

4. **Port already in use**
   - If port 8000 is already in use, specify a different port:
     ```cmd
     php artisan serve --port=8080
     ```

## Next Steps

Once the application is running:
1. Test the API endpoints using the examples in `API_TESTING.md`
2. You can modify the seeder in `database/seeders/LibrarianSeeder.php` to change the default librarian credentials
3. For production deployment, configure a proper web server (Apache/Nginx) instead of using the development server

## Support

If you encounter any issues during installation or usage:
1. Check the Laravel documentation: https://laravel.com/docs
2. Review any error messages in the command prompt or log files in `storage/logs/`
3. Ensure all prerequisites are correctly installed and configured