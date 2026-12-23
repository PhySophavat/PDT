<?php

namespace Tests\Feature;

use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Facades\Socialite;
use Mockery;
use Tests\TestCase;

class SelectClassHttpTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // 6 grades x 8 sections = 48 classes, matching production seed data shape.
        $grade = 7;
        for ($g = 0; $g < 6; $g++) {
            for ($s = 0; $s < 8; $s++) {
                SchoolClass::create([
                    'name' => $grade . chr(65 + $s),
                    'grade' => (string) $grade,
                    'section' => chr(65 + $s),
                    'room_number' => 'B-' . ($grade * 100 + $s),
                ]);
            }
            $grade++;
        }
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    private function mockGoogleUser(array $attrs = []): void
    {
        $data = ['id' => 'google-123', 'email' => 'new.student@gmail.com', 'name' => 'New Student', 'avatar' => null] + $attrs;
        $googleUser = new class($data) {
            public function __construct(private array $a) {}
            public function getId(): ?string { return $this->a['id']; }
            public function getEmail(): ?string { return $this->a['email']; }
            public function getName(): ?string { return $this->a['name']; }
            public function getAvatar(): ?string { return $this->a['avatar']; }
        };
        $driver = Mockery::mock();
        $driver->shouldReceive('user')->andReturn($googleUser);
        Socialite::shouldReceive('driver')->with('google')->andReturn($driver);
    }

    public function test_page_renders_all_48_classes_grouped_and_form_posts_hidden_id(): void
    {
        $this->mockGoogleUser();
        $this->get('/auth/google/callback')->assertRedirect(route('google.select-class'));

        $response = $this->get(route('google.select-class'))->assertStatus(200);

        // 48 options, flat list (no grouping), codes only
        preg_match_all('/data-class-id="(\d+)"/', $response->getContent(), $m);
        $this->assertCount(48, $m[1]);
        $this->assertSame(0, substr_count($response->getContent(), 'class="combo-group"'));

        // No search, no descriptions, no FontAwesome, single chevron
        $this->assertStringNotContainsString('class-search', $response->getContent());
        $this->assertStringNotContainsString('ផ្សេងទៅសាលា', $response->getContent());
        $this->assertStringNotContainsString('បន្ទប់', $response->getContent());
        $this->assertStringNotContainsString('fa-', $response->getContent());
        $this->assertSame(1, substr_count($response->getContent(), 'class="combo-chevron"'));

        // Hidden input carries the numeric id and is the posted field
        $response->assertSee('name="class_id"', false);
        $response->assertSee('id="class_id"', false);

        // Exact new description
        $response->assertSee('សូមជ្រើសរើសថ្នាក់រៀនដែលអ្នកចង់ចូលរៀន', false);
    }

    public function test_submitting_hidden_class_id_creates_pending_accounts(): void
    {
        $this->mockGoogleUser();
        $this->get('/auth/google/callback');

        $class = SchoolClass::ordered()->first();

        $response = $this->post(route('google.complete-registration'), ['class_id' => $class->id]);
        $response->assertRedirect(route('login'));
        $response->assertSessionHas('success');

        $user = User::where('email', 'new.student@gmail.com')->first();
        $this->assertNotNull($user);
        $this->assertSame('pending', $user->status);

        $student = Student::where('user_id', $user->id)->first();
        $this->assertNotNull($student);
        $this->assertSame($class->name, $student->grade);
    }
}