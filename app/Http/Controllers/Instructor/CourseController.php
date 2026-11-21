<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\StoreLessonRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Pool;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $query = Course::with([
            'instructor:id,first_name,last_name,email',
            'lessons.pool',
        ])->withCount([
            'enrollments as enrolled_count' => function ($q) {
                $q->where('status', 'enrolled');
            },
        ]);

        if ($request->filled('search')) {
            $search = '%' . $request->input('search') . '%';
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', $search)
                    ->orWhereHas('instructor', function ($sub) use ($search) {
                        $sub->where('first_name', 'like', $search)
                            ->orWhere('last_name', 'like', $search)
                            ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", [$search]);
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $courses = $query->orderBy('id')->get();

        if ($request->wantsJson()) {
            return response()->json([
                'courses' => $courses,
            ]);
        }

        $editingCourse = $request->filled('edit')
            ? Course::with(['instructor', 'lessons.pool'])->find($request->input('edit'))
            : null;

        $instructors = User::whereIn('role', ['instructor', 'admin'])->where('is_active', true)->get();
        $pools = Pool::where('is_active', true)->get();

        return view('instructor.courses', [
            'courses' => $courses,
            'editingCourse' => $editingCourse,
            'instructors' => $instructors,
            'pools' => $pools,
        ]);
    }

    public function store(StoreCourseRequest $request): JsonResponse|RedirectResponse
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

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Kurz bol vytvorený.',
                'course' => $course,
            ], 201);
        }

        return redirect()->route('instructor.courses.index', ['edit' => $course->id])->with('success', 'Kurz bol úspešne vytvorený.');
    }

    public function update(UpdateCourseRequest $request, Course $course): JsonResponse|RedirectResponse
    {
        $data = $request->validated();

        $enrolledCount = $course->enrollments()->where('status', 'enrolled')->count();

        if (array_key_exists('capacity', $data) && $data['capacity'] < $enrolledCount) {
            throw ValidationException::withMessages([
                'capacity' => "Kapacitu kurzu nie je možné znížiť pod aktuálny počet prihlásených účastníkov ({$enrolledCount}).",
            ]);
        }

        $course->update($data);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Kurz bol aktualizovaný.',
                'course' => $course,
            ]);
        }

        return redirect()->route('instructor.courses.index', ['edit' => $course->id])->with('success', 'Kurz bol úspešne aktualizovaný.');
    }

    public function storeLesson(StoreLessonRequest $request, Course $course): JsonResponse|RedirectResponse
    {
        $data = $request->validated();

        $lesson = Lesson::create([
            'course_id' => $course->id,
            'pool_id' => $data['pool_id'],
            'date' => $data['date'] ?? now()->toDateString(),
            'starts_at' => $data['starts_at'],
            'ends_at' => $data['ends_at'],
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Lekcia bola pridaná do rozvrhu kurzu.',
                'lesson' => $lesson,
            ], 201);
        }

        return redirect()->route('instructor.courses.index', ['edit' => $course->id])->with('success', 'Lekcia bola pridaná do rozvrhu kurzu.');
    }

    public function destroyLesson(int $lesson): RedirectResponse
    {
        $lessonModel = Lesson::find($lesson);
        $courseId = $lessonModel?->course_id;
        $lessonModel?->delete();

        if ($courseId !== null) {
            return redirect()->route('instructor.courses.index', ['edit' => $courseId])->with('success', 'Lekcia bola odstránená z rozvrhu kurzu.');
        }

        return redirect()->route('instructor.courses.index')->with('success', 'Lekcia bola odstránená z rozvrhu kurzu.');
    }
}
