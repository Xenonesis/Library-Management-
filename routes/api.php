<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\BookAssignmentController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    // Books Management
    Route::get('/books', [BookController::class, 'index']);
    Route::post('/books', [BookController::class, 'store']);
    Route::put('/books/{id}', [BookController::class, 'update']);
    Route::delete('/books/{id}', [BookController::class, 'destroy']);

    // Students Management
    Route::post('/students', [StudentController::class, 'store']);

    // Book Assignment & Return System
    Route::post('/assign-book', [BookAssignmentController::class, 'assignBook']);
    Route::post('/return-book', [BookAssignmentController::class, 'returnBook']);

// Notification routes
Route::post('/notifications/subscribe', [App\Http\Controllers\NotificationController::class, 'subscribe']);
Route::post('/notifications/test', [App\Http\Controllers\NotificationController::class, 'sendTest']);
Route::get('/notifications/due-books', [App\Http\Controllers\NotificationController::class, 'checkDueBooks']);
Route::get('/notifications/settings', [App\Http\Controllers\NotificationController::class, 'getSettings']);
Route::post('/notifications/settings', [App\Http\Controllers\NotificationController::class, 'updateSettings']);
});