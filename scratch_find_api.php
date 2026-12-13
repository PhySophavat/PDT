<?php
$html = file_get_contents('https://saladigital.org/kh/library');
preg_match_all('/\/_next\/static\/chunks\/[^"\']+\.js/', $html, $matches);
foreach (array_unique($matches[0]) as $chunk) {
    $js = @file_get_contents('https://saladigital.org' . $chunk);
    if ($js && (str_contains($js, 'api.saladigital.org') || str_contains($js, 'graphql') || str_contains($js, 'getBooks') || str_contains($js, 'books('))) {
        echo "Found in $chunk\n";
        if (preg_match_all('/https?:\/\/api\.saladigital\.org[^"\'`\s]*/', $js, $m)) {
            print_r(array_unique($m[0]));
        }
        if (preg_match_all('/(query|mutation)\s+\w+[^{]*\{[^}]{0,400}\}/', $js, $qm)) {
            foreach (array_slice($qm[0], 0, 10) as $q) {
                if (stripos($q, 'book') !== false || stripos($q, 'library') !== false) {
                    echo "GQL: $q\n";
                }
            }
        }
    }
}
