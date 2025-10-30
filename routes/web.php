
<?php

use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployerController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('employers', EmployerController::class);

Route::get('employers/{employer}/employees', [EmployeeController::class, 'index'])->name('employers.employe');
Route::get('employers/{employer}/employees/create', [EmployeeController::class, 'create'])->name('employees.create');
Route::post('employers/{employer}/employees', [EmployeeController::class, 'store'])->name('employees.store');
Route::get('employers/{employer}/employees/{employee}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
Route::put('employers/{employer}/employees/{employee}', [EmployeeController::class, 'update'])->name('employees.update');
Route::delete('employers/{employer}/employees/{employee}', [EmployeeController::class, 'destroy'])->name('employees.destroy');

Route::get('employers/{employer}/employees/export', [EmployeeController::class, 'export'])->name('employees.export');
