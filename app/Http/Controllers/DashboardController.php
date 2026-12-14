<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'studentCount' => Student::count(),
            'courseCount' => Course::count(),
            'activeCourseCount' => Course::where('is_active', true)->count(),
            'recentStudents' => Student::latest()->limit(5)->get(),
            'recentCourses' => Course::latest()->limit(5)->get(),
        ]);
    }
}
