<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#ffffff" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#18181B" media="(prefers-color-scheme: dark)">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <title>{{ $success ? 'បញ្ជាក់អ៊ីមែលជោគជ័យ' : 'តំណភ្ជាប់មិនត្រឹមត្រូវ' }} - portal sala</title>
    <style>
        body { margin: 0; font-family: system-ui, -apple-system, 'Segoe UI', sans-serif; background: #f5f5f7; color: #1d1d1f; }
        @media (prefers-color-scheme: dark) { body { background: #0d0f12; color: #f5f5f7; } .card { background: #16181d !important; } }
        .wrap { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
        .card { background: #fff; border-radius: 24px; padding: 40px 28px; max-width: 440px; width: 100%; text-align: center; box-shadow: 0 12px 40px rgba(0,0,0,.08); }
        .icon { font-size: 48px; margin-bottom: 16px; }
        h1 { font-size: 22px; margin: 0 0 10px; }
        p { font-size: 14px; line-height: 1.7; color: #6e6e73; margin: 0 0 24px; }
        a.btn { display: inline-block; background: #0071e3; color: #fff; text-decoration: none; font-weight: 700; font-size: 14px; padding: 12px 28px; border-radius: 9999px; }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="card">
            @if ($success)
                <div class="icon">✅</div>
                <h1>បញ្ជាក់អ៊ីមែលជោគជ័យ!</h1>
                <p>អ៊ីមែលរបស់{{ $studentName ? ' ' . $studentName : '' }}ត្រូវបានបញ្ជាក់រួចរាល់។ ពាក្យស្នើសុំចុះឈ្មោះរបស់អ្នកកំពុងស្ថិតក្នុងដំណាក់កាលត្រួតពិនិត្យដោយសាលា។</p>
            @else
                <div class="icon">⚠️</div>
                <h1>តំណភ្ជាប់មិនត្រឹមត្រូវ</h1>
                <p>តំណភ្ជាប់បញ្ជាក់អ៊ីមែលនេះមិនត្រឹមត្រូវ ឬបានផុតសុពលភាព។ សូមទាក់ទងការិយាល័យរដ្ឋបាលសាលាដើម្បីបញ្ជាក់ព័ត៌មានរបស់អ្នក។</p>
            @endif
            <a class="btn" href="/portal">ទៅកាន់ទំព័រចូលប្រើប្រាស់ប្រព័ន្ធ</a>
        </div>
    </div>
</body>
</html>
