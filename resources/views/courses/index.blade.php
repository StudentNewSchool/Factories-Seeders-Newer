<!DOCTYPE html>
<html>
<head>
    <title>Courses</title>
</head>
<body>
    <h1>All Courses</h1>

    <ul>
        @foreach($courses as $course)
            <li>
                <strong>{{ $course->title }}</strong> — {{ $course->description }}

                <ul>
                    @foreach($course->students as $student)
                        <li>
                            {{ $student->name }} — Enrolled at: {{ $student->pivot->enrolled_at }} — Grade: {{ $student->pivot->grade }}
                        </li>
                    @endforeach
                </ul>
            </li>
        @endforeach
    </ul>
</body>
</html>
