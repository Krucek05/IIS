<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseEnrollment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CourseEnrollmentController extends Controller
{
    public function store(Request $request, Course $course): JsonResponse|RedirectResponse
    {
        $user = $request->user();

        $enrollment = DB::transaction(function () use ($course, $user) {
            $lockedCourse = Course::whereKey($course->id)->lockForUpdate()->firstOrFail();

            if ($lockedCourse->status !== 'in_progress') {
                throw ValidationException::withMessages([
                    'course' => 'Na tento kurz sa momentálne nedá prihlásiť.',
                ]);
            }

            $existing = CourseEnrollment::query()
                ->where('user_id', $user->id)
                ->where('course_id', $lockedCourse->id)
                ->lockForUpdate()
                ->first();

            if ($existing !== null && $existing->status === 'enrolled') {
                throw ValidationException::withMessages([
                    'course' => 'Na tento kurz si už prihlásený.',
                ]);
            }

            $enrolledCount = $lockedCourse->enrollments()
                ->where('status', 'enrolled')
                ->count();

            if ($enrolledCount >= $lockedCourse->capacity) {
                throw ValidationException::withMessages([
                    'course' => 'Kapacita kurzu je už naplnená.',
                ]);
            }

            if ($existing !== null) {
                $existing->update([
                    'enrolled_at' => now()->toDateString(),
                    'status' => 'enrolled',
                ]);

                return $existing;
            }

            return CourseEnrollment::create([
                'user_id' => $user->id,
                'course_id' => $lockedCourse->id,
                'enrolled_at' => now()->toDateString(),
                'status' => 'enrolled',
            ]);
        });

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Prihlásenie na kurz bolo úspešné.',
                'enrollment' => $enrollment,
            ], 201);
        }

        return redirect()->back()->with('success', 'Prihlásenie na kurz bolo úspešné.');
    }

    public function destroy(Request $request, Course $course): JsonResponse|RedirectResponse
    {
        $enrollment = CourseEnrollment::query()
            ->where('user_id', $request->user()->id)
            ->where('course_id', $course->id)
            ->where('status', 'enrolled')
            ->first();

        if ($enrollment !== null) {
            $enrollment->update(['status' => 'cancelled']);
        }

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Odhlásenie z kurzu bolo úspešné.']);
        }

        return redirect()->back()->with('success', 'Odhlásenie z kurzu bolo úspešné.');
    }
}
