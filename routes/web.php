<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DepartmentController;

Route::get('/', function () {
    return redirect()->route('employees.index');
})->name('home');

Route::resource('employees', EmployeeController::class);
Route::resource('departments', DepartmentController::class);
