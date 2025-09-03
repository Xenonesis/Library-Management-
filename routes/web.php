<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebAuthController;
use App\Http\Controllers\LibraryWebController;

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

Route::get('/', function () {
    return view('welcome');
});

// Web Authentication Routes
Route::get('/login', [WebAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [WebAuthController::class, 'login'])->name('web.login');
Route::post('/logout', [WebAuthController::class, 'logout'])->name('web.logout');

// Dashboard (protected route)
Route::get('/dashboard', [WebAuthController::class, 'dashboard'])->name('dashboard')->middleware('auth:web');

// Library Management Web Interface (protected routes)
Route::middleware('auth:web')->group(function () {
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
