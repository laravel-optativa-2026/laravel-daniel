<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function byId(): View
    {
        $employees = Employee::orderBy('emp_id')->get();

        return view('employees.index', compact('employees'));
    }

    public function byLastName(): View
    {
        $employees = Employee::orderBy('emp_lastname')
            ->orderBy('emp_firstname')
            ->get();

        return view('employees.index', compact('employees'));
    }

    public function lastNameStartsWith(): View
    {
        $employees = Employee::where('emp_lastname', 'like', 'A%')
            ->orderBy('emp_lastname')
            ->orderBy('emp_firstname')
            ->get();

        return view('employees.index', compact('employees'));
    }

    public function bornIn(): View
    {
        $employees = Employee::whereYear('emp_birth_date', 1980)
            ->orderBy('emp_lastname')
            ->orderBy('emp_firstname')
            ->get();

        return view('employees.index', compact('employees'));
    }
}
