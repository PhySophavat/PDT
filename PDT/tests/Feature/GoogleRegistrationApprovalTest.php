<?php

namespace Tests\Feature;

use App\Mail\GoogleRegistrationReceivedMail;
use App\Mail\GoogleAccountApprovedMail;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Mockery;
use Tests\TestCase;

class GoogleRegistrationApprovalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Test DB is empty (no seeders) - ensure at least one class exists.
        if (! SchoolClass::exists()) {
            SchoolClass::create([
                'name' => '7A',
                'grade' => '7',
                'section' => 'A',
                'room_number' => 'B-701',
                'capacity' => 45,
            ]);
        }
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    private function mockGoogleUser(array $attrs = []): void
    {
        $attrs = array_merge([
            'id' => 'google-123',
            'email' => 'new.student@gmail.com',
            'name' => 'New Student',
            'avatar' => 'https://example.com/avatar.png',
        ], $attrs);

        $googleUser = new class($attrs)
        {
            public function __construct(private array $a) {}

            public function getId(): ?string { return $this->a['id']; }
            public function getEmail(): ?string { return $this->a['email']; }
            public function getName(): ?string { return $this->a['name']; }
            public function getAvatar(): ?string { return $this->a['avatar']; }
        };

        $driver = Mockery::mock();
        $driver->shouldReceive('user')->andReturn($googleUser);

        Socialite::shouldReceive('driver')
            ->with('google')
            ->andReturn($driver);
    }

    public function test_new_google_user_is_redirected_to_class_selection(): void
    {
        $this->mockGoogleUser();

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect(route('google.select-class'));
        $this->assertNotNull(session('pending_google_user'));
        $this->assertSame('new.student@gmail.com', session('pending_google_user.email'));
        $this->assertSame('google-123', session('pending_google_user.google_id'));
    }

    public function test_select_class_page_shows_account_and_classes(): void
    {
        $this->mockGoogleUser();
        $this->get('/auth/google/callback')->assertRedirect(route('google.select-class'));

        $response = $this->get(route('google.select-class'));

        $response->assertStatus(200);
        $response->assertSee('New Student');
        $response->assertSee('new.student@gmail.com');
        $response->assertSee('បញ្ជូនសំណើសុំចូលរៀន');

        // New UI elements present
        $response->assertSee('id="class-summary"', false);
        $response->assertSee('id="class-error"', false);
        $response->assertSee('id="loading-indicator"', false);
        $response->assertSee('id="submit-btn"', false);
        $response->assertSee('aria-describedby="class-help class-feedback"', false);
        $response->assertSee('Google account', false);
        $response->assertSee('ថ្នាក់រៀន (Class)');

        // Form posts to the correct endpoint with CSRF
        $response->assertSee(route('google.complete-registration'), false);
        $response->assertSee('csrf-token', false);

        $firstClass = SchoolClass::ordered()->first();
        $response->assertSee('data-class-id="' . $firstClass->id . '"', false);
        $response->assertSee('name="class_id"', false);
        $response->assertSee('role="combobox"', false);
        $response->assertSee('aria-haspopup="listbox"', false);
        $response->assertSee('max-height: 280px', false);
        $response->assertSee('សូមជ្រើសរើសថ្នាក់រៀនដែលអ្នកចង់ចូលរៀន', false);
    }

    public function test_complete_registration_creates_pending_user_and_student(): void
    {
        $this->mockGoogleUser();
        $this->get('/auth/google/callback')->assertRedirect(route('google.select-class'));

        $class = SchoolClass::ordered()->first();

        $response = $this->post(route('google.complete-registration'), [
            'class_id' => $class->id,
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('info');

        $user = User::where('email', 'new.student@gmail.com')->first();
        $this->assertNotNull($user);
        $this->assertSame('pending', $user->status);
        $this->assertFalse((bool) $user->is_approved);
        $this->assertSame('google-123', $user->google_id);
        $this->assertNotNull($user->password);

        $student = Student::where('user_id', $user->id)->first();
        $this->assertNotNull($student);
        $this->assertSame('pending', $student->status);
        $this->assertSame($class->name, $student->grade);
        $this->assertNull($student->gender);

        $this->assertNull(session('pending_google_user'));
    }

    public function test_complete_registration_sends_registration_acknowledgement(): void
    {
        Mail::fake();

        $this->mockGoogleUser();
        $this->get('/auth/google/callback')->assertRedirect(route('google.select-class'));

        $class = SchoolClass::ordered()->first();

        $response = $this->post(route('google.complete-registration'), [
            'class_id' => $class->id,
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('info');

        Mail::assertSent(GoogleRegistrationReceivedMail::class, function (GoogleRegistrationReceivedMail $mail) {
            return $mail->user->email === 'new.student@gmail.com'
                && $mail->grade === '7A';
        });
    }

    public function test_complete_registration_requires_class(): void
    {
        $this->mockGoogleUser();
        $this->get('/auth/google/callback');

        $response = $this->post(route('google.complete-registration'), ['class_id' => '']);

        $response->assertRedirect();
        $response->assertSessionHasErrors('class_id');
        $this->assertNull(User::where('email', 'new.student@gmail.com')->first());
    }

    public function test_complete_registration_requires_pending_session(): void
    {
        $class = SchoolClass::ordered()->first();

        $response = $this->post(route('google.complete-registration'), [
            'class_id' => $class->id,
        ]);

        $response->assertRedirect(route('login'));
        $this->assertNull(User::where('email', 'new.student@gmail.com')->first());
    }

    public function test_existing_approved_google_user_logs_in(): void
    {
        $user = User::create([
            'name' => 'Existing Student',
            'email' => 'existing@gmail.com',
            'google_id' => 'google-999',
            'password' => 'irrelevant',
            'status' => 'active',
            'is_approved' => true,
        ]);

        $this->mockGoogleUser([
            'id' => 'google-999',
            'email' => 'existing@gmail.com',
            'name' => 'Existing Student',
        ]);

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_oauth_state_falls_back_to_stateless_callback(): void
    {
        $user = User::create([
            'name' => 'Stateless Student',
            'email' => 'stateless@gmail.com',
            'password' => 'irrelevant',
            'status' => 'active',
            'is_approved' => true,
        ]);

        $googleUser = new class
        {
            public function getId(): string { return 'google-stateless'; }
            public function getEmail(): string { return 'stateless@gmail.com'; }
            public function getName(): string { return 'Stateless Student'; }
            public function getAvatar(): ?string { return null; }
        };

        $normalDriver = Mockery::mock();
        $normalDriver->shouldReceive('user')
            ->andThrow(new InvalidStateException());

        $statelessDriver = Mockery::mock();
        $statelessDriver->shouldReceive('user')
            ->andReturn($googleUser);

        $fallbackProvider = Mockery::mock();
        $fallbackProvider->shouldReceive('stateless')
            ->andReturn($statelessDriver);

        Socialite::shouldReceive('driver')
            ->with('google')
            ->twice()
            ->andReturn($normalDriver, $fallbackProvider);

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
        $this->assertSame('google-stateless', $user->fresh()->google_id);
    }

    public function test_google_login_sets_session_version_so_middleware_does_not_revoke(): void
    {
        $user = User::create([
            'name' => 'Session Version Student',
            'email' => 'sv@gmail.com',
            'google_id' => 'google-sv',
            'password' => 'irrelevant',
            'status' => 'active',
            'is_approved' => true,
        ]);

        // Simulate a rotated session version (e.g. password change elsewhere).
        Cache::increment('session_version:'.$user->id);

        $this->mockGoogleUser([
            'id' => 'google-sv',
            'email' => 'sv@gmail.com',
            'name' => 'Session Version Student',
        ]);

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($user);

        // The session must carry the SAME version as the cache, otherwise
        // EnsureSessionVersion logs the user out with "Session revoked...".
        $this->assertSame(
            (int) Cache::get('session_version:'.$user->id, 0),
            (int) $this->app['session']->get('session_version'),
        );

        // A subsequent API request behind auth+session.version must NOT bounce
        // with "Session revoked, please sign in again." (the SPA calls /api/*,
        // which sits inside that middleware group).
        $followUp = $this->getJson('/api/dashboard');
        $followUp->assertStatus(200);
        $followUp->assertDontSee('Session revoked, please sign in again.');
    }

    public function test_select_class_route_is_not_revoked_for_pending_user(): void
    {
        $this->mockGoogleUser();
        $this->get('/auth/google/callback')->assertRedirect(route('google.select-class'));

        // No authenticated session, but the pending registration route must still
        // render (it must not require an established session_version).
        $response = $this->get(route('google.select-class'));

        $response->assertStatus(200);
        $response->assertDontSee('Session revoked, please sign in again.');
        $response->assertSee('ជ្រើសរើសថ្នាក់រៀន');
    }

    public function test_existing_pending_user_is_blocked_with_khmer_message(): void
    {
        $user = User::create([
            'name' => 'Pending Student',
            'email' => 'pending@gmail.com',
            'password' => 'irrelevant',
            'status' => 'pending',
            'is_approved' => false,
        ]);

        $this->mockGoogleUser([
            'id' => 'google-777',
            'email' => 'pending@gmail.com',
            'name' => 'Pending Student',
        ]);

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('info', 'គណនីរបស់អ្នកកំពុងរង់ចាំការអនុម័តពីរដ្ឋបាលសាលា (Admin)។');
        $this->assertGuest();
        $this->assertSame('google-777', $user->fresh()->google_id);

        $this->get('/login')
            ->assertOk()
            ->assertSee('គណនីរបស់អ្នកកំពុងរង់ចាំការអនុម័តពីរដ្ឋបាលសាលា (Admin)។')
            ->assertSee('bg-blue-50/80', false);
    }

    public function test_admin_approval_sends_google_login_message_and_preserves_password(): void
    {
        Mail::fake();

        $googlePassword = Hash::make('google-password');
        $user = User::create([
            'name' => 'To Approve',
            'email' => 'approve@gmail.com',
            'google_id' => 'google-555',
            'password' => $googlePassword,
            'status' => 'pending',
            'is_approved' => false,
        ]);

        $class = SchoolClass::ordered()->first();
        $student = Student::create([
            'user_id' => $user->id,
            'email' => 'approve@gmail.com',
            'name_khmer' => 'To Approve',
            'grade' => $class->name,
            'status' => 'pending',
        ]);

        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin-password'),
            'status' => 'active',
            'is_approved' => true,
        ]);

        $response = $this->actingAs($admin)
            ->withSession(['session_version' => 0])
            ->postJson("/api/students/{$student->id}/approve", [
                'grade' => $class->name,
            ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'email_sent' => true,
                'temporary_password' => null,
            ]);

        $this->assertSame('active', $user->fresh()->status);
        $this->assertTrue((bool) $user->fresh()->is_approved);
        $this->assertTrue(Hash::check('google-password', $user->fresh()->password));
        $this->assertSame('active', $student->fresh()->status);

        Mail::assertSent(GoogleAccountApprovedMail::class, function (GoogleAccountApprovedMail $mail) {
            return $mail->recipientName === 'To Approve'
                && $mail->accountEmail === 'approve@gmail.com'
                && str_contains($mail->loginUrl, route('login'));
        });
    }
}