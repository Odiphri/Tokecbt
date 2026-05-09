<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ClassController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\ExamController;

// Root route - redirect to appropriate dashboard or login
Route::get('/', function () {
    if (Auth::check()) {
        $user = Auth::user();
        $roleSlug = $user->role->slug ?? 'student';
        return redirect()->route($roleSlug . '.dashboard');
    }
    return redirect()->route('login');
})->name('home');

// Authentication routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected routes - all dashboards and management
Route::middleware('auth')->group(function () {
    // Admin Dashboard & Management
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard')->middleware('role:admin');

    // Admin Resource Routes
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('classes', ClassController::class);
        Route::resource('subjects', SubjectController::class);
        Route::resource('exams', ExamController::class);
        Route::post('exams/{exam}/publish', [ExamController::class, 'publish'])->name('exams.publish');
        Route::post('exams/{exam}/archive', [ExamController::class, 'archive'])->name('exams.archive');
    });

    // HOD Dashboard
    Route::get('/hod/dashboard', function () {
        return view('hod.dashboard');
    })->name('hod.dashboard')->middleware('role:hod');

    // Teacher Dashboard
    Route::get('/teacher/dashboard', function () {
        return view('teacher.dashboard');
    })->name('teacher.dashboard')->middleware('role:teacher');

    // CBT Personnel Dashboard
    Route::get('/cbt/dashboard', function () {
        return view('cbt.dashboard');
    })->name('cbt.dashboard')->middleware('role:cbt');

    // Student Dashboard
    Route::get('/student/dashboard', function () {
        return view('student.dashboard');
    })->name('student.dashboard')->middleware('role:student');

    // Prefect Dashboard
    Route::get('/prefect/dashboard', function () {
        return view('prefect.dashboard');
    })->name('prefect.dashboard')->middleware('role:prefect');
});
