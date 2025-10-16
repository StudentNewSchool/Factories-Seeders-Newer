<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;

class SchoolController extends Controller
{
    // Kini kay an awon tanan studyante ug unsa pd ilang kurso
    public function students()
    {

        //Kini kay mo load ilang kurso aron di magkaproblema sa N+1 nga table
        $students = Student::with('courses')->get();

        return view('students.index', compact('students'));
    }

    // Kini kay tan awon tanan kurso ug unsa pd ilang mga studyante
    public function courses()
    {
        $courses = Course::with('students')->get();

        return view('courses.index', compact('courses'));
    }

    // Kini kay specific nga studyante ug unsa pd iyang mga kurso
    public function studentDetails($id)
    {
        $student = Student::with('courses')->findOrFail($id);

        return view('students.show', compact('student'));
    }

}
