<?php


namespace App\Http\Controllers;

use App\Models\Course;

class CourseController extends Controller
{
    public const HOD_EMAIL_ADDRESS = 'ithod@ucc.edu.jm';

    public function index()
    {
        $courses = Course::orderBy('code')->get();

        return view('courses.index', [
            'courses' => $courses,
            'hodEmail' => self::HOD_EMAIL_ADDRESS,
        ]);
    }

    public function show(Course $course)
    {
        return view('courses.show', [
            'course' => $course,
            'hodEmail' => self::HOD_EMAIL_ADDRESS,
        ]);
    }
}
