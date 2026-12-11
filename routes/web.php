<?php

use App\Http\Controllers\AllowanceController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PayrollController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('employees.index'));

Route::resource('employees', EmployeeController::class)
    ->only(['index', 'create', 'store', 'destroy']);

Route::resource('employees.allowances', AllowanceController::class)
    ->only(['index', 'store', 'destroy']);

Route::get('employees/{employee}/payroll', [PayrollController::class, 'show'])
    ->name('employees.payroll');
