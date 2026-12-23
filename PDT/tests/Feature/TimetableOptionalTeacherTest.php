<?php

namespace Tests\Feature;

use App\Models\CourseSubject;
use App\Models\Role;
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

    public function test_api_store_rejects_overlapping_period_for_same_teacher_and_class(): void
    {
        $subject = CourseSubject::create(['name' => 'Mathematics', 'code' => 'MATH']);
        $teacher = Teacher::create([
            'name_khmer' => 'គ្រូ បង្រៀន',
            'name_latin' => 'Test Teacher',
        ]);
        $this->actingAsApi($this->makeUser());

        $this->postJson('/api/timetables', $this->payload([
            'class_name' => '12F',
            'course_subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
            'teacher_name' => 'Test Teacher',
            'start_time' => '07:00',
            'end_time' => '08:00',
        ]))->assertOk()->assertJson(['success' => true]);

        $res = $this->postJson('/api/timetables', $this->payload([
            'class_name' => '12F',
            'course_subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
            'teacher_name' => 'Test Teacher',
            'start_time' => '07:30',
            'end_time' => '08:30',
        ]));

        $res->assertStatus(422)->assertJson(['success' => false]);
    }

    public function test_api_store_allows_back_to_back_period_for_same_teacher_and_class(): void
    {
        $subject = CourseSubject::create(['name' => 'Mathematics', 'code' => 'MATH']);
        $teacher = Teacher::create([
            'name_khmer' => 'គ្រូ បង្រៀន',
            'name_latin' => 'Test Teacher',
        ]);
        $this->actingAsApi($this->makeUser());

        $this->postJson('/api/timetables', $this->payload([
            'class_name' => '12F',
            'course_subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
            'teacher_name' => 'Test Teacher',
            'start_time' => '07:00',
            'end_time' => '08:00',
        ]))->assertOk()->assertJson(['success' => true]);

        $this->postJson('/api/timetables', $this->payload([
            'class_name' => '12F',
            'course_subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
            'teacher_name' => 'Test Teacher',
            'start_time' => '08:00',
            'end_time' => '09:00',
        ]))->assertOk()->assertJson(['success' => true]);

        $this->assertDatabaseCount('timetables', 2);
    }

    public function test_api_store_allows_adjacent_period_when_database_times_include_seconds(): void
    {
        $subject = CourseSubject::create(['name' => 'Chemistry', 'code' => 'CHEM']);
        $teacher = Teacher::create([
            'name_khmer' => 'គ្រូគម្រូ',
            'name_latin' => 'Teacher',
        ]);
        $this->actingAsApi($this->makeUser());

        Timetable::create([
            'class_name' => '12F',
            'course_subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
            'teacher_name' => 'គ្រូគម្រូ',
            'day_of_week' => 'ច័ន្ទ',
            'start_time' => '07:00:00',
            'end_time' => '08:00:00',
            'room_number' => '101',
        ]);

        $this->postJson('/api/timetables', $this->payload([
            'class_name' => '12F',
            'course_subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
            'teacher_name' => 'គ្រូគម្រូ',
            'start_time' => '08:00 AM',
            'end_time' => '09:00 AM',
            'room_number' => '101',
        ]))->assertOk()->assertJson(['success' => true]);

        $this->assertDatabaseCount('timetables', 2);
    }

    public function test_api_store_rejects_class_conflict_with_specific_reason(): void
    {
        $subject = CourseSubject::create(['name' => 'Mathematics', 'code' => 'MATH']);
        $this->actingAsApi($this->makeUser());

        $this->postJson('/api/timetables', $this->payload([
            'class_name' => '12F',
            'course_subject_id' => $subject->id,
            'room_number' => 'B-101',
            'start_time' => '07:00',
            'end_time' => '08:00',
        ]))->assertOk();

        $this->postJson('/api/timetables', $this->payload([
            'class_name' => '12F',
            'course_subject_id' => $subject->id,
            'room_number' => 'B-102',
            'start_time' => '07:30',
            'end_time' => '08:30',
        ]))->assertStatus(422)->assertJson([
            'success' => false,
            'message' => 'ថ្នាក់ 12F មានកាលវិភាគក្នុងចន្លោះម៉ោងនេះរួចហើយ!',
        ]);
    }

    public function test_api_store_rejects_room_conflict_with_specific_reason(): void
    {
        $subject = CourseSubject::create(['name' => 'Mathematics', 'code' => 'MATH']);
        $this->actingAsApi($this->makeUser());

        $this->postJson('/api/timetables', $this->payload([
            'class_name' => '12F',
            'course_subject_id' => $subject->id,
            'room_number' => 'B-101',
            'start_time' => '07:00',
            'end_time' => '08:00',
        ]))->assertOk();

        $this->postJson('/api/timetables', $this->payload([
            'class_name' => '12G',
            'course_subject_id' => $subject->id,
            'room_number' => 'B-101',
            'start_time' => '07:30',
            'end_time' => '08:30',
        ]))->assertStatus(422)->assertJson([
            'success' => false,
            'message' => 'បន្ទប់ B-101 ត្រូវបានប្រើប្រាស់ដោយថ្នាក់ 12F ក្នុងចន្លោះម៉ោងនេះរួចហើយ!',
        ]);
    }

    public function test_web_store_allows_back_to_back_period_for_same_teacher_and_class(): void
    {
        $subject = CourseSubject::create(['name' => 'Mathematics', 'code' => 'MATH']);
        $teacher = Teacher::create([
            'name_khmer' => 'គ្រូ បង្រៀន',
            'name_latin' => 'Test Teacher',
        ]);
        $this->actingAs($this->makeAdmin())->withSession(['session_version' => 0]);

        $this->post('/timetables', $this->payload([
            'class_name' => '12F',
            'course_subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
            'teacher_name' => 'Test Teacher',
            'start_time' => '07:00',
            'end_time' => '08:00',
            'room_number' => '12F-A',
        ]))->assertRedirect();

        $this->post('/timetables', $this->payload([
            'class_name' => '12F',
            'course_subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
            'teacher_name' => 'Test Teacher',
            'start_time' => '08:00',
            'end_time' => '09:00',
            'room_number' => '12F-B',
        ]))->assertRedirect();

        $this->assertDatabaseCount('timetables', 2);
        $this->assertDatabaseHas('timetables', [
            'class_name' => '12F',
            'teacher_id' => $teacher->id,
            'start_time' => '08:00',
            'end_time' => '09:00',
        ]);
    }

    public function test_web_update_excludes_current_record_and_enforces_strict_overlap(): void
    {
        $subject = CourseSubject::create(['name' => 'Mathematics', 'code' => 'MATH']);
        $teacher = Teacher::create([
            'name_khmer' => 'គ្រូ បង្រៀន',
            'name_latin' => 'Test Teacher',
        ]);
        $this->actingAs($this->makeAdmin())->withSession(['session_version' => 0]);

        $payload = [
            'class_name' => '12F',
            'course_subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
            'teacher_name' => 'Test Teacher',
            'day_of_week' => 'ច័ន្ទ',
            'room_number' => '12F-A',
        ];

        Timetable::create(array_merge($payload, ['start_time' => '07:00', 'end_time' => '08:00']));
        $second = Timetable::create(array_merge($payload, [
            'room_number' => '12F-B',
            'start_time' => '08:00',
            'end_time' => '09:00',
        ]));

        // Updating the second record to its own slot must not conflict with itself.
        $this->put("/timetables/{$second->id}", array_merge($payload, [
            'room_number' => '12F-B',
            'start_time' => '08:00',
            'end_time' => '09:00',
        ]))->assertRedirect();
        $this->assertDatabaseHas('timetables', [
            'id' => $second->id,
            'start_time' => '08:00',
            'end_time' => '09:00',
        ]);

        // A real overlap with the other record must be rejected.
        $this->put("/timetables/{$second->id}", array_merge($payload, [
            'room_number' => '12F-B',
            'start_time' => '07:30',
            'end_time' => '08:30',
        ]))->assertRedirect()->assertSessionHas('error');
        $this->assertDatabaseHas('timetables', [
            'id' => $second->id,
            'start_time' => '08:00',
            'end_time' => '09:00',
        ]);

        // Back-to-back after the other record must be allowed.
        $this->put("/timetables/{$second->id}", array_merge($payload, [
            'room_number' => '12F-B',
            'start_time' => '09:00',
            'end_time' => '10:00',
        ]))->assertRedirect();
        $this->assertDatabaseHas('timetables', [
            'id' => $second->id,
            'start_time' => '09:00',
            'end_time' => '10:00',
        ]);
    }

    private function makeAdmin(): User
    {
        $user = $this->makeUser();
        $adminRole = Role::create(['name' => 'admin', 'display_name' => 'Admin']);
        $user->roles()->attach($adminRole);
        return $user;
    }

    public function test_api_store_accepts_exact_payload_with_empty_room_and_null_teacher(): void
    {
        $subject = CourseSubject::create(['name' => 'Mathematics', 'code' => 'MATH']);
        $this->actingAsApi($this->makeUser());

        $res = $this->postJson('/api/timetables', [
            'class_name' => '12F',
            'course_subject_id' => $subject->id,
            'day_of_week' => 'ច័ន្ទ',
            'start_time' => '07:00',
            'end_time' => '08:00',
            'room_number' => '',
            'teacher_id' => null,
            'teacher_name' => null,
        ]);

        $res->assertOk()->assertJson(['success' => true]);

        $row = collect($this->getJson('/api/timetables')->json('timetables'))
            ->firstWhere('class_name', '12F');
        $this->assertNotNull($row);
        $this->assertNull($row['teacher_id']);
        $this->assertNull($row['teacher_name']);
        $this->assertNull($row['room_number']);
    }

    public function test_web_store_accepts_exact_payload_with_empty_room_and_null_teacher(): void
    {
        $subject = CourseSubject::create(['name' => 'Mathematics', 'code' => 'MATH']);
        $this->actingAs($this->makeAdmin());
        $this->withSession(['session_version' => 0]);

        $res = $this->post('/timetables', [
            'class_name' => '12F',
            'course_subject_id' => $subject->id,
            'day_of_week' => 'ច័ន្ទ',
            'start_time' => '07:00',
            'end_time' => '08:00',
            'room_number' => '',
            'teacher_id' => null,
            'teacher_name' => null,
        ]);

        $res->assertRedirect();
        $this->assertDatabaseHas('timetables', [
            'class_name' => '12F',
            'teacher_id' => null,
            'teacher_name' => null,
        ]);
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

    public function test_api_store_normalizes_h_i_s_times_and_empty_room(): void
    {
        $subject = CourseSubject::create(['name' => 'Mathematics', 'code' => 'MATH']);
        $this->actingAsApi($this->makeUser());

        $res = $this->postJson('/api/timetables', [
            'class_name' => '12F',
            'course_subject_id' => $subject->id,
            'day_of_week' => 'ច័ន្ទ',
            'start_time' => '07:00:00',
            'end_time' => '08:00:00',
            'room_number' => '',
            'teacher_id' => null,
            'teacher_name' => null,
        ]);

        $res->assertOk()->assertJson(['success' => true]);

        $stored = Timetable::where('class_name', '12F')->first();
        $this->assertNotNull($stored);
        $this->assertSame('07:00', $stored->start_time);
        $this->assertSame('08:00', $stored->end_time);
        $this->assertNull($stored->room_number);
    }

    public function test_api_store_normalizes_twelve_hour_times(): void
    {
        $subject = CourseSubject::create(['name' => 'Mathematics', 'code' => 'MATH']);
        $this->actingAsApi($this->makeUser());

        $res = $this->postJson('/api/timetables', [
            'class_name' => '12F',
            'course_subject_id' => $subject->id,
            'day_of_week' => 'ច័ន្ទ',
            'start_time' => '08:00 AM',
            'end_time' => '09:00 AM',
            'room_number' => null,
            'teacher_id' => null,
            'teacher_name' => null,
        ]);

        $res->assertOk()->assertJson(['success' => true]);
        $stored = Timetable::where('class_name', '12F')->first();
        $this->assertSame('08:00', $stored->start_time);
        $this->assertSame('09:00', $stored->end_time);
    }

    public function test_api_store_returns_422_for_invalid_time_format(): void
    {
        $subject = CourseSubject::create(['name' => 'Mathematics', 'code' => 'MATH']);
        $this->actingAsApi($this->makeUser());

        $res = $this->postJson('/api/timetables', [
            'class_name' => '12F',
            'course_subject_id' => $subject->id,
            'day_of_week' => 'ច័ន្ទ',
            'start_time' => 'not-a-time',
            'end_time' => '08:00',
            'room_number' => null,
            'teacher_id' => null,
            'teacher_name' => null,
        ]);

        $res->assertStatus(422)->assertJsonValidationErrors('start_time');
    }
}