<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use App\Mail\GoogleRegistrationReceivedMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;

class GoogleAuthController extends Controller
{
    /**
     * Session key holding the pending Google registration payload.
     */
    private const PENDING_GOOGLE_USER = 'pending_google_user';

    /**
     * Redirect the user to the Google authentication page.
     */
    public function redirect(): RedirectResponse
    {
        $clientId = config('services.google.client_id');
        $redirectUri = config('services.google.redirect');

        if (blank($clientId) || blank($redirectUri)) {
            return redirect()->route('login')->with('error',
                'Google login is not configured on the server. Please set GOOGLE_CLIENT_ID and GOOGLE_REDIRECT_URI.'
            );
        }

        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle the callback from Google.
     */
    public function callback(Request $request): RedirectResponse
    {
        try {
            $googleUser = $this->resolveGoogleUser();

            $googleId = $googleUser->getId();
            $email = $googleUser->getEmail();
            $name = $googleUser->getName() ?: 'User';
            $avatar = $googleUser->getAvatar();

            if (! $email) {
                return redirect()->route('login')
                    ->with('error', 'បរិបទទិញអ៊ីមែលពី Google មិនបានបង្ហាញទេ។ សូមព្យាយាមម្តងទៀត។');
            }

            // Look up by Google ID first, then by email (link existing accounts).
            $user = User::where('google_id', $googleId)->first()
                ?? User::where('email', $email)->first();

            if ($user) {
                if (! $user->google_id && $googleId) {
                    $user->google_id = $googleId;
                    if ($avatar && ! $user->avatar) {
                        $user->avatar = $avatar;
                    }
                    $user->save();
                }

                // Pending approval -> block login.
                if ($this->isPending($user)) {
                    return redirect()->route('login')->with('info',
                        'គណនីរបស់អ្នកកំពុងរង់ចាំការអនុម័តពីរដ្ឋបាលសាលា (Admin)។'
                    );
                }

                // Approved / active -> normal login and go to home.
                $this->establishSession($request, $user);

                return redirect('/')->with('success',
                    'សូមស្វាគមន៍ប្អូន ' . $user->name . '! អ្នកបានចូលប្រព័ន្ធដោយជោគជ័យ។'
                );
            }

            // New user -> stash Google info in session, ask for class selection.
            request()->session()->put(self::PENDING_GOOGLE_USER, [
                'name' => $name,
                'email' => $email,
                'google_id' => $googleId,
                'avatar' => $avatar,
            ]);

            return redirect()->route('google.select-class');
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('login')
                ->with('error', 'ការចូលប្រព័ន្ធតាម Google បានបរាជ័យ។ សូមព្យាយាមម្តងទៀត ឬបញ្ចូលព័ត៌មានអ៊ីមែល និងពាក្យសម្ងាត់។');
        }
    }

    /**
     * Preserve OAuth state validation, but retry stateless when a serverless
     * session has lost the state between Google's redirect and callback.
     */
    private function resolveGoogleUser()
    {
        try {
            return Socialite::driver('google')->user();
        } catch (InvalidStateException $e) {
            Log::warning('[google-oauth] Invalid session state; retrying stateless callback', [
                'exception' => $e->getMessage(),
            ]);

            return Socialite::driver('google')->stateless()->user();
        }
    }

    /**
     * Show the class selection page for a pending Google registration.
     */
    public function showSelectClass(Request $request)
    {
        $pending = $request->session()->get(self::PENDING_GOOGLE_USER);

        if (! $pending || empty($pending['email'])) {
            return redirect()->route('login')
                ->with('error', 'សូមចូលប្រើប្រព័ន្ធតាម Google ដើម្បីបន្តការចុះឈ្មោះ។');
        }

        $classes = SchoolClass::ordered()
            ->get(['id', 'name', 'grade', 'section', 'room_number'])
            ->map(fn ($c) => [
                'id' => $c->id,
                'name' => $c->name,
                'grade' => $c->grade,
                'section' => $c->section,
                'room_number' => $c->room_number,
                'label' => trim($c->name . ' · ថ្នាក់ ' . $c->grade . ($c->section ? ' ផ្សេងទៅសាលា ' . $c->section : '')),
            ]);

        return view('auth.google-select-class', [
            'pending' => $pending,
            'classes' => $classes,
        ]);
    }

    /**
     * Handle the class selection submission and create the pending accounts.
     */
    public function completeRegistration(Request $request): RedirectResponse
    {
        $pending = $request->session()->get(self::PENDING_GOOGLE_USER);

        if (! $pending || empty($pending['email'])) {
            return redirect()->route('login')
                ->with('error', 'សូមចូលប្រើប្រព័ន្ធតាម Google ដើម្បីបន្តការចុះឈ្មោះ។');
        }

        $validated = $request->validate([
            'class_id' => ['required', 'integer', Rule::exists('school_classes', 'id')],
        ], [
            'class_id.required' => 'សូមជ្រើសរើសថ្នាក់រៀន',
            'class_id.exists' => 'ថ្នាក់រៀនដែលជ្រើសរើសមិនបានគេចគម្ពីរទេ។',
        ]);

        try {
            $result = DB::transaction(function () use ($pending, $validated) {
                $class = SchoolClass::findOrFail($validated['class_id']);

                // Re-check the email is not already registered between OAuth and submit.
                $existing = User::where('email', $pending['email'])->first();
                if ($existing) {
                    if (! $this->isPending($existing)) {
                        return ['user' => $existing, 'student' => null];
                    }
                    // Already a pending Google registration -> reuse instead of duplicating.
                    return ['user' => $existing, 'student' => $existing->student];
                }

                $user = User::create([
                    'name' => $pending['name'],
                    'email' => $pending['email'],
                    'google_id' => $pending['google_id'] ?? null,
                    'avatar' => $pending['avatar'] ?? null,
                    'password' => Hash::make(Str::random(32)),
                    'status' => 'pending',
                    'is_approved' => false,
                ]);

                $activeYear = \App\Models\AcademicYear::where('status', 'active')->first();

                $student = Student::create([
                    'user_id' => $user->id,
                    'email' => $pending['email'],
                    'name_khmer' => null,
                    'name_latin' => mb_substr($pending['name'], 0, 100) ?: null,
                    'grade' => $class->name,
                    'status' => 'pending',
                    'academic_year_id' => $activeYear?->id,
                    'enrollment_date' => now(),
                    'emergency_contact' => null,
                ]);

                return ['user' => $user, 'student' => $student];
            });
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', 'ការបញ្ចប់ការចុះឈ្មោះបរាជ័យ។ សូមព្យាយាមម្តងទៀត។');
        }

        // Clear the pending registration from the session.
        $request->session()->forget(self::PENDING_GOOGLE_USER);

        // If the email already existed and was approved, log them in.
        if (isset($result['user']) && ! $this->isPending($result['user'])) {
            $this->establishSession($request, $result['user']);

            return redirect('/')->with('success', 'សូមស្វាគមន៍ប្អូន! អ្នកបានចូលប្រព័ន្ធដោយជោគជ័យ។');
        }

        $newUser = $result['user'];
        $newStudent = $result['student'] ?? null;

        if ($newUser->wasRecentlyCreated && $newStudent !== null) {
            $mailDiagnosticContext = [
                'mailable' => GoogleRegistrationReceivedMail::class,
                'recipient' => $newUser->email,
                'mailer' => config('mail.default'),
                'host' => config('mail.mailers.smtp.host'),
                'port' => config('mail.mailers.smtp.port'),
                'encryption' => config('mail.mailers.smtp.encryption'),
                'from' => config('mail.from.address'),
                'queue' => config('queue.default'),
                'has_smtp_password' => !empty((string) config('mail.mailers.smtp.password')),
            ];

            try {
                Log::info('[mail-diagnostic] Google registration acknowledgement triggered', $mailDiagnosticContext);
                Mail::to($newUser->email)->send(new GoogleRegistrationReceivedMail($newUser, $newStudent->grade));
                Log::info('[mail-diagnostic] Google registration acknowledgement handed off to SMTP server', $mailDiagnosticContext);
            } catch (\Throwable $e) {
                Log::error('[mail-diagnostic] Failed to send Google registration acknowledgement', $mailDiagnosticContext + [
                    'exception' => get_class($e),
                    'message' => $e->getMessage(),
                    'previous_exception' => $e->getPrevious() ? get_class($e->getPrevious()) : null,
                    'previous_message' => $e->getPrevious()?->getMessage(),
                ]);
            }
        }

        return redirect()->route('login')->with('info',
            'សំណើរបស់អ្នកត្រូវបានបញ្ជូន! សូមរង់ចាំ Admin ពិនិត្យ និងអនុម័ត។'
        );
    }

    /**
     * Determine whether a user account is blocked from login (pending approval,
     * inactive, or suspended). Mirrors the guard used by AuthController::login.
     */
    private function isPending(User $user): bool
    {
        if ($user->status === 'pending' || $user->is_approved === false) {
            return true;
        }

        return in_array($user->status, ['inactive', 'suspended'], true);
    }

    /**
     * Establish an authenticated session exactly like the normal email/password
     * login (AuthController::login), so the EnsureSessionVersion middleware
     * (which compares session['session_version'] against the cached
     * session_version:{id}) does not flag the account as revoked.
     */
    private function establishSession(Request $request, User $user): void
    {
        Auth::login($user, true);

        // Must be set BEFORE regenerate() so it survives into the new session.
        $request->session()->put('session_version', (int) Cache::get('session_version:'.$user->id, 0));

        $request->session()->regenerate();
        $request->session()->put('login_time', now()->toIso8601String());
    }
}