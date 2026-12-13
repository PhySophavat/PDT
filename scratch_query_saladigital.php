<?php
$query = 'query getAllBooks($limit: Int, $offset: Int, $search: String) {
  books(limit: $limit, offset: $offset, search: $search) {
    total
    books {
      id
      title
      slug
      file
      thumbnail
      author
      views
    }
  }
}';

$terms = [
    'កំណែ',
    'កំនែ',
    'វិញ្ញាសា',
    'លំហាត់',
    'សៀវភៅគ្រូ',
    'ជំនួយស្មារតី',
    'កិច្ចការផ្ទះ',
];

$all = [];
foreach ($terms as $term) {
    $page = 1;
    while ($page <= 6) {
        $payload = json_encode([
            'query' => $query,
            'variables' => [
                'limit' => 50,
                'offset' => $page,
                'search' => $term,
            ],
        ]);
        $ch = curl_init('https://api.saladigital.org/api/private');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_TIMEOUT, 20);
        $res = curl_exec($ch);
        $data = json_decode($res, true);
        $books = $data['data']['books']['books'] ?? [];
        $total = $data['data']['books']['total'] ?? 0;
        echo "Term '$term' page $page: got " . count($books) . " / total $total\n";
        foreach ($books as $b) {
            if (!empty($b['file'])) {
                $all[$b['id']] = $b;
            }
        }
        if (count($books) < 50 || $page * 50 >= $total) break;
        $page++;
    }
}

file_put_contents(__DIR__ . '/scratch_saladigital_books.json', json_encode(array_values($all), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
echo "Total unique books with PDF: " . count($all) . "\n";
