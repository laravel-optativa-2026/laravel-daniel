<?php
Route::view('/', 'landing.index')->name('home');
Route::view('/about', 'landing.about')->name('about');
Route::view('/services', 'landing.services')->name('services');
Route::view('/contact', 'landing.contact')->name('contact');

use App\Models\Note;
Route::get('/eliminar-nota', function () {
    $note = Note::first(); // Suponiendo que es la primera nota creada
    /** $note = Note::find(3); Si queremos acceder a un ID concreto */
    if ($note) {
        $note->delete();
        return 'Nota eliminada con éxito';
    }
    return 'No hay notas para eliminar';
});

use App\Models\Employee;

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

