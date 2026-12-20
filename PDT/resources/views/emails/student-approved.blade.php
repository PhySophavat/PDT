<!DOCTYPE html>
<html lang="km" xmlns="http://www.w3.org/1999/xhtml">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="x-apple-disable-message-reformatting">
  <meta name="color-scheme" content="light only">
  <meta name="supported-color-schemes" content="light only">
  <title>គណនីសិស្សរបស់អ្នកត្រូវបានអនុម័តហើយ - សាលារៀន ជំនាន់ថ្មី</title>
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
                      portal sala &bull; សាលារៀន ជំនាន់ថ្មី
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
                ពាក្យស្នើសុំចុះឈ្មោះចូលរៀន <strong style="color: #1d1d1f; background-color: #ffffff;">ថ្នាក់ {{ $student->grade }}</strong> របស់អ្នកត្រូវបានអនុម័តជាផ្លូវការហើយ។ អ្នកអាចចូលប្រើប្រាសៈប្រព័ន្ធសាលារៀនបានភ្លាមៗតាមប៊ូតុងខាងក្រោម៖
              </p>

              <!-- Primary CTA Button (placed right below lead text) -->
              <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="margin-bottom: 26px; background-color: #ffffff; color: #1d1d1f;">
                <tr>
                  <td align="left" style="background-color: #ffffff; color: #1d1d1f;">
                    <a href="{{ $loginUrl }}" target="_blank" style="display: inline-block; background-color: #0071e3; color: #ffffff !important; text-decoration: none; font-size: 15px; font-weight: 600; padding: 12px 24px; border-radius: 8px; text-align: center; letter-spacing: -0.01em;">
                      ចូលទៅកាន់ប្រព័ន្ធសាលារៀន
                    </a>
                  </td>
                </tr>
              </table>

              <!-- Credentials section (clean key-value rows with thin bottom borders) -->
              <div style="font-size: 14px; font-weight: 700; color: #1d1d1f; margin-bottom: 14px; letter-spacing: -0.01em; background-color: #ffffff;">
                ព័ត៌មានគណនីចូលប្រព័ន្ធ
              </div>

              <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="font-size: 13px; background-color: #ffffff; color: #1d1d1f;">
                <!-- Student ID -->
                <tr>
                  <td width="35%" style="padding: 7px 0 7px 0; color: #6e6e73; font-weight: 600; border-bottom: 1px solid #e5e5ea; background-color: #ffffff;">
                    អត្តលេខសិស្ស (ID)៖
                  </td>
                  <td width="65%" style="padding: 7px 0 7px 0; color: #1d1d1f; font-weight: 700; border-bottom: 1px solid #e5e5ea; background-color: #ffffff;">
                    {{ $student->student_id_card }}
                  </td>
                </tr>
                <!-- Email -->
                <tr>
                  <td style="padding: 7px 0 7px 0; color: #6e6e73; font-weight: 600; border-bottom: 1px solid #e5e5ea; background-color: #ffffff;">
                    អ៊ីមែលចូលប្រព័ន្ធ៖
                  </td>
                  <td style="padding: 7px 0 7px 0; color: #1d1d1f; font-weight: 700; word-break: break-all; background-color: #ffffff;">
                    {{ $student->email }}
                  </td>
                </tr>
                <!-- Grade / Class -->
                <tr>
                  <td style="padding: 7px 0 7px 0; color: #6e6e73; font-weight: 600; border-bottom: 1px solid #e5e5ea; background-color: #ffffff;">
                    ថ្នាក់រៀន៖
                  </td>
                  <td style="padding: 7px 0 7px 0; color: #1d1d1f; font-weight: 700; border-bottom: 1px solid #e5e5ea; background-color: #ffffff;">
                    ថ្នាក់ {{ $student->grade }}
                  </td>
                </tr>
                <!-- Password (monospace) -->
                <tr>
                  <td style="padding: 7px 0 7px 0; color: #6e6e73; font-weight: 600; background-color: #ffffff;">
                    ពាក្យសម្ងាត់បណ្តោះអាសន្ន៖
                  </td>
                  <td style="padding: 7px 0; color: #1d1d1f; font-weight: 800; font-family: 'SF Mono', Monaco, Consolas, monospace; letter-spacing: 0.5px; background-color: #ffffff;">
                    {{ $plainPassword }}
                  </td>
                </tr>
              </table>

              <!-- Security note (1 short subtle line) -->
              <p style="margin: 22px 0 0 0; font-size: 13px; color: #6e6e73; line-height: 1.6; background-color: #ffffff;">
                សូមប្តូរពាក្យសម្ងាត់នៅក្នុង Settings បន្ទាប់ពីចូលប្រព័ន្ធរួច។
              </p>

              <!-- Fallback URL -->
              <p style="margin: 16px 0 0 0; font-size: 12px; color: #6e6e73; line-height: 1.6; word-break: break-all; background-color: #ffffff;">
                ប្រសិនបើប៊ូតុងខាងលើមិនដំណើរការ សូមចម្លងតំណភ្ជាប់នេះ៖<br>
                <a href="{{ $loginUrl }}" target="_blank" style="color: #0071e3; text-decoration: underline; font-weight: 500; word-break: break-all; background-color: #ffffff;">{{ $loginUrl }}</a>
              </p>

            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="padding: 24px 32px 32px 32px; text-align: center; border-top: 1px solid #e5e5ea; background-color: #ffffff; color: #1d1d1f;">
              <p style="margin: 0 0 6px 0; font-size: 12px; font-weight: 600; color: #1d1d1f; background-color: #ffffff;">
                portal sala &bull; សាលារៀន ជំនាន់ថ្មី
              </p>
              <p style="margin: 0; font-size: 11px; color: #6e6e73; background-color: #ffffff;">
                &copy; 2026 portal sala &bull; សាលារៀន ជំនាន់ថ្មី
              </p>
            </td>
          </tr>

        </table>
      </td>
    </tr>
  </table>
</body>
</html>
