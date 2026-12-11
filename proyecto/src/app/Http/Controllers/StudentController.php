<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function byId(): View
    {
        $students = Student::orderBy('stu_id')->get();

        return view('students.index', compact('students'));
    }

    public function byLastName(): View
    {
        $students = Student::orderBy('stu_lastname')
            ->orderBy('stu_firstname')
            ->get();

        return view('students.index', compact('students'));
    }

    public function startsWith(): View
    {
        $students = Student::where('stu_lastname', 'like', 'M%')
            ->orderBy('stu_lastname')
            ->orderBy('stu_firstname')
            ->get();

        return view('students.index', compact('students'));
    }

    public function inLastNames(): View
    {
        $students = Student::whereIn('stu_lastname', ['Gil', 'Molina', 'Ortega'])
            ->orderBy('stu_lastname')
            ->orderBy('stu_firstname')
            ->get();

        return view('students.index', compact('students'));
    }
}
