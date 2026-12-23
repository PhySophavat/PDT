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
            $conflict = $this->findTimetableConflict($validated);
            if ($conflict) {
                return $this->timetableError($request, $conflict['message']);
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
                if (preg_match('/^(\d{1,2}):(\d{2})\s*(AM|PM)$/i', $value, $matches)) {
                    $hour = (int) $matches[1];
                    $minute = (int) $matches[2];
                    $period = strtoupper($matches[3]);
                    if ($hour >= 1 && $hour <= 12 && $minute <= 59) {
                        $hour = ($hour % 12) + ($period === 'PM' ? 12 : 0);
                        return sprintf('%02d:%02d', $hour, $minute);
                    }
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

    private function findTimetableConflict(array $validated, ?int $excludeId = null): ?array
    {
        $newStart = $this->timeToMinutes($validated['start_time']);
        $newEnd = $this->timeToMinutes($validated['end_time']);
        $candidates = Timetable::where('day_of_week', $validated['day_of_week'])
            ->when($excludeId, fn ($query) => $query->where('id', '!=', $excludeId))
            ->get();

        $overlaps = function (Timetable $timetable) use ($newStart, $newEnd) {
            $existingStart = $this->timeToMinutes($timetable->start_time);
            $existingEnd = $this->timeToMinutes($timetable->end_time);

            return $existingStart !== null
                && $existingEnd !== null
                && $newStart < $existingEnd
                && $newEnd > $existingStart;
        };

        $classConflict = $candidates->first(
            fn (Timetable $timetable) =>
                $timetable->class_name === $validated['class_name'] && $overlaps($timetable)
        );
        if ($classConflict) {
            return ['message' => "ថ្នាក់ {$validated['class_name']} មានកាលវិភាគក្នុងចន្លោះម៉ោងនេះរួចហើយ!"];
        }

        $teacherId = $validated['teacher_id'] ?? null;
        if ($teacherId) {
            $teacherConflict = $candidates->first(
                fn (Timetable $timetable) =>
                    (int) $timetable->teacher_id === (int) $teacherId && $overlaps($timetable)
            );
            if ($teacherConflict) {
                return ['message' => "គ្រូបង្រៀនរូបនេះមានម៉ោងបង្រៀននៅថ្នាក់ {$teacherConflict->class_name} ក្នុងចន្លោះម៉ោងនេះរួចហើយ!"];
            }
        }

        if (!empty($validated['room_number'])) {
            $roomConflict = $candidates->first(
                fn (Timetable $timetable) =>
                    $timetable->room_number === $validated['room_number'] && $overlaps($timetable)
            );
            if ($roomConflict) {
                return ['message' => "បន្ទប់ {$validated['room_number']} ត្រូវបានប្រើប្រាស់ដោយថ្នាក់ {$roomConflict->class_name} ក្នុងចន្លោះម៉ោងនេះរួចហើយ!"];
            }
        }

        return null;
    }

    private function timeToMinutes($value): ?int
    {
        if (!is_string($value)) {
            return null;
        }

        $value = trim($value);
        if (preg_match('/^(\d{1,2}):(\d{2})(?::(\d{2}))?\s*(AM|PM)$/i', $value, $matches)) {
            $hour = (int) $matches[1];
            $minute = (int) $matches[2];
            $period = strtoupper($matches[4]);
            if ($hour < 1 || $hour > 12 || $minute > 59) {
                return null;
            }
            $hour = ($hour % 12) + ($period === 'PM' ? 12 : 0);
            return $hour * 60 + $minute;
        }

        if (!preg_match('/^(\d{1,2}):(\d{2})(?::\d{2})?$/', $value, $matches)) {
            return null;
        }

        $hour = (int) $matches[1];
        $minute = (int) $matches[2];
        if ($hour > 23 || $minute > 59) {
            return null;
        }

        return $hour * 60 + $minute;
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
            $conflict = $this->findTimetableConflict($validated, $timetable->id);
            if ($conflict) {
                return $this->timetableError($request, $conflict['message']);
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
