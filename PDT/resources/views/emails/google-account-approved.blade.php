<!DOCTYPE html>
<html lang="km" xmlns="http://www.w3.org/1999/xhtml">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>គណនីរបស់អ្នកត្រូវបានអនុម័តហើយ!</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f5f5f7; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Arial, sans-serif;">
  <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f5f5f7; padding: 24px 10px;">
    <tr>
      <td align="center">
        <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 560px; background-color: #ffffff; border: 1px solid #e5e5ea; border-radius: 16px;">
          <tr>
            <td style="padding: 32px;">
              <p style="margin: 0 0 12px 0; font-size: 20px; font-weight: 700; color: #1d1d1f;">សួស្តី {{ $recipientName }},</p>
              <p style="margin: 0 0 18px 0; font-size: 15px; color: #6e6e73; line-height: 1.7;">
                ដំណឹងល្អ! គណនីរបស់អ្នក (<strong>{{ $accountEmail }}</strong>) ត្រូវបានអ្នកគ្រប់គ្រងប្រព័ន្ធអនុម័តឱ្យចូលប្រើប្រាស់រួចរាល់ហើយ។
              </p>
              <p style="margin: 0 0 22px 0; font-size: 15px; color: #6e6e73; line-height: 1.7;">
                ឥឡូវនេះ អ្នកអាចចូលទៅកាន់ប្រព័ន្ធដោយចុចប៊ូតុង <strong>«ចូលប្រើដោយប្រើ Google»</strong> នៅលើទំព័រចូលប្រើប្រព័ន្ធ។
              </p>
              <table role="presentation" border="0" cellpadding="0" cellspacing="0">
                <tr>
                  <td style="border-radius: 8px; background-color: #0071e3;">
                    <a href="{{ $loginUrl }}" target="_blank" style="display: inline-block; padding: 12px 24px; color: #ffffff !important; text-decoration: none; font-size: 15px; font-weight: 700;">
                      ចូលប្រើប្រព័ន្ធឥឡូវនេះ
                    </a>
                  </td>
                </tr>
              </table>
              <p style="margin: 22px 0 0 0; font-size: 12px; color: #6e6e73; line-height: 1.6;">
                ប្រសិនបើប៊ូតុងមិនដំណើរការ សូមចម្លងតំណភ្ជាប់នេះ៖<br>
                <a href="{{ $loginUrl }}" style="color: #0071e3; word-break: break-all;">{{ $loginUrl }}</a>
              </p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
