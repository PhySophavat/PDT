<?php

namespace App\Http\Controllers;

use App\Models\Timetable;
use App\Models\SchoolClass;
use App\Models\CourseSubject;
use App\Models\Teacher;
use App\Models\AcademicYear;
use Illuminate\Http\Request;

class TimetableController extends Controller
{
    private function authorizeTimetableManagement(): void
    {
        $user = auth()->user();
        if ($user && ($user->hasRole('student') || strtolower($user->role ?? '') === 'student')) {
            abort(403, 'មិនមានការអនុញ្ញាត៖ សិស្សមិនអាចបង្កើត កែប្រែ ឬលុបកាលវិភាគបានទេ។ (Students cannot modify timetables.)');
        }
    }

    public function index(Request $request)
    {
        $user = auth()->user();
        $isStudent = false;
        $studentClass = null;

        if ($user && ($user->hasRole('student') || strtolower($user->role ?? '') === 'student')) {
            $isStudent = true;
            $studentProfile = $user->student;
            $studentClass = $studentProfile?->grade ?: '7A';
            $selectedClass = $studentClass;
            $selectedTeacher = null;
        } else {
            $selectedClass = $request->input('class', '7A');
            $selectedTeacher = $request->input('teacher_id');
        }

        $classes = $isStudent ? collect([$selectedClass]) : SchoolClass::orderedNames();
        $teachers = Teacher::with('user')->get();
        $subjects = CourseSubject::orderBy('name')->get();
        $academicYears = AcademicYear::where('status', 'active')->get();

        $days = ['ច័ន្ទ', 'អង្គារ', 'ពុធ', 'ព្រហស្បតិ៍', 'សុក្រ', 'សៅរ៍'];

        $query = Timetable::with('courseSubject', 'teacher.user');

        if ($isStudent) {
            $query->where('class_name', $selectedClass);
        } elseif ($selectedTeacher) {
            $query->where('teacher_id', $selectedTeacher);
        } else {
            $query->where('class_name', $selectedClass);
        }

        $timetables = $query->orderBy('start_time')->get()->groupBy('day_of_week');

        return view('timetables.index', compact(
            'timetables',
            'classes',
            'teachers',
            'subjects',
            'academicYears',
            'selectedClass',
            'selectedTeacher',
            'days',
            'isStudent'
        ));
    }

    public function create()
    {
        $this->authorizeTimetableManagement();
    }

    public function store(Request $request)
    {
        $this->authorizeTimetableManagement();
        $this->normalizeTimetableRequest($request);

        $validated = $request->validate([
            'class_name' => 'required|string|max:50',
            'course_subject_id' => 'required|exists:course_subjects,id',
            'teacher_id' => 'nullable|exists:teachers,id',
            'teacher_name' => 'nullable|string|max:150',
            'day_of_week' => 'required|string',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room_number' => 'nullable|string|max:50',
            'academic_year_id' => 'nullable|exists:academic_years,id',
        ]);

        try {
            $teacherId = $validated['teacher_id'] ?? null;

            // 1. Conflict Check: Teacher schedule conflict on the same day & overlapping time
            $teacherConflict = $teacherId
                ? Timetable::where('teacher_id', $teacherId)
                    ->where('day_of_week', $validated['day_of_week'])
                    ->where(function ($q) use ($validated) {
                        $q->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                          ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']])
                          ->orWhere(function ($sub) use ($validated) {
                              $sub->where('start_time', '<=', $validated['start_time'])
                                  ->where('end_time', '>=', $validated['end_time']);
                          });
                    })
                    ->first()
                : null;

            if ($teacherConflict) {
                return $this->timetableError($request, "គ្រូបង្រៀនរូបនេះមានម៉ោងបង្រៀននៅថ្នាក់ {$teacherConflict->class_name} ក្នុងចន្លោះម៉ោងនេះរួចហើយ!");
            }

            // 2. Conflict Check: Classroom schedule conflict
            if (!empty($validated['room_number'])) {
                $roomConflict = Timetable::where('room_number', $validated['room_number'])
                    ->where('day_of_week', $validated['day_of_week'])
                    ->where(function ($q) use ($validated) {
                        $q->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                          ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']]);
                    })
                    ->first();

                if ($roomConflict) {
                    return $this->timetableError($request, "បន្ទប់ {$validated['room_number']} ត្រូវបានប្រើប្រាស់ដោយថ្នាក់ {$roomConflict->class_name} ក្នុងចន្លោះម៉ោងនេះរួចហើយ!");
                }
            }

            $entry = Timetable::create($validated);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'បានបញ្ចូលកាលវិភាគបង្រៀនថ្មីដោយជោគជ័យ!',
                    'timetable' => $entry,
                ], 201);
            }

            return back()->with('success', 'បានបញ្ចូលកាលវិភាគបង្រៀនថ្មីដោយជោគជ័យ!');
        } catch (\Illuminate\Database\QueryException $e) {
            \Log::error('Timetable store failed', [
                'message' => $e->getMessage(),
                'request' => $validated,
            ]);

            return $this->timetableError($request, 'មិនអាចរក្សាទុកកាលវិភាគបានទេ។ សូមពិនិត្យថ្នាក់ មុខវិជ្ជា និងគ្រូបង្រៀន ហើយព្យាយពលម្ដងទៀត។');
        }
    }

    private function normalizeTimetableRequest(Request $request): void
    {
        $normalize = function ($value) {
            if (is_string($value)) {
                $value = trim($value);
                if ($value === '') {
                    return null;
                }
                if (preg_match('/^\d{2}:\d{2}:\d{2}$/', $value)) {
                    return substr($value, 0, 5);
                }
            }
            return $value;
        };

        $request->merge([
            'teacher_id' => $normalize($request->input('teacher_id')),
            'teacher_name' => $normalize($request->input('teacher_name')),
            'room_number' => $normalize($request->input('room_number')),
            'start_time' => $normalize($request->input('start_time')),
            'end_time' => $normalize($request->input('end_time')),
        ]);
    }

    private function timetableError(Request $request, string $message)
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 422);
        }

        return back()->with('error', $message);
    }

    public function edit(Timetable $timetable)
    {
        $this->authorizeTimetableManagement();
    }

    public function update(Request $request, Timetable $timetable)
    {
        $this->authorizeTimetableManagement();
        $this->normalizeTimetableRequest($request);

        $validated = $request->validate([
            'class_name' => 'required|string|max:50',
            'course_subject_id' => 'required|exists:course_subjects,id',
            'teacher_id' => 'nullable|exists:teachers,id',
            'teacher_name' => 'nullable|string|max:150',
            'day_of_week' => 'required|string',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room_number' => 'nullable|string|max:50',
            'academic_year_id' => 'nullable|exists:academic_years,id',
        ]);

        try {
            $teacherId = $validated['teacher_id'] ?? null;

            $teacherConflict = $teacherId
                ? Timetable::where('teacher_id', $teacherId)
                    ->where('day_of_week', $validated['day_of_week'])
                    ->where('id', '!=', $timetable->id)
                    ->where(function ($q) use ($validated) {
                        $q->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                          ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']])
                          ->orWhere(function ($sub) use ($validated) {
                              $sub->where('start_time', '<=', $validated['start_time'])
                                  ->where('end_time', '>=', $validated['end_time']);
                          });
                    })
                    ->first()
                : null;

            if ($teacherConflict) {
                return $this->timetableError($request, "គ្រូបង្រៀនរូបនេះមានម៉ោងបង្រៀននៅថ្នាក់ {$teacherConflict->class_name} ក្នុងចន្លោះម៉ោងនេះរួចហើយ!");
            }

            if (!empty($validated['room_number'])) {
                $roomConflict = Timetable::where('room_number', $validated['room_number'])
                    ->where('day_of_week', $validated['day_of_week'])
                    ->where('id', '!=', $timetable->id)
                    ->where(function ($q) use ($validated) {
                        $q->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                          ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']]);
                    })
                    ->first();

                if ($roomConflict) {
                    return $this->timetableError($request, "បន្ទប់ {$validated['room_number']} ត្រូវបានប្រើប្រាស់ដោយថ្នាក់ {$roomConflict->class_name} ក្នុងចន្លោះម៉ោងនេះរួចហើយ!");
                }
            }

            $timetable->update($validated);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'បានកែប្រែកាលវិភាគបង្រៀនដោយជោគជ័យ!',
                    'timetable' => $timetable,
                ]);
            }

            return back()->with('success', 'បានកែប្រែកាលវិភាគបង្រៀនដោយជោគជ័យ!');
        } catch (\Illuminate\Database\QueryException $e) {
            \Log::error('Timetable update failed', [
                'message' => $e->getMessage(),
                'request' => $validated,
            ]);

            return $this->timetableError($request, 'មិនអាចកែប្រែកាលវិភាគបានទេ។ សូមពិនិត្យម្ដងទៀត។');
        }
    }

    public function destroy(Timetable $timetable)
    {
        $this->authorizeTimetableManagement();

        $timetable->delete();

        return back()->with('success', 'បានលុបម៉ោងបង្រៀនចេញពីកាលវិភាគ!');
    }
}
