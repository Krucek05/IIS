<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $courses = Course::query()
            ->with([
                'instructor:id,first_name,last_name',
                'lessons.pool:id,name',
            ])
            ->withCount([
                'enrollments as enrolled_count' => function ($query) {
                    $query->where('status', 'enrolled');
                },
            ])
            ->orderBy('id')
            ->get()
            ->map(function (Course $course) {
                $course->available_spots = max(0, $course->capacity - $course->enrolled_count);

                return $course;
            });

        if ($request->wantsJson()) {
            return response()->json([
                'courses' => $courses,
            ]);
        }

        $enrolledCourseIds = $request->user()
            ? $request->user()->courseEnrollments()
            ->where('status', 'enrolled')
            ->pluck('course_id')
            ->all()
        : [];
        
        return view('courses.index', [
            'courses' => $courses,
            'enrolledCourseIds' => $enrolledCourseIds,
        ]);

        //return view('courses.index', ['courses' => $courses]);
    }
}
