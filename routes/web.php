<?php

// Imports the Route facade — provides static methods to register all HTTP routes
// This is the entry point Laravel uses to match incoming HTTP requests to handlers
use Illuminate\Support\Facades\Route;

// Imports the EmployeeController so its methods can be referenced in routes below
use App\Http\Controllers\EmployeeController;


// ============================================================
// HOME ROUTE
// ============================================================

// Registers a GET route for the root URL "/"
// Uses an inline closure instead of a controller method since
// this page requires no data — it just returns the welcome view
Route::get('/', function () {
    return view('welcome');  // Loads resources/views/welcome.blade.php
});


// ============================================================
// EMPLOYEE ROUTES
// All routes below are handled by EmployeeController
// Format: Route::method(url, [Controller, 'method'])->name('route.name')
// ============================================================

// GET /employees → EmployeeController@index
// Displays a paginated list of all employees
// Named 'employees.index' — used in views as route('employees.index')
Route::get('/employees', [EmployeeController::class, 'index'])
    ->name('employees.index');

// GET /employees/create → EmployeeController@create
// Shows the form to create a new employee
Route::get('/employees/create', [EmployeeController::class, 'create'])
    ->name('employees.create');

// GET /employees/{id} → EmployeeController@show
// Displays the full profile of a single employee
// {id} is a dynamic URL segment — e.g. /employees/5 passes id=5
Route::get('/employees/{id}', [EmployeeController::class, 'show'])
    ->name('employees.show');

// POST /employees → EmployeeController@store
// Receives and processes the submitted create employee form
// Uses POST because it writes data to the database
// CSRF token (@csrf in the form) is validated automatically by Laravel
Route::post('/employees', [EmployeeController::class, 'store'])
    ->name('employees.store');

// DELETE /employees/{id} → EmployeeController@destroy
// Permanently deletes the employee with the given {id}
// HTML forms can't send DELETE requests natively — the show.blade.php
// form uses @method('DELETE') to spoof it via a hidden _method field
Route::delete('/employees/{id}', [EmployeeController::class, 'destroy'])
    ->name('employees.destroy');