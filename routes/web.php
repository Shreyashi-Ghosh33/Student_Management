<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ProfileController;

/* Home Page */

Route::get('/', function () {
    return view('welcome');
});

/* Dashboard */

Route::get('/dashboard', [DashboardController::class,'index'])
        ->middleware(['auth'])
        ->name('dashboard');

/* Auth Protected Routes */

Route::middleware('auth')->group(function () {

    /* Profile */

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    /* =========================
        STUDENT ROUTES
    ========================= */

    Route::get('/students', [StudentController::class,'index'])->name('students.index');

    Route::get('/students/create', [StudentController::class,'create'])->name('students.create');

    Route::post('/students/store', [StudentController::class,'store'])->name('students.store');

    Route::get('/students/edit/{id}', [StudentController::class,'edit'])->name('students.edit');

    Route::post('/students/update/{id}', [StudentController::class,'update'])->name('students.update');

    Route::delete('/students/delete/{id}', [StudentController::class,'destroy'])->name('students.destroy');


    /* =========================
        COURSE ROUTES
    ========================= */

    Route::get('/courses', [CourseController::class,'index'])->name('courses.index');

    Route::get('/courses/create', [CourseController::class,'create'])->name('courses.create');

    Route::post('/courses/store', [CourseController::class,'store'])->name('courses.store');

    Route::get('/courses/edit/{id}', [CourseController::class,'edit'])->name('courses.edit');

    Route::post('/courses/update/{id}', [CourseController::class,'update'])->name('courses.update');

    Route::delete('/courses/delete/{id}', [CourseController::class,'destroy'])->name('courses.destroy');

});

require __DIR__.'/auth.php';