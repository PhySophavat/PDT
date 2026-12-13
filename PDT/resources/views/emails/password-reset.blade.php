<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>លេខកូដ OTP សម្រាប់កំណត់ពាក្យសម្ងាត់ថ្មី</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, 'Kantumruy Pro', sans-serif; line-height: 1.6; color: #1d1d1f; background-color: #f5f5f7; -webkit-font-smoothing: antialiased; }
        .email-wrapper { max-width: 480px; margin: 0 auto; padding: 24px 16px; }
        .card { background: #ffffff; border-radius: 20px; box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06), 0 0 1px rgba(0, 0, 0, 0.04); overflow: hidden; }
        .header { background: linear-gradient(135deg, #0071e3 0%, #0077ed 100%); padding: 32px 24px; text-align: center; }
        .logo { width: 56px; height: 56px; border-radius: 16px; background: rgba(255,255,255,0.2); display: inline-flex; align-items: center; justify-content: center; margin-bottom: 16px; backdrop-filter: blur(10px); }
        .logo svg { width: 28px; height: 28px; color: white; }
        .school-name { color: white; font-size: 18px; font-weight: 600; letter-spacing: -0.02em; }
        .school-tagline { color: rgba(255,255,255,0.85); font-size: 13px; margin-top: 4px; }
        .content { padding: 32px 24px; text-align: center; }
        .icon-badge { width: 64px; height: 64px; border-radius: 20px; background: #e8f0fe; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 20px; }
        .icon-badge svg { width: 28px; height: 28px; color: #0071e3; }
        h1 { font-size: 22px; font-weight: 700; color: #1d1d1f; margin-bottom: 8px; letter-spacing: -0.03em; }
        .subtitle { font-size: 15px; color: #6e6e73; margin-bottom: 28px; line-height: 1.5; }
        .otp-container { background: #f5f5f7; border-radius: 16px; padding: 24px; margin: 24px 0; border: 1px solid #e5e5ea; }
        .otp-label { font-size: 12px; font-weight: 600; color: #86868b; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 12px; }
        .otp-code { font-family: 'SF Mono', 'Monaco', 'Inconsolata', 'Fira Mono', monospace; font-size: 40px; font-weight: 700; color: #1d1d1f; letter-spacing: 8px; text-align: center; user-select: all; -webkit-user-select: all; }
        .expiry { font-size: 13px; color: #86868b; margin-top: 16px; }
        .expiry strong { color: #1d1d1f; }
        .divider { height: 1px; background: #e5e5ea; margin: 28px 0; }
        .notice { font-size: 13px; color: #86868b; line-height: 1.6; }
        .notice strong { color: #1d1d1f; }
        .footer { background: #f5f5f7; border-top: 1px solid #e5e5ea; padding: 24px; text-align: center; }
        .footer-text { font-size: 12px; color: #86868b; }
        .footer-links { margin-top: 12px; }
        .footer-links a { color: #0071e3; text-decoration: none; font-size: 12px; font-weight: 500; }
        .footer-links a:hover { text-decoration: underline; }
        .khmer { font-family: 'Kantumruy Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
        
        @media (prefers-color-scheme: dark) {
            body { background-color: #1d1d1f; color: #f5f5f7; }
            .card { background: #1d1d1f; box-shadow: 0 4px 24px rgba(0, 0, 0, 0.3), 0 0 1px rgba(255,255,255,0.05); }
            .content { color: #f5f5f7; }
            h1 { color: #f5f5f7; }
            .subtitle { color: #8e8e93; }
            .otp-container { background: #2c2c2e; border-color: #38383a; }
            .otp-label { color: #8e8e93; }
            .otp-code { color: #f5f5f7; }
            .expiry { color: #8e8e93; }
            .expiry strong { color: #f5f5f7; }
            .divider { background: #38383a; }
            .notice { color: #8e8e93; }
            .notice strong { color: #f5f5f7; }
            .footer { background: #1d1d1f; border-color: #38383a; }
            .footer-text { color: #8e8e93; }
            .footer-links a { color: #0a84ff; }
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <div class="card">
            <!-- Header -->
            <div class="header">
                <div class="logo" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3v10.5M12 16.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z"/>
                        <path d="M4.5 10.5h15M19.5 10.5v7.5a2 2 0 0 1-2 2h-15a2 2 0 0 1-2-2v-7.5"/>
                    </svg>
                </div>
                <div class="school-name">{{ $schoolName }}</div>
                <div class="school-tagline khmer">សាលារៀន ជំនាន់ថ្មី &bull; Portal Sala</div>
            </div>

            <!-- Content -->
            <div class="content">
                <div class="icon-badge" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="6" width="20" height="12" rx="2"/>
                        <path d="M6 6V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v2"/>
                    </svg>
                </div>

                <h1 class="khmer">លេខកូដ OTP សម្រាប់កំណត់ពាក្យសម្ងាត់ថ្មី</h1>
                <p class="subtitle khmer">
                    សូមប្រើលេខកូដ ៦ ខ្ទង់ខាងក្រោមដើម្បីផ្លាស់ប្តូរពាក្យសម្ងាត់របស់អ្នក។ កូដនេះមានសុពលភាពត្រឹមតែ <strong>{{ $expireMinutes }} នាទី</strong> និងអាចប្រើប្រាស់បានតែម្តងគត់។
                </p>

                <!-- OTP Code -->
                <div class="otp-container">
                    <div class="otp-label khmer">លេខកូដសម្ងាត់ប្រើប្រាស់ (OTP)</div>
                    <div class="otp-code" id="otp-code">{{ $otpCode }}</div>
                    <div class="expiry khmer">
                        ផុតកំណត់ក្នុង <strong>{{ $expireMinutes }} នាទី</strong> &bull; អាចប្រើប្រាស់តែម្តងគត់
                    </div>
                </div>

                <div class="divider"></div>

                <p class="notice khmer">
                    <strong>សុវត្ថិភាព:</strong> កូដនេះជាឯកជន សូមកុំចែករំលែកជាមួយអ្នកដទៃទេ។ ការិយាល័យរដ្ឋបាល និង Portal Sala មិននឹងស្នើកូដនេះឡើយ។
                </p>

                <p class="notice khmer" style="margin-top: 12px;">
                    ប្រសិនបើអ្នកមិនទាន់ស្នើសុំកំណត់ពាក្យសម្ងាត់ថ្មី សូមមិនប្រកាន់អ៊ីមែលនេះ និងលុបចោល។
                </p>
            </div>

            <!-- Footer -->
            <div class="footer">
                <p class="footer-text khmer">
                    សារនេះត្រូវបានផ្ញើមកដល់ {{ $recipientName }} &lt;{{ $recipientEmail }}&gt;<br>
                    © {{ date('Y') }} {{ $schoolName }} &bull; Portal Sala
                </p>
                <div class="footer-links">
                    <a href="{{ url('/') }}" target="_blank" class="khmer">គេហទំព័រសាលា</a>
                    <span style="margin: 0 12px; color: #d1d1d6;">|</span>
                    <a href="{{ url('/portal') }}" target="_blank" class="khmer">ចូលប្រើប្រព័ន្ធ</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto-copy OTP on click for better UX
        const otpCode = document.getElementById('otp-code');
        if (otpCode) {
            otpCode.addEventListener('click', function() {
                navigator.clipboard.writeText(this.textContent.trim()).then(() => {
                    const original = this.textContent;
                    this.textContent = '✓ បានចម្លង!';
                    this.style.color = '#30d158';
                    setTimeout(() => {
                        this.textContent = original;
                        this.style.color = '';
                    }, 1500);
                });
            });
            otpCode.style.cursor = 'pointer';
        }
    </script>
</body>
</html>