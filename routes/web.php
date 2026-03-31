<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register.form');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Dashboard Routes
Route::middleware('auth')->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/admin', [\App\Http\Controllers\AdminController::class, 'index'])->name('admin');
    Route::delete('/admin/users/{user}', [\App\Http\Controllers\AdminController::class, 'destroyUser'])->name('admin.users.destroy');
    Route::patch('/admin/users/{user}/role', [\App\Http\Controllers\AdminController::class, 'updateRole'])->name('admin.users.updateRole');

    Route::get('/petugas', [\App\Http\Controllers\PetugasController::class, 'index'])->name('petugas');
    Route::get('/petugas/loans', [\App\Http\Controllers\PetugasController::class, 'loansIndex'])->name('petugas.loans');
    Route::get('/petugas/report', [\App\Http\Controllers\PetugasController::class, 'generateReport'])->name('petugas.report');
    Route::patch('/petugas/loans/{loan}/approve', [\App\Http\Controllers\PetugasController::class, 'approveLoan'])->name('petugas.loans.approve');
    Route::patch('/petugas/loans/{loan}/reject', [\App\Http\Controllers\PetugasController::class, 'rejectLoan'])->name('petugas.loans.reject');
    Route::patch('/petugas/loans/{loan}/return', [\App\Http\Controllers\PetugasController::class, 'returnLoan'])->name('petugas.loans.return');

    Route::get('/user', [\App\Http\Controllers\UserDashboardController::class, 'index'])->name('user');
    Route::get('/user/books/{book}', [\App\Http\Controllers\UserDashboardController::class, 'show'])->name('books.show');
    Route::post('/user/borrow/{book}', [\App\Http\Controllers\UserDashboardController::class, 'borrow'])->name('borrow');
    Route::post('/user/books/{book}/review', [\App\Http\Controllers\UserDashboardController::class, 'storeReview'])->name('review.store');
    Route::get('/user/my-books', [\App\Http\Controllers\UserDashboardController::class, 'myBooks'])->name('user.books');
    Route::delete('/user/loans/{loan}/cancel', [\App\Http\Controllers\UserDashboardController::class, 'cancelLoan'])->name('loans.cancel');
    
    Route::post('/user/loans/{loan}/request-return', [\App\Http\Controllers\UserDashboardController::class, 'requestReturn'])->name('loans.request_return');
    Route::get('/user/loans/{loan}/print-borrow', [\App\Http\Controllers\UserDashboardController::class, 'printBorrow'])->name('loans.print_borrow');
    Route::get('/user/loans/{loan}/print-return', [\App\Http\Controllers\UserDashboardController::class, 'printReturn'])->name('loans.print_return');
    
    Route::post('/user/books/{book}/like', [\App\Http\Controllers\UserDashboardController::class, 'toggleLike'])->name('books.like');
});

Route::middleware('auth')->group(function () {
    Route::resource('categories', App\Http\Controllers\CategoryController::class);
    Route::resource('books', App\Http\Controllers\BookController::class);
});
