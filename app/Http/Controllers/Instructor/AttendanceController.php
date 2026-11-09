<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Http\Requests\RecordAttendanceRequest;
use App\Models\Attendance;
use App\Models\CourseEnrollment;
use App\Models\Lesson;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class AttendanceController extends Controller
{
    public function store(RecordAttendanceRequest $request, Lesson $lesson): JsonResponse
    {
        $data = $request->validated();

        $enrollment = CourseEnrollment::findOrFail($data['enrollment_id']);

        if ($enrollment->course_id !== $lesson->course_id || $enrollment->status !== 'enrolled') {
            throw ValidationException::withMessages([
                'enrollment_id' => 'Tento účastník nie je aktívne prihlásený na daný kurz.',
            ]);
        }

        $attendance = Attendance::updateOrCreate(
            [
                'enrollment_id' => $enrollment->id,
                'lesson_id' => $lesson->id,
            ],
            [
                'is_present' => $data['is_present'],
            ]
        );

        return response()->json([
            'message' => 'Dochádzka bola zaznamenaná.',
            'attendance' => $attendance,
        ]);
    }
}
