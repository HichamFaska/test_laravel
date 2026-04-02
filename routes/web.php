<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Models\Student;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/students', [StudentController::class, 'index'])
        ->middleware('can:viewAny,' . Student::class)
        ->name('students.index');

    Route::get('/students/create', [StudentController::class, 'create'])
        ->middleware('can:create,' . Student::class)
        ->name('students.create');

    Route::post('/students', [StudentController::class, 'store'])
        ->middleware('can:create,' . Student::class)
        ->name('students.store');

    Route::get('/students/{student}', [StudentController::class, 'show'])
        ->middleware('can:view,student')
        ->name('students.show');

    Route::get('/students/{student}/edit', [StudentController::class, 'edit'])
        ->middleware('can:update,student')
        ->name('students.edit');

    Route::put('/students/{student}', [StudentController::class, 'update'])
        ->middleware('can:update,student')
        ->name('students.update');

    Route::delete('/students/{student}', [StudentController::class, 'destroy'])
        ->middleware('can:delete,student')
        ->name('students.destroy');
});
