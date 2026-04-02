<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;

// الصفحة الرئيسية
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

// =============================================
// Routes للمستخدمين المسجلين (عادي)
// =============================================
Route::middleware(['auth'])->group(function () {
    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    Route::post('/books/{book}/borrow', [BorrowingController::class, 'borrow'])->name('books.borrow');
    Route::get('/my-books', [BorrowingController::class, 'myBooks'])->name('my-books');
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
});

// =============================================
// Routes للـ Librarian و Admin (إدارة الكتب)
// =============================================
Route::middleware(['auth', 'librarian'])->prefix('admin')->group(function () {
    Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/books', [BookController::class, 'store'])->name('books.store');
    Route::get('/books/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
    Route::put('/books/{book}', [BookController::class, 'update'])->name('books.update');
    Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');
});

// =============================================
// Routes للـ Librarian و Admin (عرض الأعضاء)
// =============================================
Route::middleware(['auth', 'librarian'])->group(function () {
    Route::get('/members', [UserController::class, 'index'])->name('members.index');
});

// =============================================
// Routes للـ Admin فقط (إنشاء Librarian)
// =============================================
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/create-librarian', [UserController::class, 'createLibrarian'])->name('create-librarian');
    Route::post('/create-librarian', [UserController::class, 'storeLibrarian'])->name('store-librarian');
});

Route::get('/roles-permissions', [RoleController::class, 'index'])
    ->middleware(['auth'])
    ->name('roles.index');

require __DIR__.'/auth.php';