<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\FineController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ReviewController;
use App\Http\Middleware\CheckToken;
use App\Http\Middleware\CheckAdmin;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/login');
});

// AUTH
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [AuthController::class, 'logout']); // Fallback GET logout

// SYSTEM (Membutuhkan Session Token)
Route::middleware([CheckToken::class])->group(function () {

    // DASHBOARD & PROFILE
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [MemberController::class, 'profile'])->name('profile');
    Route::post('/profile/update', [MemberController::class, 'updateProfile']);
    Route::post('/profile/password', [AuthController::class, 'updatePassword']);

    // BOOKS
    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    Route::get('/books/detail/{id}', [BookController::class, 'show'])->name('books.show');
    
    // REVIEWS
    Route::post('/reviews', [ReviewController::class, 'store']);
    Route::post('/reviews/delete/{id}', [ReviewController::class, 'destroy']);

    // LOANS (MEMBER)
    Route::post('/loans/borrow', [LoanController::class, 'borrow']);
    Route::get('/loans/history', [LoanController::class, 'history'])->name('loans.history');

    // FINES (MEMBER)
    Route::get('/fines/my', [FineController::class, 'myFines'])->name('fines.my');
    Route::post('/fines/{id}/pay', [FineController::class, 'pay']);

    // ====================================================
    // ADMIN ONLY ROUTES
    // ====================================================
    Route::middleware([CheckAdmin::class])->group(function () {
        
        // CRUD BOOKS
        Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
        Route::post('/books/store', [BookController::class, 'store']);
        Route::get('/books/edit/{id}', [BookController::class, 'edit'])->name('books.edit');
        Route::post('/books/update/{id}', [BookController::class, 'update']);
        Route::post('/books/delete/{id}', [BookController::class, 'destroy']);

        // MANAGE LOANS
        Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
        Route::post('/loans/{id}/return', [LoanController::class, 'returnBook']);

        // MANAGE FINES
        Route::get('/fines', [FineController::class, 'index'])->name('fines.index');
        Route::post('/fines/manual', [FineController::class, 'storeManual']);

        // MANAGE MEMBERS
        Route::get('/members', [MemberController::class, 'index'])->name('members.index');
        Route::get('/members/{id}', [MemberController::class, 'show'])->name('members.show');
        Route::post('/members/{id}/status', [MemberController::class, 'updateStatus']);
    });
});