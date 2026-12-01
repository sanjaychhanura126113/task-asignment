<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\EmployeeController;

/*
|--------------------------------------------------------------------------
| Web Routes - Task Assignment Management Portal
|--------------------------------------------------------------------------
*/

// Home / Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Task Management & CRUD Actions
Route::resource('tasks', TaskController::class);
Route::patch('tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.update-status');

// Employee / Assignee Management
Route::resource('employees', EmployeeController::class);
