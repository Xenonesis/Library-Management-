<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\WebAuthController;
use App\Http\Controllers\LibraryWebController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Librarian\LibrarianDashboardController;
use App\Http\Controllers\Student\StudentDashboardController;
use App\Http\Controllers\Staff\StaffDashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Redirect root to login if not authenticated, otherwise to welcome page
Route::get('/', function () {
    if (Auth::guard('web')->check()) {
        return redirect()->route('welcome');
    }
    return redirect()->route('login');
});

// Web Authentication Routes
Route::get('/login', [WebAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [WebAuthController::class, 'login'])->name('web.login');
Route::get('/register', [WebAuthController::class, 'showRegister'])->name('register');
Route::post('/register', [WebAuthController::class, 'register'])->name('web.register');
Route::post('/logout', [WebAuthController::class, 'logout'])->name('web.logout');

// Password Reset Routes
Route::get('/password/reset', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/password/email', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/password/reset/{token}', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/password/reset', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])->name('password.update');

// Dashboard (protected route)
Route::get('/dashboard', [WebAuthController::class, 'dashboard'])->name('dashboard')->middleware('auth:web');

// Statistics API endpoint (protected route)
Route::get('/api/statistics', [WebAuthController::class, 'getStatistics'])->name('statistics.api')->middleware('auth:web');

// Welcome page (protected route) - shows the landing page content after login
Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome')->middleware('auth:web');

// Role-Based Dashboard Routes
Route::middleware(['auth:web'])->group(function () {
    
    // Admin Dashboard Routes
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/users', [AdminDashboardController::class, 'users'])->name('users');
        Route::get('/settings', [AdminDashboardController::class, 'settings'])->name('settings');
        Route::get('/reports', [AdminDashboardController::class, 'reports'])->name('reports');
    });

    // Librarian Dashboard Routes
    Route::middleware(['permission:manage_books'])->prefix('librarian')->name('librarian.')->group(function () {
        Route::get('/dashboard', [LibrarianDashboardController::class, 'index'])->name('dashboard');
        Route::get('/books', [LibrarianDashboardController::class, 'books'])->name('books');
        Route::get('/students', [LibrarianDashboardController::class, 'students'])->name('students');
        Route::get('/assignments', [LibrarianDashboardController::class, 'assignments'])->name('assignments');
        Route::get('/returns', [LibrarianDashboardController::class, 'returns'])->name('returns');
        Route::get('/overdue', [LibrarianDashboardController::class, 'overdue'])->name('overdue');
    });

    // Student Dashboard Routes
    Route::middleware(['role:student'])->prefix('student')->name('student.')->group(function () {
        Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
        Route::get('/books', [StudentDashboardController::class, 'books'])->name('books');
        Route::get('/my-books', [StudentDashboardController::class, 'myBooks'])->name('my-books');
        Route::get('/history', [StudentDashboardController::class, 'history'])->name('history');
        Route::get('/search', [StudentDashboardController::class, 'search'])->name('search');
    });

    // Staff Dashboard Routes
    Route::middleware(['permission:view_reports'])->prefix('staff')->name('staff.')->group(function () {
        Route::get('/dashboard', [StaffDashboardController::class, 'index'])->name('dashboard');
        Route::get('/books', [StaffDashboardController::class, 'books'])->name('books');
        Route::get('/students', [StaffDashboardController::class, 'students'])->name('students');
        Route::get('/assignments', [StaffDashboardController::class, 'assignments'])->name('assignments');
        Route::get('/daily-report', [StaffDashboardController::class, 'dailyReport'])->name('daily-report');
        Route::get('/help', [StaffDashboardController::class, 'help'])->name('help');
    });
});

// Library Management Web Interface (protected routes) - Legacy routes with permission checks
Route::middleware(['auth:web', 'permission:manage_books'])->group(function () {
    // Books Management
    Route::get('/books', [LibraryWebController::class, 'booksIndex'])->name('books.index');
    Route::get('/books/create', [LibraryWebController::class, 'booksCreate'])->name('books.create');
    Route::post('/books', [LibraryWebController::class, 'booksStore'])->name('books.store');
    Route::get('/books/{id}/edit', [LibraryWebController::class, 'booksEdit'])->name('books.edit');
    Route::put('/books/{id}', [LibraryWebController::class, 'booksUpdate'])->name('books.update');
    Route::delete('/books/{id}', [LibraryWebController::class, 'booksDestroy'])->name('books.destroy');

    // Students Management
    Route::get('/students', [LibraryWebController::class, 'studentsIndex'])->name('students.index');
    Route::get('/students/create', [LibraryWebController::class, 'studentsCreate'])->name('students.create');
    Route::post('/students', [LibraryWebController::class, 'studentsStore'])->name('students.store');

    // Book Assignments
    Route::get('/assignments', [LibraryWebController::class, 'assignmentsIndex'])->name('assignments.index');
    Route::get('/assignments/create', [LibraryWebController::class, 'assignmentsCreate'])->name('assignments.create');
    Route::post('/assignments', [LibraryWebController::class, 'assignmentsStore'])->name('assignments.store');

    // Book Returns
    Route::get('/returns', [LibraryWebController::class, 'returnsIndex'])->name('returns.index');
    Route::post('/returns', [LibraryWebController::class, 'returnsStore'])->name('returns.store');
});
