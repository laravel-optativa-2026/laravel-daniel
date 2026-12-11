<?php

use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;
use App\Models\Employee;
use App\Models\Note;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing.index')->name('home');
Route::view('/about', 'landing.about')->name('about');
Route::view('/services', 'landing.services')->name('services');
Route::view('/contact', 'landing.contact')->name('contact');

Route::get('/eliminar-nota', function () {
    $note = Note::first(); // Suponiendo que es la primera nota creada
    /** $note = Note::find(3); Si queremos acceder a un ID concreto */
    if ($note) {
        $note->delete();
        return 'Nota eliminada con éxito';
    }
    return 'No hay notas para eliminar';
});

Route::get('/crear-empleado', function () {
    $employee = Employee::create([
        'emp_id' => 1001,
        'emp_firstname' => 'Ana',
        'emp_lastname' => 'García López',
        'emp_birth_date' => '1995-04-12',
        'emp_hire_date' => '2024-01-15',
        'salary' => 32000.00,
    ]);

    return "Empleado creado correctamente. ID: {$employee->emp_id}";
});

Route::get('/create', [UserController::class, 'create'])->name('user.create');
Route::get('/index_create', [UserController::class, 'index'])->name('user.index');
Route::get('/filter', [UserController::class, 'filter'])
    ->name('user.filter');

Route::get('/employees/by-id', [EmployeeController::class, 'byId'])
    ->name('employees.byId');
Route::get('/employees/by-lastname', [EmployeeController::class, 'byLastName'])
    ->name('employees.byLastName');
Route::get('/employees/filter-letter', [EmployeeController::class, 'lastNameStartsWith'])
    ->name('employees.starts');
Route::get('/employees/filter-year', [EmployeeController::class, 'bornIn'])
    ->name('employees.born');

Route::prefix('students')->name('students.')->group(function () {
    Route::get('/by-id', [StudentController::class, 'byId'])->name('by-id');
    Route::get('/by-lastname', [StudentController::class, 'byLastName'])->name('by-lastname');
    Route::get('/filter-letter', [StudentController::class, 'startsWith'])->name('filter-letter');
    Route::get('/filter-lastnames', [StudentController::class, 'inLastNames'])->name('filter-lastnames');
});

