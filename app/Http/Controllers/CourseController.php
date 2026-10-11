<?php

namespace App\Http\Controllers;

class CourseController extends Controller
{
    public function index()
    {
        $courses = [
            ['name' => 'Plávanie pre deti', 'capacity' => 10],
            ['name' => 'Aqua aerobik', 'capacity' => 15],
        ];

        return view('courses.index', ['courses' => $courses]);
    }
}