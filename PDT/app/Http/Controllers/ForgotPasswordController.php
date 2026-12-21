<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use App\Models\SchoolParent;
use App\Models\SystemSetting;
use App\Mail\PasswordResetMail;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ForgotPasswordController extends Controller
{
    /**
     * Show the Request Password Reset form (Blade view for backward compatibility).
     */
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle the request to send OTP via Email (Blade form submission).
     */
    public function sendResetLinkEmail(Request $request)
    {
        return $this->sendOtpEmail($request);
    }

    /**
     * API: Send 6-digit OTP to user's email.
     * POST /api/forgot-password/send-otp
     */
    public function sendOtpApi(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'សូមបញ្ចូលអាសយដ្ឋានអ៊ីមែល (Email)',
            'email.email' => 'ទម្រង់អ៊ីមែលមិនត្រឹមត្រូវឡើយ',
        ]);

        $result = $this->processSendOtp($request);

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'email' => $result['email'],
                'expires_in' => 300, // 5 minutes in seconds
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $result['message'],
        ], 422);
    }

    /**
     * Show the 6-digit OTP Verification Screen (Blade view).
     */
    public function showOtpForm(Request $request)
    {
        $email = strtolower(trim((string) $request->query('email', old('email', ''))));
        if (empty($email)) {
            return redirect()->route('password.request');
        }

        return view('auth.verify-otp', compact('email'));
    }

    /**
     * Handle OTP verification submission (Blade form).
     */
    public function verifyOtp(Request $request)
    {
        return $this->verifyOtpCommon($request);
    }

    /**
     * API: Verify 6-digit OTP and return reset token.
     * POST /api/forgot-password/verify-otp
     */
    public function verifyOtpApi(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|string|size:6',
        ], [
            'email.required' => 'សូមបញ្ចូលអាសយដ្ឋានអ៊ីមែល',
            'otp.required' => 'សូមបញ្ចូលលេខកូដ OTP ៦ ខ្ទង់',
            'otp.size' => 'លេខកូដ OTP ត្រូវតែមាន ៦ ខ្ទង់គត់',
        ]);

        $result = $this->processVerifyOtp($request);

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'reset_token' => $result['reset_token'],
                'email' => $result['email'],
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $result['message'],
            'remaining_attempts' => $result['remaining_attempts'] ?? 0,
        ], 422);
    }

    /**
     * Show the Reset Password form (Blade view).
     */
    public function showResetForm(Request $request, $token = null)
    {
        $token = $token ?: $request->query('token');
        $email = $request->query('email', old('email', ''));

        return view('auth.reset-password', [
            'token' => $token,
            'email' => $email,
        ]);
    }

    /**
     * Handle the actual password reset submission (Blade form).
     */
    public function resetPassword(Request $request)
    {
        return $this->resetPasswordCommon($request);
    }

    /**
     * API: Reset password with token.
     * POST /api/forgot-password/reset
     */
    public function resetPasswordApi(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'token.required' => 'កូដសម្គាល់សុវត្ថិភាព (Token) មិនត្រឹមត្រូវ',
            'email.required' => 'សូមបញ្ចូលអាសយដ្ឋានអ៊ីមែលរបស់អ្នក',
            'email.email' => 'ទម្រង់អ៊ីមែលមិនត្រឹមត្រូវ',
            'password.required' => 'សូមបញ្ចូលពាក្យសម្ងាត់ថ្មី',
            'password.min' => 'ពាក្យសម្ងាត់ថ្មីត្រូវមានយ៉ាងតិច ៨ ខ្ទង់ឡើងទៅ',
            'password.confirmed' => 'ការបញ្ជាក់ពាក្យសម្ងាត់ទាំង ២ ដងមិនត្រូវគ្នា',
        ]);

        $result = $this->processResetPassword($request);

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'message' => $result['message'],
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $result['message'],
        ], 422);
    }

    /**
     * Core logic for sending OTP email (shared by API and Blade).
     */
    private function sendOtpEmail(Request $request)
    {
        $email = strtolower(trim((string) $request->input('email')));
        $ip = $request->ip();

        // 1. Resend Countdown Protection (60s minimum interval between OTP requests)
        $existingRecord = DB::table('password_reset_tokens')->where('email', $email)->first();
        if ($existingRecord && $existingRecord->created_at) {
            $diffInSeconds = Carbon::parse($existingRecord->created_at)->diffInSeconds(Carbon::now());
            if ($diffInSeconds < 60) {
                $secondsLeft = 60 - $diffInSeconds;
                $message = "សូមរង់ចាំ {$secondsLeft} វិនាទីទៀត ទើបអាចស្នើសុំផ្ញើលេខកូដ OTP ថ្មីម្តងទៀតបាន។";
                
                if ($request->expectsJson()) {
                    return ['success' => false, 'message' => $message, 'retry_after' => $secondsLeft];
                }
                return back()->withInput()->with('error', $message);
            }
        }

        // 2. Rate Limiting (Max 3 requests per 15 minutes per IP/Email)
        $throttleKey = 'forgot-password:' . Str::transliterate($email . '|' . $ip);
        if (RateLimiter::tooManyAttempts($throttleKey, 3)) {
            $seconds = RateLimiter::availableIn($throttleKey) ?: 900;
            $minutes = ceil($seconds / 60);
            $message = "លោកអ្នកបានស្នើសុំច្រើនដងពេកហើយ។ ដើម្បីសុវត្ថិភាព សូមរង់ចាំប្រហែល {$minutes} នាទីទៀត ({$seconds} វិនាទី) ទើបអាចស្នើសុំម្តងទៀតបាន។";
            
            if ($request->expectsJson()) {
                return ['success' => false, 'message' => $message, 'retry_after' => $seconds];
            }
            return back()->withInput()->with('error', $message);
        }
        RateLimiter::hit($throttleKey, 900); // 15-minute window

        // 3. Generic Success Message (User Enumeration Protection)
        $genericSuccessMessage = 'ប្រសិនបើគណនី ឬអ៊ីមែលនេះមានក្នុងប្រព័ន្ធ យើងបានផ្ញើលេខកូដ OTP ៦ ខ្ទង់ ទៅកាន់ប្រអប់សំបុត្ររបស់អ្នករួចរាល់ហើយ។ សូមពិនិត្យមើល Inbox ឬ Spam/Junk។';

        // 4. Lookup User by Email across all account tables
        $user = User::where('email', $email)->first();
        $student = null;
        $parent = null;

        if (!$user) {
            $student = Student::where('email', $email)->first();
        }
        if (!$user && !$student) {
            $parent = SchoolParent::where('email', $email)->first();
        }

        // Even if account does not exist, return generic message so attackers cannot enumerate users
        if (!$user && !$student && !$parent) {
            if ($request->expectsJson()) {
                return ['success' => true, 'message' => $genericSuccessMessage, 'email' => $email];
            }
            return back()->with('status', $genericSuccessMessage);
        }

        // Determine target email and recipient name
        if ($user) {
            $targetEmail = $user->email;
            $recipientName = $user->name;
        } elseif ($student) {
            $targetEmail = $student->email;
            $recipientName = $student->name_khmer ?: $student->name_latin;
        } else {
            $targetEmail = $parent->email;
            $recipientName = $parent->name_khmer ?: $parent->name;
        }

        // 5. Generate 6-digit numeric OTP code
        $otpCode = sprintf('%06d', random_int(100000, 999999));
        $hashedOtp = hash('sha256', $otpCode);

        // Generate high-entropy reset token for direct link
        $rawToken = Str::random(64);
        $hashedToken = hash('sha256', $rawToken);

        // Save OTP with 5-minute expiration time and reset attempts to 0
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => strtolower($targetEmail)],
            [
                'token' => $hashedToken,
                'otp' => $hashedOtp,
                'attempts' => 0,
                'expires_at' => Carbon::now()->addMinutes(5),
                'created_at' => Carbon::now(),
            ]
        );

        // Construct one-time direct reset URL (valid for 5 minutes)
        $resetUrl = route('password.reset', [
            'token' => $rawToken,
            'email' => strtolower($targetEmail),
        ]);

        $sysSettings = SystemSetting::allSettings();
        $schoolName = $sysSettings['school_name'] ?? 'សាលារៀន ជំនាន់ថ្មី';

        // 6. Send OTP Email via Mailer (synchronous, no queue)
        $mailDiagnosticContext = [
            'mailable' => PasswordResetMail::class,
            'recipient' => $targetEmail,
            'mailer' => config('mail.default'),
            'host' => config('mail.mailers.smtp.host'),
            'port' => config('mail.mailers.smtp.port'),
            'encryption' => config('mail.mailers.smtp.encryption'),
            'from' => config('mail.from.address'),
            'queue' => config('queue.default'),
        ];
        try {
            Log::info('[mail-diagnostic] Attempting to send password reset OTP email', $mailDiagnosticContext);
            Mail::to($targetEmail)->send(new PasswordResetMail(
                recipientName: $recipientName,
                recipientEmail: $targetEmail,
                resetUrl: $resetUrl,
                otpCode: $otpCode,
                expireMinutes: 5,
                schoolName: $schoolName
            ));
            Log::info('Password reset OTP email sent successfully to ' . $targetEmail, $mailDiagnosticContext);
        } catch (\Throwable $e) {
            Log::error('Password reset email sending failed to ' . $targetEmail, $mailDiagnosticContext + [
                'exception' => get_class($e),
                'message' => $e->getMessage(),
                'previous_exception' => $e->getPrevious() ? get_class($e->getPrevious()) : null,
                'previous_message' => $e->getPrevious()?->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);
            // Do not expose mail failure to user (user enumeration protection)
            // But log full details for debugging
        }

        $successMessage = "លេខកូដ OTP ៦ ខ្ទង់ ត្រូវបានផ្ញើទៅកាន់ {$targetEmail} រួចរាល់ហើយ។ សូមពិនិត្យមើល Inbox ឬ Spam/Junk។";

        if ($request->expectsJson()) {
            return ['success' => true, 'message' => $successMessage, 'email' => $targetEmail];
        }

        // Redirect directly to the OTP verification screen
        return redirect()->route('password.otp.show', ['email' => $targetEmail])
            ->with('status', $successMessage);
    }

    /**
     * Core logic for verifying OTP (shared by API and Blade).
     */
    private function verifyOtpCommon(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|string|size:6',
        ], [
            'email.required' => 'សូមបញ្ចូលអាសយដ្ឋានអ៊ីមែល',
            'otp.required' => 'សូមបញ្ចូលលេខកូដ OTP ៦ ខ្ទង់',
            'otp.size' => 'លេខកូដ OTP ត្រូវតែមាន ៦ ខ្ទង់គត់',
        ]);

        return $this->processVerifyOtp($request);
    }

    private function processVerifyOtp(Request $request)
    {
        $email = strtolower(trim((string) $request->input('email')));
        $otpInput = trim((string) $request->input('otp'));
        $hashedOtpInput = hash('sha256', $otpInput);

        $record = DB::table('password_reset_tokens')->where('email', $email)->first();

        if (!$record) {
            $message = 'រកមិនឃើញសំណើ OTP សម្រាប់អ៊ីមែលនេះឡើយ។ សូមស្នើសុំលេខកូដថ្មី។';
            if ($request->expectsJson()) {
                return ['success' => false, 'message' => $message];
            }
            return back()->withInput()->with('error', $message);
        }

        // 1. Check Expiration Time (5 minutes limit)
        $expiresAt = $record->expires_at ? Carbon::parse($record->expires_at) : Carbon::parse($record->created_at)->addMinutes(5);
        if (Carbon::now()->isAfter($expiresAt)) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            $message = 'លេខកូដ OTP នេះបានផុតកំណត់សុពលភាពហើយ (លើសពី ៥ នាទី)។ សូមស្នើសុំលេខកូដថ្មីម្តងទៀត។';
            if ($request->expectsJson()) {
                return ['success' => false, 'message' => $message];
            }
            return redirect()->route('password.request')->with('error', $message);
        }

        // 2. Check Max Attempts (Max 5 failed attempts allowed)
        if ($record->attempts >= 5) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            $message = 'អ្នកបានវាយបញ្ចូលលេខកូដខុសលើសពី ៥ ដងហើយ។ ដើម្បីសុវត្ថិភាព លេខកូដនេះត្រូវបានបោះបង់ចោល សូមស្នើសុំលេខកូដ OTP ថ្មីម្តងទៀត។';
            if ($request->expectsJson()) {
                return ['success' => false, 'message' => $message];
            }
            return redirect()->route('password.request')->with('error', $message);
        }

        // 3. Verify OTP Match
        if (!hash_equals($record->otp ?? '', $hashedOtpInput)) {
            DB::table('password_reset_tokens')->where('email', $email)->increment('attempts');
            $remainingAttempts = 5 - ($record->attempts + 1);

            if ($remainingAttempts <= 0) {
                DB::table('password_reset_tokens')->where('email', $email)->delete();
                $message = 'អ្នកបានវាយបញ្ចូលលេខកូដខុសលើសពី ៥ ដងហើយ។ លេខកូដនេះត្រូវបានបោះបង់ចោល សូមស្នើសុំកូដថ្មីម្តងទៀត។';
                if ($request->expectsJson()) {
                    return ['success' => false, 'message' => $message];
                }
                return redirect()->route('password.request')->with('error', $message);
            }

            $message = "លេខកូដ OTP មិនត្រឹមត្រូវឡើយ! អ្នកនៅសល់ᱞ៖ {$remainingAttempts} ដងទៀតក្នុងការផ្ទៀងផ្ទាត់។";
            if ($request->expectsJson()) {
                return ['success' => false, 'message' => $message, 'remaining_attempts' => $remainingAttempts];
            }
            return back()->withInput()->with('error', $message);
        }

        // 4. OTP is Valid! Generate single-use verified reset token
        $verifiedToken = Str::random(64);
        DB::table('password_reset_tokens')->where('email', $email)->update([
            'token' => hash('sha256', $verifiedToken),
            'otp' => null, // clear OTP so it cannot be reused
            'attempts' => 0,
        ]);

        $message = 'ការផ្ទៀងផ្ទាត់លេខកូដ OTP ទទួលបានជោគជ័យ! សូមកំណត់ពាក្យសម្ងាត់ថ្មីរបស់អ្នក។';

        if ($request->expectsJson()) {
            return [
                'success' => true,
                'message' => $message,
                'reset_token' => $verifiedToken,
                'email' => $email,
            ];
        }

        return redirect()->route('password.reset', ['token' => $verifiedToken, 'email' => $email])
            ->with('success', $message);
    }

    /**
     * Core logic for resetting password (shared by API and Blade).
     */
    private function resetPasswordCommon(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'token.required' => 'កូដសម្គាល់សុវត្ថិភាព (Token) មិនត្រឹមត្រូវ',
            'email.required' => 'សូមបញ្ចូលអាសយដ្ឋានអ៊ីមែលរបស់អ្នក',
            'email.email' => 'ទម្រង់អ៊ីមែលមិនត្រឹមត្រូវ',
            'password.required' => 'សូមបញ្ចូលពាក្យសម្ងាត់ថ្មី',
            'password.min' => 'ពាក្យសម្ងាត់ថ្មីត្រូវមានយ៉ាងតិច ៨ ខ្ទង់ឡើងទៅ',
            'password.confirmed' => 'ការបញ្ជាក់ពាក្យសម្ងាត់ទាំង ២ ដងមិនត្រូវគ្នា',
        ]);

        return $this->processResetPassword($request);
    }

    private function processResetPassword(Request $request)
    {
        $email = strtolower(trim((string) $request->input('email')));
        $token = trim((string) $request->input('token'));
        $hashedInputToken = hash('sha256', $token);

        // 1. Verify Token from Database
        $record = DB::table('password_reset_tokens')->where('email', $email)->first();

        if (!$record || !hash_equals($record->token, $hashedInputToken)) {
            $message = 'តំណភ្ជាប់សម្រាប់កំណត់ពាក្យសម្ងាត់ថ្មីនេះមិនត្រឹមត្រូវ ឬត្រូវបានប្រើប្រាស់រួចហើយ។ សូមស្នើសុំតំណភ្ជាប់ថ្មីម្តងទៀត។';
            if ($request->expectsJson()) {
                return ['success' => false, 'message' => $message];
            }
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => $message]);
        }

        // 2. Check Token Expiration (5 Minutes limit)
        $expiresAt = $record->expires_at ? Carbon::parse($record->expires_at) : Carbon::parse($record->created_at)->addMinutes(5);
        if (Carbon::now()->isAfter($expiresAt)) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            $message = 'តំណភ្ជាប់នេះបានផុតកំណត់សុពលភាពហើយ (លើសពី ៥ នាទី)។ សូមស្នើសុំតំណភ្ជាប់ថ្មីម្តងទៀត។';
            if ($request->expectsJson()) {
                return ['success' => false, 'message' => $message];
            }
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => $message]);
        }

        // 3. Find User & Update Password securely with Bcrypt
        $user = User::where('email', $email)->first();
        if (!$user) {
            $message = 'រកមិនឃើញគណនីដែលត្រូវគ្នានឹងអ៊ីមែលនេះឡើយ។';
            if ($request->expectsJson()) {
                return ['success' => false, 'message' => $message];
            }
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => $message]);
        }

        // Hash password securely with Bcrypt
        $user->password = Hash::make($request->input('password'));
        $user->remember_token = Str::random(60);
        $user->save();

        Cache::increment('session_version:'.$user->id);

        // 4. Invalidate Token Immediately (Single-Use Enforcement)
        DB::table('password_reset_tokens')->where('email', $email)->delete();

        // 5. Log Security Activity
        try {
            ActivityLogger::log(
                action: 'កំណត់ពាក្យសម្ងាត់ថ្មីជោគជ័យតាមរយៈ Password Reset OTP',
                module: 'auth',
                details: [
                    'email' => $user->email,
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ],
                user: $user
            );
        } catch (\Throwable $e) {}

        $message = 'ពាក្យសម្ងាត់របស់អ្នកត្រូវបានផ្លាស់ប្តូរដោយជោគជ័យ! សូមចូលប្រើប្រព័ន្ធជាមួយពាក្យសម្ងាត់ថ្មីរបស់អ្នក។';

        if ($request->expectsJson()) {
            return ['success' => true, 'message' => $message];
        }

        // 6. Redirect to Login Page with Success Toast
        return redirect()->route('login')->with('success', $message);
    }
}
