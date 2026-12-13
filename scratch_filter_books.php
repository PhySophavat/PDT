<?php
$scraped = json_decode(file_get_contents(__DIR__ . '/scratch_saladigital_books.json'), true);
$existing = json_decode(file_get_contents(__DIR__ . '/scratch_existing_books.json'), true);

$existingTitles = [];
foreach ($existing as $eb) {
    $t = mb_strtolower(preg_replace('/\s+/', '', $eb['title'] ?? ''));
    $existingTitles[$t] = true;
}

$khmerDigits = ['០'=>'0','១'=>'1','២'=>'2','៣'=>'3','៤'=>'4','៥'=>'5','៦'=>'6','៧'=>'7','៨'=>'8','៩'=>'9'];

$subjects = [
    'KHM-01' => ['ខ្មែរ', 'អក្សរសាស្ត្រ', 'អក្សរសាស្រ្ត', 'តែងសេចក្តី'],
    'MTH-01' => ['គណិត', 'ធរណីមាត្រ', 'ពិជគណិត', 'ស្វ៊ីត', 'ដេរីវេ', 'លីមីត', 'អាំងតេក្រាល', 'ប្រូបាប', 'កុំផ្លិច', 'ត្រីកោណ', 'វ៉ិចទ័រ'],
    'PHY-01' => ['រូបវិទ្យា', 'រូបវីទ្យា'],
    'CHM-01' => ['គីមី', 'គិមី'],
    'BIO-01' => ['ជីវវិទ្យា', 'ជីវះ'],
    'EES-01' => ['ផែនដី', 'បរិស្ថាន'],
    'HIS-01' => ['ប្រវត្តិ'],
    'GEO-01' => ['ភូមិវិទ្យា'],
    'ETH-01' => ['សីលធម៌', 'ពលរដ្ឋ'],
    'ENG-01' => ['អង់គ្លេស', 'english'],
];

$filtered = [];
$counts = [];
foreach ($scraped as $b) {
    $title = trim($b['title'] ?? '');
    if (empty($title) || empty($b['file'])) continue;
    $normTitle = mb_strtolower(preg_replace('/\s+/', '', $title));
    if (isset($existingTitles[$normTitle])) continue;

    // Must be solution/konnae/exam/teacher/homework/guide (not primary/university)
    $isSolution = preg_match('/កំណែ|កំនែ|ចម្លើយ|វិញ្ញាសា|លំហាត់|សៀវភៅគ្រូ|ជំនួយស្មារតី|កិច្ចការផ្ទះ/u', $title);
    if (!$isSolution) continue;

    $norm = strtr($title, $khmerDigits);
    $grade = null;
    if (preg_match('/(?:ថ្នាក់(?:ទី)?\s*|grade\s*|g)(\d{1,2})/iu', $norm, $m)) {
        $g = (int)$m[1];
        if ($g >= 7 && $g <= 12) $grade = (string)$g;
        else continue; // skip primary 1-6 or others
    } elseif (preg_match('/បាក់ឌុប|bac/iu', $norm)) {
        $grade = '12';
    } elseif (preg_match('/ឌីប្លូម/iu', $norm)) {
        $grade = '9';
    } else {
        continue;
    }

    // Detect subject
    $subCode = 'OTHER';
    foreach ($subjects as $code => $kws) {
        foreach ($kws as $kw) {
            if (mb_stripos($title, $kw) !== false) {
                $subCode = $code;
                break 2;
            }
        }
    }
    if ($subCode === 'OTHER') continue;

    // Prioritize exact កំណែ/កំនែ/ចម្លើយ/វិញ្ញាសា over generic homework
    $priority = preg_match('/កំណែ|កំនែ|ចម្លើយ/u', $title) ? 1 : (preg_match('/វិញ្ញាសា|ជំនួយស្មារតី/u', $title) ? 2 : 3);

    $filtered[] = [
        'title' => $title,
        'grade' => $grade,
        'subject_code' => $subCode,
        'author' => $b['author'] ?? 'ក្រសួងអប់រំ យុវជន និងកីឡា',
        'file' => $b['file'],
        'thumbnail' => $b['thumbnail'] ?? '',
        'priority' => $priority,
    ];
    $counts[$grade][$subCode] = ($counts[$grade][$subCode] ?? 0) + 1;
}

usort($filtered, fn($a, $b) => [$a['grade'], $a['priority'], $a['subject_code']] <=> [$b['grade'], $b['priority'], $b['subject_code']]);
file_put_contents(__DIR__ . '/scratch_filtered_books.json', json_encode($filtered, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

echo "Total NEW Grades 7-12 books matched: " . count($filtered) . "\n";
ksort($counts);
foreach ($counts as $g => $subs) {
    echo "Grade $g: " . json_encode($subs, JSON_UNESCAPED_UNICODE) . "\n";
}
