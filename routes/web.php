<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use Faker\Guesser\Name;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home');
});
Route::get('/home', function () {
    return view('home');
});
Route::get('/contact', function () {
    return view('pages.contact');
});
Route::get('/about', function () {
    return view('pages.about');
});

Auth::routes();

// ----------------- Admin Routes -----------------
Route::prefix('admin')->group(function () {
    Route::get('/register', [AdminController::class, 'showRegisterForm'])->name('admin.register.form');
    Route::post('/register', [AdminController::class, 'register'])->name('admin.register');

    Route::get('/', [AdminController::class, 'showLoginForm'])->name('admin.login.form');
    Route::post('/', [AdminController::class, 'login'])->name('admin.login');

    Route::middleware(['auth:admin'])->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');
        Route::get('/tasks', [TaskController::class, 'index'])->name('admin.tasks');
          Route::get('/logs', [ActivityLogController::class, 'index'])
        ->name('admin.logs');
        
       
    });
});

// ----------------- Task Management Routes -----------------
Route::middleware(['auth:web'])->group(function () {
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::get('/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
    Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
    Route::post('/tasks/{task}/complete', [TaskController::class, 'complete'])->name('tasks.complete');
});
