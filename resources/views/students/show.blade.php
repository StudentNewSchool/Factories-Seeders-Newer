<!DOCTYPE html>
<html>
<head>
    <title>Student Details</title>
</head>
<body>
    <h1>{{ $student->name }} ({{ $student->email }})</h1>

    <h2>Enrolled Courses:</h2>
    <ul>
        @foreach($student->courses as $course)
            <li>
                {{ $course->title }} — Enrolled at: {{ $course->pivot->enrolled_at }} — Grade: {{ $course->pivot->grade }}
            </li>
        @endforeach
    </ul>

    <a href="{{ route('students.index') }}">Back to all students</a>
</body>
</html>
