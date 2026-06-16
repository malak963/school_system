<?php

use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [
    DashboardController::class,
    'index',
])->middleware([
    'auth',
    'verified',
])->name('dashboard');

Route::middleware('auth')->group(function () {

    // Profile

    Route::get('/profile/show', function () {
        return view('profile.show');
    })->name('profile.show');

    Route::get('/profile', [
        ProfileController::class,
        'edit',
    ])->name('profile.edit');

    Route::patch('/profile', [
        ProfileController::class,
        'update',
    ])->name('profile.update');

    Route::delete('/profile', [
        ProfileController::class,
        'destroy',
    ])->name('profile.destroy');

    // Classrooms
    Route::resource(
        'classrooms',
        ClassroomController::class
    );

    // Teachers
    Route::resource(
        'teachers',
        TeacherController::class
    );

    // Students
    Route::resource(
        'students',
        StudentController::class
    );
});

require __DIR__.'/auth.php';
