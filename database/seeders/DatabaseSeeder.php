<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            ['name' => 'Olivia Rhye', 'email' => 'olivia.rhye@example.com', 'phone' => '+1 (555) 012-3489', 'address' => 'Brooklyn, New York', 'date_of_birth' => '2001-04-12'],
            ['name' => 'Phoenix Baker', 'email' => 'phoenix.baker@example.com', 'phone' => '+1 (555) 018-2045', 'address' => 'Queens, New York', 'date_of_birth' => '1999-08-23'],
            ['name' => 'Lana Steiner', 'email' => 'lana.steiner@example.com', 'phone' => '+1 (555) 013-7712', 'address' => 'Jersey City, New Jersey', 'date_of_birth' => '2002-01-17'],
            ['name' => 'Demi Wilkinson', 'email' => 'demi.wilkinson@example.com', 'phone' => '+1 (555) 019-5521', 'address' => 'Manhattan, New York', 'date_of_birth' => '2000-06-05'],
            ['name' => 'Candice Wu', 'email' => 'candice.wu@example.com', 'phone' => '+1 (555) 014-9034', 'address' => 'Astoria, New York', 'date_of_birth' => '1998-11-29'],
            ['name' => 'Natali Craig', 'email' => 'natali.craig@example.com', 'phone' => '+1 (555) 017-6642', 'address' => 'Hoboken, New Jersey', 'date_of_birth' => '2001-09-14'],
        ];

        foreach ($students as $student) {
            Student::firstOrCreate(['email' => $student['email']], $student);
        }

        $courses = [
            ['name' => 'Full-Stack Web Development', 'description' => 'Build useful web applications from the first HTML form through server-side database operations.', 'category' => 'Development', 'duration' => '12 weeks', 'difficulty' => 'Medium', 'is_active' => true],
            ['name' => 'UI/UX Design Fundamentals', 'description' => 'Learn user research, wireframing, prototyping, and visual design.', 'category' => 'Design', 'duration' => '8 weeks', 'difficulty' => 'Easy', 'is_active' => true],
            ['name' => 'Data Analytics with Python', 'description' => 'Turn raw data into clear insights using Python and visualization.', 'category' => 'Data', 'duration' => '10 weeks', 'difficulty' => 'Hard', 'is_active' => true],
            ['name' => 'Digital Marketing Essentials', 'description' => 'Plan campaigns, understand audiences, and measure what matters.', 'category' => 'Marketing', 'duration' => '6 weeks', 'difficulty' => 'Easy', 'is_active' => true],
            ['name' => 'Cloud Computing Basics', 'description' => 'Explore cloud concepts, deployment, and infrastructure.', 'category' => 'Technology', 'duration' => '8 weeks', 'difficulty' => 'Medium', 'is_active' => false],
        ];

        foreach ($courses as $course) {
            Course::firstOrCreate(['name' => $course['name']], $course);
        }
    }
}
