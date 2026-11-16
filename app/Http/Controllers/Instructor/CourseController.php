<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\StoreLessonRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class CourseController extends Controller
{
    public function store(StoreCourseRequest $request): JsonResponse
    {
        $data = $request->validated();

        $course = Course::create([
            'instructor_id' => $data['instructor_id'] ?? $request->user()->id,
            'name' => $data['name'],
            'description' => $data['description'],
            'capacity' => $data['capacity'],
            'price' => $data['price'],
            'status' => $data['status'] ?? 'in_progress',
        ]);

        return response()->json([
            'message' => 'Kurz bol vytvorený.',
            'course' => $course,
        ], 201);
    }

    public function update(UpdateCourseRequest $request, Course $course): JsonResponse
    {
        $data = $request->validated();

        $enrolledCount = $course->enrollments()->where('status', 'enrolled')->count();

        if (array_key_exists('capacity', $data) && $data['capacity'] < $enrolledCount) {
            throw ValidationException::withMessages([
                'capacity' => "Kapacitu kurzu nie je možné znížiť pod aktuálny počet prihlásených účastníkov ({$enrolledCount}).",
            ]);
        }

        $course->update($data);

        return response()->json([
            'message' => 'Kurz bol aktualizovaný.',
            'course' => $course,
        ]);
    }

    public function storeLesson(StoreLessonRequest $request, Course $course): JsonResponse
    {
        $data = $request->validated();

        $lesson = Lesson::create([
            'course_id' => $course->id,
            'pool_id' => $data['pool_id'],
            'starts_at' => $data['starts_at'],
            'ends_at' => $data['ends_at'],
        ]);

        return response()->json([
            'message' => 'Lekcia bola pridaná do rozvrhu kurzu.',
            'lesson' => $lesson,
        ], 201);
    }
}
