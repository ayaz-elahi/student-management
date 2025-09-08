<?php
// File: routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\FacultyController;

Route::get('/', function () {
    return redirect('/login');
});

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/free-classrooms', [DashboardController::class, 'freeClassrooms'])->name('free.classrooms');
    
    // Student Routes
    Route::prefix('student')->name('student.')->group(function () {
        Route::get('/request-course', [StudentController::class, 'requestCourse'])->name('request.course');
        Route::post('/request-course', [StudentController::class, 'submitRequest']);
        Route::get('/grades', [StudentController::class, 'grades'])->name('grades');
    });

    // Admin Routes
    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/faculties', [AdminController::class, 'faculties'])->name('faculties');
        Route::post('/faculties', [AdminController::class, 'storeFaculty']);
        Route::delete('/faculties/{faculty}', [AdminController::class, 'destroyFaculty']);
        
        Route::get('/courses', [AdminController::class, 'courses'])->name('courses');
        Route::post('/courses', [AdminController::class, 'storeCourse']);
        
        Route::get('/classrooms', [AdminController::class, 'classrooms'])->name('classrooms');
        Route::post('/classrooms', [AdminController::class, 'storeClassroom']);
        
        Route::get('/students', [AdminController::class, 'students'])->name('students');
        Route::delete('/students/{student}', [AdminController::class, 'destroyStudent']);
    });

    // Faculty Routes
    Route::prefix('faculty')->name('faculty.')->group(function () {
        Route::get('/requests', [FacultyController::class, 'requests'])->name('requests');
        Route::post('/approve-request/{enrollment}', [FacultyController::class, 'approveRequest'])->name('approve.request');
        Route::get('/grade-students', [FacultyController::class, 'gradeStudents'])->name('grade.students');
        Route::post('/grade-student', [FacultyController::class, 'submitGrade'])->name('submit.grade');
    });
});