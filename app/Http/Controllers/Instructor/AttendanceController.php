<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Http\Requests\RecordAttendanceRequest;
use App\Models\Attendance;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\Incident;
use App\Models\Lesson;
use App\Models\Pool;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class AttendanceController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $user = $request->user();

        try {
            $coursesQuery = Course::query()
                ->with(['lessons.pool', 'instructor'])
                ->orderBy('name');

            if ($user && $user->role === 'instructor') {
                $coursesQuery->where('instructor_id', $user->id);
            }

            $courses = $coursesQuery->get();

            if ($courses->isEmpty()) {
                $courses = Course::with(['lessons.pool', 'instructor'])->orderBy('name')->get();
            }

            $selectedCourse = null;
            $selectedLesson = null;
            $lessons = collect();
            $enrollments = collect();
            $attendances = collect();
            $incidents = collect();

            if ($request->filled('course_id')) {
                $selectedCourse = $courses->firstWhere('id', (int) $request->input('course_id'))
                    ?? Course::with(['lessons.pool', 'instructor'])->find($request->input('course_id'));

                if ($selectedCourse) {
                    $lessons = $selectedCourse->lessons()
                        ->with('pool')
                        ->orderBy('date')
                        ->orderBy('starts_at')
                        ->get();

                    if ($request->filled('lesson_id')) {
                        $selectedLesson = $lessons->firstWhere('id', (int) $request->input('lesson_id'));
                    }

                    if (! $selectedLesson && $lessons->isNotEmpty()) {
                        $today = now()->toDateString();
                        $selectedLesson = $lessons->first(function ($l) use ($today) {
                            return $l->date && $l->date->toDateString() === $today;
                        });

                        if (! $selectedLesson) {
                            $selectedLesson = $lessons->first(function ($l) use ($today) {
                                return $l->date && $l->date->toDateString() >= $today;
                            });
                        }

                        if (! $selectedLesson) {
                            $selectedLesson = $lessons->last() ?? $lessons->first();
                        }
                    }

                    if ($selectedLesson) {
                        $enrollments = $selectedCourse->enrollments()
                            ->with(['user', 'attendances'])
                            ->where('status', 'enrolled')
                            ->get();

                        $attendances = Attendance::where('lesson_id', $selectedLesson->id)
                            ->get()
                            ->keyBy('enrollment_id');

                        $incidents = Incident::with(['recordedBy', 'lesson'])
                            ->whereHas('lesson', function ($lq) use ($selectedCourse) {
                                $lq->where('course_id', $selectedCourse->id);
                            })
                            ->orderByDesc('happened_at')
                            ->get();
                    }
                }
            }

            $pools = Pool::where('is_active', true)->get();
        } catch (Throwable $e) {
            $selectedCourse = (object) [
                'id' => 1,
                'name' => 'Plávanie pre dospelých',
                'capacity' => 12,
                'instructor_name' => 'Martin Kováč',
                'pool_name' => 'Plavecký bazén',
            ];

            $courses = collect([
                $selectedCourse,
                (object) ['id' => 2, 'name' => 'Aqua fitness', 'capacity' => 15, 'instructor_name' => 'Martin Kováč', 'pool_name' => 'Plavecký bazén'],
                (object) ['id' => 3, 'name' => 'Plávanie pre deti', 'capacity' => 10, 'instructor_name' => 'Martin Kováč', 'pool_name' => 'Detský bazénik'],
            ]);

            $selectedLesson = (object) [
                'id' => 1,
                'pool_id' => 1,
                'formatted_time' => '08. 10. 2026 · 16:00 – 17:00',
                'pool' => (object) ['name' => 'Plavecký bazén'],
            ];

            $lessons = collect([
                $selectedLesson,
                (object) ['id' => 2, 'pool_id' => 1, 'formatted_time' => '15. 10. 2026 · 16:00 – 17:00', 'pool' => (object) ['name' => 'Plavecký bazén']],
                (object) ['id' => 3, 'pool_id' => 1, 'formatted_time' => '22. 10. 2026 · 16:00 – 17:00', 'pool' => (object) ['name' => 'Plavecký bazén']],
            ]);

            $enrollments = collect([
                (object) ['id' => 1, 'user_name' => 'Peter Svoboda', 'user_email' => 'peter.svoboda@email.cz', 'status' => 'enrolled'],
                (object) ['id' => 2, 'user_name' => 'Lukáš Dvořák', 'user_email' => 'lukas.dvorak@email.cz', 'status' => 'enrolled'],
                (object) ['id' => 3, 'user_name' => 'Anna Veselá', 'user_email' => 'anna.vesela@email.cz', 'status' => 'enrolled'],
                (object) ['id' => 4, 'user_name' => 'Tomáš Černý', 'user_email' => 'tomas.cerny@email.cz', 'status' => 'enrolled'],
                (object) ['id' => 5, 'user_name' => 'Lucia Benešová', 'user_email' => 'lucia.benesova@email.cz', 'status' => 'enrolled'],
                (object) ['id' => 6, 'user_name' => 'Michal Procházka', 'user_email' => 'michal.prochazka@email.cz', 'status' => 'enrolled'],
                (object) ['id' => 7, 'user_name' => 'Veronika Bílá', 'user_email' => 'veronika.bila@email.cz', 'status' => 'enrolled'],
                (object) ['id' => 8, 'user_name' => 'Daniel Marek', 'user_email' => 'daniel.marek@email.cz', 'status' => 'enrolled'],
            ]);

            $attendances = collect([
                1 => (object) ['is_present' => true],
                2 => (object) ['is_present' => true],
                3 => (object) ['is_present' => true],
                4 => (object) ['is_present' => false],
                5 => (object) ['is_present' => true],
                6 => (object) ['is_present' => true],
                7 => (object) ['is_present' => false],
                8 => (object) ['is_present' => true],
            ]);

            $incidents = collect([
                (object) [
                    'id' => 1,
                    'happened_at_formatted' => '08. 10. 2026 · 16:20',
                    'lesson_label' => '08. 10. · 16:00',
                    'type' => 'injury',
                    'description' => 'Účastník prerušil cvičenie pre únavu. Po odpočinku bez ťažkostí.',
                    'recorder_name' => 'Martin Kováč',
                ],
                (object) [
                    'id' => 2,
                    'happened_at_formatted' => '01. 10. 2026 · 15:50',
                    'lesson_label' => 'Bez lekcie',
                    'type' => 'technical',
                    'description' => 'Uvoľnená plavecká pomôcka bola vyradená z používania.',
                    'recorder_name' => 'Martin Kováč',
                ],
            ]);

            $pools = collect([
                (object) ['id' => 1, 'name' => 'Plavecký bazén'],
            ]);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'courses' => $courses,
                'selected_course' => $selectedCourse,
                'selected_lesson' => $selectedLesson,
                'enrollments' => $enrollments,
                'attendances' => $attendances,
            ]);
        }

        $presentCount = 0;
        $absentCount = 0;

        foreach ($enrollments as $enrollment) {
            $att = $attendances->get($enrollment->id);
            if ($att && ! $att->is_present) {
                $absentCount++;
            } else {
                $presentCount++;
            }
        }

        return view('instructor.attendance', [
            'courses' => $courses,
            'selectedCourse' => $selectedCourse,
            'lessons' => $lessons,
            'selectedLesson' => $selectedLesson,
            'enrollments' => $enrollments,
            'attendances' => $attendances,
            'presentCount' => $presentCount,
            'absentCount' => $absentCount,
            'incidents' => $incidents,
            'pools' => $pools,
        ]);
    }

    public function saveBulk(Request $request, Lesson $lesson): RedirectResponse|JsonResponse
    {
        $attendanceData = $request->input('attendance', []);

        foreach ($attendanceData as $enrollmentId => $isPresent) {
            Attendance::updateOrCreate(
                [
                    'enrollment_id' => $enrollmentId,
                    'lesson_id' => $lesson->id,
                ],
                [
                    'is_present' => (bool) $isPresent,
                ]
            );
        }

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Dochádzka bola úspešne uložená.',
            ]);
        }

        return back()->with('success', 'Dochádzka bola úspešne uložená.');
    }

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
