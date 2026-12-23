<!DOCTYPE html>
<html lang="km" xmlns="http://www.w3.org/1999/xhtml">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="x-apple-disable-message-reformatting">
  <meta name="color-scheme" content="light only">
  <meta name="supported-color-schemes" content="light only">
  <title>ស្នើរចុះឈ្មោះបានទទួល - Sala Portal</title>
  <style>
    body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
    table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
    img { -ms-interpolation-mode: bicubic; border: 0; outline: none; }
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
        <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 560px; background-color: #ffffff; border: 1px solid #e5e5ea; border-radius: 16px; overflow: hidden; color: #1d1d1f;">
          <tr>
            <td style="padding: 32px 32px 0 32px; text-align: left; background-color: #ffffff; color: #1d1d1f;">
              <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="background-color: #ffffff; color: #1d1d1f;">
                <tr>
                  <td style="padding-right: 12px; background-color: #ffffff; color: #1d1d1f;">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" width="32" height="32" style="display: block; object-fit: contain;">
                  </td>
                  <td align="left" valign="middle" style="background-color: #ffffff; color: #1d1d1f;">
                    <div style="font-size: 17px; font-weight: 700; color: #1d1d1f; letter-spacing: -0.02em; background-color: #ffffff;">
                      Sala Portal &bull; សាលារៀន ជំនាន់ថ្មី
                    </div>
                    <div style="font-size: 12px; color: #6e6e73; margin-top: 2px; font-weight: 500; background-color: #ffffff;">
                      New Generation School &bull; សាលារៀន ជំនាន់ថ្មី
                    </div>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <tr>
            <td style="padding: 32px 32px 24px 32px; background-color: #ffffff; color: #1d1d1f;">
              <p style="margin: 0 0 10px 0; font-size: 20px; font-weight: 600; color: #1d1d1f; background-color: #ffffff;">
                សូមអរគុណ {{ $user->name }},
              </p>

              <p style="margin: 0 0 18px 0; font-size: 15px; color: #6e6e73; line-height: 1.7; background-color: #ffffff;">
                ពីការចុះឈ្មោះរបស់អ្នកត្រូវបានទទួលហើយ។
              </p>

              <p style="margin: 0 0 18px 0; font-size: 15px; color: #6e6e73; line-height: 1.7; background-color: #ffffff;">
                គណនីរបស់អ្នកត្រូវបានបង្កើតនៅក្នុងស្ថានភាព "កំពុងសម្របសម្រួល" (pending) ហើយត្រូវការអនុម័តពីអ្នកគឺគ្រប់គ្រង។
              </p>

              <p style="margin: 0 0 22px 0; font-size: 15px; color: #6e6e73; line-height: 1.7; background-color: #ffffff;">
                អ្នកមិនចាំបាច់បង្កើតពាក្យសម្ងាត់ឡើយ ព្រោះអ្នកអាចចូលប្រព័ន្ធតាម Google បន្ទាប់ពីត្រូវបានអនុម័ត។
              </p>

              <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="font-size: 13px; background-color: #ffffff; color: #1d1d1f;">
                <tr>
                  <td width="35%" style="padding: 7px 0 7px 0; color: #6e6e73; font-weight: 600; border-bottom: 1px solid #e5e5ea; background-color: #ffffff;">
                    ឈ្មោះ
                  </td>
                  <td width="65%" style="padding: 7px 0 7px 0; color: #1d1d1f; font-weight: 700; border-bottom: 1px solid #e5e5ea; background-color: #ffffff;">
                    {{ $user->name }}
                  </td>
                </tr>
                <tr>
                  <td style="padding: 7px 0 7px 0; color: #6e6e73; font-weight: 600; border-bottom: 1px solid #e5e5ea; background-color: #ffffff;">
                    ថ្នាក់
                  </td>
                  <td style="padding: 7px 0 7px 0; color: #1d1d1f; font-weight: 700; border-bottom: 1px solid #e5e5ea; background-color: #ffffff;">
                    {{ $grade }}
                  </td>
                </tr>
                <tr>
                  <td style="padding: 7px 0 7px 0; color: #6e6e73; font-weight: 600; border-bottom: 1px solid #e5e5ea; background-color: #ffffff;">
                    អ៊ីមែល
                  </td>
                  <td style="padding: 7px 0 7px 0; color: #1d1d1f; font-weight: 700; word-break: break-all; border-bottom: 1px solid #e5e5ea; background-color: #ffffff;">
                    {{ $user->email }}
                  </td>
                </tr>
                <tr>
                  <td style="padding: 7px 0 7px 0; color: #6e6e73; font-weight: 600; background-color: #ffffff;">
                    ស្ថានភាព
                  </td>
                  <td style="padding: 7px 0 7px 0; color: #1d1d1f; font-weight: 700; background-color: #ffffff;">
                    កំពុងសម្របសម្រួល (Pending approval)
                  </td>
                </tr>
              </table>

              <p style="margin: 24px 0 0 0; font-size: 13px; color: #6e6e73; line-height: 1.7; background-color: #ffffff;">
                ពេលអនុម័តរួច យើងនឹងផ្ញើសារមួយទៀតមកបង្ហាញថវិការ។ ប្រសិនបើអ្នកមិនទាន់បានទទួលសារនេះ សូមព្យាយាមមើលឃើញនៅផ្នែក Spam/ចាប់ពាក្យប្រកុងសំបុត្រ។
              </p>

              <p style="margin: 18px 0 0 0; font-size: 13px; color: #6e6e73; line-height: 1.7; background-color: #ffffff;">
                <a href="{{ route('login') }}" target="_blank" style="color: #0071e3; text-decoration: underline; font-weight: 600;">ចូលប្រព័ន្ធតាម Google</a>
              </p>
            </td>
          </tr>

          <tr>
            <td style="padding: 24px 32px 32px 32px; text-align: center; border-top: 1px solid #e5e5ea; background-color: #ffffff; color: #1d1d1f;">
              <p style="margin: 0 0 6px 0; font-size: 12px; font-weight: 600; color: #1d1d1f; background-color: #ffffff;">
                Sala Portal &bull; សាលារៀន ជំនាន់ថ្មី
              </p>
              <p style="margin: 0 0 10px 0; font-size: 11px; color: #6e6e73; line-height: 1.6; background-color: #ffffff;">
                ផ្នែកភ្នាក់ងារសាលា &bull; សាលារៀន ជំនាន់ថ្មី
              </p>
              <p style="margin: 0; font-size: 11px; color: #6e6e73; background-color: #ffffff;">
                &copy; 2026 Sala Portal &bull; សាលារៀន ជំនាន់ថ្មី
              </p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>