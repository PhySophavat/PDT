@php
    $schoolName = \App\Models\SystemSetting::allSettings()['school_name'] ?? 'សាលារៀន ជំនាន់ថ្មី';
@endphp
<!DOCTYPE html>
<html lang="km" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="x-apple-disable-message-reformatting">
    <title>ការអនុម័តគណនីជោគជ័យ</title>
    <style>
        body { margin: 0; padding: 0; background-color: #f5f5f7; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; }
        @media (prefers-color-scheme: dark) { body { background-color: #0d0f12 !important; } }
    </style>
</head>
<body style="margin: 0; padding: 0; background-color: #f5f5f7;">
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f5f5f7; padding: 24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 560px; background-color: #ffffff; border-radius: 24px; overflow: hidden; box-shadow: 0 8px 30px rgba(0,0,0,0.06); border: 1px solid #e5e5ea;">
                    <tr>
                        <td style="background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #3b82f6 100%); padding: 30px 24px; text-align: center;">
                            <div style="font-size: 30px; margin-bottom: 8px;">✅</div>
                            <div style="color: #ffffff; font-size: 19px; font-weight: 800; letter-spacing: -0.2px;">គណនីរបស់លោកអ្នកត្រូវបានអនុម័ត!</div>
                            <div style="color: rgba(255,255,255,0.85); font-size: 12px; margin-top: 6px; font-weight: 600;">{{ $schoolName }}</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 28px 24px 8px 24px;">
                            <p style="margin: 0 0 14px 0; font-size: 14px; color: #1d1d1f; line-height: 1.7;">
                                សួស្តី <strong>{{ $recipientName }}</strong>,<br>
                                សាលា <strong>{{ $schoolName }}</strong> សូមជូនដំណឹងថាគណនី{{ $roleLabel }}របស់លោកអ្នកត្រូវបាន <strong>អនុម័ត (Approved)</strong> ជាផ្លូវការ ហើយអាចចូលប្រើប្រាស់ប្រព័ន្ធបានភ្លាមៗ។
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 24px 20px 24px;">
                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 16px; padding: 18px;">
                                <tr>
                                    <td style="padding: 6px 0; font-size: 12px; color: #6b7280; font-weight: 700; width: 140px;">ស្ថានភាពគណនី៖</td>
                                    <td style="padding: 6px 0; font-size: 13px; color: #15803d; font-weight: 800;">បានអនុម័ត (Approved)</td>
                                </tr>
                                @if (!empty($referenceId))
                                <tr>
                                    <td style="padding: 6px 0; font-size: 12px; color: #6b7280; font-weight: 700;">លេខអត្តលេខ៖</td>
                                    <td style="padding: 6px 0; font-size: 13px; color: #111827; font-weight: 800;">{{ $referenceId }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <td style="padding: 6px 0; font-size: 12px; color: #6b7280; font-weight: 700;">អ៊ីមែលចូលប្រព័ន្ធ៖</td>
                                    <td style="padding: 6px 0; font-size: 13px; color: #111827; font-weight: 700; word-break: break-all;">{{ $accountEmail }}</td>
                                </tr>
                                @if (!empty($plainPassword))
                                <tr>
                                    <td style="padding: 6px 0; font-size: 12px; color: #6b7280; font-weight: 700;">ពាក្យសម្ងាត់បណ្តោះអាសន្ន៖</td>
                                    <td style="padding: 6px 0; font-size: 15px; color: #1d4ed8; font-weight: 900; letter-spacing: 0.5px;">{{ $plainPassword }}</td>
                                </tr>
                                @endif
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding: 4px 24px 8px 24px; text-align: center;">
                            <a href="{{ $loginUrl }}" target="_blank" style="display: inline-block; background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 50%, #3b82f6 100%); color: #ffffff !important; text-decoration: none; font-size: 14px; font-weight: 800; padding: 13px 34px; border-radius: 9999px;">ចូលប្រើប្រាស់ប្រព័ន្ធ (Login)</a>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 10px 24px 26px 24px; text-align: center;">
                            <p style="margin: 0; font-size: 11px; color: #9ca3af; line-height: 1.6;">
                                ប្រសិនបើលោកអ្នកមិនបានស្នើសុំគណនីនេះទេ សូមទាក់ទងការិយាល័យសាលាជាបន្ទាន់។<br>
                                © {{ date('Y') }} {{ $schoolName }}. រក្សាសិទ្ធិគ្រប់យ៉ាង។
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
