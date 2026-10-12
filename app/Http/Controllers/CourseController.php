<?php

namespace App\Http\Controllers;

class CourseController extends Controller
{
    public function index()
    {
        $courses = [
            ['name' => 'Plávanie pre deti', 'capacity' => 10],
            ['name' => 'Aqua aerobik', 'capacity' => 15],
            ['name' => 'Kurzy plávania pre dospelých', 'capacity' => 20],
            ['name' => 'Kurzy potápania', 'capacity' => 5],
        ];

        return view('courses.index', ['courses' => $courses]);
    }
}
