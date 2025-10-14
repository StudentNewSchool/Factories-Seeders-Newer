<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
</head>
<body>
    <h1>All Students</h1>

    <ul>
        @foreach($students as $student)
            <li>
                <a href="{{ route('students.show', $student->id) }}">
                    {{ $student->name }} ({{ $student->email }})
                </a>
                <ul>
                    @foreach($student->courses as $course)
                        <li>
                            {{ $course->title }} — Enrolled at: {{ $course->pivot->enrolled_at }} — Grade: {{ $course->pivot->grade }}
                        </li>
                    @endforeach
                </ul>
            </li>
        @endforeach
    </ul>
</body>
</html>
