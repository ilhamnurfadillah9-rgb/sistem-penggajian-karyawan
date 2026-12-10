<?php

use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('employees.index'));

Route::resource('employees', EmployeeController::class)
    ->only(['index', 'create', 'store', 'destroy']);
