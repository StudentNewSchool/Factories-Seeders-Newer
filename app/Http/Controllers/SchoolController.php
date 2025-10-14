<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;

class SchoolController extends Controller
{
    // Show all students with their enrolled courses
    public function students()
    {
        // Eager load courses to avoid N+1 problem
        $students = Student::with('courses')->get();

        return view('students.index', compact('students'));
    }

    // Show all courses with their students
    public function courses()
    {
        $courses = Course::with('students')->get();

        return view('courses.index', compact('courses'));
    }

    // Optional: Show details of one student with their courses and grades
    public function studentDetails($id)
    {
        $student = Student::with('courses')->findOrFail($id);

        return view('students.show', compact('student'));
    }
}
