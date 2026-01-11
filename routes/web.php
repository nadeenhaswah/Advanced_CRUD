<?php

use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DepartmentResourceController;
use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


// Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.index');
// Route::get('/departments/create', [DepartmentController::class, 'create'])->name('departments.create');
// Route::post('/departments', [DepartmentController::class, 'store'])->name('departments.store');
// Route::get('/departments/{id}/edit', [DepartmentController::class, 'edit'])->name('departments.edit');
// Route::put('/departments/{id}', [DepartmentController::class, 'update'])->name('departments.update');
// Route::delete('/departments/{id}', [DepartmentController::class, 'destroy'])->name('departments.destroy');
// Route::get('/departments/{id}', [DepartmentController::class, 'show'])->name('departments.show');


Route::resource('departments', DepartmentResourceController::class);
Route::resource('employees', EmployeeController::class);


