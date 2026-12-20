<!DOCTYPE html>
<html lang="km" xmlns="http://www.w3.org/1999/xhtml">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="x-apple-disable-message-reformatting">
  <meta name="color-scheme" content="light only">
  <meta name="supported-color-schemes" content="light only">
  <title>យើងបានទទួលពាក្យស្នើសុំចុះឈ្មោះរបស់អ្នកហើយ - សាលារៀន ជំនាន់ថ្មី</title>
  <style>
    /* Client resets */
    body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
    table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
    img { -ms-interpolation-mode: bicubic; border: 0; outline: none; text-decoration: none; }
    :root { color-scheme: light only; supported-color-schemes: light only; }
    body {
      margin: 0 !important;
      padding: 0 !important;
      background-color: #f5f5f7;
      font-family: -apple-system, BlinkMacSystemFont, "SF Pro Text", "Kantumruy Pro", "Segoe UI", Roboto, sans-serif;
      color: #1d1d1f;
      line-height: 1.6;
    }
    @media only screen and (max-width: 560px) {
      .email-padding { padding: 24px 16px !important; }
    }
  </style>
</head>
<body style="margin: 0; padding: 0; background-color: #f5f5f7; color: #1d1d1f;">
  <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f5f5f7; padding: 24px 10px; color: #1d1d1f;">
    <tr>
      <td align="center" style="background-color: #f5f5f7; color: #1d1d1f;">
        <!-- Main Email Container -->
        <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 560px; background-color: #ffffff; border: 1px solid #e5e5ea; border-radius: 16px; overflow: hidden; color: #1d1d1f;">
          
          <!-- Header: small logo + brand title (no banner) -->
          <tr>
            <td style="padding: 40px 32px 0 32px; text-align: left; background-color: #ffffff; color: #1d1d1f;">
              <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="background-color: #ffffff; color: #1d1d1f;">
                <tr>
                  <td style="padding-right: 12px; background-color: #ffffff; color: #1d1d1f;">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" width="32" height="32" style="display: block; object-fit: contain;">
                  </td>
                  <td align="left" style="vertical-align: middle; background-color: #ffffff; color: #1d1d1f;">
                    <div style="font-size: 17px; font-weight: 700; color: #1d1d1f; letter-spacing: -0.02em; background-color: #ffffff;">
                      Sala Portal &bull; សាលារៀន ជំនាន់ថ្មី
                    </div>
                    <div style="font-size: 12px; color: #6e6e73; margin-top: 2px; font-weight: 500; background-color: #ffffff;">
                      New Generation School &bull; ប្រព័ន្ធចុះឈ្មោះតាមអនឡាញ
                    </div>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- Main Content Body -->
          <tr>
            <td style="padding: 32px 32px 24px 32px; background-color: #ffffff; color: #1d1d1f;">
              
              <!-- Greeting -->
              <p style="margin: 0 0 10px 0; font-size: 20px; font-weight: 600; color: #1d1d1f; background-color: #ffffff;">
                សួស្តី {{ $student->name_khmer ?: $student->name_latin }},
              </p>

              <!-- Lead text -->
              <p style="margin: 0 0 22px 0; font-size: 15px; color: #6e6e73; line-height: 1.7; background-color: #ffffff;">
                យើងបានទទួលពាក្យស្នើសុំចុះឈ្មោះចូលរៀន <strong style="color: #1d1d1f; background-color: #ffffff;">ថ្នាក់ {{ $student->grade }}</strong> របស់អ្នករួចរាល់ហើយ។ សូមចុចប៊ូតុងខាងក្រោមដើម្បីបញ្ជាក់អ៊ីមែលរបស់អ្នក៖
              </p>

              <!-- CTA Button (moved up, directly below lead text) -->
              @if (!empty($verificationUrl))
              <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="margin-bottom: 10px; background-color: #ffffff; color: #1d1d1f;">
                <tr>
                  <td align="left" style="background-color: #ffffff; color: #1d1d1f;">
                    <a href="{{ $verificationUrl }}" target="_blank" style="display: inline-block; background-color: #0071e3; color: #ffffff !important; text-decoration: none; font-size: 15px; font-weight: 600; padding: 12px 24px; border-radius: 8px; text-align: center; letter-spacing: -0.01em;">
                      បញ្ជាក់អ៊ីមែល
                    </a>
                  </td>
                </tr>
              </table>

              <!-- Expiration note under button -->
              <p style="margin: 0 0 26px 0; font-size: 13px; color: #6e6e73; line-height: 1.6; background-color: #ffffff;">
                តំណភ្ជាប់នេះមានសុពលភាព ៦០ នាទី។
              </p>

              <!-- Fallback URL -->
              <p style="margin: 0 0 26px 0; font-size: 12px; color: #6e6e73; line-height: 1.6; word-break: break-all; background-color: #ffffff;">
                ប្រសិនបើប៊ូតុងមិនដំណើរការ សូមចម្លងតំណភ្ជាប់នេះ៖<br>
                <a href="{{ $verificationUrl }}" target="_blank" style="color: #0071e3; text-decoration: underline; font-weight: 500; word-break: break-all; background-color: #ffffff;">{{ $verificationUrl }}</a>
              </p>
              @endif

              <!-- Divider -->
              <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="margin: 26px 0; background-color: #ffffff; color: #1d1d1f;">
                <tr>
                  <td height="1" style="font-size: 1px; line-height: 1px; background-color: #e5e5ea; color: #1d1d1f;"></td>
                </tr>
              </table>

              <!-- Registration Summary (key-value list, thin bottom borders) -->
              <div style="font-size: 14px; font-weight: 700; color: #1d1d1f; margin-bottom: 14px; letter-spacing: -0.01em; background-color: #ffffff;">
                ព័ត៌មានសង្ខេបនៃពាក្យស្នើសុំចុះឈ្មោះ
              </div>

              <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="font-size: 13px; background-color: #ffffff; color: #1d1d1f;">
                <!-- Student Name -->
                <tr>
                  <td width="35%" style="padding: 7px 0 7px 0; color: #6e6e73; font-weight: 600; border-bottom: 1px solid #e5e5ea; background-color: #ffffff;">
                    ឈ្មោះសិស្ស៖
                  </td>
                  <td width="65%" style="padding: 7px 0 7px 0; color: #1d1d1f; font-weight: 700; border-bottom: 1px solid #e5e5ea; background-color: #ffffff;">
                    @php
                      $khmer = $student->name_khmer ?? '';
                      $latin = $student->name_latin ?? '';
                      $showBoth = !empty($khmer) && !empty($latin) && trim($khmer) !== trim($latin);
                    @endphp
                    {{ $showBoth ? $khmer . ' (' . $latin . ')' : ($khmer ?: $latin ?: '---') }}
                  </td>
                </tr>
                <!-- Gender -->
                <tr>
                  <td style="padding: 7px 0 7px 0; color: #6e6e73; font-weight: 600; border-bottom: 1px solid #e5e5ea; background-color: #ffffff;">
                    ភេទ៖
                  </td>
                  <td style="padding: 7px 0 7px 0; color: #1d1d1f; font-weight: 700; border-bottom: 1px solid #e5e5ea; background-color: #ffffff;">
                    {{ $student->gender === 'female' ? 'ស្រី' : 'ប្រុស' }}
                  </td>
                </tr>
                <!-- Date of Birth -->
                <tr>
                  <td style="padding: 7px 0 7px 0; color: #6e6e73; font-weight: 600; border-bottom: 1px solid #e5e5ea; background-color: #ffffff;">
                    ថ្ងៃខែឆ្នាំកំណើត៖
                  </td>
                  <td style="padding: 7px 0 7px 0; color: #1d1d1f; font-weight: 700; border-bottom: 1px solid #e5e5ea; background-color: #ffffff;">
                    {{ \Carbon\Carbon::parse($student->date_of_birth)->format('d/m/Y') }}
                  </td>
                </tr>
                <!-- Grade -->
                <tr>
                  <td style="padding: 7px 0 7px 0; color: #6e6e73; font-weight: 600; border-bottom: 1px solid #e5e5ea; background-color: #ffffff;">
                    ថ្នាក់ស្នើសុំ៖
                  </td>
                  <td style="padding: 7px 0 7px 0; color: #1d1d1f; font-weight: 700; border-bottom: 1px solid #e5e5ea; background-color: #ffffff;">
                    ថ្នាក់ {{ $student->grade }}
                  </td>
                </tr>
                <!-- Phone -->
                <tr>
                  <td style="padding: 7px 0 7px 0; color: #6e6e73; font-weight: 600; border-bottom: 1px solid #e5e5ea; background-color: #ffffff;">
                    លេខទូរស័ព្ទសិស្ស៖
                  </td>
                  <td style="padding: 7px 0 7px 0; color: #1d1d1f; font-weight: 700; border-bottom: 1px solid #e5e5ea; background-color: #ffffff;">
                    {{ $student->phone }}
                  </td>
                </tr>
                <!-- Email -->
                <tr>
                  <td style="padding: 7px 0 7px 0; color: #6e6e73; font-weight: 600; border-bottom: 1px solid #e5e5ea; background-color: #ffffff;">
                    អ៊ីមែលទំនាក់ទំនង៖
                  </td>
                  <td style="padding: 7px 0 7px 0; color: #1d1d1f; font-weight: 700; word-break: break-all; background-color: #ffffff;">
                    {{ $student->email }}
                  </td>
                </tr>
                <!-- Parent -->
                <tr>
                  <td style="padding: 7px 0; color: #6e6e73; font-weight: 600; background-color: #ffffff;">
                    អាណាព្យាបាល៖
                  </td>
                  <td style="padding: 7px 0; color: #1d1d1f; font-weight: 700; background-color: #ffffff;">
                    {{ $student->parent_name }} ({{ $student->parent_relationship }}) &mdash; {{ $student->parent_phone }}
                  </td>
                </tr>
              </table>

              <!-- Next Steps (condensed, 1-2 sentences) -->
              <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="margin-top: 26px; background-color: #ffffff; color: #1d1d1f;">
                <tr>
                  <td style="background-color: #ffffff; color: #1d1d1f;">
                    <div style="font-size: 14px; font-weight: 700; color: #1d1d1f; margin-bottom: 8px; background-color: #ffffff;">
                      ដំណើរការបន្ទាប់ពីការចុះឈ្មោះ (Next Steps)
                    </div>
                    <p style="margin: 0 0 0 0; font-size: 13px; color: #6e6e73; line-height: 1.7; background-color: #ffffff;">
                      សាលានឹងពិនិត្យព័ត៌មានរបស់អ្នក។ ពេលអនុម័តរួច អ្នកនឹងទទួលបានអត្តលេខសិស្ស និងពាក្យសម្ងាត់តាមអ៊ីមែលនេះ។
                    </p>
                  </td>
                </tr>
              </table>

            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="padding: 24px 32px 32px 32px; text-align: center; border-top: 1px solid #e5e5ea; background-color: #ffffff; color: #1d1d1f;">
              <p style="margin: 0 0 6px 0; font-size: 12px; font-weight: 600; color: #1d1d1f; background-color: #ffffff;">
                Sala Portal &bull; សាលារៀន ជំនាន់ថ្មី
              </p>
              <p style="margin: 0 0 10px 0; font-size: 11px; color: #6e6e73; line-height: 1.6; background-color: #ffffff;">
                បណ្តុះបណ្តាលចំណេះដឹង បច្ចេកវិទ្យា និងនវានុវត្តន៍អប់រំជំនាន់ថ្មី
              </p>
              <p style="margin: 0; font-size: 11px; color: #6e6e73; background-color: #ffffff;">
                &copy; 2026 Sala Portal &bull; សាលារៀន ជំនាន់ថ្មី
              </p>
              <div style="margin-top: 10px; background-color: #ffffff;">
                <a href="{{ url('/') }}" target="_blank" style="color: #0071e3; text-decoration: none; font-size: 11px; font-weight: 500; background-color: #ffffff;">
                  គេហទំព័រសាលា
                </a>
              </div>
            </td>
          </tr>

        </table>
      </td>
    </tr>
  </table>
</body>
</html>
