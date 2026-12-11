<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BorrowingController;



Route::get('/', function () {
    return view('welcome');
});


Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    // Route buku yang hanya boleh diakses setelah login.
    Route::resource('books', BookController::class);
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/create', [CategoryController::class, 'create'])
        ->name('categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])
        ->name('categories.store');
    Route::get('/members', [MemberController::class, 'index']);
    Route::get('/members/create', [MemberController::class, 'create'])
        ->name('members.create');
    Route::post('/members', [MemberController::class, 'store'])
        ->name('members.store');
    Route::get('/dashboard', [DashboardController::class, 'index']);
});

Route::middleware(['auth', 'can:manage-users'])->group(function() {
    Route::resource('users', UserController::class);
});

Route::middleware(['auth'])->group(function () {

    Route::get('/borrowings',
        [BorrowingController::class, 'index']
    )->name('borrowings.index');

    Route::get('/borrowings/create',
        [BorrowingController::class, 'create']
    )->name('borrowings.create');

    Route::post('/borrowings',
        [BorrowingController::class, 'store']
    )->name('borrowings.store');

    Route::patch('/borrowings/{borrowing}/return',
        [BorrowingController::class, 'return']
    )->name('borrowings.return');

});