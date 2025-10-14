<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Course;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        Student::factory(15)->create()->each(function ($student) {
            $courses = Course::factory(5)->create();

            $courses->each(function ($course) use ($student) {
                $student->courses()->attach($course->id, [
                    'enrolled_at' => now()->subDays(rand(1, 100)),
                    'grade'       => collect(['A', 'B', 'C', 'D', 'F'])->random(),
                ]);
            });
        });
    }
}
