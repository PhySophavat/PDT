<!DOCTYPE html>
<html lang="km">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ការទទួលបានពាក្យស្នើសុំចុះឈ្មោះចូលរៀន - សាលារៀន ជំនាន់ថ្មី PDT</title>
  <style>
    /* Client resets */
    body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
    table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
    img { -ms-interpolation-mode: bicubic; border: 0; outline: none; text-decoration: none; }
    body {
      margin: 0 !important;
      padding: 0 !important;
      background-color: #f1f5f9;
      font-family: 'Kantumruy Pro', 'Hanuman', 'Siemreap', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
      color: #334155;
      line-height: 1.6;
    }
    @media only screen and (max-width: 600px) {
      .email-container { width: 100% !important; border-radius: 0 !important; }
      .email-padding { padding: 24px 18px !important; }
      .header-padding { padding: 28px 18px !important; }
      .summary-table td { display: block !important; width: 100% !important; }
      .summary-label { padding-bottom: 2px !important; }
      .summary-val { padding-bottom: 10px !important; }
    }
  </style>
</head>
<body style="margin: 0; padding: 0; background-color: #f1f5f9;">
  <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f1f5f9; padding: 24px 10px;">
    <tr>
      <td align="center">
        <!-- Main Email Container -->
        <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" class="email-container" style="max-width: 600px; background-color: #ffffff; border-radius: 24px; overflow: hidden; box-shadow: 0 10px 30px -5px rgba(15, 23, 42, 0.08), 0 4px 10px -3px rgba(15, 23, 42, 0.04); border: 1px solid #e2e8f0;">
          
          <!-- Top Header Bar -->
          <tr>
            <td align="center" class="header-padding" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #2563eb 100%); padding: 36px 24px; text-align: center;">
              <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                <tr>
                  <td align="center">
                    <table role="presentation" border="0" cellpadding="0" cellspacing="0">
                      <tr>
                        <td align="center" style="background-color: #ffffff; border-radius: 18px; padding: 8px; box-shadow: 0 8px 20px rgba(0,0,0,0.2);">
                          <img src="{{ asset('images/logo.png') }}" alt="Logo" width="56" height="56" style="display: block; margin: 0 auto; object-fit: contain;">
                        </td>
                      </tr>
                    </table>
                    <h1 style="margin: 16px 0 4px 0; color: #ffffff; font-size: 22px; font-weight: 800; letter-spacing: -0.3px;">
                      portal sala • សាលារៀន ជំនាន់ថ្មី
                    </h1>
                    <p style="margin: 0; color: #bfdbfe; font-size: 13px; font-weight: 500;">
                      New Generation School • ប្រព័ន្ធចុះឈ្មោះតាមអនឡាញ
                    </p>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- Main Content Body -->
          <tr>
            <td class="email-padding" style="padding: 36px 32px;">
              
              <!-- Greeting & Status Badge -->
              <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="margin-bottom: 18px;">
                <tr>
                  <td style="background-color: #eff6ff; border: 1px solid #bfdbfe; color: #1d4ed8; font-size: 12px; font-weight: 700; padding: 5px 14px; border-radius: 9999px;">
                    ⏳ ទទួលបានពាក្យស្នើសុំជោគជ័យ (កំពុងរង់ចាំការពិនិត្យ)
                  </td>
                </tr>
              </table>

              <h2 style="margin: 0 0 12px 0; color: #0f172a; font-size: 20px; font-weight: 800;">
                សួស្តីប្អូន {{ $student->name_khmer ?: $student->name_latin }}! 👋
              </h2>
              <p style="margin: 0 0 16px 0; font-size: 14px; color: #475569; line-height: 1.75;">
                សាលារៀន ជំនាន់ថ្មី សូមជម្រាបជូនថា យើងបានទទួលពាក្យស្នើសុំចុះឈ្មោះចូលរៀនរបស់ប្អូនសម្រាប់ <strong style="color: #1e40af;">ថ្នាក់ {{ $student->grade }}</strong> តាមរយៈប្រព័ន្ធអនឡាញរួចរាល់ហើយ។
              </p>
              <p style="margin: 0 0 24px 0; font-size: 14px; color: #475569; line-height: 1.75;">
                ព័ត៌មានដែលប្អូនបានបញ្ជូនមកត្រូវបានរក្សាទុកដោយសុវត្ថិភាពនៅក្នុងប្រព័ន្ធ។ ខាងក្រោមនេះជាសេចក្តីសង្ខេបនៃព័ត៌មានដែលបានចុះឈ្មោះ៖
              </p>

              <!-- Registration Summary Box -->
              <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 18px; padding: 22px; margin-bottom: 24px;">
                <tr>
                  <td>
                    <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 14px; border-bottom: 1px dashed #cbd5e1; padding-bottom: 10px;">
                      📋 ព័ត៌មានសង្ខេបនៃពាក្យស្នើសុំចុះឈ្មោះ
                    </div>

                    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" class="summary-table" style="font-size: 13px;">
                      <tr>
                        <td width="40%" class="summary-label" style="padding: 7px 0; color: #64748b; font-weight: 600;">ឈ្មោះសិស្ស (ខ្មែរ/ឡាតាំង)៖</td>
                        <td width="60%" class="summary-val" style="padding: 7px 0; font-weight: 800; color: #0f172a;">{{ $student->name_khmer }} ({{ $student->name_latin }})</td>
                      </tr>
                      <tr>
                        <td class="summary-label" style="padding: 7px 0; color: #64748b; font-weight: 600;">ភេទ៖</td>
                        <td class="summary-val" style="padding: 7px 0; font-weight: 700; color: #0f172a;">{{ $student->gender === 'female' ? 'ស្រី' : 'ប្រុស' }}</td>
                      </tr>
                      <tr>
                        <td class="summary-label" style="padding: 7px 0; color: #64748b; font-weight: 600;">ថ្ងៃខែឆ្នាំកំណើត៖</td>
                        <td class="summary-val" style="padding: 7px 0; font-weight: 700; color: #0f172a;">{{ \Carbon\Carbon::parse($student->date_of_birth)->format('d/m/Y') }}</td>
                      </tr>
                      <tr>
                        <td class="summary-label" style="padding: 7px 0; color: #64748b; font-weight: 600;">កម្រិតថ្នាក់ស្នើសុំ៖</td>
                        <td class="summary-val" style="padding: 7px 0; font-weight: 800; color: #2563eb;">
                          <span style="background-color: #eff6ff; color: #1d4ed8; padding: 2px 8px; border-radius: 6px;">ថ្នាក់ {{ $student->grade }}</span>
                        </td>
                      </tr>
                      <tr>
                        <td class="summary-label" style="padding: 7px 0; color: #64748b; font-weight: 600;">លេខទូរស័ព្ទសិស្ស៖</td>
                        <td class="summary-val" style="padding: 7px 0; font-weight: 700; color: #0f172a; font-family: 'SF Mono', Monaco, monospace;">{{ $student->phone }}</td>
                      </tr>
                      <tr>
                        <td class="summary-label" style="padding: 7px 0; color: #64748b; font-weight: 600;">អ៊ីមែលទំនាក់ទំនង៖</td>
                        <td class="summary-val" style="padding: 7px 0; font-weight: 700; color: #2563eb; word-break: break-all;">{{ $student->email }}</td>
                      </tr>
                      <tr>
                        <td class="summary-label" style="padding: 7px 0; color: #64748b; font-weight: 600;">អាណាព្យាបាល៖</td>
                        <td class="summary-val" style="padding: 7px 0; font-weight: 700; color: #0f172a;">{{ $student->parent_name }} ({{ $student->parent_relationship }}) - {{ $student->parent_phone }}</td>
                      </tr>
                      <tr>
                        <td class="summary-label" style="padding: 7px 0; color: #64748b; font-weight: 600;">ស្ថានភាពពាក្យស្នើសុំ៖</td>
                        <td class="summary-val" style="padding: 7px 0; font-weight: 800; color: #d97706;">
                          <span style="background-color: #fef3c7; color: #b45309; padding: 3px 8px; border-radius: 6px;">កំពុងរង់ចាំការត្រួតពិនិត្យ (Pending)</span>
                        </td>
                      </tr>
                    </table>
                  </td>
                </tr>
              </table>

              <!-- What's Next Process Box -->
              <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 16px; padding: 20px; margin-bottom: 24px;">
                <tr>
                  <td>
                    <div style="font-size: 13px; font-weight: 800; color: #166534; margin-bottom: 10px;">
                      ℹ️ ដំណើរការបន្ទាប់ពីការចុះឈ្មោះ (Next Steps)
                    </div>
                    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="font-size: 12px; color: #15803d; line-height: 1.75;">
                      <tr>
                        <td width="24" valign="top" style="font-weight: 800;">១.</td>
                        <td style="padding-bottom: 8px;"><strong>ការពិនិត្យឯកសារ៖</strong> គណៈគ្រប់គ្រងសាលានឹងធ្វើការត្រួតពិនិត្យឯកសារ និងព័ត៌មានដែលប្អូនបានផ្ដល់ជូន។</td>
                      </tr>
                      <tr>
                        <td width="24" valign="top" style="font-weight: 800;">២.</td>
                        <td style="padding-bottom: 8px;"><strong>ការផ្តល់គណនីចូលប្រព័ន្ធ៖</strong> នៅពេលសាលា <strong>អនុម័ត (Approve)</strong> ជាផ្លូវការ ប្រព័ន្ធនឹងផ្ញើ <strong>អត្តលេខសិស្ស (Student ID)</strong>, <strong>ពាក្យសម្ងាត់បណ្តោះអាសន្ន</strong> និង <strong>ប៊ូតុង Auto-Login</strong> មកកាន់អ៊ីមែលនេះដោយស្វ័យប្រវត្តិ។</td>
                      </tr>
                      <tr>
                        <td width="24" valign="top" style="font-weight: 800;">៣.</td>
                        <td><strong>មិនចាំបាច់ចុះឈ្មោះម្តងទៀត៖</strong> ប្អូនមិនចាំបាច់ដាក់ពាក្យស្នើសុំសារជាថ្មីម្តងទៀតឡើយ ដើម្បីជៀសវាងការស្ទួនទិន្នន័យ។</td>
                      </tr>
                    </table>
                  </td>
                </tr>
              </table>

              @if (!empty($verificationUrl))
              <!-- Email Verification Box -->
              <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #eff6ff; border: 1px solid #bfdbfe; border-radius: 16px; padding: 20px; margin-bottom: 24px;">
                <tr>
                  <td align="center" style="text-align: center;">
                    <div style="font-size: 13px; font-weight: 800; color: #1e40af; margin-bottom: 8px;">
                      ✉️ សូមបញ្ជាក់អ៊ីមែលរបស់លោកអ្នក (Verify Your Email)
                    </div>
                    <p style="margin: 0 0 16px 0; font-size: 12px; color: #1d4ed8; line-height: 1.7;">
                      សូមចុចប៊ូតុងខាងក្រោមដើម្បីបញ្ជាក់ថាអ៊ីមែល <strong>{{ $student->email }}</strong> ជារបស់លោកអ្នកពិតប្រាកដ។ តំណភ្ជាប់នេះមានសុពលភាព ៦០ នាទី។
                    </p>
                    <a href="{{ $verificationUrl }}" target="_blank" style="display: inline-block; background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 50%, #3b82f6 100%); color: #ffffff !important; text-decoration: none; font-size: 14px; font-weight: 800; padding: 13px 34px; border-radius: 9999px; text-align: center;">
                      ✓ បញ្ជាក់អ៊ីមែល (Verify Email)
                    </a>
                    <p style="margin: 14px 0 0 0; font-size: 11px; color: #64748b; line-height: 1.6; word-break: break-all;">
                      ប្រសិនបើប៊ូតុងមិនដំណើរការ សូមចម្លងតំណភ្ជាប់នេះ៖<br>
                      <a href="{{ $verificationUrl }}" target="_blank" style="color: #2563eb; text-decoration: underline; font-weight: 600;">{{ $verificationUrl }}</a>
                    </p>
                  </td>
                </tr>
              </table>
              @endif

              <!-- Notice Box -->
              <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #fffbeb; border: 1px solid #fde68a; border-radius: 12px; padding: 14px 18px; margin-bottom: 20px;">
                <tr>
                  <td width="24" valign="top" style="font-size: 16px; color: #d97706; padding-right: 8px;">📌</td>
                  <td style="font-size: 12px; color: #92400e; line-height: 1.6;">
                    <strong>ចំណាំ៖</strong> ប្រសិនបើលោកអ្នកមានចម្ងល់ ឬត្រូវការកែប្រែព័ត៌មានណាមួយ សូមទាក់ទងមកកាន់ការិយាល័យរដ្ឋបាលសាលាដោយផ្ទាល់។
                  </td>
                </tr>
              </table>

            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="background-color: #0f172a; padding: 26px 24px; text-align: center;">
              <p style="margin: 0 0 6px 0; font-size: 13px; font-weight: 700; color: #f8fafc;">
                portal sala • សាលារៀន ជំនាន់ថ្មី PDT
              </p>
              <p style="margin: 0 0 12px 0; font-size: 11px; color: #94a3b8;">
                បណ្តុះបណ្តាលចំណេះដឹង បច្ចេកវិទ្យា និងនវានុវត្តន៍អប់រំជំនាន់ថ្មី
              </p>
              <p style="margin: 0; font-size: 11px; color: #64748b;">
                &copy; {{ date('Y') }} portal sala • សាលារៀន ជំនាន់ថ្មី. Developed by Phy Sophavat.
              </p>
            </td>
          </tr>

        </table>
      </td>
    </tr>
  </table>
</body>
</html>
