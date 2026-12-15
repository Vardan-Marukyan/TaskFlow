<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;


Route::get('/home', [HomeController::class, 'index'])->name('home');


Route::prefix('tasks')->group(function () {
    Route::get('/get-by-status/{status}', [TaskController::class, 'getTasksByStatus'])->name('task.status');
    Route::get('/get_by_status_priority/{status}/{priority}', [TaskController::class, 'getTasks']);
    Route::get('/{name}', [TaskController::class, 'getTasksByName']);
    Route::get('/', [TaskController::class, 'index'])->name('tasks');
    Route::post('/creat-task', [TaskController::class, 'store'])->name('task.store');
});

Route::prefix('auth')->group(function () {
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
    Route::get('/login', [LoginController::class, 'index'])->name('login');

    Route::get('/registration', [RegisterController::class, 'index'])->name('registration');
    Route::post('/registration', [RegisterController::class, 'store'])->name('registration.store');
});


