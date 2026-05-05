<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected dashboard routes grouped by role
Route::middleware('auth')->group(function () {
    // Admin Dashboard
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard')->middleware('role:admin');

    // HOD Dashboard
    Route::get('/hod/dashboard', function () {
        return view('hod.dashboard');
    })->name('hod.dashboard')->middleware('role:hod');

    // Teacher Dashboard
    Route::get('/teacher/dashboard', function () {
        return view('teacher.dashboard');
    })->name('teacher.dashboard')->middleware('role:teacher');

    // CBT Dashboard
    Route::get('/cbt/dashboard', function () {
        return view('cbt.dashboard');
    })->name('cbt.dashboard')->middleware('role:cbt');

    // Student Dashboard
    Route::get('/student/dashboard', function () {
        return view('student.dashboard');
    })->name('student.dashboard')->middleware('role:student');

    // Prefect Dashboard (uses student dashboard)
    Route::get('/prefect/dashboard', function () {
        return view('prefect.dashboard');
    })->name('prefect.dashboard')->middleware('role:prefect');
});
