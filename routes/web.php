<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DashboardNotificationController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : view('welcome'));
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('books', BookController::class)->except(['destroy']);
    Route::resource('members', MemberController::class)->except(['create', 'edit', 'show', 'update', 'destroy']);
    Route::get('/members/create', [MemberController::class, 'create'])->name('members.create');
    Route::get('/members/{member}', [MemberController::class, 'show'])->name('members.show');
    Route::get('/members/{member}/edit', [MemberController::class, 'edit'])->name('members.edit');
    Route::put('/members/{member}', [MemberController::class, 'update'])->name('members.update');
    Route::delete('/members/{member}', [MemberController::class, 'destroy'])->name('members.destroy');
    Route::resource('categories', CategoryController::class)->except(['show', 'destroy'])->middleware('admin');
    Route::resource('borrowings', BorrowingController::class)->only(['index', 'create', 'store']);
    Route::post('/borrowings/{borrowing}/return', [BorrowingController::class, 'return'])->name('borrowings.return');
    Route::post('/borrowings/{borrowing}/extend-due-date', [BorrowingController::class, 'extendDueDate'])->name('borrowings.extend-due-date');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::get('/settings', [ProfileController::class, 'settings'])->name('settings');
    Route::put('/settings', [ProfileController::class, 'updateSettings'])->name('settings.update');
    Route::get('/change-password', [ProfileController::class, 'password'])->name('password.edit');
    Route::put('/change-password', [ProfileController::class, 'updatePassword'])->name('password.update');
    Route::delete('/account', [ProfileController::class, 'destroyAccount'])->name('account.destroy');
    Route::post('/notifications/read-all', [DashboardNotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::post('/notifications/clear-all', [DashboardNotificationController::class, 'clearAll'])->name('notifications.clear-all');
    Route::get('/notifications/{type}/{id}/read', [DashboardNotificationController::class, 'read'])->name('notification.read');
});
Route::middleware(['auth', 'admin'])->delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');
Route::middleware(['auth', 'admin'])->delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
