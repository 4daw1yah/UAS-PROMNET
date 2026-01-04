<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\CoursesController;
use App\Http\Controllers\BatchesController;
use App\Http\Controllers\EnrollmentsController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;


Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate']);
    
    Route::get('/register', [AuthController::class, 'registerView']);
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    
    // Halaman utama setelah login
    Route::get('/dashboard', function () {
        return view('layout');
    })->name('dashboard');

    // Fitur Profile 
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Semua Resource CRUD Utama
    Route::resource('/students', StudentController::class);
    Route::resource('/teachers', TeacherController::class);
    Route::resource('/courses', CoursesController::class);
    Route::resource('/batches', BatchesController::class);
    Route::resource('/enrollments', EnrollmentsController::class);
    Route::resource('/payments', PaymentController::class);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});