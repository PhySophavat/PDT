<?php

namespace Tests\Feature;

use App\Models\CourseSubject;
use App\Models\Teacher;
use App\Models\Timetable;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class TimetableOptionalTeacherTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsApi(User $user): void
    {
        $this->actingAs($user);
        $this->withSession([
            'session_version' => (int) Cache::get('session_version:'.$user->id, 0),
        ]);
    }

    private function makeUser(): User
    {
        return User::create([
            'name' => 'Timetable Admin',
            'email' => 'timetable-admin@example.com',
            'password' => 'secret',
            'status' => 'active',
            'is_approved' => true,
        ]);
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'class_name' => '7A',
            'course_subject_id' => null,
            'teacher_id' => null,
            'teacher_name' => null,
            'day_of_week' => 'ច័ន្ទ',
            'start_time' => '07:00',
            'end_time' => '08:00',
            'room_number' => 'B-101',
        ], $overrides);
    }

    public function test_timetable_can_use_free_text_teacher_without_teacher_id(): void
    {
        $subject = CourseSubject::create(['name' => 'Mathematics', 'code' => 'MATH']);
        $this->actingAsApi($this->makeUser());

        $res = $this->postJson('/api/timetables', $this->payload([
            'course_subject_id' => $subject->id,
            'teacher_id' => null,
            'teacher_name' => 'គ្រូ បង្រៀន ឧ',
        ]));

        $res->assertOk()->assertJson(['success' => true]);

        $row = collect($this->getJson('/api/timetables')->json('timetables'))
            ->firstWhere('class_name', '7A');

        $this->assertNotNull($row);
        $this->assertNull($row['teacher_id']);
        $this->assertSame('គ្រូ បង្រៀន ឧ', $row['teacher_name']);
        $this->assertSame('គ្រូ បង្រៀន ឧ', $row['teacher']);
    }

    public function test_timetable_still_rejects_teacher_conflict_when_teacher_id_given(): void
    {
        $subject = CourseSubject::create(['name' => 'Mathematics', 'code' => 'MATH']);
        $teacher = Teacher::create([
            'name_khmer' => 'គ្រូ បង្រៀន',
            'name_latin' => 'Test Teacher',
        ]);
        $this->actingAsApi($this->makeUser());

        Timetable::create([
            'class_name' => '7A',
            'course_subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
            'day_of_week' => 'ច័ន្ទ',
            'start_time' => '07:00',
            'end_time' => '08:00',
            'room_number' => 'B-101',
        ]);

        $res = $this->postJson('/api/timetables', $this->payload([
            'class_name' => '7B',
            'course_subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
            'teacher_name' => 'គ្រូ បង្រៀន',
            'start_time' => '07:30',
            'end_time' => '08:30',
            'room_number' => 'B-102',
        ]));

        $res->assertStatus(422)->assertJson(['success' => false]);
    }

    public function test_timetable_with_linked_teacher_still_displays_teacher_name(): void
    {
        $subject = CourseSubject::create(['name' => 'Mathematics', 'code' => 'MATH']);
        $teacher = Teacher::create([
            'name_khmer' => 'គ្រូ បង្រៀន',
            'name_latin' => 'Test Teacher',
        ]);
        $this->actingAsApi($this->makeUser());

        $res = $this->postJson('/api/timetables', $this->payload([
            'course_subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
            'teacher_name' => 'គ្រូ បង្រៀន',
        ]));

        $res->assertOk()->assertJson(['success' => true]);

        $row = collect($this->getJson('/api/timetables')->json('timetables'))
            ->firstWhere('class_name', '7A');

        $this->assertSame($teacher->display_name, $row['teacher']);
    }
}